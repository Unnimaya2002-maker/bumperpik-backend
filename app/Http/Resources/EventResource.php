<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $now = \Carbon\Carbon::now();
        $startDate = \Carbon\Carbon::parse($this->start_date);
        $startDateTime = $this->end_date ? \Carbon\Carbon::parse($this->start_date . ' ' . ($this->start_time ?? '00:00:00')) : null;
        $endDate = $this->end_date ? \Carbon\Carbon::parse($this->end_date) : null;
        $endDateTime = $this->end_date ? \Carbon\Carbon::parse($this->end_date . ' ' . ($this->end_time ?? '23:59:59')) : null;
        $isExpired = $endDateTime && $endDateTime->isPast();
        $isActive = $startDateTime->lte($now) && (!$endDateTime || $endDateTime->gte($now));

        return [
            'id' => $this->id,
            'vendor_id' => $this->vendor_id,
            'banner_image_url' => $this->banner_image ? Storage::disk('s3')->url($this->banner_image) : null,
            'title' => $this->title,
            'description' => $this->description,
            'address' => $this->address,
            'city' => $this->city,
            'facebook_link' => $this->facebook_link,
            'instagram_link' => $this->instagram_link,
            'youtube_link' => $this->youtube_link,
            'start_date' => $startDate->format('Y-m-d'),
            'start_time' => $this->start_time,
            'end_date' => $endDate?->format('Y-m-d'),
            'end_time' => $this->end_time,
            'approval' => $this->approval,
            'expire' => $isExpired,
            'is_blocked' => $this->is_blocked,
            'status' => $isActive ? 'active' : 'inactive',
        ];
    }
}
