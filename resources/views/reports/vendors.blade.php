@extends('layouts.app')

@section('links')

@endsection

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title fs-21 mb-1">Report</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Client Report</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header Close -->

        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            Filter Report
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="row gx-3 gy-2 align-items-end mt-0">
                            <div class="col-sm-3">
                                <label for="start_date">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                    value="{{ $startDate ? $startDate->format('Y-m-d') : '' }}">
                            </div>
                            <div class="col-sm-3">
                                <label for="end_date">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                    value="{{ $endDate ? $endDate->format('Y-m-d') : '' }}" 
                                    max="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
                            </div>
                            <div class="col-sm-3">
                                <label for="subscription">Subscription</label>
                                <select class="form-select" id="subscription" name="subscription">
                                    <option value="">Select Subscription</option>
                                    @foreach ($subscriptions as $sub)
                                        <option value="{{ $sub }}" {{ $sub === $subscription ? 'selected' : '' }}>{{ $sub }}</option>
                                    @endforeach                                    
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Content Start -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card" id="printArea">
                    <div class="card-header justify-content-end">
                        <div class="col-auto p-0">
                            <button onclick="exportToCSV()" class="btn btn-sm btn-secondary">Export to CSV</button>
                        </div>
                        <div class="card-title w-100 text-center">Client Report</div>
                        <div class="w-100 text-center">
                            <small class="text-muted">
                                {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table text-nowrap" id="exportTable">
                                <thead class="table-primary">
                                    <tr>
                                        <th scope="col">Establishment Name</th>
                                        <th scope="col">Phone Number</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Subscription</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Approval</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($vendors as $vendor)
                                        <tr>
                                            <td scope="row">{{ $vendor->establishment_name }}</td>
                                            <td>{{ $vendor->phone_number }}</td>
                                            <td>{{ $vendor->email }}</td>
                                            <td>{{ $vendor->activeSubscription->subscription->name ?? 'N/A' }}</td>
                                            <td>{{ $vendor->activeSubscription->subscription->price ?? 0 }}</td>
                                            <td>{{ $vendor->approval }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="4" class="text-end">Total Price:</th>
                                        <th>{{ number_format($totalPrice, 2) }}</th>
                                        <th colspan="1"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Content End -->
    </div>
@endsection

@section('script')

@endsection

@section('custom-js')
<script>
    function exportToCSV() {
        let table = document.getElementById("exportTable");
        let rows = table.querySelectorAll("tr");
        let csv = [];

        rows.forEach(row => {
            let cols = row.querySelectorAll("th, td");
            let rowData = [];
            cols.forEach(col => rowData.push('"' + col.innerText.replace(/"/g, '""') + '"'));
            csv.push(rowData.join(","));
        });

        let csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
        let link = document.createElement("a");
        link.href = URL.createObjectURL(csvFile);
        link.download = "client_report.csv";
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>

@endsection