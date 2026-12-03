@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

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
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-control @error('status') is-invalid @enderror" name="status">
                            <option value="1" {{ old('status', $devotee->status) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $devotee->status) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Coordinator Willing --}}
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-user-check me-2"></i>Coordinator</h4>
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-semibold">Coordinator Willing</label>
                        <select class="form-control @error('is_coordinator_willing') is-invalid @enderror" name="is_coordinator_willing">
                            <option value="0" {{ old('is_coordinator_willing', $devotee->is_coordinator_willing) == 0 ? 'selected' : '' }}>No</option>
                            <option value="1" {{ old('is_coordinator_willing', $devotee->is_coordinator_willing) == 1 ? 'selected' : '' }}>Willing</option>
                            <option value="2" {{ old('is_coordinator_willing', $devotee->is_coordinator_willing) == 2 ? 'selected' : '' }}>Approved</option>
                        </select>
                        @error('is_coordinator_willing')<div class="invalid-feedback">{{ $message }}</div>@enderror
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

                            {{-- Attending For --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Attending For <span class="text-danger">*</span></label>
                                <select class="form-control @error('attending_for') is-invalid @enderror"
                                        name="attending_for" id="attendingForSelect" onchange="toggleAttendingFields()">
                                    <option value="">-- Select --</option>
                                    <option value="Koti Namarchana"          {{ old('attending_for', $devotee->attending_for) == 'Koti Namarchana'          ? 'selected' : '' }}>Koti Namarchana</option>
                                    <option value="Soundarya Lahari Parayanam" {{ old('attending_for', $devotee->attending_for) == 'Soundarya Lahari Parayanam' ? 'selected' : '' }}>Koti Kumkumarchana</option>
                                    <option value="Sevadal"                  {{ old('attending_for', $devotee->attending_for) == 'Sevadal'                  ? 'selected' : '' }}>Sevadal</option>
                                    <option value="Devotee"                  {{ old('attending_for', $devotee->attending_for) == 'Devotee'                  ? 'selected' : '' }}>Devotee</option>
                                </select>
                                @error('attending_for')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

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

                            {{-- No. of Times Sabarimala (Koti Namarchana only) --}}
                            <div class="col-md-6 mb-3" id="sabariMalaField">
                                <label class="form-label fw-semibold">No. of Times Sabarimala</label>
                                <input type="number" class="form-control @error('no_times_sabarimala') is-invalid @enderror"
                                       name="no_times_sabarimala" value="{{ old('no_times_sabarimala', $devotee->no_times_sabarimala) }}"
                                       placeholder="Enter count" min="0">
                                @error('no_times_sabarimala')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Time Slot (Koti Namarchana only) --}}
                            {{-- Time Slot --}}



                      {{-- Time Slot (Koti Namarchana only) --}}
{{-- Time Slot (dynamic: Koti Namarchana vs Devotee) --}}
<div class="col-md-6 mb-3" id="timeSlotField">
    <label class="form-label fw-semibold">Time Slot</label>
    <select class="form-control @error('time_slot') is-invalid @enderror" name="time_slot" id="time_slot">
        <option value="">-- Select Time Slot --</option>
    </select>
    @error('time_slot')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>   

                            {{-- Slot Location --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Slot Location</label>
                                <select class="form-control @error('slot_location') is-invalid @enderror" name="slot_location">
                                    <option value="">-- Select --</option>
                                    <option value="Ground"  {{ old('slot_location', $devotee->slot_location) == 'Ground'  ? 'selected' : '' }}>Ground</option>
                                    <option value="Gallery" {{ old('slot_location', $devotee->slot_location) == 'Gallery' ? 'selected' : '' }}>Gallery</option>
                                </select>
                                @error('slot_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
{{-- ✅ Coordinator --}}
<div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">
        Coordinator
        @if($devotee->coordinator_id)
            <span class="badge bg-info ms-1">Auto-assigned</span>
        @endif
    </label>

    <select class="form-control @error('coordinator_id') is-invalid @enderror"
            name="coordinator_id" id="coordinatorSelect">
        <option value="">-- No Coordinator --</option>
        @foreach($coordinators as $c)
            <option value="{{ $c->id }}"
                {{ old('coordinator_id', $devotee->coordinator_id) == $c->id ? 'selected' : '' }}>
                {{ $c->name }} ({{ $c->unique_number }}) - {{ $c->mobile }}
            </option>
        @endforeach

        {{-- ✅ If current coordinator is not approved anymore, still show them --}}
        @if($devotee->coordinator_id && !$coordinators->contains('id', $devotee->coordinator_id))
            @php $currentCoord = \App\Models\Devotee::find($devotee->coordinator_id); @endphp
            @if($currentCoord)
                <option value="{{ $currentCoord->id }}" selected>
                    {{ $currentCoord->name }} ({{ $currentCoord->unique_number }}) - {{ $currentCoord->mobile }}
                    [Previously Assigned]
                </option>
            @endif
        @endif
    </select>

    @if($devotee->coordinator_id)
        <small class="text-muted">
            Currently assigned coordinator can be changed manually here.
        </small>
    @endif

    @error('coordinator_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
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

                            {{-- State --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('address.state') is-invalid @enderror"
                                       name="address[state]"
                                       value="{{ old('address.state', $devotee->address->state ?? '') }}"
                                       placeholder="State">
                                @error('address.state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- District (FK) --}}
                            {{-- District --}}
<div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">District <span class="text-danger">*</span></label>
    <select class="form-control @error('address.district_id') is-invalid @enderror"
            name="address[district_id]" id="district_id">
        <option value="">-- Select District --</option>
        @foreach($districts as $district)
            <option value="{{ $district->id }}"
                {{ old('address.district_id', $devotee->address->district_id ?? '') == $district->id ? 'selected' : '' }}>
                {{ $district->name }}
            </option>
        @endforeach
    </select>
    @error('address.district_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

{{-- Mandal --}}
<div class="col-md-6 mb-3">
    <label class="form-label fw-semibold">Mandal <span class="text-danger">*</span></label>
    <select class="form-control @error('address.mandal_id') is-invalid @enderror"
            name="address[mandal_id]" id="mandal_id">
        <option value="">-- Select Mandal --</option>
        @if(!empty($devotee->address->district_id))
            @foreach($mandals->where('district_id', $devotee->address->district_id) as $mandal)
                <option value="{{ $mandal->id }}"
                    {{ old('address.mandal_id', $devotee->address->mandal_id ?? '') == $mandal->id ? 'selected' : '' }}>
                    {{ $mandal->name }}
                </option>
            @endforeach
        @endif
    </select>
    @error('address.mandal_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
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

<script>
    function previewPhoto(event) {
        const reader = new FileReader();
        reader.onload = () => {
            document.getElementById('photoPreview').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    function toggleAttendingFields() {
        const val    = document.getElementById('attendingForSelect').value;
        const isKoti = val === 'Koti Namarchana';
        document.getElementById('sabariMalaField').style.display = isKoti ? '' : 'none';
        document.getElementById('timeSlotField').style.display   = isKoti ? '' : 'none';
    }

   function loadMandals(districtId, preselectMandalId) {
    const mandalSelect = document.getElementById('mandal_id');

    mandalSelect.innerHTML = '<option value="">Loading mandals...</option>';
    mandalSelect.disabled = true;

    if (!districtId) {
        mandalSelect.innerHTML = '<option value="">-- Select Mandal --</option>';
        mandalSelect.disabled = false;
        return;
    }

    fetch('/mandals/by-district/' + districtId, {
        credentials: 'same-origin'  // ✅ fixes auth session issue
    })
    .then(function(res) {
        // ✅ Detect redirect to login page
        if (res.redirected || res.url.includes('login')) {
            throw new Error('Session expired. Please login again.');
        }
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(function(data) {
        mandalSelect.innerHTML = '<option value="">-- Select Mandal --</option>';

        if (data.length === 0) {
            mandalSelect.innerHTML = '<option value="">No mandals found</option>';
            mandalSelect.disabled = false;
            return;
        }

        data.forEach(function(mandal) {
            const option       = document.createElement('option');
            option.value       = mandal.id;
            option.textContent = mandal.name;
            if (preselectMandalId && mandal.id == preselectMandalId) {
                option.selected = true;
            }
            mandalSelect.appendChild(option);
        });

        mandalSelect.disabled = false;
    })
    .catch(function(err) {
        console.error('Mandal load error:', err.message);
        mandalSelect.innerHTML = '<option value="">Error: ' + err.message + '</option>';
        mandalSelect.disabled = false;
    });
}
    document.addEventListener('DOMContentLoaded', function () {

        toggleAttendingFields();

        // Bind attending_for change
        document.getElementById('attendingForSelect')
            .addEventListener('change', toggleAttendingFields);

        // Bind district change — when user picks a NEW district, load its mandals (no pre-select)
        var districtEl = document.getElementById('district_id');
        if (districtEl) {
            districtEl.addEventListener('change', function () {
                loadMandals(this.value, null);
            });
        }

        // On page load: pre-populate mandals for the already-saved district & mandal
        var savedDistrictId = "{{ old('address.district_id', $devotee->address->district_id ?? '') }}";
        var savedMandalId   = "{{ old('address.mandal_id',   $devotee->address->mandal_id   ?? '') }}";

        if (savedDistrictId) {
            // Load mandals and pre-select the saved mandal
            loadMandals(savedDistrictId, savedMandalId);
        }
    });
</script>

<script>
    // ✅ Slot data passed from controller
    const kotiTimeSlots    = @json($timeSlots);
    const devoteeTimeSlots = @json($devoteeTimeSlots);

    // ✅ Current record's saved values (works with old() too, if you have it on this form)
    const currentAttendingFor = @json(old('attending_for', $devotee->attending_for));
    const currentTimeSlot     = @json(old('time_slot', $devotee->time_slot));

    function populateTimeSlot(type) {
        const select  = document.getElementById('time_slot');
        const wrapper = document.getElementById('timeSlotField');

        select.innerHTML = '<option value="">-- Select Time Slot --</option>';

        let options = {};
        if (type === 'Koti Namarchana') {
            options = kotiTimeSlots;
        } else if (type === 'Devotee') {
            options = devoteeTimeSlots;
        } else {
            // Soundarya Lahari Parayanam / Sevadal → no time slot
            wrapper.style.display = 'none';
            return;
        }

        wrapper.style.display = 'block';

        Object.keys(options).forEach(value => {
            const opt = document.createElement('option');
            opt.value = value;
            opt.text  = options[value];
            if (value === currentTimeSlot) opt.selected = true;
            select.appendChild(opt);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        populateTimeSlot(currentAttendingFor);

        // If this edit form also lets admin change attending_for,
        // re-populate the slot options when it changes.
        const attendingForSelect = document.querySelector('[name="attending_for"]');
        if (attendingForSelect) {
            attendingForSelect.addEventListener('change', function () {
                populateTimeSlot(this.value);
            });
        }
    });
</script>
@endsection