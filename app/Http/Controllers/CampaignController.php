<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Illuminate\Support\Facades\Storage;
use App\Mail\CampaignApprovalUpdated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Campaign;

class CampaignController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:campaign list')->only('index');
        $this->middleware('can:campaign edit')->only(['approvalUpdate']);
        $this->middleware('can:campaign delete')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campaigns = Campaign::all();
        return view('campaign.index', compact('campaigns'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Campaign $campaign)
    {
        if ($campaign->banner_image && Storage::disk('s3')->exists($campaign->banner_image)) {
            Storage::disk('s3')->delete($campaign->banner_image);
        }

            if (Storage::disk('s3')->exists($campaign->banner_image)) {
                Storage::disk('s3')->delete($campaign->banner_image);
            }
        

        $campaign->delete();
        return redirect()->back()->with('message', 'Campaign deleted successfully!');
    }

    /**
     * Update status of the specified resource from resource.
     */
    public function approvalUpdate(Request $request)
    {
        // dd($request);
        $campaign = Campaign::findOrFail($request->campaign_id);

        // $reason = $request->approval === 'Rejected' ? $request->input('rejection_reason', 'No reason provided.') : null;
        
        $campaign->approval = $request->approval;
        // $campaign->rejection_reason = $reason;

        $campaign->save();

        if ($request->approval === 'rejected') {
            Helper::sendMasterNotification($campaign->vendor, 'campaign_rejected');
        } else {
            Helper::sendMasterNotification($campaign->vendor, 'campaign_approved');
        }

        if (!empty($campaign->vendor->email) && $request->approval === 'rejected') {
            Mail::to($campaign->vendor->email)->send(new CampaignApprovalUpdated($campaign));
        }

        return back()->with('success', 'Campaign approval updated successfully!');
    }
}
