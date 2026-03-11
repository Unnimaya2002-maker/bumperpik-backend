<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\Cache;
use Laravel\Socialite\Facades\Socialite;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Services\SmsService;

class CustomerAuthService
{
    public function sendOtp(string $phone)
    {
        Customer::firstOrCreate(['phone_number' => $phone]);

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

        return [
            'success' => true,
        ];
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

    public function deviceTokenUpdate($data): Customer
    {

        $customer = Customer::find($data['customer_id']);
        $customer->device_token = $data['device_token'];
        $customer->save();

        return $customer;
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
            'message' => 'OTP resent successfully!'
        ];
    }

    public function handleGoogleLogin($email): array
    {
        $customer = Customer::firstOrCreate(['email' => $email]);

        $token = auth('customer')->login($customer);

        return [
            'success' => true,
            'customer' => $customer,
            'token' => $token
        ];
    }

    public function updateProfile($customer, array $data)
    {
        $customer->update($data);
        return $customer;
    }

    public function getCounts(Customer $customer): array
    {
        $favoritesCount = $customer->favouritePromotions()->whereHas('promotion', function ($q) {
            $q->whereNull('deleted_at');
        })->count();
        $cartItemsCount = $customer->cart_offers()->whereHas('promotion', function ($q) {
            $q->whereNull('deleted_at');
        })->count();
        $notificationCount = $customer->notifications()->count();

        return [
            'favorites_count' => $favoritesCount,
            'cart_items_count' => $cartItemsCount,
            'notification_count' => $notificationCount,
        ];
    }
}
