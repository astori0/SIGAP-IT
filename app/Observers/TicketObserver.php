<?php

namespace App\Observers;

use App\Models\Ticket;
use App\Enums\TicketStatus;

class TicketObserver
{
    /**
     * Handle the Ticket "created" event.
     */

    public function creating(Ticket $ticket): void
    {
        // pastikan priority selalu ada
        if (empty($ticket->priority)) {
            $ticket->priority = 'medium';
        }
        if (empty($ticket->due_at)) {
            $ticket->recalcDueAt(); // akan pakai priority (minimal 'medium')
        }
    }

    public function updating(Ticket $ticket): void
    {
        if ($ticket->isDirty('priority')) {
            $immutable = [\App\Enums\TicketStatus::RESOLVED->value, \App\Enums\TicketStatus::CLOSED->value];
            if (!in_array($ticket->status->value, $immutable, true)) {
                // priority baru -> hitung ulang SLA
                $ticket->recalcDueAt();
            }
        }
    }


    /**
     * Handle the Ticket "deleted" event.
     */
    public function deleted(Ticket $ticket): void
    {
        //
    }

    /**
     * Handle the Ticket "restored" event.
     */
    public function restored(Ticket $ticket): void
    {
        //
    }

    /**
     * Handle the Ticket "force deleted" event.
     */
    public function forceDeleted(Ticket $ticket): void
    {
        //
    }
}
