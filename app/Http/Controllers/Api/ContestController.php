<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteContestRequest;
use App\Http\Requests\StoreContestRequest;
use App\Http\Requests\UpdateContestRequest;
use App\Http\Resources\ContestRegistrationResource;
use App\Http\Resources\ContestResource;
use App\Http\Resources\ContestSubmissionResource;
use App\Models\Promotion;
use App\Models\User;
use App\Notifications\VendorContestModified;
use App\Notifications\VendorOfferModified;
use App\Services\ContestService;
use Illuminate\Http\Request;

class ContestController extends Controller
{
    protected $contestService;

    public function __construct(ContestService $contestService)
    {
        $this->contestService = $contestService;
    }

    public function index()
    {
        $contests = $this->contestService->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Contests fetched successfully!',
            'data' => ContestResource::collection($contests),
        ]);
    }

    public function store(StoreContestRequest $request)
    {
        $data = $request->validated();

        $contest = $this->contestService->create($data, $request->file('media') ?? []);

        return response()->json([
            'code' => 201,
            'message' => 'Contest created successfully!',
            'data' => new ContestResource($contest),
        ], 201);
    }

    public function show($id)
    {
        $contest = Promotion::with('media')->findOrFail($id);

        return response()->json([
            'code' => 200,
            'message' => 'Contest fetched successfully',
            'data' => [
                'contest' => new ContestResource($contest),
                'contest_registrations' => $contest->registrations->isNotEmpty() ? ContestRegistrationResource::collection($contest->registrations) : [],
                'contest_submissions' => $contest->submissions->isNotEmpty() ? ContestSubmissionResource::collection($contest->submissions) : [],
            ],
        ]);
    }

    public function update(UpdateContestRequest $request, $id)
    {
        $contest = Promotion::with('media')->findOrFail($id);

        $data = $request->validated();

        $contest = $this->contestService->update($contest, $data, $request->file('media') ?? []);

        User::role('admin')->get()->each(function ($admin) use ($contest) {
            $admin->notify(new VendorContestModified($contest, 'edited'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Contest updated successfully!',
            'data' => new ContestResource($contest),
        ]);
    }

    public function destroy(DeleteContestRequest $request, $id)
    {
        $contest = Promotion::with('media')->findOrFail($id);

        $this->contestService->softDelete($contest, $request->validated()['deleted_reason']);

        // Notify admins
        User::role('admin')->get()->each(function ($admin) use ($contest) {
            $admin->notify(new VendorOfferModified($contest, 'deleted'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Contest soft-deleted successfully with reason.',
        ]);
    }

    public function customercontests()
    {
        $contests = Promotion::with(['media', 'vendor'])
            ->where('type', 'contest')
            ->where('approval', 'Accepted')
            ->whereDate('start_date', '<=', now())
            ->where(function ($query) {
                $query->whereDate('end_date', '>=', now())
                    ->orWhereNull('end_date');
            })->get();
        
        return response()->json([
            'code' => 200,
            'message' => 'Contests fetched successfully!',
            'data' => ContestResource::collection($contests),
        ]);
    }
}
