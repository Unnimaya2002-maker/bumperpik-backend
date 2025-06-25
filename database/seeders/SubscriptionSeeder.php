<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscription;
use App\Models\Feature;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Platinum',
                'time_period' => 'monthly',
                'price' => 1000,
                'features' => [
                    'Logo on home screen' => ['boolean', '1'],
                    'Offer booking facility for customers with payment' => ['boolean', '1'],
                    'Reminder to customers' => ['boolean', '1'],
                    'Monthly viewers/ redemption data with analysis' => ['boolean', '1'],
                    'Instant offer with flash message' => ['value', 'Unlimited'],
                    'Offer upload per quarter' => ['value', 'Unlimited'],
                    'Scratch and win contest' => ['value', 'Unlimited'],
                    'Lucky draw' => ['value', 'Unlimited'],
                    'Contests' => ['value', '3'],
                    'Upload/Live telecast' => ['value', '3'],
                ]
            ],
            [
                'name' => 'Platinum',
                'time_period' => 'quaterly',
                'price' => 2800,
                'features' => [
                    'Logo on home screen' => ['boolean', '1'],
                    'Offer booking facility for customers with payment' => ['boolean', '1'],
                    'Reminder to customers' => ['boolean', '1'],
                    'Monthly viewers/ redemption data with analysis' => ['boolean', '1'],
                    'Instant offer with flash message' => ['value', 'Unlimited'],
                    'Offer upload per quarter' => ['value', 'Unlimited'],
                    'Scratch and win contest' => ['value', 'Unlimited'],
                    'Lucky draw' => ['value', 'Unlimited'],
                    'Contests' => ['value', '10'],
                    'Upload/Live telecast' => ['value', '10'],
                ]
            ],
            [
                'name' => 'Platinum',
                'time_period' => 'annually',
                'price' => 1150,
                'features' => [
                    'Logo on home screen' => ['boolean', '1'],
                    'Offer booking facility for customers with payment' => ['boolean', '1'],
                    'Reminder to customers' => ['boolean', '1'],
                    'Monthly viewers/ redemption data with analysis' => ['boolean', '1'],
                    'Instant offer with flash message' => ['value', 'Unlimited'],
                    'Offer upload per quarter' => ['value', 'Unlimited'],
                    'Scratch and win contest' => ['value', 'Unlimited'],
                    'Lucky draw' => ['value', 'Unlimited'],
                    'Contests' => ['value', '40'],
                    'Upload/Live telecast' => ['value', '40'],
                ]
            ],
            [
                'name' => 'Gold',
                'time_period' => 'monthly',
                'price' => 575,
                'features' => [
                    'Logo on home screen' => ['boolean', '0'],
                    'Offer booking facility for customers with payment' => ['boolean', '1'],
                    'Reminder to customers' => ['boolean', '1'],
                    'Monthly viewers/ redemption data with analysis' => ['boolean', '1'],
                    'Instant offer with flash message' => ['value', '12'],
                    'Offer upload per quarter' => ['value', '9'],
                    'Scratch and win contest' => ['value', '6'],
                    'Lucky draw' => ['value', '1'],
                    'Contests' => ['value', '1'],
                    'Upload/Live telecast' => ['value', '1'],
                ]
            ],
            [
                'name' => 'Gold',
                'time_period' => 'quaterly',
                'price' => 1650,
                'features' => [
                    'Logo on home screen' => ['boolean', '0'],
                    'Offer booking facility for customers with payment' => ['boolean', '1'],
                    'Reminder to customers' => ['boolean', '1'],
                    'Monthly viewers/ redemption data with analysis' => ['boolean', '1'],
                    'Instant offer with flash message' => ['value', '40'],
                    'Offer upload per quarter' => ['value', '30'],
                    'Scratch and win contest' => ['value', '20'],
                    'Lucky draw' => ['value', '3'],
                    'Contests' => ['value', '3'],
                    'Upload/Live telecast' => ['value', '3'],
                ]
            ],
            [
                'name' => 'Gold',
                'time_period' => 'annually',
                'price' => 6000,
                'features' => [
                    'Logo on home screen' => ['boolean', '0'],
                    'Offer booking facility for customers with payment' => ['boolean', '1'],
                    'Reminder to customers' => ['boolean', '1'],
                    'Monthly viewers/ redemption data with analysis' => ['boolean', '1'],
                    'Instant offer with flash message' => ['value', '130'],
                    'Offer upload per quarter' => ['value', '110'],
                    'Scratch and win contest' => ['value', '75'],
                    'Lucky draw' => ['value', '12'],
                    'Contests' => ['value', '12'],
                    'Upload/Live telecast' => ['value', '12'],
                ]
            ],
            [
                'name' => 'Silver',
                'time_period' => 'monthly',
                'price' => 350,
                'features' => [
                    'Logo on home screen' => ['boolean', '0'],
                    'Offer booking facility for customers with payment' => ['boolean', '0'],
                    'Reminder to customers' => ['boolean', '0'],
                    'Monthly viewers/ redemption data with analysis' => ['boolean', '0'],
                    'Instant offer with flash message' => ['value', '0'],
                    'Offer upload per quarter' => ['value', '3'],
                    'Scratch and win contest' => ['value', '1'],
                    'Lucky draw' => ['value', '0'],
                    'Contests' => ['value', '0'],
                    'Upload/Live telecast' => ['value', '0'],
                ]
            ],
            [
                'name' => 'Silver',
                'time_period' => 'quaterly',
                'price' => 1000,
                'features' => [
                    'Logo on home screen' => ['boolean', '0'],
                    'Offer booking facility for customers with payment' => ['boolean', '0'],
                    'Reminder to customers' => ['boolean', '0'],
                    'Monthly viewers/ redemption data with analysis' => ['boolean', '0'],
                    'Instant offer with flash message' => ['value', '0'],
                    'Offer upload per quarter' => ['value', '10'],
                    'Scratch and win contest' => ['value', '3'],
                    'Lucky draw' => ['value', '0'],
                    'Contests' => ['value', '0'],
                    'Upload/Live telecast' => ['value', '0'],
                ]
            ],
            [
                'name' => 'Silver',
                'time_period' => 'annually',
                'price' => 3500,
                'features' => [
                    'Logo on home screen' => ['boolean', '0'],
                    'Offer booking facility for customers with payment' => ['boolean', '0'],
                    'Reminder to customers' => ['boolean', '0'],
                    'Monthly viewers/ redemption data with analysis' => ['boolean', '0'],
                    'Instant offer with flash message' => ['value', '0'],
                    'Offer upload per quarter' => ['value', '35'],
                    'Scratch and win contest' => ['value', '12'],
                    'Lucky draw' => ['value', '0'],
                    'Contests' => ['value', '0'],
                    'Upload/Live telecast' => ['value', '0'],
                ]
            ],
        ];

        foreach ($plans as $plan) {
            $subscription = Subscription::updateOrCreate(
                [
                    'name' => $plan['name'],
                    'time_period' => $plan['time_period'],
                ],
                [
                    'price' => $plan['price'],
                ]
            );

            $subscription->features()->detach();

            foreach ($plan['features'] as $featureName => [$type, $value]) {
                $feature = Feature::firstOrCreate(
                    ['name' => $featureName],
                    ['type' => $type]
                );

                $subscription->features()->attach($feature->id, ['value' => $value]);
            }
        }
    }
}