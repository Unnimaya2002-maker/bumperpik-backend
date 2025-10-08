<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'customer_id' => $this->id,
            'name' => $this->name,
            'phone_number' => $this->phone_number ?? null,
            'email' => $this->email ?? null,
            'city' => $this->city ?? null,
            'device_token' => $this->device_token ?? null,
        ];
    }
}
