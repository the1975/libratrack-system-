<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Student;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $now = Carbon::now();
        $range = in_array((int) $request->query('range', 7), [7, 30], true)
            ? (int) $request->query('range', 7)
            : 7;

        $totalStudents = Student::count();
        $todayVisits = Visit::whereDate('visited_at', $now->toDateString())->count();
        $monthlyVisits = Visit::whereYear('visited_at', $now->year)
            ->whereMonth('visited_at', $now->month)
            ->count();

        $totalDevices = Device::count();
        $activeDevices = Device::where('is_active', true)->count();
        $inactiveDevices = max(0, $totalDevices - $activeDevices);

        $startDate = $now->copy()->subDays($range - 1)->startOfDay();

        $dailyCounts = Visit::query()
            ->selectRaw('DATE(visited_at) as visit_date, COUNT(*) as total')
            ->where('visited_at', '>=', $startDate)
            ->groupByRaw('DATE(visited_at)')
            ->pluck('total', 'visit_date');

        $chartLabels = [];
        $chartValues = [];
        $chartDates = [];

        for ($i = $range - 1; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $key = $day->format('Y-m-d');
            $chartDates[] = $day->locale('id')->translatedFormat('d M Y');
            $chartLabels[] = $day->locale('id')->translatedFormat('d M');
            $chartValues[] = (int) ($dailyCounts[$key] ?? 0);
        }

        $recentVisits = Visit::with(['student', 'device'])
            ->orderByDesc('visited_at')
            ->limit(6)
            ->get();

        $devices = Device::orderByDesc('is_active')
            ->orderBy('device_code')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'totalStudents' => $totalStudents,
            'todayVisits' => $todayVisits,
            'monthlyVisits' => $monthlyVisits,
            'totalDevices' => $totalDevices,
            'activeDevices' => $activeDevices,
            'inactiveDevices' => $inactiveDevices,
            'currentMonthLabel' => $now->locale('id')->translatedFormat('F Y'),
            'range' => $range,
            'chartLabels' => $chartLabels,
            'chartDates' => $chartDates,
            'chartValues' => $chartValues,
            'recentVisits' => $recentVisits,
            'devices' => $devices,
        ]);
    }
}
