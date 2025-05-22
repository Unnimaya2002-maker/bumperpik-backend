<?php

namespace App\Services;

use App\Models\Subscription;

class SubscriptionService
{
    public function getAllWithFeatures()
    {
        return Subscription::with(['features:id,name,type'])->orderBy('id')->get();
    }
}