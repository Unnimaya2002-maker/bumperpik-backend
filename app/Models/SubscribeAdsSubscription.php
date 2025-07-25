<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscribeAdsSubscription extends Model
{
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

    public function ads()
    {
        return $this->hasMany(VendrAd::class, 'vendor_id', 'vendor_id')
            ->whereBetween('created_at', [$this->start_date, $this->end_date]);
    }

    public function adsCount()
    {
        return $this->ads()->count();
    }
}
