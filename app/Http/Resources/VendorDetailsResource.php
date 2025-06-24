<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class VendorDetailsResource extends JsonResource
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
            'establishment_name' => $this->establishment_name,
            'brand_name' => $this->brand_name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'category' => optional($this->category)->name,
            'establishment_address' => $this->establishment_address,
            'outlet_address' => $this->outlet_address,
            'gst_number' => $this->gst_number,
            'gst_certificate_url' => $this->gst_certificate ? Storage::disk('s3')->url($this->gst_certificate) : null,
            'created_at' => $this->created_at->toDateTimeString(),
            'active_subscription' => [
                'subscription_id' => $this->activeSubscription->subscription_id,
                'payment_transaction_id' => $this->activeSubscription->payment_transaction_id,
                'status' => $this->activeSubscription->status,
                'start_date' => $this->activeSubscription->start_date,
                'end_date' => $this->activeSubscription->end_date,
            ]
        ];
    }
}