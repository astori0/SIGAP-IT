<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TicketAttachment extends Model
{
    protected $fillable = [
        'ticket_id',
        'path',
        'original_name',
        'mime',
        'size'];

    public function ticket() { 
        return $this->belongsTo(Ticket::class); 
    }
    public function isImage(): bool
    {
        return is_string($this->mime) && str_starts_with($this->mime, 'image/');
    }
}
