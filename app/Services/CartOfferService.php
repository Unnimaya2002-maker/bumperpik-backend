<?php

namespace App\Services;

use App\Models\CartOffer;
use App\Models\Customer;
use App\Models\Offer;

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

    public function availOfferDetails($data)
    {
        $cart_offer = CartOffer::where('offer_id', $data['offer_id'])
            ->where('customer_id', $data['customer_id'])
            ->where('status', 0)
            ->first();

        if (!$cart_offer) {
            throw new \Exception('Cart offer not found or already used.');
        }

        $offer = Offer::find($data['offer_id']);
        if (!$offer) {
            throw new \Exception('Associated offer not found.');
        }

        $customer = Customer::find($data['customer_id']);
        if (!$customer) {
            throw new \Exception('Customer not found.');
        }

        return [
            'offer' => $offer,
            'customer' => $customer,
        ];
    }
}
