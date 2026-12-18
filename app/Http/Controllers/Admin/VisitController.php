<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $deviceId = $request->filled('device_id') ? (int) $request->query('device_id') : null;
        $startDate = $this->parseDate($request->query('start_date'));
        $endDate = $this->parseDate($request->query('end_date'));

        $visits = Visit::query()
            ->with(['student', 'device'])
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->whereHas('student', function ($studentQuery) use ($like) {
                    $studentQuery->where('name', 'like', $like)
                        ->orWhere('nim', 'like', $like)
                        ->orWhere('rfid_uid', 'like', $like);
                });
            })
            ->when($deviceId, fn ($q) => $q->where('device_id', $deviceId))
            ->when($startDate, fn ($q) => $q->where('visited_at', '>=', $startDate->copy()->startOfDay()))
            ->when($endDate, fn ($q) => $q->where('visited_at', '<=', $endDate->copy()->endOfDay()))
            ->orderByDesc('visited_at')
            ->paginate(15)
            ->withQueryString();

        $devices = Device::orderBy('device_code')->get(['id', 'device_code', 'name']);

        return view('visits.index', [
            'visits' => $visits,
            'devices' => $devices,
            'search' => $search,
            'deviceId' => $deviceId,
            'startDate' => $startDate?->format('Y-m-d') ?? '',
            'endDate' => $endDate?->format('Y-m-d') ?? '',
        ]);
    }

    private function parseDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', trim($value));
        } catch (\Throwable) {
            return null;
        }
    }
}
