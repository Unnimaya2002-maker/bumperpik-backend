<?php

namespace App\Http\Resources;

use App\Models\Subscription;
use App\Models\AdsPackage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class VendorProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Prepare image URL safely — only use S3 when bucket is configured
        $imageUrl = null;
        if ($this->image) {
            try {
                $s3Bucket = config('filesystems.disks.s3.bucket') ?? env('AWS_BUCKET');
                if (!empty($s3Bucket)) {
                    $imageUrl = Storage::disk('s3')->url($this->image);
                } else {
                    $imageUrl = $this->image;
                }
            } catch (\Exception $e) {
                $imageUrl = $this->image;
            }
        }

        $currentSubscriptionName = $this->activeSubscription->subscription->name ?? null;
        $currentSubscriptionTime = $this->activeSubscription->subscription->time_period ?? null;
        $currentSubscriptionPrice = Subscription::where('name', $currentSubscriptionName)
            ->where('time_period', $currentSubscriptionTime)
            ->value('price') ?? 0;

        $higherPriceSubscriptionExists = Subscription::where('price', '>', $currentSubscriptionPrice)
            ->exists();

        $currentAdsSubscriptionPrice = $this->activeAdsSubscription->adsPackage->price ?? 0;

        $higherPriceAdsSubscriptionExists = AdsPackage::where('price', '>', $currentAdsSubscriptionPrice)
            ->exists();

        return [
            'id' => $this->id,
            'profile_code' => $this->profile_code,
            'image_url' => $imageUrl,
            'name' => $this->name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'dob' => $this->dob,
            'categories' => $this->categories ? $this->categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'image' => $category->image,
                    'created_at' => $category->created_at,
                    'updated_at' => $category->updated_at,
                    'parent_id' => $category->parent_id,
                    'subcategory' => $category->subcategory ? $category->subcategory->map(function ($sub) {
                        return [
                            'id' => $sub->id,
                            'name' => $sub->name,
                            'slug' => $sub->slug,
                            'image' => $sub->image,
                            'created_at' => $sub->created_at,
                            'updated_at' => $sub->updated_at,
                            'parent_id' => $sub->parent_id,
                        ];
                    }) : [],
                ];
            }) : [],
            'establishment_name' => $this->establishment_name,
            'brand_name' => $this->brand_name,
            'establishment_address' => $this->establishment_address,
            'outlet_address' => $this->outlet_address,
            'gst_number' => $this->gst_number,
            'start_time' => $this->start_time ? Carbon::createFromFormat('H:i:s', $this->start_time)->format('h:i A') : null,
            'close_time' => $this->close_time ? Carbon::createFromFormat('H:i:s', $this->close_time)->format('h:i A') : null,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'adsSubscription' => $this->activeAdsSubscription ? [
                'id' => $this->activeAdsSubscription->id,
                'name' => $this->activeAdsSubscription->adsPackage->name,
                'price' => $this->activeAdsSubscription->adsPackage->price,
                'payment_transaction_id' => $this->activeAdsSubscription->payment_transaction_id,
                'start_date' => $this->activeAdsSubscription->start_date,
                'end_date' => $this->activeAdsSubscription->end_date,
                'features' => $this->activeAdsSubscription->adsPackage->features->map(function ($feature) {
                    return [
                        'id' => $feature->id,
                        'name' => ucfirst(str_replace('_', ' ', $feature->name)),
                        'type' => $feature->type,
                        'value' => $feature->pivot->value ?? null,
                    ];
                }),
            ] : (object) [],
            'subscription' => $this->activeSubscription ? [
                'id' => $this->activeSubscription->subscription_id,
                'name' => $this->activeSubscription->subscription->name,
                'time_period' => $this->activeSubscription->subscription->time_period,
                'price' => $this->activeSubscription->subscription->price,
                'status' => $this->status,
                'start_date' => $this->activeSubscription->start_date,
                'end_date' => $this->activeSubscription->end_date,
                'features' => $this->activeSubscription->subscription->features->map(function ($feature) {
                    $rawValue = $feature->pivot->value;
                    return [
                        'id' => $feature->id,
                        'name' => $feature->name,
                        'type' => $feature->type,
                        'value' => $feature->type === 'boolean'
                            ? ($rawValue === '1' || $rawValue === 1 || $rawValue === '✔' ? true : false)
                            : $rawValue,
                    ];
                }),
            ] : (object) [],
            'is_upgrade' => $higherPriceSubscriptionExists,
            'is_ad_upgrade' => $higherPriceAdsSubscriptionExists,
        ];

    }
}
