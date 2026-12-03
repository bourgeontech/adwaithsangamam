@extends('admin.layouts.app')

@section('content')
@php $title = $group ? 'Edit Guest Group' : 'Add Guest Group'; @endphp
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Guest Groups</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('special-guests.index') }}" title="Click here to go to special guests">Special Guests</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('guest-groups.index') }}" title="Click here to go to guest groups">Guest Groups</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('guest-groups.index') }}" class="btn btn-secondary bg-purple" title="Click here to go back">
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
                    <h4 class="card-title"><i class="fas {{ $group ? 'fa-edit' : 'fa-plus' }} me-2"></i>{{ $title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ $group ? route('guest-groups.update', $group) : route('guest-groups.store') }}" method="post">
                        @csrf
                        @if($group) @method('PUT') @endif

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label class="form-label">Group Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid state-invalid @enderror"
                                        placeholder="e.g. Peethadhipathis, Dignitaries, Chief Guests"
                                        value="{{ old('name', $group->name ?? '') }}" required autofocus/>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid state-invalid @enderror"
                                        value="{{ old('sort_order', $group->sort_order ?? 0) }}"/>
                                    <small class="text-muted">Lower numbers appear first on the Special Guests page.</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Description <small class="text-muted">(optional)</small></label>
                                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid state-invalid @enderror"
                                        placeholder="A short line shown under the group name">{{ old('description', $group->description ?? '') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                        {{ old('is_active', $group->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Show on website</label>
                                </div>
                            </div>

                            <div class="col-md-12 text-end">
                                <a href="{{ route('guest-groups.index') }}" class="btn btn-danger" title="Click here to cancel">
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
