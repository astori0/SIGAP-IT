<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Ticket, TicketStatusHistory};
use App\Enums\TicketStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketActionController extends Controller
{
    public function start(Request $r, Ticket $ticket){
        abort_unless($r->user()->role==='admin', 403);
        if($ticket->status !== TicketStatus::APPROVED) abort(422, 'Hanya tiket APPROVED yang bisa diproses.');
        DB::transaction(function() use ($r,$ticket){
            $from = $ticket->status;
            $ticket->update([
                'status'=>TicketStatus::IN_PROGRESS,
                'handler_admin_id'=>$r->user()->id,
                'started_at'=>now()
            ]);
            TicketStatusHistory::create([
                'ticket_id'=>$ticket->id,
                'from_status'=>$from->value,
                'to_status'=>TicketStatus::IN_PROGRESS->value,
                'actor_user_id'=>$r->user()->id,
                'note'=>'Mulai diproses'
            ]);
        });
        return back()->with('ok','Tiket masuk tahap proses.');
    }

    public function resolve(Request $r, Ticket $ticket){
        abort_unless($r->user()->role==='admin', 403);
        if($ticket->status !== TicketStatus::IN_PROGRESS) abort(422, 'Hanya tiket IN_PROGRESS yang bisa diselesaikan.');
        DB::transaction(function() use ($r,$ticket){
            $from = $ticket->status;
            $ticket->update([
                'status'=>TicketStatus::RESOLVED,
                'resolved_at'=>now()
            ]);
            TicketStatusHistory::create([
                'ticket_id'=>$ticket->id,
                'from_status'=>$from->value,
                'to_status'=>TicketStatus::RESOLVED->value,
                'actor_user_id'=>$r->user()->id,
                'note'=>'Selesai (menunggu penutupan)'
            ]);
        });
        return back()->with('ok','Tiket ditandai selesai.');
    }

    public function close(Request $r, Ticket $ticket){
        abort_unless($r->user()->role==='admin', 403);
        if($ticket->status !== TicketStatus::RESOLVED) abort(422, 'Hanya tiket RESOLVED yang bisa ditutup.');
        DB::transaction(function() use ($r,$ticket){
            $from = $ticket->status;
            $ticket->update([
                'status'=>TicketStatus::CLOSED,
                'closed_at'=>now()
            ]);
            TicketStatusHistory::create([
                'ticket_id'=>$ticket->id,
                'from_status'=>$from->value,
                'to_status'=>TicketStatus::CLOSED->value,
                'actor_user_id'=>$r->user()->id,
                'note'=>'Tiket ditutup'
            ]);
        });
        return back()->with('ok','Tiket ditutup.');
    }
    public function updatePriority(\Illuminate\Http\Request $r, \App\Models\Ticket $ticket)
    {
        abort_unless($r->user()->role==='admin', 403);
        $data = $r->validate(['priority'=>'required|in:medium,high']);

        if ($ticket->priority === $data['priority']) {
            return back()->with('ok','Prioritas tidak berubah.');
        }

        \Illuminate\Support\Facades\DB::transaction(function() use ($r,$ticket,$data) {
            $old = $ticket->priority;
            $ticket->update(['priority'=>$data['priority']]); // Observer akan re-calc due_at
            \App\Models\TicketStatusHistory::create([
            'ticket_id'=>$ticket->id,
            'from_status'=>$ticket->status->value,
            'to_status'=>$ticket->status->value,
            'actor_user_id'=>$r->user()->id,
            'note'=>"Ubah prioritas: {$old} → {$data['priority']} (SLA diperbarui)"
            ]);
        });

        return back()->with('ok','Prioritas diperbarui & SLA dihitung ulang.');
    }

}
