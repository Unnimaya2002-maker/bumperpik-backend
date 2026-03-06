<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Mail\VendorApprovalUpdated;
use App\Models\Vendor;
use Illuminate\Http\Request;
use App\Mail\VendorStatusChanged;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:vendor list')->only('index');
        $this->middleware('can:vendor edit')->only(['statusUpdate', 'approvalUpdate']);
        $this->middleware('can:vendor delete')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendors = Vendor::latest()->get();
        return view('vendors.index', compact('vendors'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vendor $vendor)
    {
        if ($vendor->gst_certificate && Storage::disk('s3')->exists($vendor->gst_certificate)) {
            Storage::disk('s3')->delete($vendor->gst_certificate);
        }
        $vendor->delete();
        return redirect()->back()->with('success', 'Vendor deleted successfully!');
    }

    public function statusUpdate(Request $request)
    {
        $vendor = Vendor::findOrFail($request->vendor_id);
        $vendor->status = $request->status ? 1 : 0;
        $vendor->save();

        if (!empty($vendor->email)) {
            Mail::to($vendor->email)->send(new VendorStatusChanged($vendor));
        }

        return back()->with('success', 'Vendor status updated successfully.');
    }

    public function approvalUpdate(Request $request)
    {
        $vendor = Vendor::findOrFail($request->vendor_id);

        $reason = $request->approval === 'Rejected' ? $request->input('rejection_reason', 'No reason provided.') : null;
        $message = $request->approval === 'Rejected' ? 'Subscription request was rejected.' : 'Subscription request was approved.';

        $vendor->approval = $request->approval;
        $vendor->rejection_reason = $reason;

        $vendor->save();

        if ($request->approval === 'Rejected') {
            Helper::sendMasterNotification($vendor, 'vendor_rejected', ['id' => $vendor->id, 'type' => 'vendor_rejected', 'message' => $request->input('rejection_reason', 'No reason provided.')]);
        } else {
            Helper::sendMasterNotification($vendor, 'vendor_approved', ['id' => $vendor->id, 'type' => 'vendor_approved']);
        }

        if (!empty($vendor->email)) {
            ;
            Mail::to($vendor->email)->send(new VendorApprovalUpdated($vendor));
        }

        return back()->with('success', $message);
    }
}
