<?php

namespace App\Notifications;

use App\Models\Promotion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VendorOfferModified extends Notification
{
    use Queueable;

    protected $offer;
    protected $action;


    /**
     * Create a new notification instance.
     */
    public function __construct(Promotion $offer, string $action)
    {
        $this->offer = $offer;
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
            'title' => 'Vendor Offer ' . ucfirst($this->action),
            'message' => "Vendor '{$this->offer->vendor->establishment_name}' has {$this->action} an offer titled '{$this->offer->title}'.",
            'offer_id' => $this->offer->id,
            'vendor_id' => $this->offer->vendor_id,
            'action' => $this->action,
        ];
    }
}
