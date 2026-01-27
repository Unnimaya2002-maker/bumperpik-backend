<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionUpgradeResource extends JsonResource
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
            'subscription_id' => $this->subscription_id,
            'vendor_id' => $this->vendor_id,
            'subscription_name' => $this->subscription->name,
            'subscription_time_period' => $this->subscription->time_period,
            'subscription_price' => $this->subscription->price,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'status' => $this->status ? 'active' : 'inactive',
            'created_at' => $this->created_at?->toDateTimeString(),
            'features' => $this->subscription->features->map(function ($feature) {
                return [
                    'id' => $feature->id,
                    'name' => $feature->name,
                    'value' => $feature->pivot->value ?? null,
                ];
            }),
        ];
    }
}
