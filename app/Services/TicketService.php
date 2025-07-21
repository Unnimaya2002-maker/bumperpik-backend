<?php

namespace App\Services;

use App\Models\Ticket;

class TicketService
{
    public function getAllUserSpecific()
    {
        $user = auth('customer')->user() ?? auth('vendor')->user();

        return Ticket::with('messages.author')
            ->where('sender_type', get_class($user))
            ->where('sender_id', $user->id)
            ->latest()
            ->get();
    }

    public function create(array $data)
    {
        $user = auth('customer')->user() ?? auth('vendor')->user();
        $newTicket = Ticket::openWithMessage($user, $data['subject'], $data['message']);

        return ['ticket' => $newTicket, 'action' => 'new'];
    }

    public function find($user, $id)
    {
        return Ticket::with('messages.author', 'sender')->findOrFail($id);
    }

    public function reply(array $data, $id)
    {
        $user = auth('customer')->user() ?? auth('vendor')->user();
        $ticket = Ticket::findOrFail($id);

        $ticket->messages()->create([
            'body' => $data['message'],
            'author_type' => get_class($user),
            'author_id' => $user->id,
        ]);

        return ['ticket' => $ticket, 'action' => 'reply'];
    }
}