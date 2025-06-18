<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScratchCardRequest;
use App\Http\Requests\UpdateScratchCardRequest;
use App\Http\Resources\ScratchCardResource;
use App\Models\Promotion;
use App\Models\User;
use App\Notifications\VendorOfferModified;
use App\Notifications\VendorScratchCardModified;
use App\Services\ScratchCardService;
use Illuminate\Http\Request;

class ScratchCardController extends Controller
{
    protected $scratchCardService;

    public function __construct(ScratchCardService $scratchCardService)
    {
        $this->scratchCardService = $scratchCardService;
    }

    public function index()
    {
        $scratch_cards = $this->scratchCardService->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Scratch cards fetched successfully!',
            'data' => ScratchCardResource::collection($scratch_cards),
        ]);
    }

    public function store(StoreScratchCardRequest $request)
    {
        $data = $request->validated();

        $scratch_card = $this->scratchCardService->create($data, $request->file('media') ?? [], $request->file('how_it_works_video'));

        return response()->json([
            'code' => 201,
            'message' => 'Scratch card created successfully!',
            'data' => new ScratchCardResource($scratch_card),
        ], 201);
    }

    public function update(UpdateScratchCardRequest $request, $id)
    {
        $scratch_card = Promotion::with('media')->findOrFail($id);

        $data = $request->validated();

        $scratch_card = $this->scratchCardService->update($scratch_card, $data, $request->file('media') ?? [], $request->file('how_it_works_video'));

        User::role('admin')->get()->each(function ($admin) use ($scratch_card) {
            $admin->notify(new VendorScratchCardModified($scratch_card, 'edited'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Scratch card updated successfully!',
            'data' => new ScratchCardResource($scratch_card),
        ]);
    }
}
