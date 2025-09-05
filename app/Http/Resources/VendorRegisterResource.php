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
            'profile_code' => $this->profile_code,
            'establishment_name' => $this->establishment_name,
            'brand_name' => $this->brand_name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'dob' => $this->dob,
            'category' => [
                        'id' => $this->category->id ?? null,
                        'name' => $this->category->name ?? null,
                        'slug' => $this->category->slug ?? null,
                        'image' => $this->category->image ?? null,
                        'created_at' => $this->category->created_at ?? null,
                        'updated_at' => $this->category->updated_at ?? null,
                        'parent_id' => $this->category->parent_id ?? null,
                        'subcategory' => $this->category->subcategory ? $this->category->subcategory->map(function ($sub) {
                            return [
                                'id' => $sub->id,
                                'name' => $sub->name,
                                'slug' => $sub->slug,
                                'image' => $sub->image,
                                'created_at' => $sub->created_at,
                                'updated_at' => $sub->updated_at,
                                'parent_id' => $sub->parent_id,
                            ];
                        }) : [],
                    ],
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
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
