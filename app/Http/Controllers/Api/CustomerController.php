<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCustomerLocationRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateCustomerRequest;
use App\Http\Resources\CustomerProfileResource;
use App\Services\CustomerAuthService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected $customerService;

    public function __construct(CustomerAuthService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function index()
    {
        $customer = auth('customer')->user();

        return (new CustomerProfileResource($customer))->additional([
            'code' => 200,
            'message' => 'Customer details fetched successfully!'
        ]);
    }

    public function update(UpdateCustomerRequest $request)
    {
        $customer = auth('customer')->user();
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($customer->image && Storage::disk('s3')->exists($customer->image)) {
                Storage::disk('s3')->delete($customer->image);
            }

            $data['image'] = Storage::disk('s3')->putFile('customer_profiles', $request->file('image'));
        }

        $customer = $this->customerService->updateProfile($customer, $data);

        return (new CustomerProfileResource($customer))->additional([
            'code' => 200,
            'message' => 'Customer profile updated successfully!'
        ]);
    }

    public function locationUpdate(UpdateCustomerLocationRequest $request)
    {
        $customer = $this->customerService->updateProfile(auth('customer')->user(), $request->validated());

        return (new CustomerProfileResource($customer))->additional([
            'code' => 200,
            'message' => 'Customer location updated successfully!'
        ]);
    }

    public function getCounts()
    {
        $customer = auth('customer')->user();
        $counts = $this->customerService->getCounts($customer);

        return response()->json([
            'code' => 200,
            'message' => 'Counts fetched successfully!',
            'data' => $counts
        ]);
    }
}
