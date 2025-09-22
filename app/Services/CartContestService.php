<?php

namespace App\Services;

use App\Helpers\Helper;
use App\Models\CartPromotion;
use App\Models\Customer;
use App\Models\Promotion;

class CartContestService
{
    public function getAllAvailContests()
    {
        return CartPromotion::where('status', 0)
            ->where('customer_id', auth('customer')->id())
            ->whereHas('promotion', function ($query) {
                $query->where('type', 'contest');
            })
            ->latest()
            ->get();
    }

    public function create($data)
    {
        $data['customer_id'] = auth('customer')->id();
        $data['promotion_id'] = $data['contest_id'];
        return CartPromotion::create($data);
    }

    public function delete($id)
    {
        $cart_contest = CartPromotion::find($id);
        $cart_contest->delete();

        return $cart_contest;
    }
}
