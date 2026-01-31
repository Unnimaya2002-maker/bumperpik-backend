<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Http\Resources\CustomerCampaignResource;
use App\Http\Resources\CampaignDetailsResource;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use App\Models\User;
use App\Notifications\VendorCampaignModified;
use App\Services\CampaignService;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    protected $campaignService;

    public function __construct(CampaignService $campaignService)
    {
        $this->campaignService = $campaignService;
    }

    public function index(Request $request)
    {
        $campaigns = $this->campaignService->getAllVendorSpecific();
        if ($request->filled('search')) {
            $campaigns = $this->campaignService->getSearch($campaigns, $request->search);
        }

        return response()->json([
            'code' => 200,
            'message' => 'Campaigns fetched successfully!',
            'data' => CampaignResource::collection($campaigns),
        ]);
    }

    public function store(StoreCampaignRequest $request)
    {
        $campaign = $this->campaignService->create($request->validated(), $request->file('banner_image'));
        Helper::sendMasterNotification(auth('vendor')->user(), 'campaign_added', ['id' => $campaign->id, 'type' => 'campaign_added']);

        return response()->json([
            'code' => 201,
            'message' => 'Campaign created successfully!',
            'data' => new CampaignResource($campaign),
        ], 201);
    }

    public function update(UpdateCampaignRequest $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $campaign = $this->campaignService->update($campaign, $request->validated(), $request->file('banner_image'));

        User::role('admin')->get()->each(function ($admin) use ($campaign) {
            $admin->notify(new VendorCampaignModified($campaign, 'edited'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Campaign updated successfully!',
            'data' => new CampaignResource($campaign),
        ]);
    }

    public function show($id)
    {
        $campaign = Campaign::findOrFail($id);

        return response()->json([
            'code' => 200,
            'message' => 'Campaign fetched successfully',
            'data' => new CampaignDetailsResource($campaign),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $this->campaignService->softDelete($campaign);

        // Notify admins
        User::role('admin')->get()->each(function ($admin) use ($campaign) {
            $admin->notify(new VendorCampaignModified($campaign, 'deleted'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Campaign soft-deleted successfully!',
        ]);
    }

    public function customerIndex(Request $request){

        $campaigns = $this->campaignService->approvedAll();
        if ($request->filled('search')) {
            $campaigns = $this->campaignService->getSearch($campaigns, $request->search);
        }

        return response()->json([
            'code' => 200,
            'message' => 'Campaigns fetched successfully!',
            'data' => CustomerCampaignResource::collection($campaigns),
        ]);
    }
}
