<?php

namespace App\Services;

use App\Helpers\Helper;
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
use App\Models\VendrAd;
use App\Models\Campaign;
use App\Models\Event;
use App\Models\CartPromotion;
use Illuminate\Support\Facades\Mail;
use App\Services\SmsService;
use App\Services\AdsPackageService;
use Illuminate\Support\Facades\DB;

class VendorAuthService
{
    protected $adsPackageService;

    public function __construct(AdsPackageService $adsPackageService)
    {
        $this->adsPackageService = $adsPackageService;
    }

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

        // $message = "Your OTP is {$otp}. Use this to verify your mobile number on Bumperpick.";
        // $routeType = 1;
        // $tid = '1707175550833216358';

        // $sms = app(SmsService::class);
        // $result = $sms->send($phone, $message, $routeType, $tid);

        // if (!$result['ok']) {
        //     return [
        //         'success' => false,
        //         'code' => 502,
        //         'message' => $result['error_message'] ?? 'Failed to send OTP. Please try again.',
        //         'provider_code' => $result['error_code'] ?? null,
        //         'provider_http' => $result['status'] ?? null,
        //     ];
        // }

        $isRegistered = !empty($vendor->establishment_name);
        $isApproved = strtolower((string) $vendor->approval) === 'accepted' ? 1 : 0;

