<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\VendrAd;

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
