<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicDisplayController extends Controller
{
    public function index(Request $request): View
    {
        $device = $this->resolveDevice($request->query('device'));
        $payload = $this->buildPayload($device);

        return view('display.index', [
            'initialVisits' => $payload['visits'],
            'latestVisitId' => $payload['latest_id'],
            'todayCount' => $payload['today_count'],
            'displayLabel' => $device?->location ?: ($device?->name ?: 'Perpustakaan Pusat'),
            'activeDeviceCode' => $device?->device_code,
        ]);
    }

    public function latest(Request $request): JsonResponse
    {
        $device = $this->resolveDevice($request->query('device'));
        $payload = $this->buildPayload($device);

        return response()
            ->json($payload)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    private function resolveDevice(mixed $rawCode): ?Device
    {
        if (! is_string($rawCode) || trim($rawCode) === '') {
            return null;
        }

        return Device::where('device_code', strtoupper(trim($rawCode)))
            ->first(['id', 'device_code', 'name', 'location']);
    }

    /**
     * Hanya mengembalikan data publik non-sensitif (tanpa NIM, UID, atau token).
     *
     * @return array{latest_id: int, today_count: int, server_time: string, visits: array<int, array<string, mixed>>}
     */
    private function buildPayload(?Device $device): array
    {
        $visitsQuery = Visit::query()
            ->with(['student:id,name', 'device:id,name,location'])
            ->when($device, fn ($q) => $q->where('device_id', $device->id));

        $todayCount = (clone $visitsQuery)
            ->whereDate('visited_at', Carbon::today())
            ->count();

        $rows = $visitsQuery
            ->orderByDesc('visited_at')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $visits = $rows->map(function (Visit $visit): array {
            $name = $visit->student?->name ?? 'Pengunjung';
            $location = $visit->device?->location ?: ($visit->device?->name ?: 'Perpustakaan');

            return [
                'id' => $visit->id,
                'name' => $name,
                'initials' => $this->makeInitials($name),
                'location' => $location,
                'time' => $visit->visited_at->format('H:i'),
                'time_label' => $visit->visited_at->format('H:i') . ' WIB',
                'tone_index' => $visit->student_id % 6,
            ];
        })->values()->all();

        $latestId = (int) ($rows->max('id') ?? 0);

        return [
            'latest_id' => $latestId,
            'today_count' => $todayCount,
            'server_time' => Carbon::now()->toIso8601String(),
            'visits' => $visits,
        ];
    }

    private function makeInitials(string $name): string
    {
        $initials = collect(explode(' ', trim($name)))
            ->filter()
            ->take(2)
            ->map(fn (string $word) => strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'P';
    }
}
