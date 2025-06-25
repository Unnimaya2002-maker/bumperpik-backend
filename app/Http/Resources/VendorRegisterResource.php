<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorRegisterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'vendor_id' => $this->id,
            'establishment_name' => $this->establishment_name,
            'brand_name' => $this->brand_name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'category' => $this->category,
            'subscription' => $this->activeSubscription ? [
                'id' => $this->activeSubscription->subscription_id,
                'name' => $this->activeSubscription->subscription->name,
                'time_period' => $this->activeSubscription->subscription->time_period,
                'price' => $this->activeSubscription->subscription->price,
                'status' => $this->status,
                'start_date' => $this->activeSubscription->start_date,
                'end_date' => $this->activeSubscription->end_date,
            ] : (object)[],
            'establishment_address' => $this->establishment_address,
            'outlet_address' => $this->outlet_address,
            'gst_number' => $this->gst_number,
            'gst_certificate_url' => $this->gst_certificate ?? null,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
