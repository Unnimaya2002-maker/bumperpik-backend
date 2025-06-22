<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateVendorRequest;
use App\Http\Resources\VendorProfileResource;
use App\Services\VendorAuthService;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    protected $vendorService;

    public function __construct(VendorAuthService $vendorService)
    {
        $this->vendorService = $vendorService;
    }

    public function index()
    {
        $vendor = auth('vendor')->user();

        return (new VendorProfileResource($vendor))->additional([
            'code' => 200,
            'message' => 'Vendor details fetched successfully!'
        ]);
    }

    public function update(UpdateVendorRequest $request)
    {
        $vendor = auth('vendor')->user();
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($vendor->image && Storage::disk('s3')->exists($vendor->image)) {
                Storage::disk('s3')->delete($vendor->image);
            }

            $data['image'] = Storage::disk('s3')->putFile('vendor_profiles', $request->file('image'), 'public');
        }

        $vendor = $this->vendorService->updateProfile($vendor, $data);

        return (new VendorProfileResource($vendor))->additional([
            'code' => 200,
            'message' => 'Vendor profile updated successfully!'
        ]);
    }
}
