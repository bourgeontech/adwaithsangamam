@php $brochure = $brochure ?? null; @endphp
<div class="row">
    <div class="col-md-8">
        <div class="form-group mb-3">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control @error('title') is-invalid state-invalid @enderror"
                placeholder="Enter title" value="{{ old('title', $brochure->title ?? '') }}" required autofocus/>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group mb-3">
            <label class="form-label">Display Order</label>
            <input type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid state-invalid @enderror"
                value="{{ old('sort_order', $brochure->sort_order ?? 0) }}"/>
            <small class="text-muted">Lower numbers appear first.</small>
            @error('sort_order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-8">
        <div class="form-group mb-3">
            <label class="form-label">Image @if(!$brochure)<span class="text-danger">*</span>@endif</label>
            <input type="file" name="image" accept="image/*" id="brochure-image"
                class="form-control @error('image') is-invalid state-invalid @enderror" {{ $brochure ? '' : 'required' }}/>
            <small class="text-muted">JPG, PNG or WEBP, up to 5 MB.@if($brochure) Leave empty to keep the current image.@endif</small>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <img id="brochure-preview" src="{{ $brochure && $brochure->image ? asset($brochure->image) : '' }}" alt=""
             style="max-width:100%; max-height:140px; border-radius:6px; {{ $brochure && $brochure->image ? '' : 'display:none;' }}">
    </div>

    <div class="col-md-12">
        <div class="form-group mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" rows="6" class="form-control @error('content') is-invalid state-invalid @enderror"
                placeholder="Enter content">{{ old('content', $brochure->content ?? '') }}</textarea>
            @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-check form-switch mb-3">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                {{ old('is_active', $brochure->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Show on home page</label>
        </div>
    </div>

    <div class="col-md-12 text-end">
        <a href="{{ route('brochures.index') }}" class="btn btn-danger" title="Click here to cancel">
            <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
        </a>
        <button class="btn btn-success" type="submit" title="Click here to save">
            <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
        </button>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('brochure-image').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('brochure-preview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>
@endpush
