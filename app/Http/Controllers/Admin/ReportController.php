<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exports\{TicketsExport,UsersExport};
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Ticket;
use App\Exports\TicketExport;  

class ReportController extends Controller
{
    // app/Http/Controllers/Admin/ReportController.php
    public function export(string $type){
    $term = request('term');
    $status = request('status');
    $priority = request('priority');
    $date_from = request('date_from');
    $date_to = request('date_to');

    if($type==='excel'){
        return \Maatwebsite\Excel\Facades\Excel::download(
        new \App\Exports\TicketExport($term,$status,$priority,$date_from,$date_to),
        'tickets.xlsx'
        );
    }

    if($type==='excel-users'){
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\UsersExport(), 'users.xlsx');
    }

    if($type==='pdf'){
        $tickets = \App\Models\Ticket::with('user','category')
        ->when($term, fn($x)=>$x->where(fn($w)=>$w->where('code','like',"%{$term}%")->orWhere('subject','like',"%{$term}%")))
        ->when($status, fn($x)=>$x->where('status',$status))
        ->when($priority, fn($x)=>$x->where('priority',$priority))
        ->when($date_from, fn($x)=>$x->whereDate('created_at','>=',$date_from))
        ->when($date_to, fn($x)=>$x->whereDate('created_at','<=',$date_to))
        ->latest()->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.tickets', compact('tickets'))->setPaper('a4','portrait');
        return $pdf->download('tickets.pdf');
    }

    abort(404);
    }

}
