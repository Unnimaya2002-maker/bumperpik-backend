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
            'price'  => $this->price,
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
