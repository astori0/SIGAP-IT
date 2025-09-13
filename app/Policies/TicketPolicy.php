<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;


class TicketPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $u, Ticket $t): bool {
        return $u->role==='admin' || $u->role==='kepala_dinas' || $t->user_id===$u->id;
    }

    public function create(User $u): bool{
        return $u->role === 'pengadu';   // HARUS 'pengadu' lowercase
    }
    /**
     * Determine whether the user can create models.
     */
    public function update(User $u, Ticket $t): bool { return $u->role==='admin'; }
    /**
     * Determine whether the user can update the model.
     */

    public function propose(User $u, Ticket $t): bool { return $u->role==='admin' && $t->status->value==='submitted'; }
    /**
     * Determine whether the user can delete the model.
     */
    public function decide(User $u, Ticket $t): bool { return $u->role==='kepala_dinas' && $t->status->value==='proposed'; }

    public function delete(User $user, Ticket $ticket): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Ticket $ticket): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Ticket $ticket): bool
    {
        //
    }
}
