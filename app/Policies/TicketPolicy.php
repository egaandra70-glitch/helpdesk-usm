<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function update(User $user, Ticket $ticket): bool
    {
        return $user->id === $ticket->user_id || str_contains(strtolower($user->email), 'admin');
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->id === $ticket->user_id || str_contains(strtolower($user->email), 'admin');
    }
}
