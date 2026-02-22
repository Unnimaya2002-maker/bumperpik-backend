<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $topic = match ($this->notifiable_type) {
            'App\\Models\\Vendor' => 'vendor',
            'App\\Models\\Customer' => 'customer',
            default => 'admin',
        };

        // Extract notification type and ID from data
        $notificationType = $this->getNotificationType();
        $relatedId = $this->getRelatedId();

        return [
            'topic' => $topic,
            'notification' => [
                'id' => $this->id,
                'title' => $this->data['title'] ?? 'No Title',
                'body' => $this->data['message'] ?? $this->data['body'] ?? $this->data['description'] ?? 'No Message',
                'type' => $notificationType,
                'related_id' => $relatedId,
                'sent_at' => $this->created_at?->format('Y-m-d H:i:s'),
            ]
        ];
    }

    /**
     * Determine notification type based on available data
     */
    private function getNotificationType(): string
    {
        $data = $this->data;
        // dd($data['data']);
        if (isset($data['data']['id']) || isset($data['data']['event_id']) || isset($data['data']['campaign_id']) || isset($data['data']['contest_id'])) {
            return $data['data']['type'];
        } elseif (isset($data['event_id'])) {
            return 'event';
        } elseif (isset($data['campaign_id'])) {
            return 'campaign';
        } elseif (isset($data['contest_id'])) {
            return 'contest';
        } elseif (isset($data['scratch_card_id'])) {
            return 'scratch_card';
        } elseif (isset($data['ticket_id'])) {
            return 'ticket';
        } elseif (isset($data['promotion_id'])) {
            return 'promotion';
        } elseif (isset($data['vendor_id'])) {
            return 'vendor';
        } elseif (isset($data['customer_id'])) {
            return 'customer';
        }

        return 'general';
    }

    /**
     * Get the related ID for the notification
     */
    private function getRelatedId(): ?int
    {
        $data = $this->data;

        return $data['data']['id']
            ?? $data['event_id']
            ?? $data['campaign_id']
            ?? $data['contest_id']
            ?? $data['scratch_card_id']
            ?? $data['ticket_id']
            ?? $data['promotion_id']
            ?? $data['vendor_id']
            ?? $data['customer_id']
            ?? null;
    }
}
