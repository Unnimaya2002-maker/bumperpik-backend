@extends('layouts.app')

@section('links')
@endsection

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div class="my-auto">
            <h5 class="page-title fs-21 mb-1">Edit Subscription</h5>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('subscriptions.index') }}">Subscriptions</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header Close -->

    @if(session('success'))
        <div class="alert alert-solid-success alert-dismissible fs-15 fade show mb-4">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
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
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
        </div>
    @endif

    <!-- Page Content Start -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Edit
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('subscriptions.update', $subscription->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row gy-3">
                            <div class="col-sm-4">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name', $subscription->name) }}" placeholder="Subscription Name">
                            </div>
                            <div class="col-sm-4">
                                <label for="time_period" class="form-label">Time Period</label>
                                <select name="time_period" id="time_period" class="form-select">
                                    <option value="monthly" {{ old('time_period', $subscription->time_period) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="quaterly" {{ old('time_period', $subscription->time_period) == 'quaterly' ? 'selected' : '' }}>Quaterly</option>
                                    <option value="annually" {{ old('time_period', $subscription->time_period) == 'annually' ? 'selected' : '' }}>Annually</option>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label for="price" class="form-label">Price</label>
                                <input type="text" class="form-control" id="price" name="price"
                                    value="{{ old('price', $subscription->price) }}" placeholder="Plan Price">
                            </div>

                            <div class="col-12 mt-4">
                                <h6 class="mb-3">Features</h6>
                                <div class="row gy-3">
                                    @foreach($features as $feature)
                                        @php
                                            $oldValue = old("features.{$feature->id}", $subscriptionFeatures[$feature->id] ?? null);
                                            $isChecked = old("features") 
                                                ? array_key_exists($feature->id, old("features")) 
                                                : array_key_exists($feature->id, $subscriptionFeatures);
                                        @endphp
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <p class="mb-0">{{ $feature->name }}</p>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input feature-toggle" type="checkbox"
                                                        id="feature_toggle_{{ $feature->id }}"
                                                        data-id="{{ $feature->id }}"
                                                        {{ $isChecked ? 'checked' : '' }}>
                                                </div>
                                            </div>

                                            <div id="feature_input_{{ $feature->id }}" style="{{ $isChecked ? '' : 'display: none;' }}">
                                                @if($feature->type === 'boolean')
                                                    <select name="features[{{ $feature->id }}]" class="form-select mt-2" {{ $isChecked ? '' : 'disabled' }}>
                                                        <option value="1" {{ $oldValue == '1' ? 'selected' : '' }}>Yes</option>
                                                        <option value="0" {{ $oldValue == '0' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                @elseif($feature->type === 'value')
                                                    <input type="text" name="features[{{ $feature->id }}]"
                                                        class="form-control mt-2"
                                                        value="{{ $oldValue }}"
                                                        placeholder="Enter value" {{ $isChecked ? '' : 'disabled' }}>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary mt-3">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Content End -->
</div>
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
                        input.value = '';
                    }
                }
            });

            toggle.dispatchEvent(new Event('change'));
        });
    });
</script>
@endsection