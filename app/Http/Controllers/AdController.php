<?php

namespace App\Http\Controllers;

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
        $ads = VendrAd::all();
        return view('ads.index', compact('ads'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VendrAd $campaign)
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
}
