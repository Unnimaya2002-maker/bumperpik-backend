<?php

namespace App\Services;

use App\Helpers\Helper;
use App\Models\CartPromotion;
use App\Models\Customer;
use App\Models\Promotion;
use DB;
use Illuminate\Validation\ValidationException;

class CartOfferService
{
    public function getAllAvailOffers()
    {
        // DB::enableQueryLog();
        return CartPromotion::where('status', 0)
            ->where('customer_id', auth('customer')->id())
            ->whereHas('promotion', function ($query) {
                $query->where('type', 'offer')->whereNull('deleted_at');
            })
            ->latest()
            ->get();
        // dd(DB::getQueryLog());
    }

    public function getAllRedeemOffers($offerId = null, $customerId = null)
    {
        $query = CartPromotion::where('status', 1)
            ->whereHas('promotion', function ($query) {
                $query->whereNull('deleted_at');
            });

        if ($offerId) {
            $query->where('promotion_id', $offerId);
        }

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        return $query->latest()->get();
    }

    /*public function create($data)
    {
        $data['customer_id'] = auth('customer')->id();
        $data['promotion_id'] = $data['offer_id'];
        return CartPromotion::create($data);
    }*/

    public function create($data)
    {
        $data['customer_id'] = auth('customer')->id();
        $data['promotion_id'] = $data['offer_id'];

        // Get promotion
        $promotion = Promotion::findOrFail($data['promotion_id']);

        // Count already used
        $usedCount = CartPromotion::where('promotion_id', $promotion->id)->count();

        // Check limit
        if (! $promotion->is_unlimited && $usedCount >= $promotion->quantity) {
            throw ValidationException::withMessages([
                'offer_id' => ['This offer is no longer available. Limit reached.'],
            ]);
        }

        return CartPromotion::create($data);
    }

    public function redeem($id)
    {
        $cart_offer = CartPromotion::find($id);
        $cart_offer->status = 1;
        $cart_offer->save();

        return $cart_offer;
    }

    public function delete($id)
    {
        $cart_offer = CartPromotion::find($id);
        $cart_offer->delete();

        return $cart_offer;
    }

    public function availOfferDetails($data)
    {
        $cart_offer = CartPromotion::where('promotion_id', $data['offer_id'])
            ->where('customer_id', $data['customer_id'])
            ->where('status', 0)
            ->first();

        if (! $cart_offer) {
            throw new \Exception('Cart offer not found or already used.');
        }

        $offer = Promotion::find($data['offer_id']);
        if (! $offer) {
            throw new \Exception('Associated offer not found.');
        }

        $customer = Customer::find($data['customer_id']);
        if (! $customer) {
            throw new \Exception('Customer not found.');
        }

        return [
            'offer' => $offer,
            'customer' => $customer,
        ];
    }

    public function reminder($data)
    {
        $promotionId = $data['offer_id'];

        $customers = Customer::whereHas('cart_offers', function ($q) use ($promotionId) {
            $q->where('status', 0);
            $q->where('promotion_id', $promotionId);
        })
            ->whereHas('cart_offers.promotion', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->get();

        foreach ($customers as $customer) {
            Helper::sendMasterNotification($customer, 'offers_redeem_reminder', ['id' => $promotionId, 'type' => 'offers_redeem_reminder']);
        }

        return $customers;
    }
}
