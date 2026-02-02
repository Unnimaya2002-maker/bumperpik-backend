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
            'id'     => $this->id,
            'name'   => $this->name,
            'price' => number_format((float)$this->price, 2, '.', ''),

            'payable_price' => isset($this->payable_price)
                ? number_format((float)$this->payable_price, 2, '.', '')
                : number_format((float)$this->price, 2, '.', ''),

            'is_subscribed' => (bool) ($this->is_subscribed ?? false),

            'is_upgrade' => (bool) ($this->is_upgrade ?? false),
            'features' => $this->features->map(function ($feature) {
                return [
                    'id'    => $feature->id,
                    'name'  => $feature->name,
                    'type'  => $feature->type,
                    'value' => $feature->pivot->value,
                ];
            }),
        ];
    }
}
