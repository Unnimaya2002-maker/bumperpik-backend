<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OfferApprovalUpdated;
use App\Models\Campaign;
use Illuminate\Support\Facades\Storage;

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
        return redirect()->back()->with('message', '');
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

        if (!empty($offer->vendor->email) && $request->approval === 'rejected') {
            Mail::to($campaign->vendor->email)->send(new OfferApprovalUpdated($campaign));
        }

        return back()->with('success', 'Offer approval updated successfully.');
    }
}
