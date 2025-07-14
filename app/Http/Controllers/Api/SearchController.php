<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSearchRequest;
use App\Services\SearchService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function index(){

        $trendingSearches = $this->searchService->getTrendingValues();

        return response()->json([
            'code' => 200,
            'message' => 'Trending searches fetched successfully!',
            'data' => $trendingSearches,
        ]);
    }
}
