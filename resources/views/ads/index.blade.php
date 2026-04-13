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
                <h5 class="page-title fs-21 mb-1">Ads</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ads</li>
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
                        <div class="card-title">Ad List</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Client</th>
                                        <th>Banner</th>
                                        <th>Subscription</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        @can('ad edit')
                                            <th>Is Block</th>
                                            <th>Approval</th>
                                        @endcan
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ads as $ad)
                                        <tr>
                                            <td>{{ $ad->vendor->establishment_name }}</td>
                                            <td>
                                                <img src="{{ Storage::disk('s3')->url($ad->banner_image) }}" alt="Banner Image" style="height: 60px; margin-right: 10px;">
                                            </td>
                                            <td>{{ $ad->vendor->activeAdsSubscription->adsPackage->name ?? '' }}</td>
                                            <td>{{ Carbon\Carbon::parse($ad->start_date)->format("d-m-Y") }}</td>
                                            <td>{{ Carbon\Carbon::parse($ad->end_date)->format("d-m-Y") }}</td>
                                            @can('ad edit')
                                                <td>
                                                    <form method="POST" action="{{ route('ads.status-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="ad_id" value="{{ $ad->id }}">
                                                        <div class="form-check form-check-md form-switch">
                                                            <input class="form-check-input" type="checkbox" name="is_blocked"
                                                                role="switch" {{ $ad->is_blocked ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                        </div>
                                                    </form>
                                                </td>
                                                <td class="position-relative">
                                                    @if ($ad->approval != 'Accepted')
                                                        <div class="position-absolute top-0 start-0 w-100 {{ $ad->approval == 'Pending' ? 'bg-warning' : ($ad->approval == 'Rejected' ? 'bg-danger' : '') }}" style="height: 4px;"></div>
                                                    @endif
                                                    <form method="POST" action="{{ route('ads.approval-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="ad_id" value="{{ $ad->id }}">
                                                        <input type="hidden" name="rejection_reason" id="rejection_reason_{{ $ad->id }}">

                                                        <select name="approval" class="form-select approval-select" data-ad-id="{{ $ad->id }}" {{ $ad->approval != 'Pending' ? 'disabled' : '' }}>
                                                            <option value="Pending" {{ $ad->approval == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="Accepted" {{ $ad->approval == 'Accepted' ? 'selected' : '' }}>Approved</option>
                                                            <option value="Rejected" {{ $ad->approval == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                                        </select>
                                                    </form>
                                                    <!-- Modal -->
                                                    <div class="modal fade" id="rejectionModal-{{ $ad->id }}" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Rejection Reason</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <textarea id="rejectionModalTextarea-{{ $ad->id }}" class="form-control rejection-textarea" rows="4" maxlength="60" data-ad-id="{{ $ad->id }}" placeholder="Enter reason for rejection..."></textarea>
                                                                    <small class="text-muted">
                                                                        <span id="charCount-{{ $ad->id }}">0</span>/60
                                                                    </small>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="button" class="btn btn-danger" onclick="submitRejection({{ $ad->id }})">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endcan
                                            <td>
                                                @can('ad view')
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon"
                                                        type="button" data-bs-toggle="modal"
                                                        data-bs-target="#adViewModal-{{ $ad->id }}"><i
                                                            class="ri-eye-line"></i></a>
                                                    <div class="modal fade" id="adViewModal-{{ $ad->id }}" tabindex="-1"
                                                        aria-labelledby="adViewModalLabel-{{ $ad->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title"
                                                                        id="adViewModalLabel-{{ $ad->id }}">Ad Details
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
                                                                                    <td scope="col">{{ $ad->vendor->establishment_name }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Banner</th>
                                                                                    <td scope="col">
                                                                                        <img src="{{ Storage::disk('s3')->url($ad->banner_image) }}" alt="Banner Image" style="height: 60px; margin-right: 10px;">
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Subscription</th>
                                                                                    <td scope="col">
                                                                                        <span class="float-end">{{ $ad->vendor->activeAdsSubscription->adsPackage->price ?? '' }}</span>
                                                                                        {{ $ad->vendor->activeAdsSubscription->adsPackage->name ?? '' }}
                                                                                        <br>
                                                                                        <span class="text-muted">
                                                                                            {{ $ad->vendor->activeAdsSubscription->start_date ?? '' }} - {{ $ad->vendor->activeAdsSubscription->end_date ?? '' }}
                                                                                        </span>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Start Date</th>
                                                                                    <td scope="col">{{ Carbon\Carbon::parse($ad->start_date)->format("d-m-Y") }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">End Date</th>
                                                                                    <td scope="col">{{ Carbon\Carbon::parse($ad->end_date)->format("d-m-Y") }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Is Block</th>
                                                                                    <td scope="col"><span class="badge {{ $ad->is_blocked === 1 ? 'bg-danger-transparent' : 'bg-success-transparent' }}">{{ $ad->is_blocked === 1 ? 'Yes' : 'No' }}</span></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endcan

                                                @can('ad delete')
                                                    <form action="{{ route('ads.destroy', $ad) }}" method="POST"
                                                        style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger btn-icon"
                                                            onclick="return confirm('Delete this ad?')"><i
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
                const adId = this.dataset.adId;
                const selectedValue = this.value;

                if (selectedValue === 'Rejected') {
                    const modal = new bootstrap.Modal(document.getElementById('rejectionModal-' + adId));
                    modal.show();
                    // Store temporarily selected "Rejected" in dataset for later
                    this.dataset.pending = true;
                    // Reset textarea
                    document.getElementById('rejectionModalTextarea-' + adId).value = '';
                } else {
                    // Directly submit form for Accepted or Pending
                    this.closest('form').submit();
                }
            });
        });

        document.querySelectorAll('.rejection-textarea').forEach(textarea => {
            textarea.addEventListener('input', function () {
                const adId = this.dataset.adId;
                const currentLength = this.value.length;

                document.getElementById('charCount-' + adId).textContent = currentLength;
            });
        });

        document.querySelectorAll('[id^="rejectionModal-"]').forEach(modal => {
            modal.addEventListener('hidden.bs.modal', function () {
                const adId = this.id.replace('rejectionModal-', '');
                const select = document.querySelector(`select[data-ad-id="${adId}"]`);

                if (select) {
                    select.value = 'Pending';
                }
            });
        });

        function submitRejection(adId) {
            const reason = document.getElementById('rejectionModalTextarea-' + adId).value.trim();
            if (!reason) {
                alert('Please enter a rejection reason.');
                return;
            }

            // Set hidden input in form
            document.getElementById('rejection_reason_' + adId).value = reason;

            // Submit the related form
            document.querySelector(`select[data-ad-id="${adId}"]`).closest('form').submit();
        }
    </script>
@endsection
