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
        'event_added'               => 'New Event Added',
        'event_approved'            => 'Event Approved',
        'event_rejected'            => 'Event Rejected',
        'event_start'               => 'Event Started',
        'campaign_added'            => 'New Campaign Added',
        'campaign_approved'         => 'Campaign Approved',
        'campaign_rejected'         => 'Campaign Rejected',
        'campaign_participants'     => 'Campaign Participants Joined',
        'campaign_register'         => 'Campaign Registration',
        'offer_avail'               => 'Offer Avail',
        'offer_redeemed'            => 'Offer Redeemed',
        'offer_redeemed_to_vendor'  => 'Offer Redeemed',
        'offer_expiry'              => 'Offer Expiry',
        'offer_added'               => 'Offer Added',
        'offer_approved'            => 'Offer Approved',
        'offer_rejected'            => 'Offer Rejected',
        'contest_approved'          => 'Contest Approved',
        'contest_rejected'          => 'Contest Rejected',
        'contest_registeration'     => 'Contest Registeration',
        'contest_submission'        => 'Contest Participated',
        'contest_positions'         => 'Contest Position',
        'contest_winners'           => 'Contest Winner',
        'favorite_added'            => 'Added to Favorites',
        'favorite_removed'          => 'Removed from Favorites',
        'subscription_expired'      => 'Subscription Expired',
        'ads_subscription_expired'  => 'Ads Subscription Expired',
        'rating_review'             => 'Rating and Review Received',
        'vendor_approved'           => 'Vendor Approved',
        'vendor_rejected'           => 'Vendor Rejected',
        'mail_to_user'              => 'Message Sent from Admin',
    ];

    public static function getTypes(): array
    {
        return self::$types;
    }
}