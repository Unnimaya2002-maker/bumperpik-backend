<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCampaignRegisterRequest;
use App\Http\Resources\CampaignRegisterResource;
use App\Models\CampaignRegister;
use App\Services\CampaignRegisterService;
use Illuminate\Http\Request;

class CampaignRegisterController extends Controller
{
    protected $campaignRegisterService;

    public function __construct(CampaignRegisterService $campaignRegisterService)
    {
        $this->campaignRegisterService = $campaignRegisterService;
    }

    public function index()
    {
        $campaignRegisters = $this->campaignRegisterService->getAllCustomerSpecific();

        return response()->json([
            'code' => 200,
            'message' => 'Campaign Registers fetched successfully!',
            'data' => CampaignRegisterResource::collection($campaignRegisters),
        ]);
    }

    public function store(StoreCampaignRegisterRequest $request)
    {
        $campaign = $this->campaignRegisterService->create($request->validated());
        Helper::sendMasterNotification($campaign->campaign->vendor, 'campaign_participants',['id' => $campaign->campaign->id, 'type' => 'campaign_added']);
        Helper::sendMasterNotification(auth('customer')->user(), 'campaign_register',['id' => $campaign->campaign->id, 'type' => 'campaign_added']);

        return response()->json([
            'code' => 201,
            'message' => 'Campaign Registeration created successfully!',
            'data' => new CampaignRegisterResource($campaign),
        ], 201);
    }

    public function destroy(Request $request, $id)
    {
        $campaignRegister = CampaignRegister::findOrFail($id);

        $this->campaignRegisterService->delete($campaignRegister);

        return response()->json([
            'code' => 200,
            'message' => 'Campaign Registration deleted successfully!',
        ]);
    }
}
