<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:banner list')->only('index');
        $this->middleware('can:banner create')->only(['create','store']);
        $this->middleware('can:banner edit')->only(['edit','update']);
        $this->middleware('can:banner delete')->only('destroy');
        $this->middleware('can:banner view')->only('show');
    }

    /**
     * Display a listing of banners.
     */
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new banner.
     */
    public function create()
    {
        return view('banners.create');
    }

    /**
     * Store a newly created banner.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png,gif,webp|max:30720',
            'status' => 'nullable|boolean',
        ]);

        $path = Storage::disk('s3')->putFile('banners', $request->file('image'));

        Banner::create([
            'image' => $path,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('banners.index')->with('success', 'Banner created successfully.');
    }

    /**
     * Show the form for editing the specified banner.
     */
    public function edit(Banner $banner)
    {
        return view('banners.edit', compact('banner'));
    }

    /**
     * Update the specified banner.
     */
    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'image' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:30720',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'status' => $request->has('status') ? 1 : 0,
        ];

        if ($request->hasFile('image')) {
            if ($banner->image && Storage::disk('s3')->exists($banner->image)) {
                Storage::disk('s3')->delete($banner->image);
            }

            $data['image'] = Storage::disk('s3')->putFile('banners', $request->file('image'));
        }

        $banner->update($data);

        return redirect()->route('banners.index')->with('success', 'Banner updated successfully.');
    }

    /**
     * Remove the specified banner.
     */
    public function destroy(Banner $banner)
    {
        if ($banner->image && Storage::disk('public')->exists($banner->image)) {
            Storage::disk('s3')->delete($banner->image);
        }

        $banner->delete();

        return redirect()->route('banners.index')->with('success', 'Banner deleted successfully.');
    }

    public function statusUpdate(Request $request)
    {
        $request->validate([
            'banner_id' => 'required|exists:banners,id',
            'status' => 'nullable',
        ]);

        $banner = Banner::findOrFail($request->banner_id);

        $banner->status = $request->has('status') ? 1 : 0;
        $banner->save();

        return back()->with('success', 'Banner status updated successfully.');
    }
}