<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $selectedMonth = $this->parseMonth($request->query('month'));
        $monthStart = $selectedMonth->copy()->startOfMonth();
        $monthEnd = $selectedMonth->copy()->endOfMonth();

        // Kunjungan bulan terpilih (agregasi aman untuk MySQL & SQLite)
        $monthVisits = Visit::query()
            ->whereBetween('visited_at', [$monthStart, $monthEnd])
            ->get(['student_id', 'visited_at']);

        $totalMonthlyVisits = $monthVisits->count();
        $uniqueMonthlyStudents = $monthVisits->pluck('student_id')->unique()->count();

        $groupedByDay = $monthVisits->groupBy(fn (Visit $visit) => $visit->visited_at->format('Y-m-d'));

        $dailyRows = [];
        $maxDailyVisits = 0;
        $activeDays = 0;

        $cursor = $monthStart->copy();
        while ($cursor->lte($monthEnd)) {
            $key = $cursor->format('Y-m-d');
            $dayCollection = $groupedByDay->get($key, collect());
            $count = $dayCollection->count();

            if ($count > 0) {
                $activeDays++;
                $maxDailyVisits = max($maxDailyVisits, $count);
                $dailyRows[] = [
                    'date_label' => $cursor->locale('id')->translatedFormat('l, d M Y'),
                    'total' => $count,
                    'unique_students' => $dayCollection->pluck('student_id')->unique()->count(),
                ];
            }

            $cursor->addDay();
        }

        $dailyRows = array_reverse($dailyRows);
        $dailyAverage = $activeDays > 0 ? round($totalMonthlyVisits / $activeDays, 1) : 0;

        // Rekap 6 bulan terakhir (berakhir pada bulan terpilih)
        $sixMonthsStart = $selectedMonth->copy()->subMonths(5)->startOfMonth();
        $recentVisits = Visit::query()
            ->whereBetween('visited_at', [$sixMonthsStart, $monthEnd])
            ->get(['student_id', 'visited_at']);

        $groupedByMonth = $recentVisits->groupBy(fn (Visit $visit) => $visit->visited_at->format('Y-m'));

        $monthlyRows = [];
        $maxMonthTotal = 0;

        for ($i = 0; $i < 6; $i++) {
            $m = $selectedMonth->copy()->subMonths($i);
            $key = $m->format('Y-m');
            $col = $groupedByMonth->get($key, collect());
            $count = $col->count();
            $maxMonthTotal = max($maxMonthTotal, $count);

            $monthlyRows[] = [
                'month_key' => $key,
                'month_label' => $m->locale('id')->translatedFormat('F Y'),
                'total' => $count,
                'unique_students' => $col->pluck('student_id')->unique()->count(),
            ];
        }

        return view('reports.index', [
            'selectedMonthValue' => $selectedMonth->format('Y-m'),
            'selectedMonthLabel' => $selectedMonth->locale('id')->translatedFormat('F Y'),
            'totalMonthlyVisits' => $totalMonthlyVisits,
            'uniqueMonthlyStudents' => $uniqueMonthlyStudents,
            'dailyAverage' => $dailyAverage,
            'activeDays' => $activeDays,
            'dailyRows' => $dailyRows,
            'maxDailyVisits' => max(1, $maxDailyVisits),
            'monthlyRows' => $monthlyRows,
            'maxMonthTotal' => max(1, $maxMonthTotal),
        ]);
    }

    private function parseMonth(mixed $value): Carbon
    {
        if (is_string($value) && preg_match('/^\d{4}-\d{2}$/', trim($value))) {
            try {
                return Carbon::createFromFormat('Y-m', trim($value))->startOfMonth();
            } catch (\Throwable) {
                // fallback ke bulan saat ini
            }
        }

        return Carbon::now()->startOfMonth();
    }
}
