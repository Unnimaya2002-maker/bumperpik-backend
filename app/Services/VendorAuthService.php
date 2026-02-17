<?php

namespace App\Services;

use App\Mail\AdsSubscriptionInvoiceMail;
use App\Mail\SubscriptionInvoiceMail;
use App\Models\PromotionRegistration;
use App\Models\PromotionSubmission;
use Illuminate\Support\Facades\Http;
use App\Models\Subscription;
use App\Models\Vendor;
use App\Models\VendorSubscription;
use App\Models\AdsPackage;
use App\Models\SubscribeAdsSubscription;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use App\Models\Promotion;
use App\Models\User;
use App\Models\VendrAd;
use App\Services\CartOfferService;
use App\Models\Campaign;
use App\Models\Event;
use App\Models\CartPromotion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Services\SmsService;

class VendorAuthService
{
    public function create(array $data): Vendor
    {
        // Extract category_ids before updating vendor attributes
        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        if (isset($data['gst_certificate']) && $data['gst_certificate'] instanceof UploadedFile) {
            $path = $data['gst_certificate']->store('gst-certificates', 's3');
            $data['gst_certificate'] = Storage::disk('s3')->url($path);
        }

        if (!empty($data['outlet_address'])) {
            $apiKey = 'AIzaSyDw3WJAKHXiTG95PFFABnulYNso8AIHyEw';
            $address = urlencode($data['outlet_address']);

            $response = Http::get("https://maps.googleapis.com/maps/api/geocode/json", [
                'address' => $address,
                'key' => $apiKey,
            ]);

            if ($response->successful()) {
                $geoData = $response->json();

                if (!empty($geoData['results'][0]['geometry']['location'])) {
                    $location = $geoData['results'][0]['geometry']['location'];
                    $data['latitude'] = $location['lat'];
                    $data['longitude'] = $location['lng'];
                }
            }
        }

        $vendor = Vendor::updateOrCreate(
            ['id' => $data['vendor_id']],
            $data
        );

        // Sync multiple categories
        if (!empty($categoryIds)) {
            $vendor->categories()->sync($categoryIds);
        }

        return $vendor;
    }

    public function sendOtp(string $phone): array
    {
        $vendor = Vendor::firstOrCreate(['phone_number' => $phone]);

        $otp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        Cache::put("otp_{$phone}", $otp, now()->addMinutes(5));

        $message = "Your OTP is {$otp}. Use this to verify your mobile number on Bumperpick.";
        $routeType = 1;
        $tid = '1707175550833216358';

        $sms = app(SmsService::class);
        $result = $sms->send($phone, $message, $routeType, $tid);

        if (!$result['ok']) {
            return [
                'success' => false,
                'code' => 502,
                'message' => $result['error_message'] ?? 'Failed to send OTP. Please try again.',
                'provider_code' => $result['error_code'] ?? null,
                'provider_http' => $result['status'] ?? null,
            ];
        }

        $isRegistered = !empty($vendor->establishment_name);
        $isApproved = strtolower((string) $vendor->approval) === 'accepted' ? 1 : 0;

        return [
            'success' => true,
            'code' => 200,
            'message' => 'OTP sent successfully.',
            'is_registered' => $isRegistered ? 1 : 0,
            'is_approved' => $isApproved,
            'otp' => $otp,
        ];
    }

    public function verifyOtp(string $phone, string $otp): array
    {
        $cachedOtp = Cache::get("otp_{$phone}");
        // $cachedOtp = '1234';
        if (!$cachedOtp || $cachedOtp !== $otp) {
            return ['success' => false, 'message' => 'Invalid or expired OTP'];
        }

        $vendor = Vendor::where('phone_number', $phone)->first();

        $isRegistered = !empty($vendor->establishment_name);
        $isApproved = strtolower($vendor->approval) === 'accepted' ? 1 : 0;

        $token = auth('vendor')->login($vendor);

        return [
            'success' => true,
            'vendor' => $vendor,
            'token' => $token,
            'is_registered' => $isRegistered ? 1 : 0,
            'is_approved' => $isApproved,
        ];
    }

