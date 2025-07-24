<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterNotification extends Model
{
    protected $fillable = ['type', 'title', 'description'];

    public static array $types = [
        'otp_success'               => 'OTP Verified',
        'otp_failed'                => 'OTP Verification Failed',
        'registration_success'      => 'Registration Successful',
        'payment_success'           => 'Payment Successful',
        'payment_failed'            => 'Payment Failed',
        'event_start'               => 'Event Started',
        'campaign_participants'     => 'Campaign Participants Joined',
        'offer_available'           => 'Offer Available',
        'offer_redeemed'            => 'Offer Redeemed',
        'offer_expired'             => 'Offer Expired',
        'offer_added'               => 'Offer Added',
        'offer_approved'            => 'Offer Approved',
        'offer_rejected'            => 'Offer Rejected',
        'favorite_added'            => 'Added to Favorites',
        'favorite_removed'          => 'Removed from Favorites',
        'subscription_expired'      => 'Subscription Expired',
        'ads_subscription_expired'  => 'Ads Subscription Expired',
        'rating_review'             => 'Rating and Review Received',
        'vendor_approved'           => 'Vendor Approved',
        'vendor_rejected'           => 'Vendor Rejected',
        'mail_to_admin'             => 'Message Sent to Admin',
    ];

    public static function getTypes(): array
    {
        return self::$types;
    }
}