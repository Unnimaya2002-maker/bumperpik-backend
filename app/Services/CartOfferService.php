<?php

namespace App\Services;

use App\Models\CartOffer;

class CartOfferService
{
    public function getAllAvailOffers()
    {
        return CartOffer::where('status', 0)->where('customer_id', auth('customer')->id())->latest()->get();
    }

    public function getAllRedeemOffers()
    {
        return CartOffer::where('status', 1)->where('customer_id', auth('customer')->id())->latest()->get();
    }

    public function create($data)
    {
        $data['customer_id'] = auth('customer')->id();
        return CartOffer::create($data);
    }

    public function redeem($id)
    {
        $cart_offer = CartOffer::find($id);
        $cart_offer->status = 1;
        $cart_offer->save();

        return $cart_offer;
    }

    public function delete($id)
    {
        $cart_offer = CartOffer::find($id);
        $cart_offer->delete();
        
        return $cart_offer;
    }
}