<?php
// database/seeders/CitiesSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use Illuminate\Support\Str;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = public_path('seeders/files/cities.csv');

        if (!file_exists($filePath)) {
            $this->command->error("CSV file not found!");
            return;
        }

        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            $this->command->error("Unable to open CSV file!");
            return;
        }

        // Existing slugs from DB
        $existingSlugs = City::pluck('slug')->flip()->toArray();

        $newCities = [];
        $processedSlugs = []; // CSV ke andar duplicate avoid karne ke liye

        while (($row = fgetcsv($handle, 1000, ",")) !== false) {

            if (empty($row[0])) {
                continue;
            }

            $cityName = trim($row[0]);
            $slug = Str::slug($cityName);

            // Skip if already in DB
            if (isset($existingSlugs[$slug])) {
                continue;
            }

            // Skip if already processed in same CSV
            if (isset($processedSlugs[$slug])) {
                continue;
            }

            $newCities[] = [
                'name' => $cityName,
                'slug' => $slug,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Mark as processed
            $processedSlugs[$slug] = true;
        }

        fclose($handle);

        // Bulk Insert
        if (!empty($newCities)) {
            foreach (array_chunk($newCities, 100) as $chunk) {
                City::insert($chunk);
            }
        }
    }
}