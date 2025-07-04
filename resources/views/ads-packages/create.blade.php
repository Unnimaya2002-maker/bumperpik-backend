@extends('layouts.app')

@section('links')
@endsection

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title fs-21 mb-1">Subscription Create</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('subscriptions.index') }}">Subscriptions</a></li>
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

        <!-- Page Content Start -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            Create
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('subscriptions.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row gy-3">
                                <div class="col-sm-4">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Write Subscription Name" value="{{ old('name') }}">
                                </div>
                                <div class="col-sm-4">
                                    <label for="time_period" class="form-label">Time Period</label>
                                    <select name="time_period" id="time_period" class="form-select">
                                        <option value="monthly" {{ old('time_period') == 'monthly' ? 'selected' : '' }}>
                                            Monthly</option>
                                        <option value="quaterly" {{ old('time_period') == 'quaterly' ? 'selected' : '' }}>
                                            Quaterly</option>
                                        <option value="annually" {{ old('time_period') == 'annually' ? 'selected' : '' }}>Annually
                                        </option>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="text" class="form-control" id="price" name="price"
                                        placeholder="Write Plan Price" value="{{ old('price') }}">
                                </div>
                                <div class="col-12 mt-4">
                                    <h6 class="mb-3">Features</h6>
                                    <div class="row gy-3">
                                        @foreach($features as $feature)
                                            <div class="col-md-6">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <p class="mb-0">{{ $feature->name }}</p>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input feature-toggle" type="checkbox"
                                                            id="feature_toggle_{{ $feature->id }}" data-id="{{ $feature->id }}"
                                                            {{ old("features") ? (array_key_exists($feature->id, old("features")) ? 'checked' : '') : 'checked' }}>

                                                    </div>
                                                </div>

                                                <div id="feature_input_{{ $feature->id }}">
                                                    @if($feature->type === 'boolean')
                                                        <select name="features[{{ $feature->id }}]" class="form-select mt-2" {{ old("features.{$feature->id}") === null ? 'disabled' : '' }}>
                                                            <option value="1" {{ old("features.{$feature->id}") == '1' ? 'selected' : '' }}>Yes</option>
                                                            <option value="0" {{ old("features.{$feature->id}") == '0' ? 'selected' : '' }}>No</option>
                                                        </select>
                                                    @elseif($feature->type === 'value')
                                                        <input type="text" name="features[{{ $feature->id }}]"
                                                            class="form-control mt-2" placeholder="Enter value (e.g., Unlimited, 3)"
                                                            value="{{ old("features.{$feature->id}") }}" {{ old("features.{$feature->id}") === null ? 'disabled' : '' }}>
                                                    @endif
                                                </div>
                                            </div>

                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-primary mt-3">Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Content End -->
    </div>
@endsection

@section('script')
@endsection

@section('custom-js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.feature-toggle').forEach(function (toggle) {
                toggle.addEventListener('change', function () {
                    const id = this.dataset.id;
                    const inputDiv = document.getElementById('feature_input_' + id);
                    const input = inputDiv.querySelector('input, select');

                    if (this.checked) {
                        inputDiv.style.display = 'block';
                        if (input) input.disabled = false;
                    } else {
                        inputDiv.style.display = 'none';
                        if (input) {
                            input.disabled = true;
                            input.value = ''; // Optional: clear value
                        }
                    }
                });

                toggle.dispatchEvent(new Event('change'));
            });
        });
    </script>
@endsection