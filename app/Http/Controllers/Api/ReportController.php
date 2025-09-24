<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Http\Resources\ReportResource;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index(){

        $reports = $this->reportService->getAllCustomerSpecific();

        return response()->json([
            'code' => 200,
            'message' => 'Reports fetched successfully',
            'data' => ReportResource::collection($reports),
        ], 200);
    }

    public function store(StoreReportRequest $request){

        $report = $this->reportService->create($request->validated());

        return response()->json([
            'code' => 201,
            'message' => 'Report created successfully',
            'data' => new ReportResource($report),
        ], 201);
    }
}
