<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    /**
     * Determine if the user can view the ticket.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin() ||
            $user->isITSupport() ||
            $ticket->user_id === $user->id ||
            $ticket->assigned_to === $user->id;
    }

    /**
     * Determine if the user can update the ticket.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin() ||
            $user->isITSupport() ||
            $ticket->user_id === $user->id;
    }

    /**
     * Determine if the user can update ticket status.
     */
    public function updateStatus(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin() ||
            $user->isITSupport() ||
            $ticket->assigned_to === $user->id;
    }

    /**
     * Determine if the user can assign the ticket.
     */
    public function assign(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin() || $user->isITSupport();
    }

    /**
     * Determine if the user can reply to the ticket.
     */
    public function reply(User $user, Ticket $ticket): bool
    {
        return $this->view($user, $ticket);
    }

    /**
     * Determine if the user can delete the ticket.
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin();
    }
}