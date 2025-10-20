@extends('layouts.app')

@section('links')
    <!-- Jsvector Maps -->
    <link rel="stylesheet" href="{{ asset('assets/libs/jsvectormap/css/jsvectormap.min.css') }}">
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div>
                <h4 class="mb-0">Hi, welcome back!</h4>
                {{-- <p class="mb-0 text-muted">Sales monitoring dashboard template.</p> --}}
            </div>
        </div>

        <!-- Start::row-1 -->
        <div class="row">
            @foreach ($dashboard['vendorsBySubscription'] as $key => $value)
                <div class="col-sm-12 col-lg-6 col-xl-3">
                    <div class="card card-img-holder">
                        <div class="card-body list-icons p-0">
                            <div class="clearfix px-4 pt-3">
                                <div class="float-end  mt-2">
                                    <span class="text-primary ">
                                        <i class="si si-people fs-30"></i>
                                    </span>
                                </div>
                                <div class="float-start">
                                    <p class="card-text text-muted mb-1">{{ $key }}</p>
                                    <h4>{{ $value }}</h4>
                                </div>
                            </div>
                            <div class="card-footer p-0">
                                <p class="text-muted mb-0 px-4 p-3">Total Registration</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- End::row-1 -->

        <!-- Start::row-2 -->
        <div class="row">
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-people fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendors</p>
                                <h4>{{ $dashboard['todayVendors'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Today Registration</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-people fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendors</p>
                                <h4>{{ $dashboard['monthlyVendors'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Month Registration</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-people fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendors</p>
                                <h4>{{ $dashboard['lastMonthVendors'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Last Month Registration</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-people fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendors</p>
                                <h4>{{ $dashboard['totalVendors'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Total Registration</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-people fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Customers</p>
                                <h4>{{ $dashboard['todayCustomers'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Today Registration</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-people fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Customers</p>
                                <h4>{{ $dashboard['monthlyUsers'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Month Registration</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-people fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Customers</p>
                                <h4>{{ $dashboard['lastMonthCustomers'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Last Month Registration</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-people fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Customers</p>
                                <h4>{{ $dashboard['totalCustomers'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Total Registration</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-tag fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Offers</p>
                                <h4>{{ $dashboard['currentMonthOffers'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Current Month</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-bulb fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Campaigns</p>
                                <h4>{{ $dashboard['currentMonthCampaigns'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Current Month</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-calendar fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Events</p>
                                <h4>{{ $dashboard['currentMonthEvents'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Current Month</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-screen-smartphone fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Ads</p>
                                <h4>{{ $dashboard['currentMonthAds'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Current Month</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-tag fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Offers</p>
                                <h4>{{ $dashboard['lastMonthOffers'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Last Month</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-bulb fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Campaigns</p>
                                <h4>{{ $dashboard['lastMonthCampaigns'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Last Month</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-calendar fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Events</p>
                                <h4>{{ $dashboard['lastMonthEvents'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Last Month</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-screen-smartphone fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Ads</p>
                                <h4>{{ $dashboard['lastMonthAds'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Last Month</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end mt-2">
                                <span class="text-danger">
                                    <i class="si si-user-unfollow fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendors Not Subscribed</p>
                                <h4>{{ $dashboard['todayVendorsNotSubscribed'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Today</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end mt-2">
                                <span class="text-danger">
                                    <i class="si si-user-unfollow fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendors Not Subscribed</p>
                                <h4>{{ $dashboard['monthVendorsNotSubscribed'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">This Month</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end mt-2">
                                <span class="text-danger">
                                    <i class="si si-user-unfollow fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendors Not Subscribed</p>
                                <h4>{{ $dashboard['totalVendorsNotSubscribed'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Total</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-wallet fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendor Subscription</p>
                                <h4>{{ $dashboard['vendorCurrentRevenue'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Current Month Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-credit-card fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Ads Subscription</p>
                                <h4>{{ $dashboard['adsRevenueCurrentMonth'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Current Month Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-wallet fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendor Subscription</p>
                                <h4>{{ $dashboard['vendorLastMonthRevenue'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Last Month Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-credit-card fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Ads Subscription</p>
                                <h4>{{ $dashboard['adsRevenueLastMonth'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Last Month Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-wallet fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Vendor Subscription</p>
                                <h4>{{ $dashboard['vendorTotalRevenue'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Total Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-xl-3">
                <div class="card card-img-holder">
                    <div class="card-body list-icons p-0">
                        <div class="clearfix px-4 pt-3">
                            <div class="float-end  mt-2">
                                <span class="text-primary ">
                                    <i class="si si-credit-card fs-30"></i>
                                </span>
                            </div>
                            <div class="float-start">
                                <p class="card-text text-muted mb-1">Ads Subscription</p>
                                <h4>{{ $dashboard['adsRevenueTotal'] }}</h4>
                            </div>
                        </div>
                        <div class="card-footer p-0">
                            <p class="text-muted mb-0 px-4 p-3">Total Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End::row-2 -->

        <!-- row opened -->
        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-flex justify-content-between">
                            <h4 class="card-title mb-0">Revenue</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="monthlyRevenueChart" height="120"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- row closed -->
    </div>
@endsection

@section('script')

@endsection

@section('custom-js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('monthlyRevenueChart').getContext('2d');

    const monthlyRevenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($dashboard['graph']['labels']),
            datasets: [
                {
                    label: 'Vendor Revenue',
                    data: @json($dashboard['graph']['vendorRevenue']),
                    borderColor: 'rgb(219, 53, 63)',
                    backgroundColor: 'rgba(219, 53, 63, 0.1)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Ads Revenue',
                    data: @json($dashboard['graph']['adsRevenue']),
                    borderColor: 'rgba(251, 188, 11)',
                    backgroundColor: 'rgba(251, 188, 11, 0.1)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Total Revenue',
                    data: @json($dashboard['graph']['totalRevenue']),
                    borderColor: 'rgba(34, 192, 60)',
                    backgroundColor: 'rgba(34, 192, 60, 0.1)',
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: false,
                    text: 'Revenue Comparison by Month'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Amount (INR ₹)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month'
                    }
                }
            }
        }
    });
</script>

@endsection