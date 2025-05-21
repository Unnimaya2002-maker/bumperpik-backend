<?php

namespace App\Services;

use App\Models\Vendor;
use Illuminate\Http\UploadedFile;

class VendorService
{
    public function create(array $data): Vendor
    {
        if (isset($data['gst_certificate']) && $data['gst_certificate'] instanceof UploadedFile) {
            $data['gst_certificate'] = $data['gst_certificate']->store('gst-certificates', 'public');
        }

        return Vendor::create($data);
    }
}