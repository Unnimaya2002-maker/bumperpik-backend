<?php

namespace Database\Seeders;

use App\Models\AdsFeature;
use App\Models\AdsPackage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdsPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Starter',
                'price' => 200,
                'features' => [
                    'ads_count' => ['value', '5'],
                    'duration_days' => ['value', '15'],
                    'priority_listing' => ['boolean', '0'],
                ],
            ],
            [
                'name' => 'Standard',
                'price' => 500,
                'features' => [
                    'ads_count' => ['value', '15'],
                    'duration_days' => ['value', '30'],
                    'priority_listing' => ['boolean', '1'],
                ],
            ],
            [
                'name' => 'Premium',
                'price' => 1000,
                'features' => [
                    'ads_count' => ['value', 'Unlimited'],
                    'duration_days' => ['value', '90'],
                    'priority_listing' => ['boolean', '1'],
                ],
            ],
        ];

        foreach ($packages as $pkg) {
            $package = AdsPackage::updateOrCreate(
                ['name' => $pkg['name']],
                ['price' => $pkg['price']]
            );

            $package->features()->detach();

            foreach ($pkg['features'] as $featureName => [$type, $value]) {
                $feature = AdsFeature::firstOrCreate(
                    ['name' => $featureName],
                    ['type' => $type]
                );

                $package->features()->attach($feature->id, ['value' => $value]);
            }
        }
    }
}
