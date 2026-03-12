<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Report;
use App\Models\CartPromotion;
use App\Models\PromotionReview;
use App\Models\CampaignRegister;
use Illuminate\Support\Facades\DB;
use App\Models\PromotionSubmission;
use Illuminate\Support\Facades\Auth;
use App\Services\CustomerAuthService;
use App\Models\PromotionRegistration;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateCustomerRequest;
use App\Http\Resources\CustomerProfileResource;
use App\Http\Requests\UpdateCustomerLocationRequest;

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

    public function delete()
    {
        $customer = Auth::guard('customer')->user();

        DB::beginTransaction();

        try {
            $customer->favouritePromotions()->detach();
            PromotionReview::where('customer_id', $customer->id)->delete();
            CartPromotion::where('customer_id', $customer->id)->delete();
            CampaignRegister::where('customer_id', $customer->id)->delete();
            PromotionRegistration::where('customer_id', $customer->id)->delete();
            PromotionSubmission::where('customer_id', $customer->id)->delete();
            Ticket::where('sender_type', \App\Models\Customer::class)->where('sender_id', $customer->id)->delete();
            Report::where('customer_id', $customer->id)->delete();

            if ($customer->image && Storage::disk('s3')->exists($customer->image)) {
                Storage::disk('s3')->delete($customer->image);
            }

            // delete customer
            $customer->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Customer profile deleted successfully'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Failed to delete customer profile'
            ], 500);
        }
    }
}
