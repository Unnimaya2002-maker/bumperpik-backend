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
                <h5 class="page-title fs-21 mb-1">Events</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Events</li>
                    </ol>
                </nav>
            </div>
            <div class="">
                <a href="{{ route('events.create') }}" class="btn btn-primary">Create</a>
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
                        <div class="card-title">Event List</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Client</th>
                                        <th>Title</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        @can('event edit')
                                            <th>Approval</th>
                                            <th>Block</th>
                                        @endcan
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($events as $event)
                                        <tr>
                                            <td>
                                                @if(is_null($event->vendor_id))
                                                    Admin
                                                @elseif($event->vendor)
                                                    {{ $event->vendor->establishment_name ?? $event->vendor->phone_number ?? $event->vendor->email ?? 'N/A' }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ $event->title }}</td>
                                            <td>{{ $event->address }}</td>
                                            <td>{{ $event->city }}</td>
                                            <td>{{ Carbon\Carbon::parse($event->start_date)->format("d-m-Y") }}</td>
                                            <td>{{ Carbon\Carbon::parse($event->end_date)->format("d-m-Y") }}</td>
                                            @can('event edit')
                                                <td class="position-relative">
                                                    @if ($event->approval != 'approved')
                                                        <div class="position-absolute top-0 start-0 w-100 {{ $event->approval == 'pending' ? 'bg-warning' : ($event->approval == 'rejected' ? 'bg-danger' : '') }}" style="height: 4px;"></div>
                                                    @endif
                                                    <form method="POST" action="{{ route('events.approval-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                                                        <input type="hidden" name="rejection_reason" id="rejection_reason_{{ $event->id }}">
                                                        
                                                        <select name="approval" class="form-select approval-select" data-event-id="{{ $event->id }}" {{ $event->approval != 'pending' ? 'disabled' : '' }}>
                                                            <option value="pending" {{ $event->approval == 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="approved" {{ $event->approval == 'approved' ? 'selected' : '' }}>Approved</option>
                                                            <option value="rejected" {{ $event->approval == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                        </select>
                                                    </form>
                                                    <!-- Modal -->
                                                    <div class="modal fade" id="rejectionModal-{{ $event->id }}" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Rejection Reason</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <textarea id="rejectionModalTextarea-{{ $event->id }}" class="form-control rejection-textarea" rows="4" maxlength="60" data-event-id="{{ $event->id }}" placeholder="Enter reason for rejection..."></textarea>
                                                                    <small class="text-muted">
                                                                        <span id="charCount-{{ $event->id }}">0</span>/60
                                                                    </small>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="button" class="btn btn-danger" onclick="submitRejection({{ $event->id }})">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <form method="POST" action="{{ route('events.status-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                                                        <div class="form-check form-check-md form-switch">
                                                            <input class="form-check-input" type="checkbox" name="is_blocked"
                                                                role="switch" {{ $event->is_blocked ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                        </div>
                                                    </form>
                                                </td>
                                            @endcan
                                            <td>
                                                @can('event view')
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon"
                                                        type="button" data-bs-toggle="modal"
                                                        data-bs-target="#eventViewModal-{{ $event->id }}"><i
                                                            class="ri-eye-line"></i></a>
                                                    <div class="modal fade" id="eventViewModal-{{ $event->id }}" tabindex="-1"
                                                        aria-labelledby="eventViewModalLabel-{{ $event->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title"
                                                                        id="eventViewModalLabel-{{ $event->id }}">Event Details
                                                                    </h6>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="table-responsive">
                                                                        <table class="table text-nowrap table-bordered">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <th scope="col">Client</th>
                                                                                    <td scope="col">{{ optional($event->vendor)->establishment_name }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Banner</th>
                                                                                    <td scope="col">
                                                                                        <img src="{{ Storage::disk('s3')->url($event->banner_image) }}" alt="Event Image" style="height: 60px; margin-right: 10px;">
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Title</th>
                                                                                    <td scope="col">{{ $event->title }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Description</th>
                                                                                    <td scope="col">{{ $event->description }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Address</th>
                                                                                    <td scope="col">{{ $event->address }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">City</th>
                                                                                    <td scope="col">{{ $event->city }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Facebook Link</th>
                                                                                    <td scope="col">{{ $event->facebook_link }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">YouTube Link</th>
                                                                                    <td scope="col">{{ $event->youtube_link }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Start Date</th>
                                                                                    <td scope="col">{{ Carbon\Carbon::parse($event->start_date)->format("d-m-Y") }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Start Time</th>
                                                                                    <td scope="col">{{ $event->start_time }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">End Date</th>
                                                                                    <td scope="col">{{ Carbon\Carbon::parse($event->end_date)->format("d-m-Y") }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">End Time</th>
                                                                                    <td scope="col">{{ $event->end_time }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Approval</th>
                                                                                    <td scope="col"><span class="badge {{ $event->approval == 'pending' ? 'bg-info-transparent' : ($event->approval == 'approved' ? 'bg-success-transparent' : 'bg-danger-transparent') }}">{{ $event->approval }}</span></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Block</th>
                                                                                    <td scope="col"><span class="badge {{ $event->is_blocked === 1 ? 'bg-danger-transparent' : 'bg-success-transparent' }}">{{ $event->is_blocked === 1 ? 'Yes' : 'No' }}</span></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endcan
                                                @if(is_null($event->vendor_id))
                                                    @can('event edit')
                                                        <a href="{{ route('events.edit', $event) }}"
                                                            class="btn btn-sm btn-warning btn-icon"><i class="ri-edit-box-line"></i></a>
                                                    @endcan
                                                @endif

                                                @can('event delete')
                                                    <form action="{{ route('events.destroy', $event) }}" method="POST"
                                                        style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger btn-icon"
                                                            onclick="return confirm('Delete this event?')"><i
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
                const eventId = this.dataset.eventId;
                const selectedValue = this.value;

                if (selectedValue === 'rejected') {
                    const modal = new bootstrap.Modal(document.getElementById('rejectionModal-' + eventId));
                    modal.show();
                    // Store temporarily selected "Rejected" in dataset for later
                    this.dataset.pending = true;
                    // Reset textarea
                    document.getElementById('rejectionModalTextarea-' + eventId).value = '';
                } else {
                    // Directly submit form for Accepted or Pending
                    this.closest('form').submit();
                }
            });
        });

        document.querySelectorAll('[id^="rejectionModal-"]').forEach(modal => {
            modal.addEventListener('hidden.bs.modal', function () {
                const eventId = this.id.replace('rejectionModal-', '');
                const select = document.querySelector(`select[data-event-id="${eventId}"]`);

                if (select) {
                    select.value = 'pending';
                }
            });
        });

        document.querySelectorAll('.rejection-textarea').forEach(textarea => {
            textarea.addEventListener('input', function () {
                const eventId = this.dataset.eventId;
                const currentLength = this.value.length;

                document.getElementById('charCount-' + eventId).textContent = currentLength;
            });
        });

        function submitRejection(eventId) {
            const reason = document.getElementById('rejectionModalTextarea-' + eventId).value.trim();
            if (!reason) {
                alert('Please enter a rejection reason.');
                return;
            }

            // Set hidden input in form
            document.getElementById('rejection_reason_' + eventId).value = reason;

            // Submit the related form
            document.querySelector(`select[data-event-id="${eventId}"]`).closest('form').submit();
        }
    </script>
@endsection