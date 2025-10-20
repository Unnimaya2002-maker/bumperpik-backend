<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Event;
use App\Models\Promotion;
use App\Models\SubscribeAdsSubscription;
use App\Models\VendorSubscription;
use App\Models\VendrAd;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Vendor;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $dashboard = [];
        $today = Carbon::today();
        $now = Carbon::now();
        $lastMonth = Carbon::now()->subMonth();
        $vendors = Vendor::whereHas('activeSubscription')
            ->with(['activeSubscription.subscription'])
            ->get();
        $totalSubs = VendorSubscription::with('subscription')->get();
        $currentMonthSubs = VendorSubscription::with('subscription')
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->get();
        $lastMonthSubs = VendorSubscription::with('subscription')
            ->whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->get();
        $adsTotalSubs = SubscribeAdsSubscription::with('adsPackage')->get();

        $adsCurrentMonthSubs = SubscribeAdsSubscription::with('adsPackage')
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->get();

        $adsLastMonthSubs = SubscribeAdsSubscription::with('adsPackage')
            ->whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->get();

        $months = collect(range(0, 11))->map(function ($i) {
            return Carbon::now()->subMonths($i)->startOfMonth();
        })->reverse();

        $vendorMonthlyRevenue = [];
        $adsMonthlyRevenue = [];
        $totalMonthlyRevenue = [];

        $dashboard['todayVendors'] = Vendor::whereDate('created_at', $today)->count();
        $dashboard['todayCustomers'] = Customer::whereDate('created_at', $today)->count();
        $dashboard['monthlyVendors'] = Vendor::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();

        $dashboard['monthlyUsers'] = Customer::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();

        $dashboard['lastMonthVendors'] = Vendor::whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->count();

        $dashboard['lastMonthCustomers'] = Customer::whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->count();

        $dashboard['totalVendors'] = Vendor::count();
        $dashboard['totalCustomers'] = Customer::count();

        $dashboard['todayVendorsNotSubscribed'] = Vendor::whereDate('created_at', $today)
            ->whereDoesntHave('vendorSubscriptions')
            ->count();

        $dashboard['monthVendorsNotSubscribed'] = Vendor::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->whereDoesntHave('vendorSubscriptions')
            ->count();

        $dashboard['totalVendorsNotSubscribed'] = Vendor::whereDoesntHave('vendorSubscriptions')
            ->count();

        $dashboard['currentMonthOffers'] = Promotion::where('type', 'offer')
            ->where('approval', 'Accepted')
            ->whereMonth('start_date', $now->month)
            ->whereYear('start_date', $now->year)
            ->count();

        $dashboard['currentMonthCampaigns'] = Campaign::where('approval', 'approved')
            ->whereMonth('start_date', $now->month)
            ->whereYear('start_date', $now->year)
            ->count();

        $dashboard['currentMonthEvents'] = Event::where('approval', 'approved')
            ->whereMonth('start_date', $now->month)
            ->whereYear('start_date', $now->year)
            ->count();

        $dashboard['lastMonthOffers'] = Promotion::where('type', 'offer')
            ->where('approval', 'Accepted')
            ->whereMonth('start_date', $lastMonth->month)
            ->whereYear('start_date', $lastMonth->year)
            ->count();

        $dashboard['lastMonthCampaigns'] = Campaign::where('approval', 'approved')
            ->whereMonth('start_date', $lastMonth->month)
            ->whereYear('start_date', $lastMonth->year)
            ->count();

        $dashboard['lastMonthEvents'] = Event::where('approval', 'approved')
            ->whereMonth('start_date', $lastMonth->month)
            ->whereYear('start_date', $lastMonth->year)
            ->count();

        $dashboard['currentMonthAds'] = VendrAd::whereMonth('start_date', $now->month)
            ->whereYear('start_date', $now->year)
            ->count();

        $dashboard['lastMonthAds'] = VendrAd::whereMonth('start_date', $lastMonth->month)
            ->whereYear('start_date', $lastMonth->year)
            ->count();

        $dashboard['vendorsBySubscription'] = $vendors
            ->groupBy(fn($vendor) => $vendor->activeSubscription->subscription->name ?? 'Unknown')
            ->map(fn($group) => $group->count())
            ->toArray();

        $dashboard['vendorTotalRevenue'] = $totalSubs->sum(fn($sub) => $sub->subscription->price ?? 0);
        $dashboard['vendorCurrentRevenue'] = $currentMonthSubs->sum(fn($sub) => $sub->subscription->price ?? 0);
        $dashboard['vendorLastMonthRevenue'] = $lastMonthSubs->sum(fn($sub) => $sub->subscription->price ?? 0);

        $dashboard['adsRevenueTotal'] = $adsTotalSubs->sum(fn($sub) => $sub->adsPackage->price ?? 0);
        $dashboard['adsRevenueCurrentMonth'] = $adsCurrentMonthSubs->sum(fn($sub) => $sub->adsPackage->price ?? 0);
        $dashboard['adsRevenueLastMonth'] = $adsLastMonthSubs->sum(fn($sub) => $sub->adsPackage->price ?? 0);

        foreach ($months as $month) {
            $vendorRevenue = VendorSubscription::with('subscription')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->get()
                ->sum(fn($sub) => $sub->subscription->price ?? 0);

            $adsRevenue = SubscribeAdsSubscription::with('adsPackage')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->get()
                ->sum(fn($sub) => $sub->adsPackage->price ?? 0);

            $label = $month->format('M Y');
            $vendorMonthlyRevenue[$label] = $vendorRevenue;
            $adsMonthlyRevenue[$label] = $adsRevenue;
            $totalMonthlyRevenue[$label] = $vendorRevenue + $adsRevenue;
        }

        $dashboard['graph'] = [
            'labels' => array_keys($vendorMonthlyRevenue),
            'vendorRevenue' => array_values($vendorMonthlyRevenue),
            'adsRevenue' => array_values($adsMonthlyRevenue),
            'totalRevenue' => array_values($totalMonthlyRevenue),
        ];

        return view('home', compact('dashboard'));
    }
}
