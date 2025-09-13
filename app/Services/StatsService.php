<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class StatsService
{
     public function metrics(int $year, ?int $categoryId=null, ?string $priority=null): array
    {
        $labels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $zero12 = array_fill(0, 12, 0);

        // Helper where
        $applyFilters = function ($q) use ($categoryId,$priority) {
            return $q
                ->when($categoryId, fn($x)=>$x->where('category_id',$categoryId))
                ->when($priority, fn($x)=>$x->where('priority',$priority));
        };

        // Total per bulan (created_at)
        $monthlyTotals = $zero12;
        $rows = $applyFilters(DB::table('tickets'))
            ->selectRaw('MONTH(created_at) m, COUNT(*) total')
            ->whereYear('created_at', $year)
            ->groupBy('m')->get();
        foreach ($rows as $r) { $monthlyTotals[$r->m-1] = (int)$r->total; }

        // Late per bulan
        $monthlyLate = $zero12;
        $rows = $applyFilters(DB::table('tickets'))
            ->selectRaw("
                MONTH(created_at) m,
                SUM(
                  CASE
                    WHEN due_at IS NULL THEN 0
                    WHEN status IN ('resolved','closed') AND COALESCE(resolved_at, closed_at) > due_at THEN 1
                    WHEN status NOT IN ('resolved','closed') AND NOW() > due_at THEN 1
                    ELSE 0
                  END
                ) AS late
            ")
            ->whereYear('created_at', $year)
            ->groupBy('m')->get();
        foreach ($rows as $r) { $monthlyLate[$r->m-1] = (int)$r->late; }

        $monthlyOnTime = [];
        for ($i=0;$i<12;$i++){ $monthlyOnTime[$i] = max(0, $monthlyTotals[$i] - $monthlyLate[$i]); }

        // Breakdown prioritas (YTD)
        $priorityBreak = ['medium'=>0,'high'=>0];
        $rows = $applyFilters(DB::table('tickets'))
            ->selectRaw('priority, COUNT(*) total')
            ->whereYear('created_at', $year)
            ->groupBy('priority')->get();
        foreach ($rows as $r) {
            $k = $r->priority ?? 'medium';
            if (isset($priorityBreak[$k])) $priorityBreak[$k] = (int)$r->total;
        }

        // Rata-rata waktu penyelesaian (hari) per bulan resolusi
        $avgResolutionDays = $zero12;
        $rows = $applyFilters(DB::table('tickets'))
            ->selectRaw("
              MONTH(COALESCE(resolved_at, closed_at)) m,
              AVG(TIMESTAMPDIFF(HOUR, created_at, COALESCE(resolved_at, closed_at))/24) avg_days
            ")
            ->whereNotNull(DB::raw('COALESCE(resolved_at, closed_at)'))
            ->whereYear(DB::raw('COALESCE(resolved_at, closed_at)'), $year)
            ->groupBy('m')->get();
        foreach ($rows as $r) { $avgResolutionDays[$r->m-1] = round((float)$r->avg_days, 2); }

        $totalYear = array_sum($monthlyTotals);
        $lateYear  = array_sum($monthlyLate);
        $onTime    = $totalYear - $lateYear;
        $breachPct = $totalYear > 0 ? round(($lateYear/$totalYear)*100, 1) : 0.0;

        return [
            'year' => $year,
            'labels' => $labels,
            'monthlyTotals' => $monthlyTotals,
            'monthlyLate' => $monthlyLate,
            'monthlyOnTime' => $monthlyOnTime,
            'priority' => $priorityBreak,
            'avgResolutionDays' => $avgResolutionDays,
            'summary' => [
                'total' => $totalYear,
                'on_time' => $onTime,
                'late' => $lateYear,
                'breach_pct' => $breachPct,
            ],
        ];
    }
}
