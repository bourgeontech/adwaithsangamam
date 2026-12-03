@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="row">
                        <div class="col">
                            <h4 class="page-title">Numbers</h4>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('numbers.index') }}">Numbers</a></li>
                                <li class="breadcrumb-item active">Edit Number</li>
                            </ol>
                        </div>
                        <div class="col-auto align-self-center">
                            <a href="{{ route('numbers.index') }}" class="btn btn-secondary bg-purple">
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
                        <h4 class="card-title"><i class="fas fa-edit me-2"></i>Edit Number</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('numbers.update', $number->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Name *</label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                               placeholder="Enter temple area name" value="{{ old('name', $number->name) }}" required />
                                        @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Number *</label>
                                        <input type="number" name="number" class="form-control @error('number') is-invalid state-invalid @enderror"
                                            placeholder="Enter number" value="{{ old('number', $number->number) }}" required />
                                        @error('number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror    
                                    </div>
                                </div>

                                <div class="col-md-12 text-end">
                                    <a href="{{ route('numbers.index') }}" class="btn btn-danger">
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
