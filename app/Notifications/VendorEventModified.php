<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VendorEventModified extends Notification
{
    use Queueable;

    protected $event;
    protected $action;

    /**
     * Create a new notification instance.
     */
    public function __construct(Event $event, string $action)
    {
        $this->event = $event;
        $this->action = $action;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Vendor Event ' . ucfirst($this->action),
            'message' => "Vendor '{$this->event->vendor->establishment_name}' has {$this->action} an event titled '{$this->event->title}'.",
            'event_id' => $this->event->id,
            'vendor_id' => $this->event->vendor_id,
            'action' => $this->action,
        ];
    }
}
