<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class PublicControlller extends Controller
{
    public function track(Request $r){
        $code = $r->query('kode');
        $ticket = $code ? Ticket::where('code',$code)->first() : null;
        return view('public.track', compact('ticket','code'));
    }
}
