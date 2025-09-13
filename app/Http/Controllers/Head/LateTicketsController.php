<?php

namespace App\Http\Controllers\Head;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;

class LateTicketsController extends Controller
{
    public function index(){
        $tickets = Ticket::with('user','category')
          ->overdue()
          ->latest('due_at')
          ->paginate(15);
        return view('head.late.index', compact('tickets'));
    }
}