        return [
            'success' => true,
            'code' => 200,
            'message' => 'OTP sent successfully.',
            'is_registered' => $isRegistered ? 1 : 0,
            'is_approved' => $isApproved,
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
        return DB::transaction(function () use ($vendor, $data) {
            $invoiceData = [];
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

            $adjustmentAmount = 0;
            $baseAmount = ($subscription->price * 1) - $adjustmentAmount;

            $vendorSubscription = VendorSubscription::Create([
                'vendor_id' => $vendor->id,
                'subscription_id' => $subscription->id,
                'payment_transaction_id' => $data['payment_transaction_id'] ?? null,
                'status' => $data['status'] ?? 0,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ]);


            $invoiceData = [
                'vendor_name' => $vendor->name ?? $vendor->establishment_name ?? $vendor->brand_name ?? 'Customer',
                'vendor_address' => $vendor->establishment_address ?? $vendor->outlet_address ?? null,
                'vendor_gst' => $vendor->gst_number ?? null,
                'vendor_subscription_id' => $vendorSubscription->id,
                'invoice_number' => 'INV-' . str_pad($vendorSubscription->id, 6, '0', STR_PAD_LEFT),
                'start_date' => Carbon::parse($startDate)->format('d/m/Y'),
                'end_date' => Carbon::parse($endDate)->format('d/m/Y'),
                'subscription_name' => $subscription->name ?? 'Silver Plan',
                'qty' => 1,
                'rate' => $subscription->price,
                'adjustment_amount' => $adjustmentAmount,
                'amount' => $baseAmount,
                'cgst_rate' => '9%',
                'cgst_amount' => $baseAmount * 0.09,
                'sgst_rate' => '9%',
                'sgst_amount' => $baseAmount * 0.09,
                'total_gst_amount' => $baseAmount * 0.18,
                'amount_with_gst' => max((int) round($baseAmount + ($baseAmount * 0.18)), 0),
                'amount_with_gst_in_word' => Helper::numberToWords(max((int) round($baseAmount + ($baseAmount * 0.18)), 0)),
            ];

            // Send invoice email with GST included
            if ($vendor->email) {
                Mail::to($vendor->email)->send(new SubscriptionInvoiceMail(
                    $vendor,
                    $invoiceData,
                ));
            }

            return $vendor;
        });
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
        return DB::transaction(function () use ($vendor, $data) {

            $adsPackage = AdsPackage::findOrFail($data['ads_subscription_id']);
            $currentSubscription = SubscribeAdsSubscription::where('vendor_id', $vendor->id)
                ->latest()
                ->first();

            $adjustmentAmount = 0;
            $baseAmount = $adsPackage->price;

            if ($currentSubscription) {
                $currentEndDate = Carbon::parse($currentSubscription->end_date);
                $today = now();

                if ($today->lessThan($currentEndDate)) {
                    $calculations = $this->adsPackageService
                        ->calculateAdsUpgradePrice($vendor, $adsPackage);

                    $adjustmentAmount = $calculations['adjustment_amount'];
                    $baseAmount = max($calculations['amount'], 0);
                }
            }

            $durationDays = (int) ($adsPackage->getFeatureValue('duration_days') ?? 30);

            $startDate = now();
            $endDate = $startDate->copy()->addDays($durationDays);

            SubscribeAdsSubscription::where('vendor_id', $vendor->id)
                ->where('status', 'active')
                ->update(['status' => 'inactive']);

            $vendorSubscription = SubscribeAdsSubscription::create([
                'vendor_id' => $vendor->id,
                'ads_subscription_id' => $adsPackage->id,
                'status' => 'active',
                'payment_transaction_id' => $data['payment_transaction_id'] ?? 'PENDING_' . time(),
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);

            $cgst = round($baseAmount * 0.09, 2);
            $sgst = round($baseAmount * 0.09, 2);
            $totalGst = round($baseAmount * 0.18, 2);
            $totalAmount = round($baseAmount + $totalGst, 2);

            $invoiceData = [
                'vendor_name' => $vendor->name ?? $vendor->establishment_name ?? $vendor->brand_name ?? 'Customer',
                'vendor_address' => $vendor->establishment_address ?? $vendor->outlet_address ?? '',
                'vendor_gst' => $vendor->gst_number ?? '',
                'vendor_subscription_id' => $vendorSubscription->id,
                'invoice_number' => 'ADINV-' . str_pad($vendorSubscription->id, 6, '0', STR_PAD_LEFT),
                'start_date' => $startDate->format('d/m/Y'),
                'end_date' => $endDate->format('d/m/Y'),
                'subscription_name' => $adsPackage->name ?? 'Ads Plan',
                'qty' => 1,
                'rate' => $adsPackage->price,
                'adjustment_amount' => $adjustmentAmount,
                'amount' => $baseAmount,
                'cgst_rate' => '9%',
                'cgst_amount' => $cgst,
                'sgst_rate' => '9%',
                'sgst_amount' => $sgst,
                'total_gst_amount' => $totalGst,
                'amount_with_gst' => $totalAmount,
                'amount_with_gst_in_word' => Helper::numberToWords((int) $totalAmount),
            ];

            if ($vendor->email) {
                Mail::to($vendor->email)
                    ->send(new AdsSubscriptionInvoiceMail($vendor, $invoiceData));
            }

            return $vendor;
        });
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

    public function upgradeSubscription(Vendor $vendor, int $newSubscriptionId)
    {
        return DB::transaction(function () use ($vendor, $newSubscriptionId) {
            $currentSubscription = $vendor->currentSubscription;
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

            // Send invoice email with GST included
            if ($vendor->email) {
                Mail::to($vendor->email)->send(new SubscriptionInvoiceMail(
                    $vendor,
                    $upgradedSubscription['data'],
                ));
            }

            return $upgradedSubscription;
        });
    }

    /**
     * Scenario 1: Upgrade after current plan expires
     * No proration, new plan starts after expiry
     */
    private function simpleUpgrade(Vendor $vendor, VendorSubscription $currentSub, Subscription $newSub)
    {
        $adjustmentAmount = 0;
        $baseAmount = ($newSub->price * 1) - $adjustmentAmount;
        $newStartDate = Carbon::parse($currentSub->end_date)->addDay();
        $timePeriodDays = $this->getTimePeriodDays($newSub->time_period);
        $newEndDate = $newStartDate->copy()->addDays($timePeriodDays);

        $vendor->vendorSubscriptions()
            ->where('status', 1)
            ->update(['status' => 0]);

        $vendorSubscription = VendorSubscription::Create([
            'vendor_id' => $vendor->id,
            'subscription_id' => $newSub->id,
            'payment_transaction_id' => 'PENDING_' . time(),
            'status' => 1,
            'start_date' => $newStartDate->format('Y-m-d'),
            'end_date' => $newEndDate->format('Y-m-d'),
        ]);

        return [
            'upgrade_type' => 'simple',
            'message' => 'Subscription upgraded successfully! New plan will activate after current plan expires.',
            'code' => 200,
            'data' => [
                'vendor_name' => $vendor->name ?? $vendor->establishment_name ?? $vendor->brand_name ?? 'Customer',
                'vendor_address' => $vendor->establishment_address ?? $vendor->outlet_address ?? '',
                'vendor_gst' => $vendor->gst_number ?? '',
                'vendor_subscription_id' => $vendorSubscription->id,
                'invoice_number' => 'INV-' . str_pad($vendorSubscription->id, 6, '0', STR_PAD_LEFT),
                'start_date' => $newStartDate->format('d/m/Y'),
                'end_date' => $newEndDate->format('d/m/Y'),
                'subscription_name' => $newSub->name ?? 'Silver Plan',
                'qty' => 1,
                'rate' => $newSub->price,
                'adjustment_amount' => $adjustmentAmount,
                'amount' => $baseAmount,
                'cgst_rate' => '9%',
                'cgst_amount' => $baseAmount * 0.09,
                'sgst_rate' => '9%',
                'sgst_amount' => $baseAmount * 0.09,
                'total_gst_amount' => $baseAmount * 0.18,
                'amount_with_gst' => max((int) round($baseAmount + ($baseAmount * 0.18)), 0),
                'amount_with_gst_in_word' => Helper::numberToWords(max((int) round($baseAmount + ($baseAmount * 0.18)), 0)),
            ],
        ];
    }

    /**
     * Scenario 2: Upgrade during active period with prorated amount
     * Calculate remaining value, reverse GST, carry forward base amount, apply new GST
     */
    private function midPlanUpgrade(Vendor $vendor, VendorSubscription $currentSub, Subscription $newSub)
    {
        $currentStartDate = Carbon::parse($currentSub->start_date);
        $currentEndDate = Carbon::parse($currentSub->end_date);
        $today = Carbon::now();

        $currentPrice = (float) $currentSub->subscription->price;
        $newPrice = (float) $newSub->price;

        $totalDays = $currentStartDate->diffInDays($currentEndDate);
        $usedDays = $currentStartDate->diffInDays($today);
        $remainingDays = max($totalDays - $usedDays, 0);

        // Old plan daily price
        $oldDailyPrice = $totalDays > 0 ? $currentPrice / $totalDays : 0;

        // Remaining value
        $adjustmentAmount = $oldDailyPrice * $remainingDays;

        // Base payable before GST
        $baseAmount = max($newPrice - $adjustmentAmount, 0);

        // Create new subscription
        $timePeriodDays = $this->getTimePeriodDays($newSub->time_period);
        $newStartDate = $today;
        $newEndDate = $newStartDate->copy()->addDays($timePeriodDays);

        // Update the existing vendor subscription to status off
        $vendor->vendorSubscriptions()
            ->where('status', 1)
            ->update(['status' => 0]);

        $vendorSubscription = VendorSubscription::Create([
            'vendor_id' => $vendor->id,
            'subscription_id' => $newSub->id,
            'payment_transaction_id' => 'PENDING_' . time(),
            'status' => 1,
            'start_date' => $newStartDate->format('Y-m-d'),
            'end_date' => $newEndDate->format('Y-m-d'),
        ]);

        return [
            'success' => true,
            'message' => 'Subscription upgraded with prorated calculation.',
            'code' => 200,
            'data' => [
                'vendor_name' => $vendor->name ?? $vendor->establishment_name ?? $vendor->brand_name ?? 'Customer',
                'vendor_address' => $vendor->establishment_address ?? $vendor->outlet_address ?? '',
                'vendor_gst' => $vendor->gst_number ?? '',
                'vendor_subscription_id' => $vendorSubscription->id,
                'invoice_number' => 'INV-' . str_pad($vendorSubscription->id, 6, '0', STR_PAD_LEFT),
                'start_date' => $newStartDate->format('d/m/Y'),
                'end_date' => $newEndDate->format('d/m/Y'),
                'subscription_name' => $newSub->name ?? 'Silver Plan',
                'qty' => 1,
                'rate' => $newSub->price,
                'adjustment_amount' => $adjustmentAmount,
                'amount' => $baseAmount,
                'cgst_rate' => '9%',
                'cgst_amount' => $baseAmount * 0.09,
                'sgst_rate' => '9%',
                'sgst_amount' => $baseAmount * 0.09,
                'total_gst_amount' => $baseAmount * 0.18,
                'amount_with_gst' => max((int) round($baseAmount + ($baseAmount * 0.18)), 0),
                'amount_with_gst_in_word' => Helper::numberToWords(max((int) round($baseAmount + ($baseAmount * 0.18)), 0)),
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

    public function getCounts(Vendor $vendor): array
    {

        $notificationCount = $vendor->notifications()->count();

        return [

            'notification_count' => $notificationCount,
        ];
    }
}
