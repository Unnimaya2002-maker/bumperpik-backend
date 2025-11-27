<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:subscription list')->only('index');
        $this->middleware('can:subscription create')->only(['create','store']);
        $this->middleware('can:subscription edit')->only(['edit','update']);
        $this->middleware('can:subscription delete')->only('destroy');
        $this->middleware('can:subscription view')->only('show');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscriptions = Subscription::all();
        return view('subscriptions.index', compact('subscriptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $features = Feature::all();
        return view('subscriptions.create', compact('features'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subscriptions')->where(function ($query) use ($request) {
                    return $query->where('time_period', $request->time_period);
                }),
            ],
            'time_period' => 'required|in:monthly,quaterly,annually',
            'price' => 'required|numeric',
            'features' => 'nullable|array',
        ], [
            'name.unique' => 'A subscription with this name and time period already exists.',
        ]);

        $subscription = Subscription::create([
            'name' => $validated['name'],
            'time_period' => $validated['time_period'],
            'price' => $validated['price'],
        ]);

        if ($request->has('features')) {
            foreach ($request->features as $featureId => $value) {
                $subscription->features()->attach($featureId, ['value' => $value]);
            }
        }

        return redirect()->route('subscriptions.index')->with('success', 'Subscription created successfully!');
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
    public function edit(Subscription $subscription)
    {
        $features = Feature::all();
        $subscriptionFeatures = $subscription->features->pluck('pivot.value', 'id')->toArray();

        return view('subscriptions.edit', compact('subscription', 'features', 'subscriptionFeatures'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subscriptions')
                    ->where(fn($query) => $query->where('time_period', $request->time_period))
                    ->ignore($subscription->id),
            ],
            'time_period' => 'required|in:monthly,quaterly,annually',
            'price' => 'required|numeric',
            'features' => 'nullable|array',
        ], [
            'name.unique' => 'A subscription with this name and time period already exists.',
        ]);

        $subscription->update([
            'name' => $validated['name'],
            'time_period' => $validated['time_period'],
            'price' => $validated['price'],
        ]);

        // Sync features
        $featureData = [];
        if ($request->has('features')) {
            foreach ($request->features as $featureId => $value) {
                $featureData[$featureId] = ['value' => $value];
            }
        }
        $subscription->features()->sync($featureData);

        return redirect()->route('subscriptions.index')->with('success', 'Subscription updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        return redirect()->route('subscriptions.index')->with('success', 'Subscription deleted.');
    }
}