    public function deviceTokenUpdate($data): Vendor
    {

        $vendor = Vendor::find($data['vendor_id']);
        $vendor->device_token = $data['device_token'];
        $vendor->save();

        return $vendor;
    }

    public function resendOtp(string $phone): array
    {
        Cache::forget("otp_{$phone}");

        $otp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        Cache::put("otp_{$phone}", $otp, now()->addMinutes(5));

        $message = "Your OTP is {$otp}. Use this to verify your mobile number on Bumperpick.";
        $routeType = 1;
        $tid = '1707175550833216358';

        $sms = app(SmsService::class);
        $result = $sms->send($phone, $message, $routeType, $tid);

        if (!($result['ok'] ?? false)) {
            return [
                'success' => false,
                'code' => 502,
                'message' => $result['error_message'] ?? 'Failed to resend OTP. Please try again.',
                'provider_code' => $result['error_code'] ?? null,
                'provider_http' => $result['status'] ?? null,
            ];
        }

        return [
            'success' => true,
            'code' => 200,
            'message' => 'OTP resent successfully!',
        ];
    }

    public function selectSubscription($vendor, $data)
    {
        $subscription = Subscription::find($data['subscription_id']);
        $activeSubscription = $vendor->activeSubscription;
        $startDate = Carbon::today();

        if (
            $activeSubscription &&
            Carbon::parse($activeSubscription->end_date) >= $startDate &&
            ($activeSubscription->subscription->time_period !== $subscription->time_period ||
                Carbon::parse($activeSubscription->start_date) < $startDate)
        ) {
            $findEndDate = Carbon::parse($activeSubscription->end_date);
        } else {
            $findEndDate = Carbon::today();
        }

        // Set end date based on time period
        switch ($subscription->time_period) {
            case 'monthly':
                $endDate = $findEndDate->copy()->addMonth();
                break;
            case 'quaterly':
                $endDate = $findEndDate->copy()->addMonths(3);
                break;
            case 'annually':
                $endDate = $findEndDate->copy()->addYear();
                break;
            default:
                throw new \Exception("Invalid subscription time period.");
        }

        // Calculate GST and total price
        $gstRate = 0.18;
        $amountWithGst = $subscription->price * (1 + $gstRate);

        $vendorSubscription = VendorSubscription::updateOrCreate(
            [
                'vendor_id' => $vendor->id,
            ],
            [
                'subscription_id' => $subscription->id,
                'payment_transaction_id' => $data['payment_transaction_id'] ?? null,
                'status' => $data['status'] ?? 0,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'amount' => $amountWithGst,  // Include GST in the amount
            ]
        );

        // Send invoice email with GST included
        if ($vendor->email) {
            Mail::to($vendor->email)->send(new SubscriptionInvoiceMail(
                $vendor,
                $vendorSubscription,
                $subscription,
                $startDate,
                $endDate,
                $data,
                $amountWithGst
            ));
        }

        return $vendor;
    }

    public function updateProfile($vendor, array $data)
    {
        // Extract category_ids if provided and remove before updating attributes
        $categoryIds = $data['category_ids'] ?? null;
        if (array_key_exists('category_ids', $data)) {
            unset($data['category_ids']);
        }

        // Handle image upload if present
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $path = $data['image']->store('vendor-profiles', 's3');
            $data['image'] = Storage::disk('s3')->url($path);
        }

        $vendor->update($data);

        // Sync categories when provided
        if (!is_null($categoryIds)) {
            // If empty array provided, detach all categories
            $vendor->categories()->sync($categoryIds);
        }

