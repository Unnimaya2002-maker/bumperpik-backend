<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscribeAdsSubscriptions extends Model
{
    protected $table = 'subscribe_ads_subscriptions';
    protected $fillable = [
        'vendor_id',
        'ads_subscription_id',
        'payment_transaction_id',
        'status',
        'start_date',
        'end_date',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    public function adsPackage()
    {
        return $this->belongsTo(AdsPackage::class, 'ads_subscription_id');
    }
}
