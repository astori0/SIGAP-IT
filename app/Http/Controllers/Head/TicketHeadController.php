<?php

namespace App\Http\Controllers\Head;

use App\Http\Controllers\Controller;
use App\Models\{Ticket, Category};
use Illuminate\Http\Request;


class TicketHeadController extends Controller
{
    public function index(Request $r)
    {
        $tickets = Ticket::with(['user','category','handler'])
            ->when($r->term, function($q) use ($r){
                $t = $r->term;
                $q->where(function($w) use ($t){
                    $w->where('code','like',"%{$t}%")
                      ->orWhere('subject','like',"%{$t}%")
                      ->orWhereHas('user', fn($u)=>$u->where('name','like',"%{$t}%")->orWhere('email','like',"%{$t}%"));
                });
            })
            ->when($r->status, fn($q)=>$q->where('status',$r->status))
            ->when($r->priority, fn($q)=>$q->where('priority',$r->priority))           // medium|high
            ->when($r->category_id, fn($q)=>$q->where('category_id',$r->category_id))
            ->when($r->date_from, fn($q)=>$q->whereDate('created_at','>=',$r->date_from))
            ->when($r->date_to, fn($q)=>$q->whereDate('created_at','<=',$r->date_to))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get(['id','name']);

        return view('head.tickets.index', compact('tickets','categories'));
    }

    public function show(Ticket $ticket)
    {
        // Policy view sudah mengizinkan kepala_dinas
        $ticket->load(['user','category','attachments','disposition','histories'=>fn($q)=>$q->latest(),'handler']);
        return view('head.tickets.show', compact('ticket'));
    }
}
