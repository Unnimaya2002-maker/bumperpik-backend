<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function getAll()
    {
        return Category::with(['children' => function ($query) {
                $query->orderBy('name', 'asc');
            }
        ])
            ->whereNull('parent_id')
            ->orderBy('name', 'asc')
            ->get();
    }
}