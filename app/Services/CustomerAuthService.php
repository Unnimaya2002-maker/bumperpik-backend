<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\Cache;
use Laravel\Socialite\Facades\Socialite;
use Tymon\JWTAuth\Facades\JWTAuth;

class CustomerAuthService
{
    public function sendOtp(string $phone): void
    {
        Customer::firstOrCreate(['phone_number' => $phone]);

        $otp = '1234';
        Cache::put("otp_{$phone}", $otp, now()->addMinutes(5));
    }

    public function verifyOtp(string $phone, string $otp): array
    {
        $cachedOtp = Cache::get("otp_{$phone}");

        if (!$cachedOtp || $cachedOtp !== $otp) {
            return ['success' => false, 'message' => 'Invalid or expired OTP'];
        }

        $customer = Customer::where('phone_number', $phone)->first();

        if (!$customer) {
            return ['success' => false, 'message' => 'Customer not found'];
        }

        if (!$customer) {
            return ['success' => false, 'message' => 'Customer not found'];
        }

        $token = auth('customer')->login($customer);

        return [
            'success' => true,
            'customer' => $customer,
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

        Customer::firstOrCreate(['phone_number' => $phone]);

        $otp = '1234'; // static again for now
        cache()->put("otp_{$phone}", $otp, now()->addMinutes(5));

        return [
            'success' => true,
            'message' => 'OTP resent successfully!'
        ];
    }

    public function handleGoogleLogin(): array
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $customer = Customer::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                ['phone_number' => null]
            );

            $token = auth('customer')->login($customer);

            return [
                'success' => true,
                'customer' => $customer,
                'token' => $token
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Google login failed',
                'error' => $e->getMessage()
            ];
        }
    }
}