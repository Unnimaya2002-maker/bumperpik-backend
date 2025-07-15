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

        $existing = Ticket::where('sender_type', get_class($user))
            ->where('sender_id', $user->id)
            ->where('subject', $data['subject'])
            ->where('status', '!=','closed')
            ->first();

        if ($existing) {
            // Optionally add new message to existing ticket
            $existing->messages()->create([
                'body' => $data['message'],
                'author_type' => get_class($user),
                'author_id' => $user->id,
            ]);

            return ['ticket' => $existing, 'action' => 'reply'];
        }

        // Otherwise create new ticket
        $newTicket = Ticket::openWithMessage($user, $data['subject'], $data['message']);

        return ['ticket' => $newTicket, 'action' => 'new'];
    }

    public function find($user, $id)
    {
        return Ticket::with('messages.author', 'sender')->findOrFail($id);
    }
}