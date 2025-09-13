<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketStatusHistory extends Model
{
    protected $fillable = [
        'ticket_id',
        'from_status',
        'to_status',
        'actor_user_id',
        'note',
    ];

    // relasi
    public function ticket() { return $this->belongsTo(Ticket::class); }
    public function actor()  { return $this->belongsTo(User::class, 'actor_user_id'); }
}
