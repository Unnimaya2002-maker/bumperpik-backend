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
        $start = \Carbon\Carbon::parse($this->activeSubscription->start_date);
        $end = \Carbon\Carbon::parse($this->activeSubscription->end_date);
        $days = $start->diffInDays($end);

        return [
            'id' => $this->activeSubscription->id,
            'subscription_id' => $this->activeSubscription->subscription_id,
            'vendor_id' => $this->id,
            'subscription_name' => $this->activeSubscription->subscription->name,
            'subscription_time_period' => $days,
            'subscription_price' => $this->activeSubscription->subscription->price,
            'start_date' => $this->activeSubscription->start_date,
            'end_date' => $this->activeSubscription->end_date,
            'status' => $this->activeSubscription->status ? 'active' : 'inactive',
            'created_at' => $this->activeSubscription->created_at?->toDateTimeString(),
            'features' => $this->activeSubscription->subscription->features->map(function ($feature) {
                return [
                    'id' => $feature->id,
                    'name' => $feature->name,
                    'value' => $feature->pivot->value ?? null,
                ];
            }),
        ];
    }
}
