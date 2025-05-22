<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorRegisterResource extends JsonResource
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
            'establishment_name' => $this->establishment_name,
            'brand_name' => $this->brand_name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'category' => $this->category,
            'establishment_address' => $this->establishment_address,
            'outlet_address' => $this->outlet_address,
            'gst_number' => $this->gst_number,
            'gst_certificate_url' => $this->gst_certificate ? asset('storage/' . $this->gst_certificate) : null,
            'created_at' => $this->created_at,
            'message' => 'Vendor added successfully!',
            'code' => '201'
        ];
    }
}
