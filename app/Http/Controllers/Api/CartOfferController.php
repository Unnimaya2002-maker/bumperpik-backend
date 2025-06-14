<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartOfferRequest;
use App\Http\Requests\VendorOfferAvailRequest;
use App\Http\Resources\CartOfferResource;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\OfferResource;
use App\Models\CartOffer;
use App\Services\CartOfferService;
use Illuminate\Http\Request;

class CartOfferController extends Controller
{
    protected $cartOfferService;

    public function __construct(CartOfferService $cartOfferService)
    {
        $this->cartOfferService = $cartOfferService;
    }

    public function index(){

        $avail_offers = $this->cartOfferService->getAllAvailOffers();

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully!',
            'data' => CartOfferResource::collection($avail_offers),
        ], 200);
    }

    public function create(StoreCartOfferRequest $request){

        $avail_offers = $this->cartOfferService->create($request->validated());

        return response()->json([
            'code' => 200,
            'message' => 'Offer avail successfully!',
            'data' => new CartOfferResource($avail_offers)
        ], 200);
    }

    public function redeem($id){

        $redeem_offer = $this->cartOfferService->redeem($id);

        return response()->json([
            'code' => 200,
            'message' => 'Offer redeem successfully!',
            'data' => new CartOfferResource($redeem_offer)
        ], 200);
    }

    public function delete($id){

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
}
