<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class VendorProfileResource extends JsonResource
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
            'profile_code' => $this->profile_code,
            'image_url' => $this->image ? Storage::disk('s3')->url($this->image) : null,
            'name' => $this->name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'dob' => $this->dob,
            'category' => optional($this->category)->name,
            'establishment_name' => $this->establishment_name,
            'brand_name' => $this->brand_name,
            'establishment_address' => $this->establishment_address,
            'outlet_address' => $this->outlet_address,
            'gst_number' => $this->gst_number,
            'start_time' => $this->start_time ? Carbon::createFromFormat('H:i:s', $this->start_time)->format('h:i A') : null,
            'close_time' => $this->close_time ? Carbon::createFromFormat('H:i:s', $this->close_time)->format('h:i A') : null,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'adsSubscription' => $this->activeAdsSubscription ? [
                'id' => $this->activeAdsSubscription->id,
                'name'   => $this->activeAdsSubscription->adsPackage->name,
                'price'  => $this->activeAdsSubscription->adsPackage->price,
                'payment_transaction_id' => $this->activeAdsSubscription->payment_transaction_id,
                'start_date' => $this->activeAdsSubscription->start_date,
                'end_date' => $this->activeAdsSubscription->end_date,
                'features' => $this->activeAdsSubscription->adsPackage->features->map(function ($feature) {
                    return [
                        'id'    => $feature->id,
                        'name'  => $feature->name,
                        'type'  => $feature->type,
                        'value' => $feature->pivot->value ?? null,
                    ];
                }),
            ] : (object)[],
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
            ] : (object)[],
        ];

    }
}
