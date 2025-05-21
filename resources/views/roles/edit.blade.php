@extends('layouts.app')

@section('links')
    
@endsection

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title fs-21 mb-1">Edit Role</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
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
                            Edit Role
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('roles.update', $role->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="row mb-3">
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ $role->name }}" required>
                                </div>
                            </div>
                            @php
                                $groupedPermissions = collect($permissions)->groupBy(function($perm) {
                                    return explode(' ', $perm->name)[0];
                                });
                            @endphp
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">Permissions</th>
                                            <th scope="col">Create</th>
                                            <th scope="col">View</th>
                                            <th scope="col">Update</th>
                                            <th scope="col">Delete</th>
                                            <th scope="col">List</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($groupedPermissions as $group => $perms)
                                            <tr>
                                                <td class="text-capitalize">{{ str_replace('_', ' ', $group) }}</td>
                                                @foreach (['create', 'view', 'edit', 'delete', 'list'] as $action)
                                                    @php
                                                        $match = $perms->firstWhere('name', $group . ' ' . $action);
                                                    @endphp
                                                    <td>
                                                        @if ($match)
                                                        <div class="toggle mb-3 {{ $role->permissions->contains('id', $match->id) ? 'on' : '' }}">
                                                            <input type="checkbox" hidden name="permissions[]" id="permission-{{ $match->id }}" value="{{ $match->id }}" {{ $role->permissions->contains('id', $match->id) ? 'checked' : '' }}>
                                                            <span></span>
                                                        </div>
                                                        @else
                                                            —
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="mt-3">
                                    <button class="btn btn-primary">Update</button>
                                </div>
                            </div>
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
