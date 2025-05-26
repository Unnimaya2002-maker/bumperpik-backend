<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfferRequest;
use Illuminate\Http\Request;
use App\Services\OfferService;
use App\Http\Resources\OfferResource;

class OfferController extends Controller
{
    protected $service;

    public function __construct(OfferService $service)
    {
        $this->service = $service;
    }

    public function store(StoreOfferRequest $request)
    {
        $data = $request->validated();

        $offer = $this->service->create($data, $request->file('media') ?? [], $request->file('brand_logo'));

        return response()->json([
            'code' => 201,
            'message' => 'Offer created successfully',
            'data' => new OfferResource($offer),
        ], 201);
    }
}
