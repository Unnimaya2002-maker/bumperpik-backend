<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CampaignDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isExpired = $this->end_date && \Carbon\Carbon::parse($this->end_date)->endOfDay()->isPast();

        $now = \Carbon\Carbon::now();
        $startDate = \Carbon\Carbon::parse($this->start_date);
        $endDate = $this->end_date ? \Carbon\Carbon::parse($this->end_date)->endOfDay() : null;
        $isActive = $startDate->lte($now) && (!$endDate || $endDate->gte($now));

        return [
            'id' => $this->id,
            'vendor_id' => $this->vendor_id,
            'banner_image_url' => $this->banner_image ? Storage::disk('s3')->url($this->banner_image) : null,
            'title' => $this->title,
            'description' => $this->description,
            'address' => $this->address,
            'number_of_participant' => $this->number_of_participant,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'approval' => $this->approval,
            'expire' => $isExpired,
            'status' => $isActive ? 'active' : 'inactive',
            'registrations' => $this->registrations->map(function ($register) {
                return [
                    'id' => $register->id,
                    'name' => $register->name,
                    'email' => $register->email,
                    'phone' => $register->phone,
                ];
            }),
        ];
    }
}
