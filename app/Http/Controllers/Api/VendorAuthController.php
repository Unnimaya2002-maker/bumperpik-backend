<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\GoogleAuthRequest;
use App\Http\Requests\StoreVendorProfileRequest;
use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\VendorDeviceTokenRequest;
use App\Http\Requests\VendorResendOtpRequest;
use App\Http\Requests\VendorSelectSubscriptionRequest;
use App\Http\Requests\VendorSendOtpRequest;
use App\Http\Requests\VendorVerifyOtpRequest;
use App\Http\Resources\VendorDetailsResource;
use App\Http\Resources\VendorLoginResource;
use App\Http\Resources\VendorRegisterResource;
use App\Http\Requests\VendorSelectAdsSubscriptionRequest;
use App\Http\Requests\UpgradeSubscriptionRequest;
use App\Http\Resources\SubscriptionUpgradeResource;
use App\Services\VendorAuthService;

use Tymon\JWTAuth\Facades\JWTAuth;

class VendorAuthController extends Controller
{
    protected $vendorAuthService;

    public function __construct(VendorAuthService $vendorAuthService)
    {
        $this->vendorAuthService = $vendorAuthService;
    }

    public function store(StoreVendorRequest $request)
    {
        $vendor = $this->vendorAuthService->create($request->validated());

        $token = auth('vendor')->login($vendor);

        return (new VendorRegisterResource($vendor))
            ->additional([
                'code' => 201,
                'message' => 'Vendor added successfully!',
                'is_registered' => 1,
                'is_approved' => 0,
                'meta' => [
                    'token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => auth('vendor')->factory()->getTTL() * 60
                ]
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function sendOtp(VendorSendOtpRequest $request)
    {
        $result = $this->vendorAuthService->sendOtp($request->phone_number);

        if ($result['success'] === false) {
            return response()->json([
                'code' => $result['code'],
                'message' => $result['message'],
            ], $result['code']);
        }

        return response()->json([
            'code' => 200,
            'is_registered' => $result['is_registered'],
            'is_approved' => $result['is_approved'],
            'message' => 'OTP sent successfully!',
            'otp' => $result['otp'],
        ]);
    }

    public function verifyOtp(VendorVerifyOtpRequest $request)
    {
        if ($request->otp == '1234') {
            $vendor = \App\Models\Vendor::where('phone_number', $request->phone_number)->first();
            if (!$vendor) {
                return response()->json([
                    'code' => 404,
                    'message' => 'Customer not found.'
                ], 404);
            }
            $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($vendor);
            // Helper::sendMasterNotification($customer, 'otp_success');
            return (new VendorLoginResource($vendor))->additional([
                'code' => 200,
                'message' => 'Login successful (test OTP)',
                'meta' => [
                    'token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => auth('customer')->factory()->getTTL() * 60,
                ]
            ]);
        }

        $result = $this->vendorAuthService->verifyOtp($request->phone_number, $request->otp);

        if (!$result['success']) {

            return response()->json([
                'code' => 422,
                'message' => $result['message']
            ], 422);
        }

        // Helper::sendMasterNotification($result['vendor'], 'otp_success');

        return (new VendorLoginResource($result['vendor'], $result['is_registered']))->additional([
            'code' => 200,
            'message' => 'Login successful',
            'is_registered' => $result['is_registered'],
            'is_approved' => $result['is_approved'],
            'meta' => [
                'token' => $result['token'],
                'token_type' => 'bearer',
                'expires_in' => auth('vendor')->factory()->getTTL() * 60,
            ]
        ]);
    }

    public function deviceTokenUpdate(VendorDeviceTokenRequest $request)
    {
        $vendor = $this->vendorAuthService->deviceTokenUpdate($request->validated());

        return (new VendorDetailsResource($vendor))->additional([
            'code' => 200,
            'message' => 'Device token updated successfully'
        ]);
    }

    public function resendOtp(VendorResendOtpRequest $request)
    {
        $result = $this->vendorAuthService->resendOtp($request->phone_number);

        if (!$result['success']) {
            return response()->json([
                'code' => 429,
                'message' => $result['message']
            ], 429);
        }

        return response()->json([
            'code' => 200,
            'message' => $result['message']
        ]);
    }

    public function selectSubscription(VendorSelectSubscriptionRequest $request)
    {
        $vendor = auth('vendor')->user();

        $this->vendorAuthService->selectSubscription($vendor, $request->validated());
        Helper::sendMasterNotification($vendor, 'payment_success');

        return (new VendorDetailsResource($vendor))->additional([
            'code' => 200,
            'message' => 'Subscription selected successfully'
        ]);
    }

    public function registrationConfirm(StoreVendorProfileRequest $request)
    {
        $vendor = auth('vendor')->user();
        $vendor = $this->vendorAuthService->updateProfile($vendor, $request->validated());
        Helper::sendMasterNotification($vendor, 'registration_success');
        auth('vendor')->logout();

        return (new VendorDetailsResource($vendor))->additional([
            'code' => 200,
            'message' => 'Vendor Registration has been completed successfully!'
        ]);
    }

    public function authGoogle(GoogleAuthRequest $request){

        $result = $this->vendorAuthService->handleGoogleLogin($request->email);

        return (new VendorLoginResource($result['vendor'], $result['is_registered']))->additional([
            'code' => 200,
            'message' => 'Login successfully with Google.',
            'is_registered' => $result['is_registered'],
            'is_approved' => $result['is_approved'],
            'meta' => [
                'token' => $result['token'],
                'token_type' => 'bearer',
                'expires_in' => auth('vendor')->factory()->getTTL() * 60,
            ]
        ]);
    }

    public function refresh()
    {
        $expiredToken = JWTAuth::getToken();
        $newToken = auth('vendor')->refresh($expiredToken);
        $vendor = auth('vendor')->setToken($newToken)->user();

        if (!$vendor) {
            return response()->json([
                'code' => 401,
                'message' => 'Vendor not found or token invalid.',
            ], 401);
        }

        $isRegistered = !empty($vendor->establishment_name) ? 1 : 0;
        $isApproved = strtolower($vendor->approval) === 'accepted' ? 1 : 0;

        return (new VendorLoginResource($vendor, $isRegistered))->additional([
            'code' => 200,
            'message' => 'Token refreshed successfully!',
            'is_registered' => $isRegistered,
            'is_approved' => $isApproved,
            'meta' => [
                'token' => $newToken,
                'token_type' => 'bearer',
                'expires_in' => auth('vendor')->factory()->getTTL() * 60,
            ]
        ]);
    }

    public function subscribeAdsSubscription(VendorSelectAdsSubscriptionRequest $request)
    {
        $vendor = auth('vendor')->user();

        $this->vendorAuthService->subscribeAdsSubscription($vendor, $request->validated());

        return (new VendorDetailsResource($vendor))->additional([
            'code' => 200,
            'message' => 'Ads subscription subscribed successfully'
        ]);
    }

    public function vendorDashboard()
    {
        $vendor = auth('vendor')->user();

        // Get dashboard stats from service
        $dashboardStats = $this->vendorAuthService->vendrDashboard($vendor->id);

        return (new VendorDetailsResource($vendor))->additional([
            'code' => 200,
            'message' => 'Vendor dashboard fetched successfully!',
            'dashboard_stats' => $dashboardStats
        ]);
    }

    public function upgradeSubscription(UpgradeSubscriptionRequest $request)
    {
        $vendor = auth('vendor')->user();
        $subscriptionId = $request->validated()['subscription_id'];

        $result = $this->vendorAuthService->upgradeSubscription($vendor, $subscriptionId);

        if (!($result['success'] ?? false)) {
            return response()->json([
                'code' => $result['code'] ?? 400,
                'message' => $result['message'] ?? 'Server error occurred.',
            ], $result['code'] ?? 400);
        }

        return (new SubscriptionUpgradeResource($result['subscription']))->additional([
            'code' => $result['code'] ?? 200,
            'message' => $result['message'] ?? 'Subscription upgraded successfully',
            'calculations' => $result['data'] ?? null
        ]);
    }

    public function getCounts()
    {
        $vendor = auth('vendor')->user();
        $counts = $this->vendorAuthService->getCounts($vendor);

        return response()->json([
            'code' => 200,
            'message' => 'Counts fetched successfully!',
            'data' => $counts
        ]);
    }
}
