<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'time_period' => $this->time_period,
            'price' => $this->price,
            'features' => $this->features->map(function ($feature) {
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
        ];
    }
}
