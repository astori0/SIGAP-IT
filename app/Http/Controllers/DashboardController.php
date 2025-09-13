<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Ticket, User};

class DashboardController extends Controller
{
    public function index()
    {
        $u = request()->user();

        switch ($u->role) {
            case 'pengadu':
                $total   = Ticket::where('user_id', $u->id)->count();
                $done    = Ticket::where('user_id', $u->id)
                                 ->whereIn('status', ['resolved','closed'])->count();
                $ongoing = $total - $done;

                return view('dashboard.user', compact('total','done','ongoing'));

            case 'admin':
                $totalTickets = Ticket::count();
                $notDispo     = Ticket::where('status','submitted')->count();
                $withDispo    = Ticket::has('disposition')->count();
                $totalUsers   = User::count();

                return view('dashboard.admin', compact('totalTickets','notDispo','withDispo','totalUsers'));

            case 'kepala_dinas':
                $queue      = Ticket::where('status','proposed')->count();
                $allTickets = Ticket::count();
                // scopeOverdue() sudah kita buat sebelumnya di model Ticket
                $overdue    = Ticket::overdue()->count();

                return view('dashboard.head', compact('queue','allTickets','overdue'));

            default:
                return redirect()->route('public.track');
        }
    }
}
