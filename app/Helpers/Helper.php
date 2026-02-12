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
            $body = $payload;
            $body['message'] = $payload['message'] ?? $master->description;
            if ($notifiable->device_token) {
                $fcmResult = app(\App\Services\FCMNotificationService::class)
                    ->sendToDevice($notifiable->device_token, $master->title, $master->description, $payload);
            }

            // Pass payload so notification data can include entity ids/types
            $notifiable->notify(new GenericUserNotification($master->title, $master->description, $fcmResult, $payload));
        }
    }

    public static function numberToWords($num)
    {
        $num = round($num);

        // Arrays for ones, tens, hundreds, etc.
        $ones = [
            0 => 'Zero',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine'
        ];

        $tens = [
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen'
        ];

        $hundreds = [
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Forty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety'
        ];

        // For numbers less than 10
        if ($num < 10) {
            return $ones[$num];
        }
        // For numbers between 10 and 19
        elseif ($num < 20) {
            return $tens[$num];
        }
        // For numbers between 20 and 99
        elseif ($num < 100) {
            $ten = floor($num / 10) * 10;
            $one = $num % 10;
            return $hundreds[$ten] . ($one ? ' ' . $ones[$one] : '');
        }
        // For numbers between 100 and 999
        elseif ($num < 1000) {
            $hundred = floor($num / 100);
            $remainder = $num % 100;
            return $ones[$hundred] . ' Hundred' . ($remainder ? ' ' . self::numberToWords($remainder) : '');
        }
        // For numbers between 1000 and 999,999 (up to 999,999)
        elseif ($num < 1000000) {
            $thousand = floor($num / 1000);
            $remainder = $num % 1000;
            return self::numberToWords($thousand) . ' Thousand' . ($remainder ? ' ' . self::numberToWords($remainder) : '');
        }

        // If the number is larger than 999,999
        return 'Number too large';
    }
}