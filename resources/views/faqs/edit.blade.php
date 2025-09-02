@extends('layouts.app')

@section('links')
@endsection

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title fs-21 mb-1">FAQ Edit</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('faqs.index') }}">Faqs</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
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
                            Edit FAQ
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('faqs.update', $faq->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <div>
                                        <input type="radio" class="btn-check" name="for_app" id="is_vendor" value="vendor"
                                            {{ old('for_app', $faq->is_vendor ? 'vendor' : '') === 'vendor' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-info m-1 ms-0" for="is_vendor">Vendor</label>

                                        <input type="radio" class="btn-check" name="for_app" id="is_customer" value="customer"
                                            {{ old('for_app', $faq->is_customer ? 'customer' : '') === 'customer' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-info m-1 ms-0" for="is_customer">Customer</label>
                                    </div>
                                    @error('for_app')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-sm-12 mt-3">
                                    <label for="question" class="form-label">Question</label>
                                    <input type="text" class="form-control @error('question') is-invalid @enderror" id="question" name="question"
                                        placeholder="Write FAQ question" value="{{ old('question', $faq->question) }}">
                                    @error('question')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-sm-12 mt-3">
                                    <label for="answer" class="form-label">Answer</label>
                                    <textarea name="answer" id="answer" class="form-control @error('answer') is-invalid @enderror"
                                            placeholder="Write your answer here...">{{ old('answer', $faq->answer) }}</textarea>
                                    @error('answer')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button class="btn btn-primary">Update</button>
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
@endsection
