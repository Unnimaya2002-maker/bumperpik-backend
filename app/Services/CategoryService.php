<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function getAll()
    {
        return Category::orderBy('id', 'asc')->whereNull('parent_id')->get();
    }
}