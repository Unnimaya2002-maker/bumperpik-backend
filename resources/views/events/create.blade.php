@extends('layouts.app')

@section('links')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title fs-21 mb-1">Create Event</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Events</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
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

        <div class="row">
            <div class="col-xl-12 mx-auto">
                <div class="card custom-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Add New Event</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Banner Image <span class="text-danger">*</span></label>
                                    <input type="file" name="banner_image" class="form-control" accept="image/*">
                                    <small class="text-muted">Max size: 30MB (jpeg, png, jpg)</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                        placeholder="Enter event title" required>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3"
                                    placeholder="Enter short event description">{{ old('description') }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Address <span class="text-danger">*</span></label>
                                <input type="text" name="address" class="form-control" value="{{ old('address') }}"
                                    placeholder="Enter address" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">City</label>
                                    <select class="js-example-basic-single" name="city" id="city">
                                        <option value="">Select City</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->name }}" {{ old('city') == $city->name ? 'selected' : '' }}>{{ $city->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Social Links -->
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Facebook Link</label>
                                    <input type="url" name="facebook_link" class="form-control"
                                        value="{{ old('facebook_link') }}" placeholder="https://facebook.com/...">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Instagram Link</label>
                                    <input type="url" name="instagram_link" class="form-control"
                                        value="{{ old('instagram_link') }}" placeholder="https://instagram.com/...">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">YouTube Link</label>
                                    <input type="url" name="youtube_link" class="form-control"
                                        value="{{ old('youtube_link') }}" placeholder="https://youtube.com/...">
                                </div>
                            </div>

                            <!-- Start & End Dates -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                    <input type="text" name="start_date" id="start_date" class="form-control"
                                        placeholder="Select start date" value="{{ old('start_date') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Start Time <span class="text-danger">*</span></label>
                                    <input type="text" name="start_time" id="start_time" class="form-control"
                                        placeholder="Select start time" value="{{ old('start_time') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">End Date</label>
                                    <input type="text" name="end_date" id="end_date" class="form-control"
                                        placeholder="Select end date" value="{{ old('end_date') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">End Time</label>
                                    <input type="text" name="end_time" id="end_time" class="form-control"
                                        placeholder="Select end time" value="{{ old('end_time') }}">
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('events.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">Create Event</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('assets/js/select2.js') }}"></script>
@endsection

@section('custom-js')
    <script>
        flatpickr("#start_date", {
            dateFormat: "d-m-Y",
            minDate: "today"
        });
        flatpickr("#end_date", {
            dateFormat: "d-m-Y",
            minDate: "today"
        });
        flatpickr("#start_time", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "h:i K"
        });
        flatpickr("#end_time", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "h:i K"
        });
    </script>
@endsection