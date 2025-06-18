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
                <h5 class="page-title fs-21 mb-1">Subscription</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Subscription</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center">
                <div class="mb-xl-0">
                    <a type="button" href="{{ route('subscriptions.create') }}" class="btn btn-primary"><i
                            class="mdi mdi-plus"></i> Create</a>
                </div>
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
                        <div class="card-title">
                            List
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Time Period</th>
                                        <th>Price</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subscriptions as $subscription)
                                        <tr>
                                            <td>{{ $subscription->name }}</td>
                                            <td>{{ ucfirst($subscription->time_period) }}</td>
                                            <td>{{ $subscription->price }}</td>
                                            <td>
                                                <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon" type="button"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#subscriptionViewModal-{{ $subscription->id }}"><i
                                                        class="ri-eye-line"></i>
                                                </a>
                                                <div class="modal fade" id="subscriptionViewModal-{{ $subscription->id }}"
                                                    tabindex="-1"
                                                    aria-labelledby="subscriptionViewModalLabel-{{ $subscription->id }}"
                                                    data-bs-keyboard="false" aria-hidden="true">
                                                    <!-- Scrollable modal -->
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h6 class="modal-title"
                                                                    id="subscriptionViewModalLabel-{{ $subscription->id }}">
                                                                    {{ $subscription->name }}
                                                                </h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <ul class="list-group">
                                                                    @foreach ($subscription->features as $feature)
                                                                        <li
                                                                            class="list-group-item d-flex justify-content-between align-items-center fw-semibold">
                                                                            {{ $feature->name }}

                                                                            @if ($feature->type === 'boolean')
                                                                                @if ($feature->pivot->value == 1)
                                                                                    <span class="badge bg-success"><i
                                                                                            class="bi bi-check-lg"></i></span>
                                                                                @else
                                                                                    <span class="badge bg-danger"><i
                                                                                            class="bi bi-x-lg"></i></span>
                                                                                @endif
                                                                            @elseif ($feature->type === 'value')
                                                                                <span
                                                                                    class="text-info">{{ $feature->pivot->value }}</span>
                                                                            @endif
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <a href="{{ route('subscriptions.edit', $subscription) }}"
                                                    class="btn btn-sm btn-warning btn-icon"><i class="ri-edit-box-line"></i></a>
                                                <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger btn-icon"
                                                        onclick="return confirm('Delete this subscription?')"><i
                                                            class="ri-delete-bin-6-line"></i></button>
                                                </form>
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
    <!-- Datatables Cdn -->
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