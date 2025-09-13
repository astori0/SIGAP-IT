<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disposition extends Model
{
    protected $fillable = [
        'ticket_id','proposed_by_admin_id','decided_by_head_id',
        'status','note','decided_at'
    ];

    public function ticket(){ return $this->belongsTo(Ticket::class); }
    public function proposedBy(){ return $this->belongsTo(User::class, 'proposed_by_admin_id'); }
    public function decidedBy(){ return $this->belongsTo(User::class, 'decided_by_head_id'); }
}
