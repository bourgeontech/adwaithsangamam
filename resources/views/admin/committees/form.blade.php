@extends('admin.layouts.app')

@section('content')
@php $title = $committee ? 'Edit Committee' : 'Add New Committee'; @endphp
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Committees</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('committees.index') }}" title="Click here to go to committees">Committees</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('committees.index') }}" class="btn btn-secondary bg-purple" title="Click here to go back">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas {{ $committee ? 'fa-edit' : 'fa-plus' }} me-2"></i>{{ $title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ $committee ? route('committees.update', $committee) : route('committees.store') }}" method="post">
                        @csrf
                        @if($committee) @method('PUT') @endif

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label class="form-label">Committee Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid state-invalid @enderror"
                                        placeholder="e.g. Trust Board Members, Core Committee, Annadanam Committee"
                                        value="{{ old('name', $committee->name ?? '') }}" required autofocus/>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid state-invalid @enderror"
                                        value="{{ old('sort_order', $committee->sort_order ?? 0) }}"/>
                                    <small class="text-muted">Lower numbers appear first in the menu and page.</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Description <small class="text-muted">(optional)</small></label>
                                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid state-invalid @enderror"
                                        placeholder="A short line shown under the committee name">{{ old('description', $committee->description ?? '') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch mb-2">
                                    <input type="hidden" name="is_core" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_core" value="1" id="is_core"
                                        {{ old('is_core', $committee->is_core ?? \Illuminate\Support\Str::startsWith($committee->name ?? '', 'Core Committee')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_core">Core committee
                                        <small class="text-muted">— listed on the separate "Core Committees" page, members shown as names only</small></label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                        {{ old('is_active', $committee->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Show on website</label>
                                </div>
                            </div>

                            <div class="col-md-12 text-end">
                                <a href="{{ route('committees.index') }}" class="btn btn-danger" title="Click here to cancel">
                                    <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
                                </a>
                                <button class="btn btn-success" type="submit" title="Click here to save">
                                    <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div><!--end row-->
</div><!-- container -->
@endsection
