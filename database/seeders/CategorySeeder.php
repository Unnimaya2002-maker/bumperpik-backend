<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['id' => 1, 'name' => 'Cafe'],
            ['id' => 2, 'name' => 'Restaurant'],
            ['id' => 3, 'name' => 'Hotels and Travels'],
            ['id' => 4, 'name' => 'Electronics goods'],
            ['id' => 5, 'name' => 'Health and Fitness'],
            ['id' => 6, 'name' => 'Home Furniture'],
            ['id' => 7, 'name' => 'Sports'],
            ['id' => 8, 'name' => 'Retails'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['id' => $category['id']],
                ['name' => $category['name']]
            );
        }
    }
}