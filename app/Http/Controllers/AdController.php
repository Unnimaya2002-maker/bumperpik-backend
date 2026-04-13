<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\VendrAd;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdApprovalUpdated;

class AdController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:ad list')->only('index');
        $this->middleware('can:ad delete')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ads = VendrAd::latest()->get();
        return view('ads.index', compact('ads'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $ad = VendrAd::findOrFail($id);
        if ($ad->banner_image && Storage::disk('s3')->exists($ad->banner_image)) {
            Storage::disk('s3')->delete($ad->banner_image);
        }

        $ad->delete();
        return redirect()->back()->with('message', 'Campaign deleted successfully!');
    }

    public function approvalUpdate(Request $request)
    {
        $ad = VendrAd::findOrFail($request->ad_id);

        $reason = $request->approval === 'Rejected' ? $request->input('rejection_reason', 'No reason provided.') : null;

        $ad->approval = $request->approval;
        $ad->rejection_reason = $reason;

        $ad->save();
        if ($request->approval === 'Rejected') {
            Helper::sendMasterNotification($ad->vendor, 'ad_rejected', ['id' => $ad->id, 'type' => 'ad_rejected', 'message' => $request->input('rejection_reason', 'No reason provided.')]);
        } else {
            Helper::sendMasterNotification($ad->vendor, 'ad_approved', ['id' => $ad->id, 'type' => 'ad_approved']);
        }

        if (!empty($ad->vendor->email) && $request->approval === 'Rejected') {
            Mail::to($ad->vendor->email)->send(new AdApprovalUpdated($ad));
        }

        $message = $request->approval === 'Rejected' ? 'Ad rejected successfully.' : 'Ad approved successfully.';

        return back()->with('success', $message);
    }

    public function statusUpdate(Request $request)
    {
        $ad = VendrAd::findOrFail($request->ad_id);
        $ad->is_blocked = $request->is_blocked ? 1 : 0;
        $ad->save();

        if ($request->is_blocked === 0) {
            Helper::sendMasterNotification($ad->vendor, 'ad_block', ['id' => $ad->id, 'type' => 'ad_block']);
        } else {
            Helper::sendMasterNotification($ad->vendor, 'ad_unblock', ['id' => $ad->id, 'type' => 'ad_unblock']);
        }

        return back()->with('success', 'Ad status updated successfully.');
    }
}
