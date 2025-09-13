<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;

class LandingController extends Controller
{
    public function index(Request $r)
    {
        $ticket = null;
        $error  = null;

        // Dukung GET ?code=... dan POST form
        $inputCode = $r->isMethod('post') ? $r->input('code') : $r->query('code');

        if ($inputCode !== null && $inputCode !== '') {
            // Validasi sederhana kode KFYYYYMMDDNN (KF + 10 digit)
            $validated = $r->validate([
                'code' => ['required','regex:/^KF\d{10}$/i'],
            ]);

            $code = strtoupper(trim($validated['code']));
            $ticket = Ticket::with('category')->where('code', $code)->first();

            if (!$ticket) {
                $error = 'Kode tiket tidak ditemukan.';
            }
        }

        return view('welcome', compact('ticket','error'));
    }
}
