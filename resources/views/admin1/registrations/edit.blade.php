@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Edit Devotee Registration</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('registrations.index') }}">Devotee Registrations</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('registrations.index') }}" class="btn btn-secondary bg-purple">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <form action="{{ route('registrations.update', $devotee->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            {{-- ========== LEFT COLUMN ========== --}}
            <div class="col-lg-4">

                {{-- Profile Photo --}}
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-camera me-2"></i>Profile Photo</h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <img id="photoPreview"
                                 src="{{ (!empty($devotee->photo) && file_exists(public_path($devotee->photo))) ? asset($devotee->photo) : asset('no_image.jpg') }}"
                                 class="rounded img-fluid"
                                 style="width:160px;height:160px;object-fit:cover;border:3px solid #dee2e6;">
                        </div>
                        <label class="form-label fw-semibold">Upload New Photo</label>
                        <input type="file" class="form-control @error('photo') is-invalid @enderror"
                               name="photo" id="photoInput" accept="image/*"
                               onchange="previewPhoto(event)">
                        @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">JPG, PNG — Max 2MB. Leave blank to keep current.</small>
                    </div>
                </div>

                
                {{-- Unique ID --}}
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-id-badge me-2"></i>Unique ID</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info mb-0 text-center">
                            <span class="fs-5 fw-bold">{{ $devotee->unique_number }}</span><br>
                            <small class="text-muted">This ID cannot be changed.</small>
                        </div>
                        <input type="hidden" name="unique_number" value="{{ $devotee->unique_number }}">
                    </div>
                </div>

                {{-- Status --}}
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-toggle-on me-2"></i>Status</h4>
                    </div>
                    <div class="card-body">
                        <select class="form-control @error('status') is-invalid @enderror" name="status">
                            <option value="1" {{ old('status', $devotee->status) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $devotee->status) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

            </div>{{-- end col-lg-4 --}}

            {{-- ========== RIGHT COLUMN ========== --}}
            <div class="col-lg-8">

                {{-- Personal Information --}}
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-user me-2"></i>Personal Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            {{-- Full Name --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name', $devotee->name) }}"
                                       placeholder="Enter full name" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Age --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Age <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('age') is-invalid @enderror"
                                       name="age" value="{{ old('age', $devotee->age) }}"
                                       placeholder="Enter age" min="1" required>
                                @error('age')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Gender --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
                                <select class="form-control @error('gender') is-invalid @enderror" name="gender" required>
                                    <option value="">-- Select Gender --</option>
                                    <option value="Male"   {{ old('gender', $devotee->gender) == 'Male'   ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $devotee->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other"  {{ old('gender', $devotee->gender) == 'Other'  ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Devotee Type --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Devotee Type</label>
                                <select class="form-control @error('devotee_type_id') is-invalid @enderror" name="devotee_type_id">
                                    <option value="">-- Select Devotee Type --</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}"
                                            {{ old('devotee_type_id', $devotee->devotee_type_id) == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('devotee_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Attending For --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Attending For</label>
                                <input type="text" class="form-control @error('attending_for') is-invalid @enderror"
                                       name="attending_for" value="{{ old('attending_for', $devotee->attending_for) }}"
                                       placeholder="e.g. Pooja, Retreat...">
                                @error('attending_for')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- No. of Times Sabarimala --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">No. of Times Sabarimala</label>
                                <input type="number" class="form-control @error('no_times_sabarimala') is-invalid @enderror"
                                       name="no_times_sabarimala" value="{{ old('no_times_sabarimala', $devotee->no_times_sabarimala) }}"
                                       placeholder="Enter count" min="0">
                                @error('no_times_sabarimala')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Time Slot --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Time Slot</label>
                                <select class="form-control @error('time_slot') is-invalid @enderror" name="time_slot">
                                    <option value="">-- Select Time Slot --</option>
                                    @foreach($timeSlots as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ old('time_slot', $devotee->time_slot) == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('time_slot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Guruswamy ID --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Guruswamy ID</label>
                                <input type="number" class="form-control @error('guruswamy_id') is-invalid @enderror"
                                       name="guruswamy_id" value="{{ old('guruswamy_id', $devotee->guruswamy_id) }}"
                                       placeholder="Enter Guruswamy ID">
                                @error('guruswamy_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Pedda Guruswamy ID --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Pedda Guruswamy ID</label>
                                <input type="number" class="form-control @error('pedda_guruswamy_id') is-invalid @enderror"
                                       name="pedda_guruswamy_id" value="{{ old('pedda_guruswamy_id', $devotee->pedda_guruswamy_id) }}"
                                       placeholder="Enter Pedda Guruswamy ID">
                                @error('pedda_guruswamy_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Contact Information --}}
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-phone me-2"></i>Contact Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            {{-- Mobile --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Mobile <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('mobile') is-invalid @enderror"
                                       name="mobile" value="{{ old('mobile', $devotee->mobile) }}"
                                       placeholder="Enter mobile number" required>
                                @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email', $devotee->email) }}"
                                       placeholder="Enter email address">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Address Information --}}
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-map-marker-alt me-2"></i>Address Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            {{-- House Name --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">House Name</label>
                                <input type="text" class="form-control @error('address.house_name') is-invalid @enderror"
                                       name="address[house_name]"
                                       value="{{ old('address.house_name', $devotee->address->house_name ?? '') }}"
                                       placeholder="House / Flat name">
                                @error('address.house_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Street Name --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Street Name</label>
                                <input type="text" class="form-control @error('address.street_name') is-invalid @enderror"
                                       name="address[street_name]"
                                       value="{{ old('address.street_name', $devotee->address->street_name ?? '') }}"
                                       placeholder="Street name">
                                @error('address.street_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Area --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Area</label>
                                <input type="text" class="form-control @error('address.area') is-invalid @enderror"
                                       name="address[area]"
                                       value="{{ old('address.area', $devotee->address->area ?? '') }}"
                                       placeholder="Area / Locality">
                                @error('address.area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- District --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">District</label>
                                <input type="text" class="form-control @error('address.district') is-invalid @enderror"
                                       name="address[district]"
                                       value="{{ old('address.district', $devotee->address->district ?? '') }}"
                                       placeholder="District">
                                @error('address.district')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- State --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">State</label>
                                <input type="text" class="form-control @error('address.state') is-invalid @enderror"
                                       name="address[state]"
                                       value="{{ old('address.state', $devotee->address->state ?? '') }}"
                                       placeholder="State">
                                @error('address.state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Pincode --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Pincode</label>
                                <input type="text" class="form-control @error('address.pincode') is-invalid @enderror"
                                       name="address[pincode]"
                                       value="{{ old('address.pincode', $devotee->address->pincode ?? '') }}"
                                       placeholder="Pincode" maxlength="10">
                                @error('address.pincode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Submit Buttons --}}
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('registrations.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-pink">
                                <i class="fas fa-save me-1"></i> Update Registration
                            </button>
                        </div>
                    </div>
                </div>

            </div>{{-- end col-lg-8 --}}
        </div>{{-- end row --}}
    </form>

</div>
@endsection

@section('scripts')
<script>
    function previewPhoto(event) {
        const reader = new FileReader();
        reader.onload = () => {
            document.getElementById('photoPreview').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection