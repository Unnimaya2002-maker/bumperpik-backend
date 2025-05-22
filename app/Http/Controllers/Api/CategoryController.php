<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    protected $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $categories = $this->service->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Categories fetched successfully',
            'data' => CategoryResource::collection($categories),
        ]);
    }
}