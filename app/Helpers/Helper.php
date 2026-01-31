<?php

namespace App\Helpers;

use App\Notifications\GenericUserNotification;
use App\Models\MasterNotification;

class Helper
{
    /**
     * Calculate distance between two lat/lng points using the Haversine formula.
     *
     * @param float $lat1 Customer latitude
     * @param float $lon1 Customer longitude
     * @param float $lat2 Vendor latitude
     * @param float $lon2 Vendor longitude
     * @param string $unit 'K' for kilometers, 'M' for miles, 'N' for nautical miles
     * @return float
     */
    public static function geo_distance($lat1, $lon1, $lat2, $lon2, $unit = 'K')
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +
                cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos(min(max($dist, -1), 1));
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;

        return match (strtoupper($unit)) {
            'K' => $miles * 1.609344,
            'N' => $miles * 0.8684,
            default => $miles,
        };
    }

    public static function sendMasterNotification($notifiable, string $type, array $payload = []): void
    {
        $master = MasterNotification::where('type', $type)->first();
        if ($master && $notifiable) {
            $fcmResult = null;
            // Ensure body includes offer_id and message
            $body = $payload;
            // $body['offer_id'] = $payload['offer_id'] ?? $payload['offerId'] ?? null;
            $body['message'] = $payload['message'] ?? $master->description;

            if ($notifiable->device_token) {
                $fcmResult = app(\App\Services\FCMNotificationService::class)
                    ->sendToDevice($notifiable->device_token, $master->title, $body);
            }

            // Pass body so notification data includes offer id and message
            $notifiable->notify(new GenericUserNotification($master->title, $master->description, $fcmResult, $body));
        }
    }
}
