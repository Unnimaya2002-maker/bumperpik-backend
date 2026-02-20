<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Event;
use App\Helpers\Helper;
use App\Models\Customer;
use App\Models\Promotion;
use App\Models\CartPromotion;
use Illuminate\Console\Command;
use App\Models\MasterNotification;
use App\Notifications\GenericUserNotification;

class SendEventAndOfferReminders extends Command
{
    protected $signature = 'reminders:send';
    protected $description = 'Send reminders for event start, offer expiry, and offer redeem';

    public function handle()
    {
        $now = Carbon::now();
        $fiveDaysAgo = Carbon::now()->subDays(5);
        $fcmService = app(\App\Services\FCMNotificationService::class);

        /**
         * Event Start Reminder (1 hour before start)
         */
        $eventMaster = MasterNotification::where('type', 'event_start')->first();

        $events = Event::whereDate('start_date', $now->toDateString())
            ->whereRaw("STR_TO_DATE(start_time, '%h:%i %p') >= ?", [$now->toTimeString()])
            ->whereRaw("STR_TO_DATE(start_time, '%h:%i %p') <= ?", [$now->copy()->addHour()->toTimeString()])
            ->where('event_start_notified', false)
            ->get();

        foreach ($events as $event) {
            Customer::whereNotNull('device_token')->chunk(500, function ($customers) use ($fcmService, $eventMaster, $event) {
                foreach ($customers as $customer) {
                    $fcmResult = null;
                    $title = implode(' - ', array_filter([
                                $eventMaster->title ?? null,
                                $event->name ?? null
                            ]));
                    if (!empty($customer->device_token)) {
                        $fcmResult = $fcmService->sendToDevice(
                            $customer->device_token,
                            $title,
                            $eventMaster->description
                        );
                    }

                    $customer->notify(
                        new GenericUserNotification(
                            $title,
                            $eventMaster->description,
                            $fcmResult,
                            ['id' => $event->id, 'type' => 'event_added']
                        )
                    );
                }
            });

            $event->update(['event_start_notified' => true]);
        }

        /**
         * Offer Expiry Reminder (1 day before expiry)
         */
        $offers = Promotion::whereDate('end_date', $now->copy()->addDay()->toDateString())
            ->where('expiry_notified', false)
            ->where('type', 'offer')
            ->get();

        foreach ($offers as $offer) {

            $offer->carts()
                ->where('status', '!=', 1)
                ->chunk(500, function ($carts) use ($offer) {
                    foreach ($carts as $cart) {
                        if ($cart->customer) {
                            Helper::sendMasterNotification($cart->customer, 'offer_expiry', ['id' => $offer->id, 'type' => 'offer_expiry']);
                        }
                    }
                });

            $offer->update(['expiry_notified' => true]);
        }

        /**
         * Offer Redeem Reminder (5 days after availing but not redeemed)
         */
        CartPromotion::where('status', '!=', 1)
            ->where(function ($query) use ($fiveDaysAgo) {
                $query->whereNull('redeem_reminded_at')
                    ->orWhereDate('redeem_reminded_at', '<=', $fiveDaysAgo->toDateString());
            })
            ->chunk(500, function ($cartOffers) {
                foreach ($cartOffers as $cartOffer) {
                    if ($cartOffer->customer) {
                        Helper::sendMasterNotification($cartOffer->customer, 'offers_redeem_reminder', ['id' => $cartOffer->promotion_id, 'type' => 'offers_redeem_reminder']);

                        $cartOffer->update([
                            'redeem_reminded_at' => now()
                        ]);
                    }
                }
            });

        $this->info('All reminders sent successfully!');
    }
}
