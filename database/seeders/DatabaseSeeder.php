<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserAndRolesSeeder::class,
            PermissionSyncSeeder::class,
            CategorySeeder::class,
            SubscriptionSeeder::class,
            AdsPackageSeeder::class,
            MasterNotificationSeeder::class,
            CitiesSeeder::class,
        ]);
    }
}
