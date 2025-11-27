<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = ['name', 'time_period', 'price'];

    public function features()
    {
        return $this->belongsToMany(Feature::class, 'subscription_feature_access')
            ->withPivot('value', 'sort_order')
            ->withTimestamps()
            ->orderBy('subscription_feature_access.sort_order', 'asc');
    }
}
