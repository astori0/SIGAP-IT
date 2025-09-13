<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;


class TicketAdminController extends Controller
{
    public function index(Request $r){
        $q = Ticket::with('user','category', 'attachments')
        ->when($r->term, fn($x)=>$x->filter($r->term, null))
        ->when($r->status, fn($x)=>$x->where('status',$r->status))
        ->when($r->priority, fn($x)=>$x->where('priority',$r->priority))
        ->when($r->date_from, fn($x)=>$x->whereDate('created_at','>=',$r->date_from))
        ->when($r->date_to, fn($x)=>$x->whereDate('created_at','<=',$r->date_to))
        ->latest();

        $tickets = $q->paginate(15)->withQueryString();
        return view('admin.tickets.index', compact('tickets'));
    }
}
