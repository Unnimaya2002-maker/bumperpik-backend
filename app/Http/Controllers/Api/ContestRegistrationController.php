<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContestRegistrationRequest;
use App\Http\Requests\StoreContestWinnerRequest;
use App\Http\Resources\ContestRegistrationResource;
use App\Http\Resources\ContestWinnerResource;
use App\Models\Customer;
use App\Services\ContestRegistrationService;
use Illuminate\Http\Request;

class ContestRegistrationController extends Controller
{
    protected $contestRegistrationService;

    public function __construct(ContestRegistrationService $contestRegistrationService)
    {
        $this->contestRegistrationService = $contestRegistrationService;
    }

    public function index()
    {

        $avail_contests = $this->contestRegistrationService->getAllRegistrationContests();

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully!',
            'data' => ContestRegistrationResource::collection($avail_contests),
        ], 200);
    }

    public function create(StoreContestRegistrationRequest $request)
    {
        $contest_registration = $this->contestRegistrationService->create($request->validated());

        Helper::sendMasterNotification($contest_registration->promotion->vendor, 'contest_registeration',['id' => $contest_registration->promotion->id, 'type' => 'contest_added']);

        return response()->json([
            'code' => 200,
            'message' => 'Contest registered successfully!',
            'data' => new ContestRegistrationResource($contest_registration)
        ], 200);
    }

    public function winners(StoreContestWinnerRequest $request)
    {
        $this->contestRegistrationService->winners($request->validated());

        return response()->json([
            'code' => 200,
            'message' => 'Contest winner announced successfully!',
        ], 200);
    }

    public function delete($id)
    {

        $deleted_contest = $this->contestRegistrationService->delete($id);

        return response()->json([
            'code' => 200,
            'message' => 'Contest registration deleted successfully!',
            'data' => new ContestRegistrationResource($deleted_contest)
        ], 200);
    }
}
