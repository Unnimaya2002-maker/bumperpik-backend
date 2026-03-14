@extends('layouts.app')

@section('links')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">
@endsection

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title fs-21 mb-1">Clients</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Clients</li>
                    </ol>
                </nav>
            </div>
            {{-- @can('vendor create')
            <div class="d-flex my-xl-auto right-content align-items-center">
                <div class="mb-xl-0">
                    <a type="button" href="{{ route('vendors.create') }}" class="btn btn-primary"><i
                            class="mdi mdi-plus"></i> Create</a>
                </div>
            </div>
            @endcan --}}
        </div>
        <!-- Page Header Close -->

        @if(session('success'))
            <div class="alert alert-solid-success alert-dismissible fs-15 fade show mb-4">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i
                        class="bi bi-x"></i></button>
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
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i
                        class="bi bi-x"></i></button>
            </div>
        @endif

        <!-- Page Content Start -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">Client List</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Establishment Name</th>
                                        <th>Phone Number</th>
                                        <th>Email</th>
                                        <th>Subscription</th>
                                        <th>Invoice</th>
                                        <th>Ad Invoice</th>
                                        @can('vendor edit')
                                            <th>Status</th>
                                            <th>Approval</th>
                                        @endcan
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($vendors as $vendor)
                                        <tr>
                                            <td>{{ $vendor->establishment_name }}</td>
                                            <td>{{ $vendor->phone_number }}</td>
                                            <td>{{ $vendor->email }}</td>
                                            <td>{{ $vendor->activeSubscription->subscription->name ?? 'N/A' }}</td>
                                            <td>
                                                @if ($vendor->activeSubscription && $vendor->activeSubscription->file)
                                                    <a href="{{ Storage::disk('s3')->url($vendor->activeSubscription->file) }}" 
                                                    target="_blank" 
                                                    class="link-primary">
                                                        INV-{{ str_pad($vendor->activeSubscription->id, 6, '0', STR_PAD_LEFT) }}
                                                    </a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                @if ($vendor->activeAdsSubscription && $vendor->activeAdsSubscription->file)
                                                    <a href="{{ Storage::disk('s3')->url($vendor->activeAdsSubscription->file) }}" 
                                                    target="_blank" 
                                                    class="link-primary">
                                                        ADINV-{{ str_pad($vendor->activeAdsSubscription->id, 6, '0', STR_PAD_LEFT) }}
                                                    </a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            @can('vendor edit')
                                                <td>
                                                    <form method="POST" action="{{ route('vendors.status-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
                                                        <div class="form-check form-check-md form-switch">
                                                            <input class="form-check-input {{ $vendor->approval == 'Accepted' ? 'form-checked-success' : ($vendor->approval == 'Rejected' ? 'form-checked-danger' : 'form-checked-secondary') }}" type="checkbox" name="status"
                                                                role="switch" {{ $vendor->status ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                        </div>
                                                    </form>
                                                </td>
                                                <td class="position-relative">
                                                    <form method="POST" action="{{ route('vendors.approval-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
                                                        <input type="hidden" name="rejection_reason" id="rejection_reason_{{ $vendor->id }}">

                                                        <select name="approval" id="approval" class="form-select approval-select" data-vendor-id="{{ $vendor->id }}" {{ $vendor->approval != 'Pending' ? 'disabled' : '' }}>
                                                            <option value="Pending" {{ $vendor->approval == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="Accepted" {{ $vendor->approval == 'Accepted' ? 'selected' : '' }}>Approved</option>
                                                            <option value="Rejected" {{ $vendor->approval == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                                        </select>
                                                    </form>
                                                    <!-- Modal -->
                                                    <div class="modal fade" id="rejectionModal-{{ $vendor->id }}" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Rejection Reason</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <textarea id="rejectionModalTextarea-{{ $vendor->id }}" class="form-control rejection-textarea" rows="4" maxlength="60" data-vendor-id="{{ $vendor->id }}" placeholder="Enter reason for rejection..."></textarea>
                                                                    <small class="text-muted">
                                                                        <span id="charCount-{{ $vendor->id }}">0</span>/60
                                                                    </small>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="button" class="btn btn-danger" onclick="submitRejection({{ $vendor->id }})">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endcan
                                            <td>
                                                @can('vendor view')
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon"
                                                        type="button" data-bs-toggle="modal"
                                                        data-bs-target="#vendorViewModal-{{ $vendor->id }}"><i
                                                            class="ri-eye-line"></i></a>
                                                    <div class="modal fade" id="vendorViewModal-{{ $vendor->id }}" tabindex="-1"
                                                        aria-labelledby="vendorViewModalLabel-{{ $vendor->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title"
                                                                        id="vendorViewModalLabel-{{ $vendor->id }}">Client Details
                                                                    </h6>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="table-responsive">
                                                                        <table class="table text-nowrap table-bordered">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <th scope="col">Establishment Name</th>
                                                                                    <td scope="col">{{ $vendor->establishment_name }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Brand Name</th>
                                                                                    <td scope="col">{{ $vendor->brand_name }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Phone Number</th>
                                                                                    <td scope="col">{{ $vendor->phone_number }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Email</th>
                                                                                    <td scope="col">{{ $vendor->email }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Establishment Address</th>
                                                                                    <td scope="col">{{ $vendor->establishment_address }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Outlet Address</th>
                                                                                    <td scope="col">{{ $vendor->outlet_address }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">GST Number</th>
                                                                                    <td scope="col">{{ $vendor->gst_number }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">GST Certificate</th>
                                                                                    <td scope="col">
                                                                                        @if ($vendor->gst_certificate)
                                                                                            <a href="{{ $vendor->gst_certificate }}" target="_blank" class="link-info">View</a> | <a href="{{ $vendor->gst_certificate }}" class="link-primary">Download</a>
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Category</th>
                                                                                    <td scope="col">
                                                                                        @foreach($vendor->categories as $category)
                                                                                            {{ $category->name }}@if(!$loop->last), @endif
                                                                                        @endforeach
                                                                                        @if($vendor->categories->isEmpty()) N/A @endif
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Subscription</th>
                                                                                    <td scope="col">
                                                                                        @if ($vendor->activeSubscription)
                                                                                            <div class="d-flex justify-content-between">
                                                                                                <div class="flex-grow-1 me-3">
                                                                                                    {{ $vendor->activeSubscription->subscription->name ?? 'N/A' }}<br>
                                                                                                    <span class="text-muted">{{ ucfirst($vendor->activeSubscription->subscription->time_period) ?? 'N/A' }} ({{ $vendor->activeSubscription->start_date }} - {{ $vendor->activeSubscription->end_date }})</span>
                                                                                                </div>
                                                                                                <div class="flex-shrink-0">
                                                                                                    {{ $vendor->activeSubscription->subscription->price ?? 'N/A' }}
                                                                                                </div>
                                                                                            </div>
                                                                                        @else
                                                                                            N/A
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Status</th>
                                                                                    <td scope="col"><span class="badge {{ $vendor->status ? 'bg-success-transparent' : 'bg-danger-transparent' }}">{{ $vendor->status ? 'Active' : 'Inactive' }}</span></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Approval</th>
                                                                                    <td scope="col"><span class="badge {{ $vendor->approval == 'Pending' ? 'bg-info-transparent' : ($vendor->approval == 'Accepted' ? 'bg-success-transparent' : 'bg-danger-transparent') }}">{{ $vendor->approval }}</span></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endcan

                                                {{-- @can('vendor edit')
                                                <a href="{{ route('vendors.edit', $vendor) }}"
                                                    class="btn btn-sm btn-warning btn-icon"><i class="ri-edit-box-line"></i></a>
                                                @endcan --}}

                                                @can('vendor delete')
                                                    <form action="{{ route('vendors.destroy', $vendor) }}" method="POST"
                                                        style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger btn-icon"
                                                            onclick="return confirm('Delete this vendor?')"><i
                                                                class="ri-delete-bin-6-line"></i></button>
                                                    </form>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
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
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="../assets/js/datatables.js"></script>
@endsection

@section('custom-js')
    <script>
        document.querySelectorAll('.approval-select').forEach(select => {
            select.addEventListener('change', function () {
                const vendorId = this.dataset.vendorId;
                const selectedValue = this.value;

                if (selectedValue === 'Rejected') {
                    const modal = new bootstrap.Modal(document.getElementById('rejectionModal-' + vendorId));
                    modal.show();
                    // Store temporarily selected "Rejected" in dataset for later
                    this.dataset.pending = true;
                    // Reset textarea
                    document.getElementById('rejectionModalTextarea-' + vendorId).value = '';
                } else {
                    // Directly submit form for Accepted or Pending
                    this.closest('form').submit();
                }
            });
        });

        document.querySelectorAll('[id^="rejectionModal-"]').forEach(modal => {
            modal.addEventListener('hidden.bs.modal', function () {
                const vendorId = this.id.replace('rejectionModal-', '');
                const select = document.querySelector(`select[data-vendor-id="${vendorId}"]`);

                if (select) {
                    select.value = 'Pending';
                }
            });
        });

        document.querySelectorAll('.rejection-textarea').forEach(textarea => {
            textarea.addEventListener('input', function () {
                const vendorId = this.dataset.vendorId;
                const currentLength = this.value.length;

                document.getElementById('charCount-' + vendorId).textContent = currentLength;
            });
        });

        function submitRejection(vendorId) {
            const reason = document.getElementById('rejectionModalTextarea-' + vendorId).value.trim();
            if (!reason) {
                alert('Please enter a rejection reason.');
                return;
            }

            // Set hidden input in form
            document.getElementById('rejection_reason_' + vendorId).value = reason;

            // Submit the related form
            document.querySelector(`select[data-vendor-id="${vendorId}"]`).closest('form').submit();
        }
    </script>
@endsection