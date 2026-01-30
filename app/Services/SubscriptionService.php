<?php

namespace App\Services;

use App\Models\Subscription;

class SubscriptionService
{
    public function getAllWithFeatures(?float $minPrice = null)
    {
        $query = Subscription::with(['features:id,name,type'])->orderBy('id');

        if (!is_null($minPrice)) {
            // Exclude subscriptions that are priced lower than the vendor's current subscription
            $query->where('price', '>=', $minPrice);
        }

        return $query->get();
    }
}
