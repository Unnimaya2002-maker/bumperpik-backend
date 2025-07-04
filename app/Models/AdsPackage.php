<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdsPackage extends Model
{
    protected $fillable = ['name', 'price'];

    public function features()
    {
        return $this->belongsToMany(AdsFeature::class, 'ads_package_feature_access')
                    ->withPivot('value')
                    ->withTimestamps();
    }

    public function getFeatureValue(string $featureName)
    {
        return $this->features->firstWhere('name', $featureName)?->pivot->value;
    }
}
