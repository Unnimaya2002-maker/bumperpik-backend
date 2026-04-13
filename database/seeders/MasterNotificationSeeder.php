<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\MasterNotification;
use Illuminate\Database\Seeder;

class MasterNotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notifications = [
            ['type' => 'otp_success', 'title' => 'OTP Verified', 'description' => 'Your OTP has been verified successfully.'],
            ['type' => 'otp_failed', 'title' => 'OTP Verification Failed', 'description' => 'Invalid OTP entered.'],
            ['type' => 'registration_success', 'title' => 'Registration Complete', 'description' => 'Welcome! Your account has been created.'],
            ['type' => 'payment_success', 'title' => 'Payment Successful', 'description' => 'Your payment was processed successfully.'],
            ['type' => 'payment_failed', 'title' => 'Payment Failed', 'description' => 'There was an issue processing your payment.'],
            ['type' => 'event_added', 'title' => 'New Event Added', 'description' => 'A new event has been added.'],
            ['type' => 'event_approved', 'title' => 'Event Approved', 'description' => 'Your event has been approved.'],
            ['type' => 'event_rejected', 'title' => 'Event Rejected', 'description' => 'Your event has been rejected.'],
            ['type' => 'event_start', 'title' => 'Event Started', 'description' => 'An event you joined has just started.'],
            ['type' => 'campaign_added', 'title' => 'New Campaign Added', 'description' => 'A new campaign has been added.'],
            ['type' => 'campaign_approved', 'title' => 'Campaign Approved', 'description' => 'Your campaign has been approved.'],
            ['type' => 'campaign_rejected', 'title' => 'Campaign Rejected', 'description' => 'Your campaign has been rejected.'],
            ['type' => 'campaign_participants', 'title' => 'Campaign Participation', 'description' => 'You’ve successfully joined the campaign.'],
            ['type' => 'campaign_register', 'title' => 'Campaign Registration', 'description' => 'You’ve successfully joined the campaign.'],
            ['type' => 'offer_avail', 'title' => 'New Offer Avail', 'description' => 'A new offer is now available for you.'],
            ['type' => 'offer_redeemed', 'title' => 'Offer Redeemed', 'description' => 'You have successfully redeemed the offer.'],
            ['type' => 'offer_redeemed_to_vendor', 'title' => 'Offer Redeemed', 'description' => 'Avail offer redeemed by customer successfully.'],
            ['type' => 'offer_expiry', 'title' => 'Offer Expiry', 'description' => 'This offer is no longer available.'],
            ['type' => 'offer_added', 'title' => 'New Offer Added', 'description' => 'A new offer has been added.'],
            ['type' => 'offer_approved', 'title' => 'Offer Approved', 'description' => 'Your offer has been approved.'],
            ['type' => 'offer_rejected', 'title' => 'Offer Rejected', 'description' => 'Your offer was rejected.'],
            ['type' => 'contest_added', 'title' => 'Contest Added', 'description' => 'A new contest has been added.'],
            ['type' => 'contest_approved', 'title' => 'Contest Approved', 'description' => 'Your contest was approved.'],
            ['type' => 'contest_rejected', 'title' => 'Contest Rejected', 'description' => 'Your contest was rejected.'],
            ['type' => 'contest_registeration', 'title' => 'Contest Registeration', 'description' => 'New customer registered in the contest.'],
            ['type' => 'contest_submission', 'title' => 'Contest Participated', 'description' => 'New customer participated in the contest.'],
            ['type' => 'contest_positions', 'title' => 'Contest Results', 'description' => 'Contest winners announced successfully.'],
            ['type' => 'contest_winners', 'title' => 'Contest Winner', 'description' => 'You are selected as a winner for this contest.'],
            ['type' => 'favorite_added', 'title' => 'Added to Favorites', 'description' => 'Item was added to your favorites.'],
            ['type' => 'favorite_removed', 'title' => 'Removed from Favorites', 'description' => 'Item was removed from your favorites.'],
            ['type' => 'subscription_expired', 'title' => 'Subscription Expired', 'description' => 'Your subscription has ended.'],
            ['type' => 'ads_subscription_expired', 'title' => 'Ads Subscription Expired', 'description' => 'Your ads subscription has expired.'],
            ['type' => 'ad_approved', 'title' => 'Ad Approved', 'description' => 'Your ad has been approved.'],
            ['type' => 'ad_rejected', 'title' => 'Ad Rejected', 'description' => 'Your ad was rejected.'],
            ['type' => 'rating_review', 'title' => 'New Rating/Review', 'description' => 'You have received a new review.'],
            ['type' => 'vendor_approved', 'title' => 'Vendor Approved', 'description' => 'Your vendor account has been approved.'],
            ['type' => 'vendor_rejected', 'title' => 'Vendor Rejected', 'description' => 'Your vendor account has been rejected.'],
            ['type' => 'mail_to_user', 'title' => 'Admin Notified', 'description' => 'A new message was received from the admin.'],
            ['type' => 'ticket_closed', 'title' => 'Ticket Closed', 'description' => 'Admin closed your ticket.'],
            ['type' => 'offers_redeem_reminder', 'title' => 'Offers Redeem Reminder', 'description' => 'You have pending offers to redeem!'],
            ['type' => 'complaint_reply', 'title' => 'Complaint Reply', 'description' => 'You have received admin response against your complaint.'],
        ];

        foreach ($notifications as $notification) {
            MasterNotification::updateOrCreate(
                ['type' => $notification['type']],
                $notification
            );
        }
    }
}
