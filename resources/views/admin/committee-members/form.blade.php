@extends('admin.layouts.app')

@section('content')
@php $title = $member ? 'Edit Member' : 'Add New Member'; @endphp
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">{{ $committee->name }}</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('committees.index') }}" title="Click here to go to committees">Committees</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('committees.members.index', $committee) }}">{{ $committee->name }}</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('committees.members.index', $committee) }}" class="btn btn-secondary bg-purple" title="Click here to go back">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas {{ $member ? 'fa-edit' : 'fa-user-plus' }} me-2"></i>{{ $title }} &mdash; {{ $committee->name }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ $member ? route('committees.members.update', [$committee, $member]) : route('committees.members.store', $committee) }}"
                          method="post" enctype="multipart/form-data">
                        @csrf
                        @if($member) @method('PUT') @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid state-invalid @enderror"
                                        placeholder="Full name" value="{{ old('name', $member->name ?? '') }}" required autofocus/>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Designation</label>
                                    <input type="text" name="designation" class="form-control @error('designation') is-invalid state-invalid @enderror"
                                        placeholder="e.g. Chairman, Secretary, Treasurer, Member" value="{{ old('designation', $member->designation ?? '') }}"/>
                                    @error('designation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Place</label>
                                    <input type="text" name="place" class="form-control @error('place') is-invalid state-invalid @enderror"
                                        placeholder="e.g. Hyderabad" value="{{ old('place', $member->place ?? '') }}"/>
                                    @error('place')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid state-invalid @enderror"
                                        value="{{ old('sort_order', $member->sort_order ?? 0) }}"/>
                                    <small class="text-muted">Lower numbers appear first (e.g. Chairman = 1).</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label class="form-label">Photo</label>
                                    <input type="file" name="photo" accept="image/*" id="photo-input"
                                        class="form-control @error('photo') is-invalid state-invalid @enderror"/>
                                    <small class="text-muted">JPG, PNG or WEBP, up to 5 MB. A square or portrait photo looks best.@if($member && $member->photo) Leave empty to keep the current photo.@endif</small>
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($member && $member->photo)
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="remove_photo">
                                        <label class="form-check-label" for="remove_photo">Remove current photo</label>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <img id="photo-preview" src="{{ $member && $member->photo ? asset($member->photo) : '' }}" alt=""
                                     style="width:140px; height:140px; object-fit:cover; border-radius:50%; {{ $member && $member->photo ? '' : 'display:none;' }}">
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">About <small class="text-muted">(optional)</small></label>
                                    <textarea name="about" rows="3" class="form-control @error('about') is-invalid state-invalid @enderror"
                                        placeholder="A short note about this member">{{ old('about', $member->about ?? '') }}</textarea>
                                    @error('about')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                        {{ old('is_active', $member->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Show on website</label>
                                </div>
                            </div>

                            <div class="col-md-12 text-end">
                                <a href="{{ route('committees.members.index', $committee) }}" class="btn btn-danger" title="Click here to cancel">
                                    <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
                                </a>
                                @unless($member)
                                <button class="btn btn-primary" type="submit" name="save_and_new" value="1" title="Save and add another member">
                                    <i data-feather="plus" class="align-self-center icon-xs me-2"></i>Save &amp; Add Another
                                </button>
                                @endunless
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

@push('scripts')
<script>
    document.getElementById('photo-input').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('photo-preview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>
@endpush
