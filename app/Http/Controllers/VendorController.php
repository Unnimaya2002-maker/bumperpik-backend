<?php

namespace App\Http\Controllers;

use App\Mail\VendorApprovalUpdated;
use App\Models\Vendor;
use Illuminate\Http\Request;
use App\Mail\VendorStatusChanged;
use Illuminate\Support\Facades\Mail;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendors = Vendor::latest()->get();
        return view('vendors.index', compact('vendors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vendor $vendor)
    {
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
        $vendor->approval = $request->approval;
        $vendor->save();

        if (!empty($vendor->email)) {
            Mail::to($vendor->email)->send(new VendorApprovalUpdated($vendor));
        }

        return back()->with('success', 'Vendor approval updated successfully.');
    }
}
