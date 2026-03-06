<?php

namespace App\Http\Controllers;

use App\Models\AdsFeature;
use App\Models\AdsPackage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdsPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $adsPackages = AdsPackage::latest()->get();
        return view('ads-packages.index', compact('adsPackages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $features = AdsFeature::all();
        return view('ads-packages.create', compact('features'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique|string|max:255',
            'price' => 'required|numeric',
            'features' => 'nullable|array',
        ]);

        $adsPackage = AdsPackage::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
        ]);

        if ($request->has('features')) {
            foreach ($request->features as $featureId => $value) {
                $adsPackage->features()->attach($featureId, ['value' => $value]);
            }
        }

        return redirect()->route('ads-packages.index')->with('success', 'Ads packages created successfully!');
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
    public function edit(AdsPackage $adsPackage)
    {
        $features = AdsFeature::all();
        $AdsFeatures = $adsPackage->features->pluck('pivot.value', 'id')->toArray();

        return view('ads-packages.edit', compact('adsPackage', 'features', 'AdsFeatures'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdsPackage $adsPackage)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:ads_packages,name,' . $adsPackage->id,
            'price' => 'required|numeric',
            'features' => 'nullable|array',
        ]);

        $adsPackage->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
        ]);

        // Sync features
        $featureData = [];
        if ($request->has('features')) {
            foreach ($request->features as $featureId => $value) {
                $featureData[$featureId] = ['value' => $value];
            }
        }

        $adsPackage->features()->sync($featureData);

        return redirect()->route('ads-packages.index')->with('success', 'Ads package updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdsPackage $adsPackage)
    {
        $adsPackage->delete();
        return redirect()->route('ads-packages.index')->with('success', 'Ads package deleted.');
    }
}
