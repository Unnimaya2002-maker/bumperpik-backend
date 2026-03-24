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
                <h5 class="page-title fs-21 mb-1">Contests</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contests</li>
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
                        <div class="card-title">Contest List</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Client</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        @can('contest edit')
                                            <th>Approval</th>
                                        @endcan
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contests as $contest)
                                        <tr>
                                            <td>{{ $contest->vendor->establishment_name ?? 'N/A' }}</td>
                                            <td>{{ $contest->title ?? 'N/A' }}</td>
                                            <td>
                                                @foreach($contest->vendor->categories as $category)
                                                    {{ $category->name }}@if(!$loop->last), @endif
                                                @endforeach
                                                @if($contest->vendor->categories->isEmpty()) N/A @endif
                                            </td>
                                            <td>{{ $contest->start_date ?? 'N/A' }}</td>
                                            <td>{{ $contest->end_date ?? 'N/A' }}</td>
                                            @can('contest edit')
                                                <td class="position-relative">
                                                    @if ($contest->approval != 'Accepted')
                                                        <div class="position-absolute top-0 start-0 w-100 {{ $contest->approval == 'Pending' ? 'bg-warning' : ($contest->approval == 'Rejected' ? 'bg-danger' : '') }}"
                                                            style="height: 4px;"></div>
                                                    @endif
                                                    <form method="POST" action="{{ route('contests.approval-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="contest_id" value="{{ $contest->id }}">
                                                        <input type="hidden" name="rejection_reason"
                                                            id="rejection_reason_{{ $contest->id }}">
                                                        <select name="approval" class="form-select approval-select"
                                                            data-contest-id="{{ $contest->id }}" {{ $contest->approval != 'Pending' ? 'disabled' : '' }}>
                                                            <option value="Pending" {{ $contest->approval == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="Accepted" {{ $contest->approval == 'Accepted' ? 'selected' : '' }}>Approved</option>
                                                            <option value="Rejected" {{ $contest->approval == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                                        </select>
                                                    </form>
                                                    <!-- Modal -->
                                                    <div class="modal fade" id="rejectionModal-{{ $contest->id }}" tabindex="-1"
                                                        aria-labelledby="rejectionModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Rejection Reason</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <textarea id="rejectionModalTextarea-{{ $contest->id }}"
                                                                        class="form-control rejection-textarea" rows="4"
                                                                        maxlength="60" data-contest-id="{{ $contest->id }}"
                                                                        placeholder="Enter reason for rejection..."></textarea>
                                                                    <small class="text-muted">
                                                                        <span id="charCount-{{ $contest->id }}">0</span>/60
                                                                    </small>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="button" class="btn btn-danger"
                                                                        onclick="submitRejection({{ $contest->id }})">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endcan
                                            <td>
                                                @can('contest view')
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon" type="button"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#contestSubmissionModal-{{ $contest->id }}"><i
                                                            class="ri-user-follow-line"></i></a>
                                                    <div class="modal fade" id="contestSubmissionModal-{{ $contest->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="contestSubmissionModalLabel-{{ $contest->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title"
                                                                        id="contestSubmissionModalLabel-{{ $contest->id }}">Contest
                                                                        Participant Details
                                                                    </h6>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="table-responsive">
                                                                        <table class="table text-nowrap table-bordered">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Customer</th>
                                                                                    <th>Content</th>
                                                                                    <th>File</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($contest->submissions as $submission)
                                                                                    <tr>
                                                                                        <td>{{ $submission->customer->name ?? $submission->customer->email ?? $submission->customer->phone ?? 'N/A' }}
                                                                                        </td>
                                                                                        <td>{{ $submission->text_content ?? 'N/A' }}
                                                                                        </td>
                                                                                        <td>
                                                                                            @if ($submission->file_path && $submission->is_file == 1)
                                                                                                <img src="{{ Storage::disk('s3')->url($submission->file_path) }}"
                                                                                                    alt="Contest Image"
                                                                                                    style="height: 60px; margin-right: 10px;">
                                                                                            @elseif($submission->file_url && $submission->is_url == 1)
                                                                                                <img src="{{ $submission->file_url }}"
                                                                                                    alt="Contest Image"
                                                                                                    style="height: 60px; margin-right: 10px;">
                                                                                            @else
                                                                                                File is not required.
                                                                                            @endif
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
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon" type="button"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#contestRegistrationModal-{{ $contest->id }}"><i
                                                            class="ri-user-add-line"></i></a>
                                                    <div class="modal fade" id="contestRegistrationModal-{{ $contest->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="contestRegistrationModalLabel-{{ $contest->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title"
                                                                        id="contestRegistrationModalLabel-{{ $contest->id }}">
                                                                        Contest Registration Details
                                                                    </h6>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="table-responsive">
                                                                        <table class="table text-nowrap table-bordered">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Name</th>
                                                                                    <th>Email</th>
                                                                                    <th>Phone</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($contest->registrations as $registration)
                                                                                    <tr>
                                                                                        <td>{{ $registration->name ?? 'N/A' }}</td>
                                                                                        <td>{{ $registration->email ?? 'N/A' }}</td>
                                                                                        <td>{{ $registration->phone ?? 'N/A' }}</td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon" type="button"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#contestViewModal-{{ $contest->id }}"><i
                                                            class="ri-eye-line"></i></a>
                                                    <div class="modal fade" id="contestViewModal-{{ $contest->id }}" tabindex="-1"
                                                        aria-labelledby="contestViewModalLabel-{{ $contest->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title"
                                                                        id="contestViewModalLabel-{{ $contest->id }}">Contest
                                                                        Details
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
                                                                                    <td scope="col">
                                                                                        {{ $contest->vendor->establishment_name ?? 'N/A' }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Category</th>
                                                                                    <td scope="col">
                                                                                        @foreach($contest->vendor->categories as $category)
                                                                                            {{ $category->name }}@if(!$loop->last),
                                                                                            @endif
                                                                                        @endforeach
                                                                                        @if($contest->vendor->categories->isEmpty())
                                                                                        N/A @endif
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Title</th>
                                                                                    <td scope="col">{{ $contest->title ?? 'N/A'  }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Description</th>
                                                                                    <td scope="col">
                                                                                        {{ $contest->description ?? 'N/A'  }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">No. Of Participants</th>
                                                                                    <td scope="col">
                                                                                        {{ $contest->no_of_participants ?? 'N/A'  }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Terms</th>
                                                                                    <td scope="col">{{ $contest->terms ?? 'N/A'  }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Start Date</th>
                                                                                    <td scope="col">
                                                                                        {{ $contest->start_date ?? 'N/A'  }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">End Date</th>
                                                                                    <td scope="col">
                                                                                        {{ $contest->end_date ?? 'N/A'  }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Is Required File</th>
                                                                                    <td scope="col">
                                                                                        {{ $contest->is_required_file == '1' ? 'True' : 'False' }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Media</th>
                                                                                    <td scope="col">
                                                                                        @forelse ($contest->media as $file)
                                                                                            @if($file->type === 'image')
                                                                                                <img src="{{ Storage::disk('s3')->url($file->file_path) }}"
                                                                                                    alt="Contest Image"
                                                                                                    style="height: 60px; margin-right: 10px;">
                                                                                            @elseif($file->type === 'video')
                                                                                                <video
                                                                                                    src="{{ Storage::disk('s3')->url($file->file_path) }}"
                                                                                                    controls
                                                                                                    style="height: 60px; margin-right: 10px;"></video>
                                                                                            @endif
                                                                                        @empty
                                                                                            <span>No media uploaded.</span>
                                                                                        @endforelse
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Approval</th>
                                                                                    <td scope="col"><span
                                                                                            class="badge {{ $contest->approval == 'Pending' ? 'bg-info-transparent' : ($contest->approval == 'Accepted' ? 'bg-success-transparent' : 'bg-danger-transparent') }}">{{ $contest->approval }}</span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endcan

                                                @can('contest delete')
                                                    <form action="{{ route('contests.destroy', $contest) }}" method="POST"
                                                        style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger btn-icon"
                                                            onclick="return confirm('Delete this contest?')"><i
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
                const contestId = this.dataset.contestId;
                const selectedValue = this.value;

                if (selectedValue === 'Rejected') {
                    const modal = new bootstrap.Modal(document.getElementById('rejectionModal-' + contestId));
                    modal.show();
                    // Store temporarily selected "Rejected" in dataset for later
                    this.dataset.pending = true;
                    // Reset textarea
                    document.getElementById('rejectionModalTextarea-' + contestId).value = '';
                } else {
                    // Directly submit form for Accepted or Pending
                    this.closest('form').submit();
                }
            });
        });

        document.querySelectorAll('[id^="rejectionModal-"]').forEach(modal => {
            modal.addEventListener('hidden.bs.modal', function () {
                const contestId = this.id.replace('rejectionModal-', '');
                const select = document.querySelector(`select[data-contest-id="${contestId}"]`);

                if (select) {
                    select.value = 'Pending';
                }
            });
        });

        document.querySelectorAll('.rejection-textarea').forEach(textarea => {
            textarea.addEventListener('input', function () {
                const contestId = this.dataset.contestId;
                const currentLength = this.value.length;

                document.getElementById('charCount-' + contestId).textContent = currentLength;
            });
        });

        function submitRejection(contestId) {
            const reason = document.getElementById('rejectionModalTextarea-' + contestId).value.trim();
            if (!reason) {
                alert('Please enter a rejection reason.');
                return;
            }

            // Set hidden input in form
            document.getElementById('rejection_reason_' + contestId).value = reason;

            // Submit the related form
            document.querySelector(`select[data-contest-id="${contestId}"]`).closest('form').submit();
        }
    </script>
@endsection