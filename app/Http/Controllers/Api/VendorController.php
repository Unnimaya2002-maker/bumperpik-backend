<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVendorRequest;
use App\Http\Resources\VendorResource;
use App\Services\VendorService;
use Tymon\JWTAuth\Facades\JWTAuth;

class VendorController extends Controller
{
    protected $vendorService;

    public function __construct(VendorService $vendorService)
    {
        $this->vendorService = $vendorService;
    }

    public function store(StoreVendorRequest $request)  
    {
        $vendor = $this->vendorService->create($request->validated());

        $token = auth('vendor')->login($vendor);

        return (new VendorResource($vendor))
            ->additional([
                'meta' => [
                    'token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => auth('vendor')->factory()->getTTL() * 60
                ]
            ])
            ->response()
            ->setStatusCode(201);
    }
}