<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TicketMessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // dd($this->author);
        return [
            'id' => $this->id,
            'body' => $this->body,
            'created_at' => $this->created_at->toDateTimeString(),
            'author' => [
                'id' => $this->author_id,
                'type' => class_basename($this->author_type),
                'name' => optional($this->author)->name,
                'email' => optional($this->author)->email,
                'image' => optional($this->author)->image ? Storage::disk('s3')->url(optional($this->author)->image) : null,
            ],
        ];
    }
}
