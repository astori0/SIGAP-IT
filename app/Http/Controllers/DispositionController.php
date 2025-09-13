<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Ticket, Disposition, TicketStatusHistory};
use App\Enums\TicketStatus;
use Illuminate\Support\Facades\DB;

class DispositionController extends Controller
{
    public function propose(Request $r, Ticket $ticket){
        $this->authorizeForUser($r->user(), 'propose', $ticket); // pakai Policy sederhana
        DB::transaction(function() use ($r,$ticket){
        Disposition::updateOrCreate(
            ['ticket_id'=>$ticket->id],
            ['proposed_by_admin_id'=>$r->user()->id, 'status'=>'proposed', 'note'=>$r->input('note')]
        );
        $from = $ticket->status;
        $ticket->update(['status'=>TicketStatus::PROPOSED]);
        TicketStatusHistory::create([
            'ticket_id'=>$ticket->id,
            'from_status'=>$from->value,
            'to_status'=>TicketStatus::PROPOSED->value,
            'actor_user_id'=>$r->user()->id,
            'note'=>'Ajukan disposisi ke Kepala Dinas'
        ]);
        });
        return back()->with('ok','Disposisi diajukan.');
  }

  // Kepala Dinas menanggapi
  public function decide(Request $r, Ticket $ticket){
        $r->validate(['decision'=>'required|in:approved,rejected','note'=>'nullable|string|max:2000']);
        abort_unless($r->user()->role==='kepala_dinas', 403);

        DB::transaction(function() use ($r,$ticket){
        $disp = Disposition::where('ticket_id',$ticket->id)->firstOrFail();
        $disp->update([
            'decided_by_head_id'=>$r->user()->id,
            'status'=>$r->decision,
            'note'=>$r->note,
            'decided_at'=>now()
        ]);

        $to = $r->decision==='approved' ? TicketStatus::APPROVED : TicketStatus::REJECTED;
        $from = $ticket->status;
        $ticket->update(['status'=>$to]);

        TicketStatusHistory::create([
            'ticket_id'=>$ticket->id,
            'from_status'=>$from->value,
            'to_status'=>$to->value,
            'actor_user_id'=>$r->user()->id,
            'note'=>$r->note
        ]);
        });

        return back()->with('ok','Keputusan tersimpan.');
    }
    public function index(\Illuminate\Http\Request $r){
    $tickets = \App\Models\Ticket::with('user','category')
        ->when($r->term, fn($x)=>$x->filter($r->term, null))
        ->when($r->status, fn($x)=>$x->where('status',$r->status))
        ->when($r->priority, fn($x)=>$x->where('priority',$r->priority))
        ->when($r->date_from, fn($x)=>$x->whereDate('created_at','>=',$r->date_from))
        ->when($r->date_to, fn($x)=>$x->whereDate('created_at','<=',$r->date_to))
        ->latest()
        ->paginate(15)
        ->withQueryString();

    return view('admin.tickets.index', compact('tickets'));
    }

}
