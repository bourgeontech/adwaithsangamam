@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Edit Mandal</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('mandals.index') }}">Mandals</a>
                            </li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('mandals.index') }}" class="btn btn-secondary bg-purple">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-map-marker-alt me-2"></i>Mandal Details
                    </h4>
                </div>

                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('mandals.update', $mandal->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- State (read-only display) --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">State</label>
                            <input type="text" class="form-control bg-light" value="Telangana" readonly>
                        </div>

                        {{-- District Dropdown --}}
                        <div class="mb-3">
                            <label for="district_id" class="form-label fw-semibold">
                                District <span class="text-danger">*</span>
                            </label>
                            <select name="district_id" id="district_id"
                                    class="form-control @error('district_id') is-invalid @enderror">
                                <option value="">-- Select District --</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}"
                                        {{ old('district_id', $mandal->district_id) == $district->id ? 'selected' : '' }}>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('district_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Mandal Name --}}
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                Mandal Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $mandal->name) }}"
                                   placeholder="Enter mandal name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i data-feather="save" class="align-self-center icon-xs me-1"></i> Update Mandal
                            </button>
                            <a href="{{ route('mandals.index') }}" class="btn btn-light px-4">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection