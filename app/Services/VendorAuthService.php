<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\Vendor;
use App\Models\VendorSubscription;
use App\Models\AdsPackage;
use App\Models\SubscribeAdsSubscriptions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class VendorAuthService
{
    public function create(array $data): Vendor
    {
        if (isset($data['gst_certificate']) && $data['gst_certificate'] instanceof UploadedFile) {
            $path = $data['gst_certificate']->store('gst-certificates', 's3');
            $data['gst_certificate'] = Storage::disk('s3')->url($path);
        }

        return Vendor::updateOrCreate(
            ['id' => $data['vendor_id']],
            $data
        );
    }

    public function sendOtp(string $phone): array
    {
        $vendor = Vendor::firstOrCreate(['phone_number' => $phone]);

        $otp = '1234';
        Cache::put("otp_{$phone}", $otp, now()->addMinutes(5));

        $isRegistered = !empty($vendor->establishment_name);
        $isApproved = strtolower($vendor->approval) === 'accepted' ? 1 : 0;

        return [
            'success' => true,
            'is_registered' => $isRegistered ? 1 : 0,
            'is_approved' => $isApproved,
        ];
    }

    public function verifyOtp(string $phone, string $otp): array
    {
        $cachedOtp = Cache::get("otp_{$phone}");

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

    public function resendOtp(string $phone): array
    {
        if (cache()->has("otp_{$phone}")) {
            return [
                'success' => false,
                'message' => 'OTP is still valid. Please wait for it to expire.',
            ];
        }

        Vendor::firstOrCreate(['phone_number' => $phone]);

        $otp = '1234'; // static again for now
        cache()->put("otp_{$phone}", $otp, now()->addMinutes(5));

        return [
            'success' => true,
            'message' => 'OTP resent successfully!'
        ];
    }

    public function selectSubscription($vendor, $data)
    {
        $subscription = Subscription::find($data['subscription_id']);
        $activeSubscription = $vendor->activeSubscription;
        $startDate = Carbon::today();
        if ($activeSubscription &&
            Carbon::parse($activeSubscription->end_date) >= $startDate &&
            ($activeSubscription->subscription->time_period !== $subscription->time_period ||
            Carbon::parse($activeSubscription->start_date) < $startDate))
        {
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

        VendorSubscription::updateOrCreate(
            [
                'vendor_id' => $vendor->id,
            ],
            [
                'subscription_id' => $subscription->id,
                'payment_transaction_id' => $data['payment_transaction_id'] ?? null,
                'status' => $data['status'] ?? 0,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ]
        );

        return $vendor;
    }

    public function updateProfile($vendor, array $data)
    {
        $vendor->update($data);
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

        $adsSubscription = SubscribeAdsSubscriptions::where('vendor_id', $vendor->id)
            ->where('ads_subscription_id', $data['ads_subscription_id'])
            ->first();

        if (!$adsSubscription) {
            SubscribeAdsSubscriptions::create([
                'vendor_id' => $vendor->id,
                'ads_subscription_id' => $data['ads_subscription_id'],
                'status' => 'active',
                'payment_transaction_id' => $data['payment_transaction_id'] ?? null,
                'start_date' => now(),
                'end_date' => now()->addDays( $durationDays), // Example duration
            ]);
        } else {
            $adsSubscription->update(['status' => 'active']);
        }

        return $vendor;
    }
}
