<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubscriptionResource;
use App\Services\SubscriptionService;

class SubscriptionController extends Controller
{
    protected $service;

    public function __construct(SubscriptionService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $subscriptions = $this->service->getAllWithFeatures();

        return response()->json([
            'code' => 200,
            'message' => 'Subscriptions fetched successfully',
            'data' => SubscriptionResource::collection($subscriptions),
        ]);
    }
}
