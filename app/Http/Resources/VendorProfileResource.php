<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class VendorProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // dd($this->subscription);
        return [
            'id' => $this->id,
            'image_url' => $this->image ? Storage::disk('s3')->url($this->image) : null,
            'name' => $this->name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'category' => optional($this->category)->name,
            'establishment_name' => $this->establishment_name,
            'brand_name' => $this->brand_name,
            'establishment_address' => $this->establishment_address,
            'outlet_address' => $this->outlet_address,
            'shop_opening_time' => $this->shop_opening_time,
            'shop_closing_time' => $this->shop_closing_time,
            'gst_number' => $this->gst_number,
            'subscription' => $this->subscription ? [
            'id' => $this->subscription->id,
            'name' => $this->subscription->name,
            'time_period' => $this->subscription->time_period,
            'price' => $this->subscription->price,
            'features' => $this->subscription->features->map(function ($feature) {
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
