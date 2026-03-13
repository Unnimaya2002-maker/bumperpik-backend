<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteContestRequest;
use App\Http\Requests\StoreContestRequest;
use App\Http\Requests\UpdateContestRequest;
use App\Http\Requests\WithdrawContestRequest;
use App\Http\Resources\ContestRegistrationResource;
use App\Http\Resources\ContestRegistrationWithSubmissionsResource;
use App\Http\Resources\ContestResource;
use App\Http\Resources\ContestSubmissionResource;
use App\Http\Resources\ContestWithdrawalResource;
use App\Http\Resources\CustomerContestResource;
use App\Models\Promotion;
use App\Models\PromotionRegistration;
use App\Models\PromotionSubmission;
use App\Models\User;
use App\Notifications\VendorContestModified;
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
        $contest = Promotion::with(['media', 'registrations'])->findOrFail($id);

        $user = auth()->user();
        $position = [];

        $customer = auth('customer')->user();
        if ($customer) {
            $registration = $contest->registrations
                ->where('customer_id', $customer->id)
                ->first();

            if ($registration) {
                $position = [
                    'name' => $registration->name,
                    'email' => $registration->email,
                    'phone_number' => $registration->phone_number,
                    'position' => $registration->position,
                    'winner' => $registration->winner,
                ];
            }
        }

        return response()->json([
            'code' => 200,
            'message' => 'Contest fetched successfully',
            'data' => [
                'contest' => new ContestResource($contest),
                'contest_registrations' => $contest->registrations->isNotEmpty()
                    ? ContestRegistrationWithSubmissionsResource::collection(
                        $contest->registrations->sortBy('position')->values()
                    )
                    : [],
                'my_status' => $position,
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
            $admin->notify(new VendorContestModified($contest, 'deleted'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Contest deleted successfully with reason.',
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
            })->latest()->get();

        return response()->json([
            'code' => 200,
            'message' => 'Contests fetched successfully!',
            'data' => CustomerContestResource::collection($contests),
        ]);
    }

    public function withdrawContest(WithdrawContestRequest $request)
    {
        $data = $request->validated();

        $registration = PromotionRegistration::where('promotion_id', $data['contest_id'])
            ->where('customer_id', auth('customer')->id())
            ->first();

        if (!$registration) {
            return response()->json([
                'code' => 404,
                'message' => 'No registration found for this contest.'
            ], 404);
        }

        PromotionSubmission::where('promotion_id', $data['contest_id'])
            ->where('customer_id', auth('customer')->id())
            ->delete();

        // Soft delete (withdraw)
        $registration->delete();

        $contest = Promotion::find($data['contest_id']);

        return (new ContestWithdrawalResource($contest))->additional([
            'code' => 200,
            'message' => 'Successfully withdrawn from the contest!'
        ]);
    }
}
