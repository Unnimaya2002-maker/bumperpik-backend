<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Customer;
use App\Models\MasterNotification;
use App\Notifications\GenericUserNotification;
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
        $campaigns = Campaign::latest()->get();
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

        $reason = $request->approval === 'rejected' ? $request->input('rejection_reason', 'No reason provided.') : null;

        $campaign->approval = $request->approval;
        $campaign->rejection_reason = $reason;

        $campaign->save();

        if ($request->approval === 'rejected') {
            Helper::sendMasterNotification($campaign->vendor, 'campaign_rejected', ['id' => $campaign->id, 'type' => 'campaign_rejected', 'message' => $request->input('rejection_reason', 'No reason provided.')]);
        } else {
            Helper::sendMasterNotification($campaign->vendor, 'campaign_approved', ['id' => $campaign->id, 'type' => 'campaign_approved']);
            // $customers = Customer::where('status', 1)->get();
            // $master = MasterNotification::where('type', 'campaign_added')->first();

            // $fcmService = app(\App\Services\FCMNotificationService::class);

            // foreach ($customers as $notifiable) {
            //     $fcmResult = null;
            //     $payload = [
            //         'id' => $campaign->id,
            //         'type' => 'campaign_added'
            //     ];

            //     if (!empty($notifiable->device_token)) {
            //         $fcmResult = $fcmService->sendToDevice(
            //             $notifiable->device_token,
            //             $master->title,
            //             $master->description,
            //             $payload,
            //         );
            //     }

            //     $notifiable->notify(
            //         new GenericUserNotification(
            //             $master->title,
            //             $master->description,
            //             $fcmResult,
            //             $payload
            //         )
            //     );
            // }
        }

        if (!empty($campaign->vendor->email) && $request->approval === 'rejected') {
            Mail::to($campaign->vendor->email)->send(new CampaignApprovalUpdated($campaign));
        }

        $message = $request->approval === 'rejected' ? 'Campaign rejected successfully.' : 'Campaign approved successfully.';

        return back()->with('success', $message);
    }
}
