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

    public function index(StoreSearchRequest $request){

        $this->searchService->create($request->validated());

        return response()->json([
            'code' => 200,
            'message' => 'Search query run successfully!',
        ]);
    }
}
