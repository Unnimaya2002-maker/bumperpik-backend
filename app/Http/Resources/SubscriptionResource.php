<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class SubscriptionResource extends ResourceCollection
{
    public function toArray($request)
    {
        return $this->collection->groupBy('name')->map(function ($group, $name) {
            return $group->map(function ($subscription) use ($name) {
                // dd($subscription);
            return [
                    'id' => $subscription->id,
                    'name' => $name,
                    'time_period' => $subscription->time_period,
                    'price' => number_format((float)$subscription->price, 2, '.', ''),
                    'payable_price' => (function () use ($subscription) {
                        $gstRate = 18;

                        // Base amount
                        $baseAmount = isset($subscription->payable_price)
                            ? (float) $subscription->payable_price
                            : (float) $subscription->price;

                        // GST
                        $gstAmount = ($baseAmount * $gstRate) / 100;

                        // Final
                        $finalAmount = $baseAmount + $gstAmount;

                        return number_format(round($finalAmount), 0, '.', '');

                    })(),
                    'is_subscribed' => isset($subscription->is_subscribed) ? (bool) $subscription->is_subscribed : false,
                    'is_upgrade' => (bool) ($subscription->is_upgrade ?? false),
                    'features' => $subscription->features->map(function ($feature) {
                        $rawValue = $feature->pivot->value;
                        return [
                            'id' => $feature->id,
                            'name' => $feature->name,
                            'type' => $feature->type,
                            'value' => $feature->type === 'boolean'
                                ? ($rawValue === '1' || $rawValue === 1 || $rawValue === '✔')
                                : $rawValue,
                        ];
                    }),
                ];
            });
        });
    }
}
