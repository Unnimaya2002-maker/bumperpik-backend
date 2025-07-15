<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'sender' => [
                'id' => $this->sender_id,
                'type' => class_basename($this->sender_type),
                'name' => optional($this->sender)->name,
                'email' => optional($this->sender)->email,
            ],
            'messages' => TicketMessageResource::collection($this->whenLoaded('messages')),
        ];
    }
}
