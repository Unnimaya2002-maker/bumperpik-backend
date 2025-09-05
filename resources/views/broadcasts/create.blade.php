@extends('layouts.app')

@section('links')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title fs-21 mb-1">Create Broadcast</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('broadcasts.index') }}">Broadcasts</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header Close -->

        @if(session('success'))
            <div class="alert alert-solid-success alert-dismissible fs-15 fade show mb-4">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fs-15 fade show mb-4">
                <strong>There were some errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        <!-- Page Content Start -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            Create Broadcast
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('broadcasts.store') }}">
                            @csrf
                            <div class="row mb-3">

                                <!-- Title -->
                                <div class="col-sm-6 mt-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                        name="title" value="{{ old('title') }}" placeholder="Enter broadcast title">
                                </div>

                                <!-- Type -->
                                <div class="col-sm-6 mt-3">
                                    <label for="type" class="form-label">Send To</label>
                                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                                        <option value="">Select Recipient Type</option>
                                        <option value="App\Models\Vendor" {{ old('type') == 'App\Models\Vendor' ? 'selected' : '' }}>Vendors</option>
                                        <option value="App\Models\Customer" {{ old('type') == 'App\Models\Customer' ? 'selected' : '' }}>Customers</option>
                                    </select>
                                </div>

                                <div class="col-sm-12 mt-3 d-none" id="vendorWrap">
                                    <label class="form-label">Select Vendors</label>
                                    <select class="form-control js-multi" id="vendorSelect" name="recipients[]" multiple>
                                        @php $oldRecipients = collect(old('recipients', []))->map(fn($v) => (string) $v)->toArray(); @endphp
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}" @if(in_array((string) $vendor->id, $oldRecipients)) selected @endif>
                                                {{ $vendor->establishment_name ?? $vendor->name ?? 'Vendor #' . $vendor->id }}
                                                @if($vendor->phone_number) • {{ $vendor->phone_number }} @endif
                                                @if($vendor->email) • {{ $vendor->email }} @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="allVendors" name="all_vendors"
                                            value="1" {{ old('all_vendors') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="allVendors">Send to all Vendors</label>
                                    </div>
                                </div>

                                <div class="col-sm-12 mt-3 d-none" id="customerWrap">
                                    <label class="form-label">Select Customers</label>
                                    <select class="form-control js-multi" id="customerSelect" name="recipients[]" multiple>
                                        @php $oldRecipients = collect(old('recipients', []))->map(fn($v) => (string) $v)->toArray(); @endphp
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}" @if(in_array((string) $customer->id, $oldRecipients)) selected @endif>
                                                {{ $customer->name ?? 'Customer #' . $customer->id }}
                                                @if($customer->phone_number) • {{ $customer->phone_number }} @endif
                                                @if($customer->email) • {{ $customer->email }} @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="allCustomers"
                                            name="all_customers" value="1" {{ old('all_customers') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="allCustomers">Send to all Customers</label>
                                    </div>
                                </div>

                                <!-- Message -->
                                <div class="col-12 mt-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea name="message" id="message" rows="5"
                                        class="form-control @error('message') is-invalid @enderror"
                                        placeholder="Enter broadcast message">{{ old('message') }}</textarea>
                                </div>

                            </div>

                            <button class="btn btn-primary">Send Broadcast</button>
                        </form>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        (function () {
            const $type = $('#type');
            const $vendorWrap = $('#vendorWrap');
            const $customerWrap = $('#customerWrap');
            const $vendorSelect = $('#vendorSelect');
            const $customerSelect = $('#customerSelect');
            const $allVendors = $('#allVendors');
            const $allCustomers = $('#allCustomers');

            function toggleRecipients() {
                const val = $type.val();
                if (val === 'App\\Models\\Vendor') {
                    $vendorWrap.removeClass('d-none');
                    $customerWrap.addClass('d-none');
                } else if (val === 'App\\Models\\Customer') {
                    $customerWrap.removeClass('d-none');
                    $vendorWrap.addClass('d-none');
                } else {
                    $vendorWrap.addClass('d-none');
                    $customerWrap.addClass('d-none');
                }
            }

            function toggleVendorSelect() {
                if ($allVendors.is(':checked')) {
                    $vendorSelect.prop('disabled', true).val(null).trigger('change');
                } else {
                    $vendorSelect.prop('disabled', false);
                }
            }

            function toggleCustomerSelect() {
                if ($allCustomers.is(':checked')) {
                    $customerSelect.prop('disabled', true).val(null).trigger('change');
                } else {
                    $customerSelect.prop('disabled', false);
                }
            }

            $('.js-multi').select2({
                placeholder: 'Select recipients...',
                allowClear: true,
                width: '100%'
            });

            $type.on('change', toggleRecipients);
            $allVendors.on('change', toggleVendorSelect);
            $allCustomers.on('change', toggleCustomerSelect);

            // init
            toggleRecipients();
            toggleVendorSelect();
            toggleCustomerSelect();
        })();
    </script>
@endsection