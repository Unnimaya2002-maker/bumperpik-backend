<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class EventRegisterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isExpired = $this->event->end_date && \Carbon\Carbon::parse($this->event->end_date)->isPast();

        $now = \Carbon\Carbon::now();
        $startDate = \Carbon\Carbon::parse($this->event->start_date);
        $endDate = $this->event->end_date ? \Carbon\Carbon::parse($this->event->end_date) : null;
        $isActive = $startDate->lte($now) && (!$endDate || $endDate->gte($now));

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'event_id' => $this->event->id,
            'vendor_id' => $this->event->vendor_id,
            'banner_image_url' => $this->event->banner_image ? Storage::disk('s3')->url($this->banner_image) : null,
            'title' => $this->event->title,
            'description' => $this->event->description,
            'address' => $this->event->address,
            'number_of_participant' => $this->number_of_participant,
            'start_date' => $this->event->start_date->format('Y-m-d'),
            'end_date' => $this->event->end_date->format('Y-m-d'),
            'approval' => $this->event->approval,
            'expire' => $isExpired,
            'status' => $isActive ? 'active' : 'inactive',
        ];
    }
}
