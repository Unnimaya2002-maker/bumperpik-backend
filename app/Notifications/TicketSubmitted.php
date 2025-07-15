<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketSubmitted extends Notification
{
    use Queueable;

    protected Ticket $ticket;
    protected string $actionType;

    /**
     * Create a new notification instance.
     */
    public function __construct(Ticket $ticket, string $actionType = 'new')
    {
        $this->ticket = $ticket;
        $this->actionType = $actionType;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
        ->view('emails.ticket-submitted', [
            'ticket' => $this->ticket,
            'actionType' => $this->actionType,
            'notifiable' => $notifiable,
        ])
        ->subject($this->actionType === 'new'
            ? 'New Support Ticket Submitted'
            : 'New Reply on Support Ticket'
        );
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'subject' => $this->ticket->subject,
            'sender_type' => class_basename($this->ticket->sender_type),
            'sender_id' => $this->ticket->sender_id,
            'action' => $this->actionType,
        ];
    }
}
