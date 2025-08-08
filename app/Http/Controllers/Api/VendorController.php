<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateVendorRequest;
use App\Http\Resources\VendorProfileResource;
use App\Services\VendorAuthService;
use Illuminate\Http\Request;
use Carbon\Carbon;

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

        // Add start_time and close_time only if provided
        if ($request->filled('start_time')) {
            $data['start_time'] = Carbon::createFromFormat('h:i A', $request->input('start_time'))->format('H:i:s');
        }

        if ($request->filled('close_time')) {
            $data['close_time'] = Carbon::createFromFormat('h:i A', $request->input('close_time'))->format('H:i:s');
        }

        if ($request->hasFile('image')) {
            if ($vendor->image && Storage::disk('s3')->exists($vendor->image)) {
                Storage::disk('s3')->delete($vendor->image);
            }

            $data['image'] = Storage::disk('s3')->putFile('vendor_profiles', $request->file('image'));
        }

        $vendor = $this->vendorService->updateProfile($vendor, $data);

        return (new VendorProfileResource($vendor))->additional([
            'code' => 200,
            'message' => 'Vendor profile updated successfully!'
        ]);
    }
}
