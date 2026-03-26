<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\PromotionRedeemReminderRequest;
use App\Http\Requests\StoreCartOfferRequest;
use App\Http\Requests\VendorOfferAvailRequest;
use App\Http\Resources\CartOfferResource;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\OfferResource;
use App\Models\CartPromotion;
use App\Models\Customer;
use App\Services\CartOfferService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartOfferController extends Controller
{
    protected $cartOfferService;

    public function __construct(CartOfferService $cartOfferService)
    {
        $this->cartOfferService = $cartOfferService;
    }

    public function index()
    {

        $avail_offers = $this->cartOfferService->getAllAvailOffers();

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully!',
            'data' => CartOfferResource::collection($avail_offers),
        ], 200);
    }

    public function create(StoreCartOfferRequest $request)
    {
       /* $customer = auth('customer')->user();
        $avail_offers = $this->cartOfferService->create($request->validated());

        // Helper::sendMasterNotification($avail_offers->promotion->vendor, 'offer_avail');

        if ($customer->favouritePromotions()->where('promotion_id', $request->input('offer_id'))->exists()) {
            // Unfavourite
            $customer->favouritePromotions()->detach($request->input('offer_id'));
            // Helper::sendMasterNotification($customer, 'favorite_removed');
        }

        return response()->json([
            'code' => 200,
            'message' => 'Offer avail successfully!',
            'data' => new CartOfferResource($avail_offers)
        ], 200);*/
        try {

            $customer = auth('customer')->user();

            $avail_offers = $this->cartOfferService->create($request->validated());

            if ($customer->favouritePromotions()
                ->where('promotion_id', $request->input('offer_id'))
                ->exists()) {

                $customer->favouritePromotions()->detach($request->input('offer_id'));
            }

            return response()->json([
                'code' => 200,
                'message' => 'Offer availed successfully!',
                'data' => new CartOfferResource($avail_offers)
            ], 200);

        } catch (ValidationException $e) {

            return response()->json([
                'code' => 422,
                'message' => $e->errors()['offer_id'][0] ?? 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {

            return response()->json([
                'code' => 500,
                'message' => 'Something went wrong',
            ], 500);

        }
    }

    public function redeem(Request $request)
    {
        $offerId = $request->input('offer_id');
        $customerId = $request->input('customer_id');
        $vendorId = auth('vendor')->id();

        // Validate input
        if (!$offerId || !$customerId) {
            return response()->json([
                'code' => 422,
                'message' => 'offer_id and customer_id are required.',
            ], 422);
        }

        // Check if the offer belongs to the current vendor
        $promotion = \App\Models\Promotion::findOrFail($offerId);
        if ($promotion->vendor_id != $vendorId) {
            return response()->json([
                'code' => 403,
                'message' => 'You are not authorized to redeem this offer.',
            ], 403);
        }

        $customer = Customer::findOrFail($customerId);

        // Find all cart offers for this customer and offer
        $cartOffers = CartPromotion::where('customer_id', $customerId)
            ->where('promotion_id', $offerId)
            ->get();

        if ($cartOffers->isEmpty()) {
            return response()->json([
                'code' => 404,
                'message' => 'No cart offers found for this offer and customer.',
            ], 404);
        }

        if ($cartOffers->contains(fn($offer) => $offer->status == 1)) {
            return response()->json([
                'code'    => 409,
                'message' => 'Cart offer already redeemed.',
            ], 409);
        }

        // Redeem all matching cart offers
        foreach ($cartOffers as $cartOffer) {
            $this->cartOfferService->redeem($cartOffer->id);
        }

        Helper::sendMasterNotification($customer, 'offer_redeemed', ['id' => $offerId, 'type' => 'offer_redeemed']);
        Helper::sendMasterNotification(auth('vendor')->user(), 'offer_redeemed_to_vendor', ['id' => $offerId, 'type' => 'offer_redeemed_to_vendor']);

        return response()->json([
            'code' => 200,
            'message' => 'Offer redeemed successfully!',
            'data' => new CartOfferResource($cartOffers->first())
        ], 200);
    }

    public function delete($id)
    {

        $deleted_offer = $this->cartOfferService->delete($id);

        return response()->json([
            'code' => 200,
            'message' => 'Offer deleted successfully!',
            'data' => new CartOfferResource($deleted_offer)
        ], 200);
    }

    public function availOfferDetails(VendorOfferAvailRequest $request)
    {
        try {
            $data = $this->cartOfferService->availOfferDetails($request->validated());

            return response()->json([
                'code' => 200,
                'message' => 'Data fetched successfully',
                'offer' => new OfferResource($data['offer']),
                'customer' => new CustomerResource($data['customer']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'code' => 404,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function reminder(PromotionRedeemReminderRequest $request)
    {
        $customers = $this->cartOfferService->reminder($request->validated());

        return response()->json([
            'code' => 200,
            'success' => true,
            'message' => 'Reminders sent to all eligible customers',
            'count' => $customers->count()
        ], 200);
    }
}
