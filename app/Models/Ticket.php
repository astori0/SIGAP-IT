<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\TicketStatus;
use Carbon\Carbon;

class Ticket extends Model
{
    protected $casts = [
        'status'=>\App\Enums\TicketStatus::class,
        'due_at'=>'datetime',
    ];
    protected $fillable = [
        'code',
        'user_id',
        'handler_admin_id',
        'category_id',
        'subject',
        'description',
        'priority',
        'status',
        'created_by_ip',
        'started_at',
        'resolved_at',
        'closed_at',
        'due_at',
    ];

    public function handler(){ 
        return $this->belongsTo(User::class, 'handler_admin_id'); 
    }

    public function user(){ 
        return $this->belongsTo(User::class); 
    }

    public function category(){ 
        return $this->belongsTo(Category::class); 
    }

    public function attachments(){ 
        return $this->hasMany(TicketAttachment::class); 
    }

    public function disposition(){ 
        return $this->hasOne(Disposition::class); 
    }

    public function histories(){ 
        return $this->hasMany(TicketStatusHistory::class); 
    }

    // scope pencarian
    public function scopeFilter($q, $term=null, $status=null){
        return $q
        ->when($term, fn($qq)=>$qq->where(fn($w)=>$w->where('code','like',"%$term%")->orWhere('subject','like',"%$term%")))
        ->when($status, fn($qq)=>$qq->where('status',$status));
    }
    public function scopeOverdue($q){
        return $q->whereNotIn('status', ['resolved','closed'])
                ->whereNotNull('due_at')
                ->where('due_at','<', now());
    }

    public static function computeDueAt(?string $priority, ?Carbon $base=null): Carbon
    {
        $base = $base ?: now();
        $priority = $priority ?? 'medium'; // fallback

        $days = match($priority){
            'high'   => 1,
            'medium' => 2,
            default  => 2, // fallback medium
        };

        // gunakan clone/copy agar tidak mutasi $base
        return (clone $base)->addDays($days);
    }

    // Kalau ada helper ini, biarkan tetap ada:
    public function recalcDueAt(?Carbon $base=null): void
    {
        // pakai fallback juga
        $this->due_at = self::computeDueAt($this->priority ?? 'medium', $base);
    }
}
