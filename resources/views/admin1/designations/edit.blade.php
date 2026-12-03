@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="row">
                        <div class="col">
                            <h4 class="page-title">Designations</h4>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('designations.index') }}">Designations</a></li>
                                <li class="breadcrumb-item active">Edit Designation</li>
                            </ol>
                        </div>
                        <div class="col-auto align-self-center">
                            <a href="{{ route('designations.index') }}" class="btn btn-secondary bg-purple">
                                Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-edit me-2"></i>Edit Designation</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('designations.update', $designation->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="form-label">Designation Name </label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                               placeholder="Enter temple area name" value="{{ old('name', $designation->name) }}" required />
                                        @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 text-end">
                                    <a href="{{ route('designations.index') }}" class="btn btn-danger">
                                        <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
                                    </a>
                                    <button class="btn btn-success" type="submit">
                                        <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
