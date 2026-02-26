<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContestSubmissionRequest;
use App\Http\Resources\ContestSubmissionResource;
use App\Services\ContestSubmissionService;
use Illuminate\Http\Request;

class ContestSubmissionController extends Controller
{
    protected $contestSubmissionService;

    public function __construct(ContestSubmissionService $contestSubmissionService)
    {
        $this->contestSubmissionService = $contestSubmissionService;
    }

    public function index()
    {

        $avail_contests = $this->contestSubmissionService->getAllSubmissionContests();

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully!',
            'data' => ContestSubmissionResource::collection($avail_contests),
        ], 200);
    }

    public function create(StoreContestSubmissionRequest $request)
    {
        $avail_contests = $this->contestSubmissionService->create($request->validated(), $request->file('file_path'));

        Helper::sendMasterNotification($avail_contests->promotion->vendor, 'contest_submission', ['id' => $avail_contests->promotion->id, 'type' => 'contest_submission']);

        return response()->json([
            'code' => 200,
            'message' => 'Contest registered successfully!',
            'data' => new ContestSubmissionResource($avail_contests)
        ], 200);
    }

    public function delete($id)
    {

        $deleted_contest = $this->contestSubmissionService->delete($id);

        return response()->json([
            'code' => 200,
            'message' => 'Contest registration deleted successfully!',
            'data' => new ContestSubmissionResource($deleted_contest)
        ], 200);
    }
}
