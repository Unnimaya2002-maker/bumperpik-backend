<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartContestRequest;
use App\Http\Resources\CartContestResource;
use App\Services\CartContestService;
use Illuminate\Http\Request;

class CartContestController extends Controller
{
    protected $cartContestService;

    public function __construct(CartContestService $cartContestService)
    {
        $this->cartContestService = $cartContestService;
    }

    public function index()
    {

        $avail_contests = $this->cartContestService->getAllAvailContests();

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully!',
            'data' => CartContestResource::collection($avail_contests),
        ], 200);
    }

    public function create(StoreCartContestRequest $request)
    {

        $avail_contests = $this->cartContestService->create($request->validated());

        Helper::sendMasterNotification($avail_contests->promotion->vendor, 'contest_registered');

        return response()->json([
            'code' => 200,
            'message' => 'Contest registered successfully!',
            'data' => new CartContestResource($avail_contests)
        ], 200);
    }

    public function delete($id)
    {

        $deleted_contest = $this->cartContestService->delete($id);

        return response()->json([
            'code' => 200,
            'message' => 'Contest registration deleted successfully!',
            'data' => new CartContestResource($deleted_contest)
        ], 200);
    }
}