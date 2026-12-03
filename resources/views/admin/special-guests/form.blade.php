@extends('admin.layouts.app')

@section('content')
@php $title = $guest ? 'Edit Special Guest' : 'Add Special Guest'; @endphp
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Special Guests</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('special-guests.index') }}" title="Click here to go to special guests">Special Guests</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('special-guests.index') }}" class="btn btn-secondary bg-purple" title="Click here to go back">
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
                    <h4 class="card-title"><i class="fas {{ $guest ? 'fa-edit' : 'fa-star' }} me-2"></i>{{ $title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ $guest ? route('special-guests.update', $guest) : route('special-guests.store') }}"
                          method="post" enctype="multipart/form-data">
                        @csrf
                        @if($guest) @method('PUT') @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid state-invalid @enderror"
                                        placeholder="Full name with title" value="{{ old('name', $guest->name ?? '') }}" required autofocus/>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Designation / Title</label>
                                    <input type="text" name="designation" class="form-control @error('designation') is-invalid state-invalid @enderror"
                                        placeholder="e.g. Governor of Telangana, Peethadhipathi" value="{{ old('designation', $guest->designation ?? '') }}"/>
                                    @error('designation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Group</label>
                                    @php $selectedGroup = old('guest_group_id', $guest->guest_group_id ?? request('group')); @endphp
                                    <select name="guest_group_id" class="form-select @error('guest_group_id') is-invalid state-invalid @enderror">
                                        <option value="">— No group (shown under "Other Guests") —</option>
                                        @foreach($groups as $group)
                                            <option value="{{ $group->id }}" {{ (string) $selectedGroup === (string) $group->id ? 'selected' : '' }}>
                                                {{ $group->name }}{{ $group->is_active ? '' : ' (hidden)' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Sub group on the Special Guests page. <a href="{{ route('guest-groups.index') }}">Manage groups</a></small>
                                    @error('guest_group_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Visit / Event Date <small class="text-muted">(optional)</small></label>
                                    <input type="date" name="visit_date" class="form-control @error('visit_date') is-invalid state-invalid @enderror"
                                        value="{{ old('visit_date', optional($guest->visit_date ?? null)->format('Y-m-d')) }}"/>
                                    @error('visit_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid state-invalid @enderror"
                                        value="{{ old('sort_order', $guest->sort_order ?? 0) }}"/>
                                    <small class="text-muted">Lower numbers appear first.</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label class="form-label">Photo @if(!$guest)<span class="text-danger">*</span>@endif</label>
                                    <input type="file" name="photo" accept="image/*" id="photo-input"
                                        class="form-control @error('photo') is-invalid state-invalid @enderror" {{ $guest ? '' : 'required' }}/>
                                    <small class="text-muted">JPG, PNG or WEBP, up to 5 MB. A portrait photo looks best.@if($guest) Leave empty to keep the current photo.@endif</small>
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <img id="photo-preview" src="{{ $guest && $guest->photo ? asset($guest->photo) : '' }}" alt=""
                                     style="width:130px; height:160px; object-fit:cover; border-radius:8px; {{ $guest && $guest->photo ? '' : 'display:none;' }}">
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">About</label>
                                    <textarea name="about" rows="5" class="form-control @error('about') is-invalid state-invalid @enderror"
                                        placeholder="A few lines about the guest">{{ old('about', $guest->about ?? '') }}</textarea>
                                    @error('about')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                        {{ old('is_active', $guest->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Show on website</label>
                                </div>
                            </div>

                            <div class="col-md-12 text-end">
                                <a href="{{ route('special-guests.index') }}" class="btn btn-danger" title="Click here to cancel">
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
