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
        // dd($this->activeSubscription);
        return [
            'id' => $this->id,
            'profile_code' => $this->profile_code,
            'establishment_name' => $this->establishment_name,
            'brand_name' => $this->brand_name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'dob' => $this->dob,
            'categories' => $this->categories ? $this->categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'image' => $category->image,
                ];
            }) : [],
            'establishment_address' => $this->establishment_address,
            'outlet_address' => $this->outlet_address,
            'gst_number' => $this->gst_number,
            'gst_certificate_url' => $this->gst_certificate ? Storage::disk('s3')->url($this->gst_certificate) : null,
            'device_token' => $this->device_token,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'created_at' => $this->created_at->toDateTimeString(),
            'adsSubscription' => $this->activeAdsSubscription ? [
                'id' => $this->activeAdsSubscription->id,
                'name' => $this->activeAdsSubscription->adsPackage->name,
                'price' => $this->activeAdsSubscription->adsPackage->price,
                'payment_transaction_id' => $this->activeAdsSubscription->payment_transaction_id,
                'start_date' => $this->activeAdsSubscription->start_date,
                'end_date' => $this->activeAdsSubscription->end_date,
                'features' => $this->activeAdsSubscription->adsPackage->features->map(function ($feature) {
                    return [
                        'id' => $feature->id,
                        'name' => ucfirst(str_replace('_', ' ', $feature->name)),
                        'type' => $feature->type,
                        'value' => $feature->pivot->value ?? null,
                    ];
                }),
            ] : (object) [],
            'subscription' => $this->activeSubscription ? [
                'id' => $this->activeSubscription->subscription_id,
                'name' => $this->activeSubscription->subscription->name,
                'time_period' => $this->activeSubscription->subscription->time_period,
                'price' => $this->activeSubscription->subscription->price,
                'status' => $this->status,
                'start_date' => $this->activeSubscription->start_date,
                'end_date' => $this->activeSubscription->end_date,
                'features' => $this->activeSubscription->subscription->features->map(function ($feature) {
                    $rawValue = $feature->pivot->value;
                    return [
                        'id' => $feature->id,
                        'name' => $feature->name,
                        'type' => $feature->type,
                        'value' => $feature->type === 'boolean'
                            ? ($rawValue === '1' || $rawValue === 1 || $rawValue === '✔' ? true : false)
                            : $rawValue,
                    ];
                }),
            ] : (object) [],
        ];
    }
}
