<?php

namespace App\Http\Controllers\Head;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Enums\TicketStatus;
use Illuminate\Http\Request;

class DispositionController extends Controller
{
    public function index(Request $r)
    {
        $tickets = Ticket::with(['user','category','disposition'])
            ->where('status', TicketStatus::PROPOSED)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('head.dispositions.index', compact('tickets'));
    }
}
