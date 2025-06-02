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
            ['id' => 4, 'name' => 'Electronics Goods'],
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

        $subcategories = [
            ['name' => 'Coffee Shops', 'parent_id' => 1],
            ['name' => 'Bakery', 'parent_id' => 1],
            ['name' => 'Fine Dining', 'parent_id' => 2],
            ['name' => 'Fast Food', 'parent_id' => 2],
            ['name' => 'Hotels', 'parent_id' => 3],
            ['name' => 'Travel Agencies', 'parent_id' => 3],
            ['name' => 'Mobile Phones', 'parent_id' => 4],
            ['name' => 'Laptops', 'parent_id' => 4],
            ['name' => 'Gyms', 'parent_id' => 5],
            ['name' => 'Yoga Centers', 'parent_id' => 5],
            ['name' => 'Sofas', 'parent_id' => 6],
            ['name' => 'Beds', 'parent_id' => 6],
            ['name' => 'Cricket', 'parent_id' => 7],
            ['name' => 'Football', 'parent_id' => 7],
            ['name' => 'Fashion Retail', 'parent_id' => 8],
            ['name' => 'Grocery Stores', 'parent_id' => 8],
        ];

        foreach ($subcategories as $subcategory) {
            Category::updateOrCreate(
                [
                    'name' => $subcategory['name'],
                    'parent_id' => $subcategory['parent_id'],
                ],
                []
            );
        }
    }
}