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
                <h5 class="page-title fs-21 mb-1">Ticket Conversion</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('tickets.index') }}">Tickets</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ticket Conversion</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center">
                @if($ticket->status !== 'closed')
                    <div class="pe-1 mb-xl-0">
                        <form action="{{ route('tickets.close', $ticket->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-danger">
                                Close Ticket
                            </button>
                        </form>
                    </div>
                @endif
                <div class="mb-xl-0">
                    <button type="button" class="btn btn-info" data-bs-toggle="modal"
                        data-bs-target="#ticketMessageModal">Compose</button>
                    <div class="modal fade" id="ticketMessageModal" tabindex="-1" aria-labelledby="ticketMessageModalLabel"
                        data-bs-keyboard="false" aria-hidden="true">
                        <!-- Scrollable modal -->
                        <div class="modal-dialog modal-dialog-centered">
                            <form class="modal-content" action="{{ route('tickets.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                                <div class="modal-header">
                                    <h6 class="modal-title" id="ticketMessageModalLabel">Message</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <textarea name="body" id="body" class="form-control" rows="5"
                                        required>{{ old('body') }}</textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Send</button>
                                </div>
                            </form>
                        </div>
                    </div>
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
                        <div class="card-title">Conversion</div>
                    </div>
                    <div class="card-body">
                        @foreach($ticket->messages->sortByDesc('id')->values() as $index => $message)
                            @php
                                $collapseId = 'collapseMessage' . $index;
                                $folder = class_basename($message->author_type) === 'Customer' ? 'customer_profiles' : 'vendor_profiles';
                                $imagePath = $message->author->image
                                    ? $folder . '/' . $message->author->image
                                    : $folder . '/user.png';
                            @endphp

                            <div class="mb-3 border-bottom pb-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ Storage::disk('s3')->url($imagePath) }}" alt="Sender Image"
                                            class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover;">

                                        <div>
                                            <strong>{{ $message->author->name ?? 'N/A' }}</strong><br>
                                            <small class="text-muted">{{ $message->created_at->format('d M Y H:i') }}</small>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#{{ $collapseId }}" aria-expanded="false"
                                            aria-controls="{{ $collapseId }}">
                                            View Message
                                        </button>

                                        @can('ticket delete')
                                            <form action="{{ route('ticket-message.destroy', $message) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this message?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm" type="submit">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>

                                <div class="collapse mt-2" id="{{ $collapseId }}">
                                    <div class="card card-body shadow-none">
                                        {{ $message->body }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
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