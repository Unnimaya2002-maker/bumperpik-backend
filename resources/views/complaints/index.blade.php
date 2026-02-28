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
                <h5 class="page-title fs-21 mb-1">Complaints</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Complaints</li>
                    </ol>
                </nav>
            </div>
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
                        <div class="card-title">Complaint List</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Customer</th>
                                        <th>Type</th>
                                        <th>Vendor's Offer</th>
                                        <th>Offer's Title</th>
                                        <th>Reason</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($complaints as $complaint)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $complaint->customer->name ?? $complaint->customer->phone_number ?? $complaint->customer->email }}</td>
                                            <td>{{ $complaint->type_label }}</td>
                                            <td>{{ $complaint->reportable->vendor->name ?? $complaint->reportable->vendor->email ?? $complaint->reportable->vendor->phone_number ?? 'N/A' }}</td>
                                            <td>{{ $complaint->reportable->title ?? 'N/A' }}</td>
                                            <td>{{ $complaint->reason }}</td>
                                            <td>
                                                @can('complaint view')
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon"
                                                        type="button" data-bs-toggle="modal"
                                                        data-bs-target="#complaintViewModal-{{ $complaint->id }}"><i
                                                            class="ri-eye-line"></i></a>
                                                    <div class="modal fade" id="complaintViewModal-{{ $complaint->id }}" tabindex="-1"
                                                        aria-labelledby="complaintViewModalLabel-{{ $complaint->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title"
                                                                        id="complaintViewModalLabel-{{ $complaint->id }}">Complaint Details
                                                                    </h6>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="table-responsive">
                                                                        <table class="table text-nowrap table-bordered">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <th scope="col">Type</th>
                                                                                    <td scope="col">{{ $complaint->type_label }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Vendor</th>
                                                                                    <td scope="col">{{ $complaint->reportable->vendor->name ?? $complaint->reportable->vendor->email ?? $complaint->reportable->vendor->phone_number ?? 'N/A' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Title</th>
                                                                                    <td scope="col">{{ $complaint->reportable->title ?? 'N/A' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Reason</th>
                                                                                    <td scope="col">{{ $complaint->reason }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Details</th>
                                                                                    <td scope="col">{{ $complaint->details ?? '-' }}</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endcan
                                                @can('complaint edit')
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-success btn-icon"
                                                        type="button" data-bs-toggle="modal"
                                                        data-bs-target="#complaintReplyModal-{{ $complaint->id }}"><i
                                                            class="ri-reply-line"></i></a>
                                                    <div class="modal fade" id="complaintReplyModal-{{ $complaint->id }}" tabindex="-1"
                                                        aria-labelledby="complaintReplyModalLabel-{{ $complaint->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <form action="{{ route('complaints.reply', $complaint) }}" method="POST">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <div class="modal-header">
                                                                        <h6 class="modal-title"
                                                                            id="complaintReplyModalLabel-{{ $complaint->id }}">Respond to Complaint
                                                                        </h6>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <textarea name="reply" id="reply" class="form-control">{{ old('reply') }}</textarea>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="submit" class="btn btn-success">Send</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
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