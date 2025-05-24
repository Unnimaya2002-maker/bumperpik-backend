<?php

namespace App\Services;

use App\Models\Vendor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;

class VendorAuthService
{
    public function create(array $data): Vendor
    {
        if (isset($data['gst_certificate']) && $data['gst_certificate'] instanceof UploadedFile) {
            $data['gst_certificate'] = $data['gst_certificate']->store('gst-certificates', 'public');
        }

        return Vendor::updateOrCreate(
            ['phone_number' => $data['phone_number']],
            $data
        );
    }

    public function sendOtp(string $phone): bool
    {
        $vendor = Vendor::firstOrCreate(['phone_number' => $phone]);

        $otp = '1234';
        Cache::put("otp_{$phone}", $otp, now()->addMinutes(5));

        return !empty($vendor->email);
    }

    public function verifyOtp(string $phone, string $otp): array
    {
        $cachedOtp = Cache::get("otp_{$phone}");

        if (!$cachedOtp || $cachedOtp !== $otp) {
            return ['success' => false, 'message' => 'Invalid or expired OTP'];
        }

        $vendor = Vendor::where('phone_number', $phone)->first();

        $isRegistered = !empty($vendor->email);

        if (!$isRegistered) {
            return [
                'success' => true,
                'is_registered' => 0,
            ];
        }

        $vendor = Vendor::where('phone_number', $phone)->first();

        $token = auth('vendor')->login($vendor);

        return [
            'success' => true,
            'vendor' => $vendor,
            'token' => $token,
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

    public function selectSubscription($vendor, $subscriptionId)
    {
        $vendor->subscription_id = $subscriptionId;
        $vendor->save();

        return $vendor;
    }

    public function updateProfile($vendor, array $data)
    {
        $vendor->update($data);
        return $vendor;
    }
}