<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['subject', 'status', 'sender_type', 'sender_id'];

    public function sender()
    {
        return $this->morphTo();
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class);
    }

    public static function openWithMessage(Model $sender, string $subject, string $body): self
    {
        return \DB::transaction(function () use ($sender, $subject, $body) {
            $ticket = self::create([
                'subject' => $subject,
                'status' => 'open',
                'sender_type' => get_class($sender),
                'sender_id' => $sender->id,
            ]);

            $ticket->messages()->create([
                'author_type' => get_class($sender),
                'author_id' => $sender->id,
                'body' => $body,
            ]);

            return $ticket;
        });
    }
}
