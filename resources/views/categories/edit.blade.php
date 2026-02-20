@extends('layouts.app')

@section('links')
@endsection

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title fs-21 mb-1">Category Edit</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a></li>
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
                        <form method="POST" action="{{ route('categories.update', $category->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row mb-3">
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="Write Category Name">
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <label for="slug" class="form-label">Slug (optional)</label>
                                    <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="Auto-generated if empty">
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <label for="icon" class="form-label">Icon</label>
                                    <input type="file" class="form-control" id="icon" name="icon">
                                    <div id="icon" class="form-text">
                                        Icon size should be of 512px.
                                    </div>
                                    @if ($category->image)
                                        <a href="{{ Storage::disk('s3')->url($category->image) }}" target="_blank" class="link-primary"><small>View Image</small></a>
                                    @endif
                                </div>
                            </div>
                            <div class="card shadow-none border-0 bg-light my-3">
                                <div class="card-header py-2 d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0">Sub Categories</h6>
                                    <button type="button" class="btn btn-secondary" id="add-subcategory">Add Subcategory</button>
                                </div>
                            </div>
                            
                            <div id="subcategories-container" class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Subcategory Name</th>
                                            <th>Subcategory Slug (optional)</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="subcategory-rows">
                                        @foreach ($category->children as $index => $sub)
                                            <tr>
                                                <td><input type="text" name="subcategories[{{ $index }}][name]" class="form-control"
                                                        placeholder="Subcategory name" value="{{ $sub->name }}"></td>
                                                <td><input type="text" name="subcategories[{{ $index }}][slug]" class="form-control"
                                                        placeholder="Optional" value="{{ $sub->slug }}"></td>
                                                <td><button type="button"
                                                        class="btn btn-danger btn-sm remove-subcategory">Remove</button></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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

@section('script')

@endsection

@section('custom-js')
    <script>
        let subcategoryIndex = {{ $category->children->count() }};

        $('#add-subcategory').click(function () {
            const row = `
                    <tr>
                        <td><input type="text" name="subcategories[${subcategoryIndex}][name]" class="form-control" placeholder="Subcategory name"></td>
                        <td><input type="text" name="subcategories[${subcategoryIndex}][slug]" class="form-control" placeholder="Optional"></td>
                        <td><button type="button" class="btn btn-danger btn-sm remove-subcategory">Remove</button></td>
                    </tr>
                `;
            $('#subcategory-rows').append(row);
            subcategoryIndex++;
        });

        $(document).on('click', '.remove-subcategory', function () {
            $(this).closest('tr').remove();
        });
    </script>
@endsection