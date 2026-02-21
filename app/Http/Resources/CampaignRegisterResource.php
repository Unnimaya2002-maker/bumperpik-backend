<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CampaignRegisterResource extends JsonResource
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
        $startDate = \Carbon\Carbon::parse($this->campaign->start_date);
        $endDate = $this->campaign->end_date ? \Carbon\Carbon::parse($this->campaign->end_date)->endOfDay() : null;
        $isActive = $startDate->lte($now) && (!$endDate || $endDate->gte($now));

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'campaign_id' => $this->campaign->id,
            'vendor_id' => $this->campaign->vendor_id,
            'banner_image_url' => $this->campaign->banner_image ? Storage::disk('s3')->url($this->campaign->banner_image) : null,
            'title' => $this->campaign->title,
            'description' => $this->campaign->description,
            'address' => $this->campaign->address,
            'number_of_participant' => $this->number_of_participant,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'approval' => $this->campaign->approval,
            'expire' => $isExpired,
            'status' => $isActive ? 'active' : 'inactive',
        ];
    }
}
