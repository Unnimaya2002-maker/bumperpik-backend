<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id', 'asc')->get();

        return response()->json([
            'code' => 200,
            'message' => 'Categories fetched successfully',
            'data' => $categories,
        ]);
    }
}