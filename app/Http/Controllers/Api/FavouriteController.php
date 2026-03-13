<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use App\Models\Promotion;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    public function toggleFavourite(Request $request)
    {
        $customer = auth('customer')->user();
        $promotion = Promotion::findOrFail($request->input('promotion_id'));

        if ($customer->favouritePromotions()->where('promotion_id', $promotion->id)->exists()) {
            // Unfavourite
            $customer->favouritePromotions()->detach($promotion->id);
            $status = 'removed';
            // Helper::sendMasterNotification($customer, 'favorite_removed');
        } else {
            // Favourite
            $customer->favouritePromotions()->attach($promotion->id);
            $status = 'added';
            // Helper::sendMasterNotification($customer, 'favorite_added');
        }

        return response()->json([
            'code' => 200,
            'message' => "Favourite $status successfully!",
            'promotion_id' => $promotion->id,
            'status' => $status,
        ]);
    }

    public function myFavourites()
    {
        $customer = auth('customer')->user();
        $favourites = $customer->favouritePromotions()->whereNull('deleted_at')->latest()->get();

        return response()->json([
            'code' => 200,
            'data' => OfferResource::collection($favourites),
        ]);
    }
}
