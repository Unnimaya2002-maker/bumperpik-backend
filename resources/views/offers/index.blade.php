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
                <h5 class="page-title fs-21 mb-1">Offers</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Offers</li>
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
                        <div class="card-title">Offer List</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Client</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Discount</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        @can('offer edit')
                                            <th>Approval</th>
                                        @endcan
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($offers as $offer)
                                        <tr>
                                            <td>{{ $offer->vendor->establishment_name }}</td>
                                            <td>{{ $offer->title }}</td>
                                            <td>
                                                @foreach($offer->vendor->categories as $category)
                                                    {{ $category->name }}@if(!$loop->last), @endif
                                                @endforeach
                                                @if($offer->vendor->categories->isEmpty()) N/A @endif
                                            </td>
                                            <td>{{ $offer->discount }}</td>
                                            <td>{{ $offer->start_date ?? 'N/A' }}</td>
                                            <td>{{ $offer->end_date ?? 'N/A' }}</td>
                                            @can('offer edit')
                                                <td class="position-relative">
                                                    @if ($offer->approval != 'Accepted')
                                                        <div class="position-absolute top-0 start-0 w-100 {{ $offer->approval == 'Pending' ? 'bg-warning' : ($offer->approval == 'Rejected' ? 'bg-danger' : '') }}" style="height: 4px;"></div>
                                                    @endif
                                                    <form method="POST" action="{{ route('offers.approval-update') }}">
                                                        @csrf
                                                        <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                                                        <input type="hidden" name="rejection_reason" id="rejection_reason_{{ $offer->id }}">

                                                        <select name="approval" class="form-select approval-select" data-offer-id="{{ $offer->id }}" {{ $offer->approval != 'Pending' ? 'disabled' : '' }}>
                                                            <option value="Pending" {{ $offer->approval == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="Accepted" {{ $offer->approval == 'Accepted' ? 'selected' : '' }}>Approved</option>
                                                            <option value="Rejected" {{ $offer->approval == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                                        </select>
                                                    </form>
                                                    <!-- Modal -->
                                                    <div class="modal fade" id="rejectionModal-{{ $offer->id }}" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Rejection Reason</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <textarea id="rejectionModalTextarea-{{ $offer->id }}" class="form-control rejection-textarea" rows="4" maxlength="60" data-offer-id="{{ $offer->id }}" placeholder="Enter reason for rejection..."></textarea>
                                                                    <small class="text-muted">
                                                                        <span id="charCount-{{ $offer->id }}">0</span>/60
                                                                    </small>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="button" class="btn btn-danger" onclick="submitRejection({{ $offer->id }})">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endcan
                                            <td>
                                                @can('offer view')
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon"
                                                        type="button" data-bs-toggle="modal"
                                                        data-bs-target="#offerCartModal-{{ $offer->id }}"><i
                                                            class="ri-shopping-cart-2-line"></i></a>
                                                    <div class="modal fade" id="offerCartModal-{{ $offer->id }}" tabindex="-1"
                                                        aria-labelledby="offerCartModalLabel-{{ $offer->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title"
                                                                        id="offerCartModalLabel-{{ $offer->id }}">Cart Offer Details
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
                                                                                    <th>Contact</th>
                                                                                    <th>Date of Birth</th>
                                                                                    <th>Status</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($offer->carts as $cart)
                                                                                    <tr>
                                                                                        <td>{{ $cart->customer->name ?? 'N/A' }}</td>
                                                                                        <td>{{ $cart->customer->phone_number ?? $cart->customer->email ?? 'N/A' }}</td>
                                                                                        <td>{{ $cart->customer->dob ?? 'N/A' }}</td>
                                                                                        <td>{!! $cart->status === 1 ? '<i class="ri-checkbox-circle-fill fs-5 text-success"></i>' : '<i class="ri-close-circle-fill fs-5 text-danger"></i>' !!}</td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info btn-icon"
                                                        type="button" data-bs-toggle="modal"
                                                        data-bs-target="#offerViewModal-{{ $offer->id }}"><i
                                                            class="ri-eye-line"></i></a>
                                                    <div class="modal fade" id="offerViewModal-{{ $offer->id }}" tabindex="-1"
                                                        aria-labelledby="offerViewModalLabel-{{ $offer->id }}"
                                                        data-bs-keyboard="false" aria-hidden="true">
                                                        <!-- Scrollable modal -->
                                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title"
                                                                        id="offerViewModalLabel-{{ $offer->id }}">Offer Details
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
                                                                                    <td scope="col">{{ $offer->vendor->establishment_name }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Category</th>
                                                                                    <td scope="col">
                                                                                        @foreach($offer->vendor->categories as $category)
                                                                                            {{ $category->name }}@if(!$loop->last), @endif
                                                                                        @endforeach
                                                                                        @if($offer->vendor->categories->isEmpty()) N/A @endif
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Sub-category</th>
                                                                                    <td scope="col">{{ $offer->vendor->subCategory->name ?? 'N/A' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Brand</th>
                                                                                    @php
                                                                                        $brandLogoUrl = $offer->brand_logo
                                                                                            ? Storage::disk('s3')->url($offer->brand_logo)
                                                                                            : null;
                                                                                    @endphp
                                                                                    <td scope="col">
                                                                                        @if($brandLogoUrl)
                                                                                            <img src="{{ $brandLogoUrl }}" alt="Brand Logo" width="50" height="50" class="rounded-circle">
                                                                                        @else
                                                                                            {{ $offer->brand_name }}
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Heading</th>
                                                                                    <td scope="col">{{ $offer->heading }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Discount</th>
                                                                                    <td scope="col">{{ $offer->discount }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Title</th>
                                                                                    <td scope="col">{{ $offer->title }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Description</th>
                                                                                    <td scope="col">{{ $offer->description }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Terms</th>
                                                                                    <td scope="col">{{ $offer->terms }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Start Date</th>
                                                                                    <td scope="col">{{ $offer->start_date }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">End Date</th>
                                                                                    <td scope="col">{{ $offer->end_date }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Media</th>
                                                                                    <td scope="col">
                                                                                        @forelse ($offer->media as $file)
                                                                                            @if($file->type === 'image')
                                                                                                <img src="{{ Storage::disk('s3')->url($file->file_path) }}" alt="Offer Image" style="height: 60px; margin-right: 10px;">
                                                                                            @elseif($file->type === 'video')
                                                                                                <video src="{{ Storage::disk('s3')->url($file->file_path) }}" controls style="height: 60px; margin-right: 10px;"></video>
                                                                                            @endif
                                                                                        @empty
                                                                                            <span>No media uploaded.</span>
                                                                                        @endforelse
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th scope="col">Approval</th>
                                                                                    <td scope="col"><span class="badge {{ $offer->approval == 'Pending' ? 'bg-info-transparent' : ($offer->approval == 'Accepted' ? 'bg-success-transparent' : 'bg-danger-transparent') }}">{{ $offer->approval }}</span></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endcan

                                                @can('offer delete')
                                                    <form action="{{ route('offers.destroy', $offer) }}" method="POST"
                                                        style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger btn-icon"
                                                            onclick="return confirm('Delete this offer?')"><i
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
                const offerId = this.dataset.offerId;
                const selectedValue = this.value;

                if (selectedValue === 'Rejected') {
                    const modal = new bootstrap.Modal(document.getElementById('rejectionModal-' + offerId));
                    modal.show();
                    // Store temporarily selected "Rejected" in dataset for later
                    this.dataset.pending = true;
                    // Reset textarea
                    document.getElementById('rejectionModalTextarea-' + offerId).value = '';
                } else {
                    // Directly submit form for Accepted or Pending
                    this.closest('form').submit();
                }
            });
        });

        document.querySelectorAll('.rejection-textarea').forEach(textarea => {
            textarea.addEventListener('input', function () {
                const offerId = this.dataset.offerId;
                const currentLength = this.value.length;

                document.getElementById('charCount-' + offerId).textContent = currentLength;
            });
        });

        document.querySelectorAll('[id^="rejectionModal-"]').forEach(modal => {
            modal.addEventListener('hidden.bs.modal', function () {
                const offerId = this.id.replace('rejectionModal-', '');
                const select = document.querySelector(`select[data-offer-id="${offerId}"]`);

                if (select) {
                    select.value = 'Pending';
                }
            });
        });

        function submitRejection(offerId) {
            const reason = document.getElementById('rejectionModalTextarea-' + offerId).value.trim();
            if (!reason) {
                alert('Please enter a rejection reason.');
                return;
            }

            // Set hidden input in form
            document.getElementById('rejection_reason_' + offerId).value = reason;

            // Submit the related form
            document.querySelector(`select[data-offer-id="${offerId}"]`).closest('form').submit();
        }
    </script>
@endsection
