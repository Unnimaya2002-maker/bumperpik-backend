<?php

namespace App\Services;

use App\Mail\SubscriptionInvoiceMail;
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

class VendorAuthService
{
    public function create(array $data): Vendor
    {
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

        return Vendor::updateOrCreate(
            ['id' => $data['vendor_id']],
            $data
        );
    }

        public function sendOtp(string $phone): array
        {
            $vendor = Vendor::firstOrCreate(['phone_number' => $phone]);

            $otp = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
            Cache::put("otp_{$phone}", $otp, now()->addMinutes(5));

            // $smsSent = $this->sendSms(
            //     phone: $phone,
            //     otp: $otp,
            // );

            // if (!$smsSent) {
            //     return ['success' => false, 'message' => 'Failed to send OTP'];
            // }

            $isRegistered = !empty($vendor->establishment_name);
            $isApproved = strtolower($vendor->approval) === 'accepted' ? 1 : 0;

            return [
                'success' => true,
                'is_registered' => $isRegistered ? 1 : 0,
                'is_approved' => $isApproved,
            ];
        }

       /* private function sendSms(string $phone, string $message): bool
        {
            $apiUrl = 'https://bulksmsapi.vispl.in/fe/api/v1/send';

            $params = [
                'username'    => env('SMS_API_USERNAME'),
                'password'    => env('SMS_API_PASSWORD'),
                'unicode'     => '0', // use 0 or 1, not 'false'
                'from'        => 'BMPRPK', // your approved Sender ID
                'to'          => $phone,
                'text'        => $message, // must match DLT template
                'templateId'  => env('SMS_OTP_TEMPLATE_ID'), // = 1707175550833216358
                // 'contentId'   => env('SMS_DLT_CONTENT_ID'), // try "contentId" instead of "dltContentId"
            ];

            try {
                $response = Http::get($apiUrl, $params);

                $responseData = $response->body();
                \Log::info("SMS API Response: " . $responseData);
                dd($responseData);
                // VISPL response doesn't return JSON, it's a pipe/hash separated string
                return str_contains($responseData, 'SUBMIT_ACCEPTED');
            } catch (\Exception $e) {
                \Log::error("SMS sending failed: " . $e->getMessage());
                return false;
            }
        }*/
       private function sendSms(string $phone, string $otp): bool
        {
            $apiUrl = 'https://bulksmsapi.vispl.in/fe/api/v1/send';

            // EXACT template with OTP filled
            $message = "Your OTP is 8014. Use this to verify your mobile number on Bumperpick.";

            $params = [
                'username'     => env('SMS_API_USERNAME'),
                'password'     => env('SMS_API_PASSWORD'),
                'unicode'      => 'false', // must be "true" or "false"
                'from'         => 'BMPRPK', // approved Sender ID
                'to'           => "919205209548", // with country code
                'text'         => $message, // DO NOT urlencode manually
                'templateId'   => env('SMS_OTP_TEMPLATE_ID'),  // 1707175550833216358
                'dltContentId' => env('SMS_DLT_CONTENT_ID'),  // 1707175550833216358
            ];

            try {
                $response = Http::get($apiUrl . '?' . http_build_query($params));
                $responseBody = $response->body();

                \Log::info("SMS API Response: " . $responseBody);

                // Successful response will look like:
                // {"transactionId":27547042,"state":"SUBMIT_ACCEPTED","description":"Message submitted successfully","pdu":1}
                $responseData = json_decode($responseBody, true);

                return ($responseData['state'] ?? '') === 'SUBMIT_ACCEPTED';
            } catch (\Exception $e) {
                \Log::error("SMS sending failed: " . $e->getMessage());
                return false;
            }
        }


    public function verifyOtp(string $phone, string $otp): array
    {
        //$cachedOtp = Cache::get("otp_{$phone}");
        $cachedOtp = '1234';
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

    public function deviceTokenUpdate($data): Vendor{

        $vendor = Vendor::find($data['vendor_id']);
        $vendor->device_token = $data['device_token'];
        $vendor->save();

        return $vendor;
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
            ]
        );
        if ($vendor->email) {
            Mail::to($vendor->email)->send(new SubscriptionInvoiceMail(
                $vendor, $vendorSubscription, $subscription, $startDate, $endDate, $data
            ));
        }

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

        $adsSubscription = SubscribeAdsSubscription::where('vendor_id', $vendor->id)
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
            ->where('approval', 'Accepted')
            ->where('type', 'offer')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', $now)
            ->count();

        $availedOffersCount = CartPromotion::where('status', 1)
            ->whereHas('promotion', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
                $q->where('approval', 'Accepted');
                $q->where('type', 'offer');
            })
            ->count();

        $activeCampaignsCount = Campaign::where('vendor_id', $vendorId)
            ->where('approval', 'approved')
            ->whereDate('start_date', '<=', $now)
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $now);
            })
            ->count();

        $expiredCampaignsCount = Campaign::where('vendor_id', $vendorId)
            ->where('approval', 'approved')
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
            ->where('approval', 'approved')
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
            'active_campaigns_count' => $activeCampaignsCount,
            'expired_campaigns_count' => $expiredCampaignsCount,
            'active_events_count' => $activeEventsCount,
            'expired_events_count' => $expiredEventsCount,
            'active_ads_count' => $activeAdsCount,
            'expired_ads_count' => $expiredAdsCount,
        ];
    }
}
