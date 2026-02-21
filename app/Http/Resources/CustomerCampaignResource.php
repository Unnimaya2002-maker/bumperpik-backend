<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CustomerCampaignResource extends JsonResource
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
            'total_registered' => $this->registrations()->count(),
            'is_registered' => $this->registrations()->where('customer_id', auth('customer')->id())->exists(),
            'vendor' => [
                'profile_code' => $this->vendor->profile_code,
                'name' => $this->vendor->name,
                'establishment_name' => $this->vendor->establishment_name,
                'brand_name' => $this->vendor->brand_name,
                'phone_number' => $this->vendor->phone_number,
                'email' => $this->vendor->email,
            ],
        ];
    }
}