        return $vendor;
    }

    public function handleGoogleLogin($email): array
    {
        $vendor = Vendor::firstOrCreate(['email' => $email]);

        $isRegistered = !empty($vendor->establishment_name);
        $isApproved = strtolower($vendor->approval) === 'accepted' ? 1 : 0;

        $token = auth('vendor')->login($vendor);

        return [
            'success' => true,
            'vendor' => $vendor,
            'token' => $token,
            'is_registered' => $isRegistered ? 1 : 0,
            'is_approved' => $isApproved,
        ];
    }

    public function subscribeAdsSubscription($vendor, $data)
    {
        $adsPackage = AdsPackage::find($data['ads_subscription_id']);

        $durationDays = (int) $adsPackage?->getFeatureValue('duration_days') ?? 30;

        /*$adsSubscription = SubscribeAdsSubscription::where('vendor_id', $vendor->id)
            ->where('ads_subscription_id', $data['ads_subscription_id'])
            ->first();

        if (!$adsSubscription) {
            SubscribeAdsSubscription::create([
                'vendor_id' => $vendor->id,
                'ads_subscription_id' => $data['ads_subscription_id'],
                'status' => 'active',
                'payment_transaction_id' => $data['payment_transaction_id'] ?? null,
                'start_date' => now(),
                'end_date' => now()->addDays( $durationDays), // Example duration
            ]);
        } else {
            $adsSubscription->update(['status' => 'active']);
        }*/
        // Deactivate all previous subscriptions
        SubscribeAdsSubscription::where('vendor_id', $vendor->id)
            ->where('status', 'active')
            ->update([
                'status' => 'inactive',
            ]);

        // Create new active subscription
        $vendorSubscription = SubscribeAdsSubscription::create([
            'vendor_id' => $vendor->id,
            'ads_subscription_id' => $adsPackage->id,
            'status' => 'active',

            'payment_transaction_id' =>
                $data['payment_transaction_id'] ?? null,

            'start_date' => now(),
            'end_date' => now()->addDays($durationDays),
        ]);

        // Send invoice email with GST included
        if ($vendor->email) {
            Mail::to($vendor->email)->send(new AdsSubscriptionInvoiceMail(
                $vendor,
                $vendorSubscription,
                $adsPackage,
                now(),
                now()->addDays($durationDays),
                $vendorSubscription,
                $adsPackage->price * 1.18
            ));
        }

        return $vendor;
    }

    public function vendrDashboard($vendorId)
    {
        $now = Carbon::now();

        $activeOffersCount = Promotion::where('vendor_id', $vendorId)
            ->where('approval', 'Accepted')
            ->where('type', 'offer')
            ->whereDate('start_date', '<=', $now)
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $now);
            })
            ->count();

        $expiredOffersCount = Promotion::where('vendor_id', $vendorId)
            // ->where('approval', 'Accepted')
            ->where('type', 'offer')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', $now)
            ->count();

        $availedOffersCount = CartPromotion::where('status', 0)
            ->whereHas('promotion', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
                $q->where('approval', 'Accepted');
                $q->where('type', 'offer');
            })
            ->count();

        $redeemedOffersCount = CartPromotion::where('status', 1)
            ->whereHas('promotion', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
                $q->where('approval', 'Accepted');
                $q->where('type', 'offer');
            })
            ->count();

        $approvedContestsCount = Promotion::where('vendor_id', $vendorId)
            ->where('approval', 'Accepted')
            ->where('type', 'contest')
            ->count();

        $activeContestsCount = Promotion::where('vendor_id', $vendorId)
            ->where('approval', 'Accepted')
            ->where('type', 'contest')
            ->whereDate('start_date', '<=', $now)
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $now);
            })
            ->count();

        $expiredContestsCount = Promotion::where('vendor_id', $vendorId)
            // ->where('approval', 'Accepted')
            ->where('type', 'contest')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', $now)
            ->count();

        $contestRegistrationsCount = PromotionRegistration::whereHas('promotion', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId)
                ->where('approval', 'Accepted')
                ->where('type', 'contest');
        })->count();

        $contestSubmissionsCount = PromotionSubmission::whereHas('promotion', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId)
                ->where('approval', 'Accepted')
                ->where('type', 'contest');
        })->count();

        $activeCampaignsCount = Campaign::where('vendor_id', $vendorId)
            ->where('approval', 'approved')
            ->whereDate('start_date', '<=', $now)
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $now);
            })
            ->count();

        $expiredCampaignsCount = Campaign::where('vendor_id', $vendorId)
            // ->where('approval', 'approved')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', $now)
            ->count();

        $activeEventsCount = Event::where('vendor_id', $vendorId)
            ->where('approval', 'approved')
            ->whereDate('start_date', '<=', $now)
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $now);
            })
            ->count();

        $expiredEventsCount = Event::where('vendor_id', $vendorId)
            // ->where('approval', 'approved')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', $now)
            ->count();

        $activeAdsCount = VendrAd::where('vendor_id', $vendorId)
            ->whereDate('start_date', '<=', $now)
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $now);
            })
            ->count();

        $expiredAdsCount = VendrAd::where('vendor_id', $vendorId)
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', $now)
            ->count();

        return [
            'active_offers_count' => $activeOffersCount,
            'expired_offers_count' => $expiredOffersCount,
            'availed_offers_count' => $availedOffersCount,
            'redeemed_offers_count' => $redeemedOffersCount,
            'active_contests_count' => $activeContestsCount,
            'approved_contests_count' => $approvedContestsCount,
            'expired_contests_count' => $expiredContestsCount,
            'contest_registrations_count' => $contestRegistrationsCount,
            'contest_submissions_count' => $contestSubmissionsCount,
            'active_campaigns_count' => $activeCampaignsCount,
            'expired_campaigns_count' => $expiredCampaignsCount,
            'active_events_count' => $activeEventsCount,
            'expired_events_count' => $expiredEventsCount,
            'active_ads_count' => $activeAdsCount,
            'expired_ads_count' => $expiredAdsCount,
        ];
    }

    public function upgradeSubscription(Vendor $vendor, int $newSubscriptionId): array
    {
        $currentSubscription = $vendor->activeSubscription;
        $newSubscription = Subscription::findOrFail($newSubscriptionId);

        // Check if vendor has an active subscription
        if (!$currentSubscription) {
            return [
                'success' => false,
                'message' => 'No active subscription found. Please purchase a subscription first.',
                'code' => 400,
            ];
        }

        $currentEndDate = Carbon::parse($currentSubscription->end_date);
        $today = Carbon::now();

        if ($today->greaterThanOrEqualTo($currentEndDate)) {
            // Scenario 1: Plan expired or expiring today - simple upgrade after expiry
            $upgradedSubscription = $this->simpleUpgrade($vendor, $currentSubscription, $newSubscription);
        } else {
            // Scenario 2: Mid-plan upgrade with prorated calculation
            $upgradedSubscription = $this->midPlanUpgrade($vendor, $currentSubscription, $newSubscription);
        }

        $vendorSubscription = VendorSubscription::where('subscription_id', $newSubscriptionId)
            ->where('vendor_id', auth()->id())
            ->first();

        // Send invoice email with GST included
        if ($vendor->email) {
            Mail::to($vendor->email)->send(new SubscriptionInvoiceMail(
                $vendor,
                $vendorSubscription,
                $newSubscription,
                $upgradedSubscription['data']['new_plan_starts'],
                $upgradedSubscription['data']['new_plan_expires'],
                $upgradedSubscription,
                $upgradedSubscription['data']['amount_to_pay'] ?? $upgradedSubscription['data']['payment_calculation']['amount_to_pay']
            ));
        }

        return $upgradedSubscription;
    }

    /**
     * Scenario 1: Upgrade after current plan expires
     * No proration, new plan starts after expiry
     */
    private function simpleUpgrade(Vendor $vendor, VendorSubscription $currentSub, Subscription $newSub): array
    {
        $newStartDate = Carbon::parse($currentSub->end_date)->addDay();
        $timePeriodDays = $this->getTimePeriodDays($newSub->time_period);
        $newEndDate = $newStartDate->copy()->addDays($timePeriodDays);

        // Update the existing vendor subscription entry instead of creating a new one
        $currentSub->update([
            'subscription_id' => $newSub->id,
            'status' => 0,
            'start_date' => $newStartDate->format('Y-m-d'),
            'end_date' => $newEndDate->format('Y-m-d'),
            'payment_transaction_id' => 'PENDING_' . time(),
        ]);

        $currentSub->refresh();

        return [
            'success' => true,
            'message' => 'Subscription upgraded successfully! New plan will activate after current plan expires.',
            'code' => 200,
            'subscription' => $currentSub,
            'data' => [
                'upgrade_type' => 'simple',
                'current_plan_expires' => $currentSub->end_date,
                'new_plan_starts' => $newStartDate->format('Y-m-d'),
                'new_plan_expires' => $newEndDate->format('Y-m-d'),
                'new_subscription_name' => $newSub->name,
                'new_subscription_price' => $newSub->price,
                'amount_to_pay' => $newSub->price,
                'gst_included' => true,
            ],
        ];
    }

    /**
     * Scenario 2: Upgrade during active period with prorated amount
     * Calculate remaining value, reverse GST, carry forward base amount, apply new GST
     */
    private function midPlanUpgrade(Vendor $vendor, VendorSubscription $currentSub, Subscription $newSub): array
    {
        $currentStartDate = Carbon::parse($currentSub->start_date);
        $currentEndDate = Carbon::parse($currentSub->end_date);
        $today = Carbon::now();

        // Calculate remaining days in current plan
        $totalDays = $currentStartDate->diffInDays($currentEndDate);
        $usedDays = $currentStartDate->diffInDays($today);
        $remainingDays = $totalDays - $usedDays;

        // Get current subscription details
        $currentSubscription = $currentSub->subscription;
        $currentPrice = $currentSubscription->price;

        // Assume GST rate (configure as needed)
        $gstRate = 0.18; // 18% GST

        // Calculate remaining value with GST reverse
        $amountWithGst = $currentPrice;
        $gstAmount = $amountWithGst / (1 + $gstRate) * $gstRate;
        $baseAmount = $amountWithGst - $gstAmount;

        // Prorate remaining base amount
        $dailyBaseAmount = $baseAmount / $totalDays;
        $proratedBaseAmount = $dailyBaseAmount * $remainingDays;

        // Get new subscription details
        $newPrice = $newSub->price;
        $newGstAmount = $newPrice * $gstRate;
        $newBaseAmount = $newPrice - $newGstAmount;

        // Calculate amount to pay for new plan
        $amountToPay = $newPrice - $proratedBaseAmount;

        // Create new subscription
        $timePeriodDays = $this->getTimePeriodDays($newSub->time_period);
        $newStartDate = $today;
        $newEndDate = $newStartDate->copy()->addDays($timePeriodDays);

        // Update the existing vendor subscription entry to the new subscription
        $currentSub->update([
            'subscription_id' => $newSub->id,
            'status' => 1,
            'start_date' => $newStartDate->format('Y-m-d'),
            'end_date' => $newEndDate->format('Y-m-d'),
            'payment_transaction_id' => 'PENDING_' . time(),
        ]);

        $currentSub->refresh();

        // Soft delete or mark old subscription as inactive if desired
        // $currentSub->update(['status' => 0]);

        return [
            'success' => true,
            'message' => 'Subscription upgraded with prorated calculation.',
            'code' => 200,
            'subscription' => $currentSub,
            'data' => [
                'upgrade_type' => 'mid_plan',
                'current_plan_remaining_days' => $remainingDays,
                'current_plan_details' => [
                    'name' => $currentSubscription->name,
                    'original_price' => $currentPrice,
                    'gst_amount' => round($gstAmount, 2),
                    'base_amount' => round($baseAmount, 2),
                ],
                'proration_details' => [
                    'daily_base_amount' => round($dailyBaseAmount, 2),
                    'prorated_base_amount_for_remaining_days' => round($proratedBaseAmount, 2),
                    'gst_reversed' => round($gstAmount, 2),
                ],
                'new_plan_details' => [
                    'name' => $newSub->name,
                    'price' => $newPrice,
                    'gst_amount' => round($newGstAmount, 2),
                    'base_amount' => round($newBaseAmount, 2),
                ],
                'payment_calculation' => [
                    'new_plan_price' => $newPrice,
                    'carried_forward_base_amount' => round($proratedBaseAmount, 2),
                    'amount_to_pay' => round($amountToPay, 2),
                ],
                'new_plan_starts' => $newStartDate->format('Y-m-d H:i:s'),
                'new_plan_expires' => $newEndDate->format('Y-m-d'),
            ],
        ];
    }

    /**
     * Convert time period string to days
     */
    private function getTimePeriodDays(string $timePeriod): int
    {
        return match ($timePeriod) {
            'monthly' => 30,
            'quaterly' => 90,
            'quarterly_6months' => 180,
            'annually' => 365,
            default => 30,
        };
    }
}
