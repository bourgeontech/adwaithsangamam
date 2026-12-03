@extends('admin.layouts.app')

@section('content')
@php $title = $sponsor ? 'Edit Sponsor' : 'Add Sponsor'; @endphp
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Sponsors / Partners</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('sponsors.index') }}" title="Click here to go to sponsors">Sponsors / Partners</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('sponsors.index') }}" class="btn btn-secondary bg-purple" title="Click here to go back">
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
                    <h4 class="card-title"><i class="fas {{ $sponsor ? 'fa-edit' : 'fa-handshake' }} me-2"></i>{{ $title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ $sponsor ? route('sponsors.update', $sponsor) : route('sponsors.store') }}"
                          method="post" enctype="multipart/form-data">
                        @csrf
                        @if($sponsor) @method('PUT') @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid state-invalid @enderror"
                                        placeholder="Company / organisation name" value="{{ old('name', $sponsor->name ?? '') }}" required autofocus/>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label class="form-label">Type <span class="text-danger">*</span></label>
                                    <select name="type" class="form-select @error('type') is-invalid state-invalid @enderror" required>
                                        @foreach(\App\Models\Sponsor::TYPES as $type)
                                            <option value="{{ $type }}" {{ old('type', $sponsor->type ?? 'Sponsor') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                        @endforeach
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid state-invalid @enderror"
                                        value="{{ old('sort_order', $sponsor->sort_order ?? 0) }}"/>
                                    <small class="text-muted">Lower numbers appear first.</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Category <small class="text-muted">(what kind of sponsor / partner)</small></label>
                                    <input type="text" name="category" list="sponsor-categories" maxlength="100"
                                        class="form-control @error('category') is-invalid state-invalid @enderror"
                                        placeholder="e.g. Print Media Partner, Publicity Partner, Title Sponsor"
                                        value="{{ old('category', $sponsor->category ?? '') }}"/>
                                    <datalist id="sponsor-categories">
                                        @foreach(collect(['Title Sponsor', 'Associate Sponsor', 'Print Media Partner', 'Electronic Media Partner', 'Digital Media Partner', 'Publicity Partner', 'Hospitality Partner'])->merge($categories ?? [])->unique() as $cat)
                                            <option value="{{ $cat }}">
                                        @endforeach
                                    </datalist>
                                    <small class="text-muted">Shown as a heading on the Partners / Sponsors page. Pick a suggestion or type a new one.</small>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Website <small class="text-muted">(optional — the logo links here)</small></label>
                                    <input type="url" name="website" class="form-control @error('website') is-invalid state-invalid @enderror"
                                        placeholder="https://example.com" value="{{ old('website', $sponsor->website ?? '') }}"/>
                                    @error('website')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label class="form-label">Logo @if(!$sponsor)<span class="text-danger">*</span>@endif</label>
                                    <input type="file" name="logo" accept="image/*" id="logo-input"
                                        class="form-control @error('logo') is-invalid state-invalid @enderror" {{ $sponsor ? '' : 'required' }}/>
                                    <small class="text-muted">JPG, PNG or WEBP, up to 5 MB. A transparent PNG looks best.@if($sponsor) Leave empty to keep the current logo.@endif</small>
                                    @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <img id="logo-preview" src="{{ $sponsor && $sponsor->logo ? asset($sponsor->logo) : '' }}" alt=""
                                     style="width:180px; height:100px; object-fit:contain; background:#f8f8f8; border-radius:8px; {{ $sponsor && $sponsor->logo ? '' : 'display:none;' }}">
                            </div>

                            <div class="col-md-12">
                                <div class="form-check form-switch mb-3">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                        {{ old('is_active', $sponsor->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Show on home page</label>
                                </div>
                            </div>

                            <div class="col-md-12 text-end">
                                <a href="{{ route('sponsors.index') }}" class="btn btn-danger" title="Click here to cancel">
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
    document.getElementById('logo-input').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('logo-preview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>
@endpush
