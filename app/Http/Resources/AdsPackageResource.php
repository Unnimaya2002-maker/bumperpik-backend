<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdsPackageResource extends JsonResource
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
            'name' => str_replace('_', ' ', $this->name),
            'price' => number_format((float) $this->price, 2, '.', ''),

            'payable_price' => (function () {
                $gstRate = 18;

                $baseAmount = isset($this->payable_price)
                    ? (float) $this->payable_price
                    : (float) $this->price;

                $gstAmount = ($baseAmount * $gstRate) / 100;

                $finalAmount = $baseAmount + $gstAmount;

                return number_format(round($finalAmount), 0, '.', '');

            })(),
            'is_subscribed' => (bool) ($this->is_subscribed ?? false),

            'is_upgrade' => (bool) ($this->is_upgrade ?? false),
            'features' => $this->features->map(function ($feature) {
                return [
                    'id' => $feature->id,
                    'name' => ucfirst(str_replace('_', ' ', $feature->name)),
                    'type' => $feature->type,
                    'value' => $feature->pivot->value,
                ];
            }),
        ];
    }
}
