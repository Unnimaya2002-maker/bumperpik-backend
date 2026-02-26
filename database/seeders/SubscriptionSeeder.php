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
                    'Logo on home screen' => ['boolean', '0', 7],
                    'Offer booking facility for customers with payment' => ['boolean', '1', 10],
                    'Reminder to customers' => ['boolean', '1', 8],
                    'Monthly viewers / redemption data with analysis' => ['boolean', '1', 9],
                    'Instant offers with flash message' => ['value', 'Unlimited', 2],
                    'Period-based offer uploads' => ['value', 'Unlimited', 1],
                    'Scratch and win contest' => ['value', 'Unlimited', 4],
                    'Lucky draw' => ['value', 'Unlimited', 5],
                    'Contest limit based on your chosen plan duration' => ['value', '3', 3],
                    'Number of uploads / Live telecasts' => ['value', '3', 6],
                ]
            ],
            [
                'name' => 'Platinum',
                'time_period' => 'quaterly',
                'price' => 2800,
                'features' => [
                    'Logo on home screen' => ['boolean', '0', 7],
                    'Offer booking facility for customers with payment' => ['boolean', '1', 10],
                    'Reminder to customers' => ['boolean', '1', 8],
                    'Monthly viewers / redemption data with analysis' => ['boolean', '1', 9],
                    'Instant offers with flash message' => ['value', 'Unlimited', 2],
                    'Period-based offer uploads' => ['value', 'Unlimited', 1],
                    'Scratch and win contest' => ['value', 'Unlimited', 4],
                    'Lucky draw' => ['value', 'Unlimited', 5],
                    'Contest limit based on your chosen plan duration' => ['value', '10', 3],
                    'Number of uploads / Live telecasts' => ['value', '10', 6],
                ]
            ],
            [
                'name' => 'Platinum',
                'time_period' => 'annually',
                'price' => 1150,
                'features' => [
                    'Logo on home screen' => ['boolean', '0', 7],
                    'Offer booking facility for customers with payment' => ['boolean', '1', 10],
                    'Reminder to customers' => ['boolean', '1', 8],
                    'Monthly viewers / redemption data with analysis' => ['boolean', '1', 9],
                    'Instant offers with flash message' => ['value', 'Unlimited', 2],
                    'Period-based offer uploads' => ['value', 'Unlimited', 1],
                    'Scratch and win contest' => ['value', 'Unlimited', 4],
                    'Lucky draw' => ['value', 'Unlimited', 5],
                    'Contest limit based on your chosen plan duration' => ['value', '40', 3],
                    'Number of uploads / Live telecasts' => ['value', '40', 6],
                ]
            ],
            [
                'name' => 'Gold',
                'time_period' => 'monthly',
                'price' => 575,
                'features' => [
                    'Logo on home screen' => ['boolean', '0', 7],
                    'Offer booking facility for customers with payment' => ['boolean', '1', 10],
                    'Reminder to customers' => ['boolean', '1', 8],
                    'Monthly viewers / redemption data with analysis' => ['boolean', '1', 9],
                    'Instant offers with flash message' => ['value', '12', 2],
                    'Period-based offer uploads' => ['value', '9', 1],
                    'Scratch and win contest' => ['value', '6', 4],
                    'Lucky draw' => ['value', '1', 5],
                    'Contest limit based on your chosen plan duration' => ['value', '1', 3],
                    'Number of uploads / Live telecasts' => ['value', '1', 6],
                ]
            ],
            [
                'name' => 'Gold',
                'time_period' => 'quaterly',
                'price' => 1650,
                'features' => [
                    'Logo on home screen' => ['boolean', '0', 7],
                    'Offer booking facility for customers with payment' => ['boolean', '1', 10],
                    'Reminder to customers' => ['boolean', '1', 8],
                    'Monthly viewers / redemption data with analysis' => ['boolean', '1', 9],
                    'Instant offers with flash message' => ['value', '40', 2],
                    'Period-based offer uploads' => ['value', '30', 1],
                    'Scratch and win contest' => ['value', '20', 4],
                    'Lucky draw' => ['value', '3', 5],
                    'Contest limit based on your chosen plan duration' => ['value', '3', 3],
                    'Number of uploads / Live telecasts' => ['value', '3', 6],
                ]
            ],
            [
                'name' => 'Gold',
                'time_period' => 'annually',
                'price' => 6000,
                'features' => [
                    'Logo on home screen' => ['boolean', '0', 7],
                    'Offer booking facility for customers with payment' => ['boolean', '1', 10],
                    'Reminder to customers' => ['boolean', '1', 8],
                    'Monthly viewers / redemption data with analysis' => ['boolean', '1', 9],
                    'Instant offers with flash message' => ['value', '130', 2],
                    'Period-based offer uploads' => ['value', '110', 1],
                    'Scratch and win contest' => ['value', '75', 4],
                    'Lucky draw' => ['value', '12', 5],
                    'Contest limit based on your chosen plan duration' => ['value', '12', 3],
                    'Number of uploads / Live telecasts' => ['value', '12', 6],
                ]
            ],
            [
                'name' => 'Silver',
                'time_period' => 'monthly',
                'price' => 350,
                'features' => [
                    'Logo on home screen' => ['boolean', '0', 7],
                    'Offer booking facility for customers with payment' => ['boolean', '0', 10],
                    'Reminder to customers' => ['boolean', '0', 8],
                    'Monthly viewers / redemption data with analysis' => ['boolean', '0', 9],
                    'Instant offers with flash message' => ['value', '0', 2],
                    'Period-based offer uploads' => ['value', '3', 1],
                    'Scratch and win contest' => ['value', '1', 4],
                    'Lucky draw' => ['value', '0', 5],
                    'Contest limit based on your chosen plan duration' => ['value', '0', 3],
                    'Number of uploads / Live telecasts' => ['value', '0', 6],
                ]
            ],
            [
                'name' => 'Silver',
                'time_period' => 'quaterly',
                'price' => 1000,
                'features' => [
                    'Logo on home screen' => ['boolean', '0', 7],
                    'Offer booking facility for customers with payment' => ['boolean', '0', 10],
                    'Reminder to customers' => ['boolean', '0', 8],
                    'Monthly viewers / redemption data with analysis' => ['boolean', '0', 9],
                    'Instant offers with flash message' => ['value', '0', 2],
                    'Period-based offer uploads' => ['value', '10', 1],
                    'Scratch and win contest' => ['value', '3', 4],
                    'Lucky draw' => ['value', '0', 5],
                    'Contest limit based on your chosen plan duration' => ['value', '0', 3],
                    'Number of uploads / Live telecasts' => ['value', '0', 6],
                ]
            ],
            [
                'name' => 'Silver',
                'time_period' => 'annually',
                'price' => 3500,
                'features' => [
                    'Logo on home screen' => ['boolean', '0', 7],
                    'Offer booking facility for customers with payment' => ['boolean', '0', 10],
                    'Reminder to customers' => ['boolean', '0', 8],
                    'Monthly viewers / redemption data with analysis' => ['boolean', '0', 9],
                    'Instant offers with flash message' => ['value', '0', 2],
                    'Period-based offer uploads' => ['value', '35', 1],
                    'Scratch and win contest' => ['value', '12', 4],
                    'Lucky draw' => ['value', '0', 5],
                    'Contest limit based on your chosen plan duration' => ['value', '0', 3],
                    'Number of uploads / Live telecasts' => ['value', '0', 6],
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

            foreach ($plan['features'] as $featureName => [$type, $value, $sort_order]) {
                $feature = Feature::firstOrCreate(
                    ['name' => $featureName],
                    ['type' => $type]
                );

                $subscription->features()->attach($feature->id, ['value' => $value, 'sort_order' => $sort_order]);
            }
        }
    }
}