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
                <h5 class="page-title fs-21 mb-1">Vendors</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Vendors</li>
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
                        <div class="card-title">Vendor List</div>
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
                                            <td>{{ $vendor->subscription->name ?? 'N/A' }}</td>
                                            @can('vendor edit')
                                                <td>
                                                    <form method="POST" action="{{ route('vendors.status-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
                                                        <div class="form-check form-check-md form-switch">
                                                            <input class="form-check-input" type="checkbox" name="status"
                                                                role="switch" {{ $vendor->status ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                        </div>
                                                    </form>
                                                </td>
                                                <td>
                                                    <form method="POST" action="{{ route('vendors.approval-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
                                                        <select name="approval" id="approval" class="form-select" onchange="this.form.submit()">
                                                            <option value="Pending" {{ $vendor->approval == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="Accepted" {{ $vendor->approval == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                                                            <option value="Rejected" {{ $vendor->approval == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                                        </select>
                                                    </form>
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
                                                                        id="vendorViewModalLabel-{{ $vendor->id }}">Vendor Details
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
                                                                                    <td scope="col">{{ $vendor->gst_certificate }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Category</th>
                                                                                    <td scope="col">{{ $vendor->category->name ?? 'N/A' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Subscription</th>
                                                                                    <td scope="col">{{ $vendor->subscription->name ?? 'N/A' }}</td>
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
@endsection