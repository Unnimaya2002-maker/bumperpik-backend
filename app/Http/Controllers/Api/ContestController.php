<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContestRequest;
use App\Http\Resources\ContestResource;
use App\Models\Promotion;
use App\Models\User;
use App\Notifications\VendorContestModified;
use App\Services\ContestService;
use Illuminate\Http\Request;

class ContestController extends Controller
{
    protected $scratchCardService;

    public function __construct(ContestService $scratchCardService)
    {
        $this->scratchCardService = $scratchCardService;
    }

    public function index()
    {
        $scratch_cards = $this->scratchCardService->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Contests fetched successfully!',
            'data' => ContestResource::collection($scratch_cards),
        ]);
    }

    public function store(StoreContestRequest $request)
    {
        $data = $request->validated();

        $scratch_card = $this->scratchCardService->create($data, $request->file('media') ?? []);

        return response()->json([
            'code' => 201,
            'message' => 'Contest created successfully!',
            'data' => new ContestResource($scratch_card),
        ], 201);
    }

    public function update(StoreContestRequest $request, $id)
    {
        $scratch_card = Promotion::with('media')->findOrFail($id);

        $data = $request->validated();

        $scratch_card = $this->scratchCardService->update($scratch_card, $data, $request->file('media') ?? []);

        User::role('admin')->get()->each(function ($admin) use ($scratch_card) {
            $admin->notify(new VendorContestModified($scratch_card, 'edited'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Contest updated successfully!',
            'data' => new ContestResource($scratch_card),
        ]);
    }
}
