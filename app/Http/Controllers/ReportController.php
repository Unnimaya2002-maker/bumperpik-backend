<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Customer;
use App\Models\Event;
use App\Models\Promotion;
use App\Models\SubscribeAdsSubscription;
use App\Models\Subscription;
use App\Models\VendrAd;
use Illuminate\Http\Request;
use App\Models\Vendor;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:vendor list')->only('vendors');
        $this->middleware('can:customer list')->only('customers');
        $this->middleware('can:offer list')->only('offers');
        $this->middleware('can:campaign list')->only('campaigns');
        $this->middleware('can:event list')->only('events');
        $this->middleware('can:ad list')->only('ads');
    }

    public function vendors(Request $request)
    {
        $subscriptions = Subscription::pluck('name')->unique()->values();
        $vendors = Vendor::query();

        $subscription = $request->filled('subscription') ? $request->subscription : null;

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();

        $vendors->whereBetween('created_at', [$startDate, $endDate]);

        if ($subscription !== null) {
            $vendors->whereHas('activeSubscription.subscription', function ($q) use ($subscription) {
                $q->where('name', $subscription);
            });
        }

        $vendors = $vendors->latest()->get();

        $totalPrice = $vendors->sum(function ($ad) {
            return $ad->activeSubscription->subscription->price ?? 0;
        });

        return view('reports.vendors', compact('vendors', 'startDate', 'endDate', 'subscriptions', 'subscription', 'totalPrice'));
    }

    public function customers(Request $request)
    {
        $customers = Customer::query();

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();

        $customers->whereBetween('created_at', [$startDate, $endDate]);

        $customers = $customers->latest()->get();
        
        return view('reports.customers', compact('customers', 'startDate', 'endDate'));
    }

    public function offers(Request $request)
    {
        $offers = Promotion::where('type', 'offer');

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();

        $offers->whereBetween('start_date', [$startDate, $endDate]);

        $offers = $offers->latest()->get();
        
        return view('reports.offers', compact('offers', 'startDate', 'endDate'));
    }

    public function campaigns(Request $request)
    {
        $campaigns = Campaign::query();

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();

        $campaigns->whereBetween('start_date', [$startDate, $endDate]);

        $campaigns = $campaigns->latest()->get();
        
        return view('reports.campaigns', compact('campaigns', 'startDate', 'endDate'));
    }

    public function events(Request $request)
    {
        $events = Event::query();

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();

        $events->whereBetween('start_date', [$startDate, $endDate]);

        $events = $events->latest()->get();
        
        return view('reports.events', compact('events', 'startDate', 'endDate'));
    }

    public function ads(Request $request)
    {
        $ads = SubscribeAdsSubscription::query();

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();

        $ads->whereBetween('start_date', [$startDate, $endDate]);

        $ads = $ads->latest()->get();

        $totalPrice = $ads->sum(function ($ad) {
            return $ad->adsPackage->price ?? 0;
        });
        
        return view('reports.ads', compact('ads', 'startDate', 'endDate', 'totalPrice'));
    }
}
