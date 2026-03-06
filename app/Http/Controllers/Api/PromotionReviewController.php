<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePromotionReviewRequest;
use App\Http\Resources\PromotionReviewResource;
use App\Models\PromotionReview;
use App\Models\User;
use App\Services\PromotionReviewService;
use Illuminate\Http\Request;

class PromotionReviewController extends Controller
{
    protected $promotionReviewService;

    public function __construct(PromotionReviewService $promotionReviewService)
    {
        $this->promotionReviewService = $promotionReviewService;
    }

    public function index()
    {
        $reviews = $this->promotionReviewService->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Reviews fetched successfully!',
            'data' => PromotionReviewResource::collection($reviews),
        ]);
    }

    public function store(StorePromotionReviewRequest $request)
    {
        $review = $this->promotionReviewService->create($request->validated());

        Helper::sendMasterNotification($review->promotion->vendor, 'rating_review', ['id' => $review->id, 'type' => 'rating_review']);

        return response()->json([
            'code' => 201,
            'message' => 'Review created successfully!',
            'data' => new PromotionReviewResource($review),
        ], 201);
    }

    public function show($id)
    {
        $review = PromotionReview::findOrFail($id);

        return response()->json([
            'code' => 200,
            'message' => 'Review fetched successfully!',
            'data' => new PromotionReviewResource($review),
        ]);
    }

    public function update(StorePromotionReviewRequest $request, $id)
    {
        $review = PromotionReview::findOrFail($id);

        $review = $this->promotionReviewService->update($review, $request->validated());

        return response()->json([
            'code' => 200,
            'message' => 'Review updated successfully!',
            'data' => new PromotionReviewResource($review),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $review = PromotionReview::findOrFail($id);

        $this->promotionReviewService->delete($review);

        return response()->json([
            'code' => 200,
            'message' => 'Review deleted successfully!',
        ]);
    }
}
