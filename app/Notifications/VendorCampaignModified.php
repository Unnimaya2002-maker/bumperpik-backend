<?php

namespace App\Notifications;

use App\Models\Campaign;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VendorCampaignModified extends Notification
{
    use Queueable;

    protected $campaign;
    protected $action;

    /**
     * Create a new notification instance.
     */
    public function __construct(Campaign $campaign, string $action)
    {
        $this->campaign = $campaign;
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
            'title' => 'Vendor Campaign ' . ucfirst($this->action),
            'message' => "Vendor '{$this->campaign->vendor->establishment_name}' has {$this->action} an campaign titled '{$this->campaign->title}'.",
            'campaign_id' => $this->campaign->id,
            'vendor_id' => $this->campaign->vendor_id,
            'action' => $this->action,
        ];
    }
}
