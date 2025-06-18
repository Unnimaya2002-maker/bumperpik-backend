<?php

namespace App\Notifications;

use App\Models\Promotion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VendorScratchCardModified extends Notification
{
    use Queueable;

    protected $scratch_card;
    protected $action;


    /**
     * Create a new notification instance.
     */
    public function __construct(Promotion $scratch_card, string $action)
    {
        $this->scratch_card = $scratch_card;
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
            'title' => 'Vendor Scratch Card ' . ucfirst($this->action),
            'message' => "Vendor '{$this->scratch_card->vendor->establishment_name}' has {$this->action} an scratch card titled '{$this->scratch_card->title}'.",
            'scratch_card_id' => $this->scratch_card->id,
            'vendor_id' => $this->scratch_card->vendor_id,
            'action' => $this->action,
        ];
    }
}
