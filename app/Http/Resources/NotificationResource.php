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

        return [
            'topic' => $topic,
            'notification' => [
                'title' => $this->data['title'] ?? 'No Title',
                'body' => $this->data['message'] ?? $this->data['body'] ?? 'No Message',
            ]
        ];
    }
}
