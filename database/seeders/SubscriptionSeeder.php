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
            'Platinum' => [
                'time_period' => 'monthly',
                'price' => 575,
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
            'Gold' => [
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
            'Silver' => [
                'time_period' => 'monthly',
                'price' => 575,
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
        ];

        foreach ($plans as $planName => $data) {
            $subscription = Subscription::create([
                'name' => $planName,
                'price' => $data['price'],
                'time_period' => $data['time_period'],
            ]);

            foreach ($data['features'] as $featureName => [$type, $value]) {
                $feature = Feature::firstOrCreate(
                    ['name' => $featureName],
                    ['type' => $type]
                );

                $subscription->features()->attach($feature->id, ['value' => $value]);
            }
        }
    }
}