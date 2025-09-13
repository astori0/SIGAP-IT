<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\TicketStoreRequest;
use App\Models\{Ticket, TicketAttachment, TicketStatusHistory};
use App\Services\TicketCodeService;
use App\Enums\TicketStatus;
use Illuminate\Support\Facades\DB;


class TicketController extends Controller
{
    public function create()
    {
        // pakai Policy agar hanya role 'pengadu' yang bisa akses
        $this->authorize('create', Ticket::class);
        return view('tickets.create');
    }

    public function store(TicketStoreRequest $req, TicketCodeService $codeSvc)
    {
        $user = $req->user();
        $code = $codeSvc->nextCode();

        $ticket = DB::transaction(function () use ($req, $user, $code) {
            $t = Ticket::create([
                'code'         => $code,
                'user_id'      => $user->id,
                'category_id'  => $req->category_id,
                'subject'      => $req->subject,
                'description'  => $req->description,
                'priority'     => 'medium', // <- WAJIB
                'status'       => TicketStatus::SUBMITTED,
                'created_by_ip'=> $req->ip(),
                'due_at'       => \App\Models\Ticket::computeDueAt('medium'), // <- hitung dari 'medium'
            ]);

            if ($req->hasFile('attachments')) {
                foreach ($req->file('attachments') as $f) {
                    $path = $f->store('tickets/'.$t->id, 'private');
                    TicketAttachment::create([
                        'ticket_id'     => $t->id,
                        'path'          => $path,
                        'original_name' => $f->getClientOriginalName(),
                        'mime'          => $f->getMimeType(),
                        'size'          => $f->getSize(),
                    ]);
                }
            }

            TicketStatusHistory::create([
                'ticket_id'     => $t->id,
                'from_status'   => null,
                'to_status'     => TicketStatus::SUBMITTED->value,
                'actor_user_id' => $user->id,
                'note'          => 'Tiket dibuat',
                'due_at'        => \App\Models\Ticket::computeDueAt('medium'),
            ]);

            return $t;
        });

        return redirect()->route('tickets.show', $ticket)
            ->with('ok', "Pengaduan dibuat: {$ticket->code}");
    }

     public function index(Request $r)
    {
        $tickets = Ticket::with('category')
            ->where('user_id', $r->user()->id)
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        $ticket->load(['category','attachments','disposition','histories' => fn($q)=>$q->latest()]);
        return view('tickets.show', compact('ticket'));
    }

}
