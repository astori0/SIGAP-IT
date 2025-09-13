<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StatsExportController extends Controller
{
    public function export(Request $r)
    {
        $r->validate([
            'imgTotals'   => 'required|string',
            'imgSLA'      => 'required|string',
            'imgPriority' => 'required|string',
            'imgAvg'      => 'required|string',
            'year'        => 'required|integer',
            'summary_total' => 'required|integer',
            'summary_on_time' => 'required|integer',
            'summary_late' => 'required|integer',
            'summary_breach_pct' => 'required',
            'filter_category' => 'nullable|string',
            'filter_priority' => 'nullable|string',
        ]);

        $imgTotals   = $r->input('imgTotals');
        $imgSLA      = $r->input('imgSLA');
        $imgPriority = $r->input('imgPriority');
        $imgAvg      = $r->input('imgAvg');

        $meta = [
            'year' => $r->input('year'),
            'filter_category' => $r->input('filter_category'),
            'filter_priority' => $r->input('filter_priority'),
            'summary' => [
                'total' => (int)$r->input('summary_total'),
                'on_time' => (int)$r->input('summary_on_time'),
                'late' => (int)$r->input('summary_late'),
                'breach_pct' => $r->input('summary_breach_pct'),
            ],
        ];

        $pdf = Pdf::loadView('pdf.stats', compact('imgTotals','imgSLA','imgPriority','imgAvg','meta'))
            ->setPaper('a4','portrait');

        return $pdf->download("statistik_SLA_{$meta['year']}.pdf");
    }
}
