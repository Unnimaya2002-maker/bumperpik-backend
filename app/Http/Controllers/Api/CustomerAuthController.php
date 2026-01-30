<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerDeviceTokenRequest;
use App\Http\Requests\CustomerSendOtpRequest;
use App\Http\Requests\CustomerVerifyOtpRequest;
use App\Http\Requests\CustomerResendOtpRequest;
use App\Http\Requests\GoogleAuthRequest;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Resources\CustomerResource;
use App\Services\CustomerAuthService;
use Tymon\JWTAuth\Facades\JWTAuth;

class CustomerAuthController extends Controller
{
    protected $service;

    public function __construct(CustomerAuthService $service)
    {
        $this->service = $service;
    }

    public function sendOtp(CustomerSendOtpRequest $request)
    {
        $result = $this->service->sendOtp($request->phone_number);

        if ($result['success'] === false) {
            return response()->json([
                'code' => $result['code'],
                'message' => $result['message'],
            ], $result['code']);
        }

        return response()->json([
            'code' => 200,
            'message' => 'OTP sent successfully!'
        ]);
    }

    public function verifyOtp(CustomerVerifyOtpRequest $request)
    {
        // $result = $this->service->verifyOtp($request->phone_number, $request->otp);

        // if (!$result['success']) {

        //     return response()->json([
        //         'code' => 422,
        //         'message' => $result['message']
        //     ], 422);
        // }

        // Helper::sendMasterNotification($result['customer'], 'otp_success');

        // return (new CustomerResource($result['customer']))->additional([
        //     'code' => 200,
        //     'message' => 'Login successful',
        //     'meta' => [
        //         'token' => $result['token'],
        //         'token_type' => 'bearer',
        //         'expires_in' => auth('customer')->factory()->getTTL() * 60,
        //     ]
        // ]);

        // Allow OTP 1234 for testing
        if ($request->otp == '1234') {
            $customer = \App\Models\Customer::where('phone_number', $request->phone_number)->first();
            if (!$customer) {
                return response()->json([
                    'code' => 404,
                    'message' => 'Customer not found.'
                ], 404);
            }
            $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($customer);
            // Helper::sendMasterNotification($customer, 'otp_success');
            return (new CustomerResource($customer))->additional([
                'code' => 200,
                'message' => 'Login successful (test OTP)',
                'meta' => [
                    'token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => auth('customer')->factory()->getTTL() * 60,
                ]
            ]);
        }

        // Normal OTP verification
        $result = $this->service->verifyOtp($request->phone_number, $request->otp);

        if (!$result['success']) {
            return response()->json([
                'code' => 422,
                'message' => $result['message']
            ], 422);
        }

        // Helper::sendMasterNotification($result['customer'], 'otp_success');

        return (new CustomerResource($result['customer']))->additional([
            'code' => 200,
            'message' => 'Login successful',
            'meta' => [
                'token' => $result['token'],
                'token_type' => 'bearer',
                'expires_in' => auth('customer')->factory()->getTTL() * 60,
            ]
        ]);
    }

    public function deviceTokenUpdate(CustomerDeviceTokenRequest $request)
    {
        $customer = $this->service->deviceTokenUpdate($request->validated());

        return (new CustomerResource($customer))->additional([
            'code' => 200,
            'message' => 'Device token updated successfully'
        ]);
    }

    public function resendOtp(CustomerResendOtpRequest $request)
    {
        $result = $this->service->resendOtp($request->phone_number);

        if (!$result['success']) {
            return response()->json([
                'code' => 429, // Too Many Requests (rate limiting use case)
                'message' => $result['message']
            ], 429);
        }

        return response()->json([
            'code' => 200,
            'message' => $result['message']
        ]);
    }

    public function authGoogle(GoogleAuthRequest $request)
    {
        $result = $this->service->handleGoogleLogin($request->email);

        return (new CustomerResource($result['customer']))->additional([
            'code' => 200,
            'message' => 'Login successful via Google',
            'meta' => [
                'token' => $result['token'],
                'token_type' => 'bearer',
                'expires_in' => auth('customer')->factory()->getTTL() * 60,
            ]
        ]);
    }

    public function refresh()
    {
        $expiredToken = JWTAuth::getToken();
        $newToken = auth('customer')->refresh($expiredToken);
        $customer = auth('customer')->setToken($newToken)->user();

        if (!$customer) {
            return response()->json([
                'code' => 401,
                'message' => 'Customer not found or token invalid.',
            ], 401);
        }

        return (new CustomerResource($customer))->additional([
            'code' => 200,
            'message' => 'Token refreshed successfully!',
            'meta' => [
                'token' => $newToken,
                'token_type' => 'bearer',
                'expires_in' => auth('customer')->factory()->getTTL() * 60,
            ]
        ]);
    }
}
