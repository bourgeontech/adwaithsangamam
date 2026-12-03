@extends('devotees.layouts.app')

@section('content')
<div class="col-md-9">

    {{-- ==================== MY PROFILE VIEW ==================== --}}
    <div id="profileContent">
        <h4>My Profile</h4>
        <button class="btn btn-primary mb-3" onclick="showContent('editProfile')">Edit Profile</button>

        <div class="card p-4">
            <div class="row">

                {{-- Left: Details --}}
                <div class="col-md-6">

                    <p><strong>Unique ID:</strong> {{ $devotee->unique_number }}</p>
                    <p><strong>Name:</strong> {{ $devotee->name }}</p>
                    <p><strong>Mobile:</strong> {{ $devotee->mobile }}</p>
                    <p><strong>Email:</strong> {{ $devotee->email ?? '-' }}</p>
                    <p><strong>Age:</strong> {{ $devotee->age }}</p>
                    <p><strong>Gender:</strong> {{ $devotee->gender }}</p>
                    <p><strong>Attending For:</strong> {{ ucfirst($devotee->attending_for) }}</p>
                    <p><strong>Temple:</strong> {{ $devotee->temple->name ?? '-' }}</p>

                    @if($devotee->devoteeType)
                        <p><strong>Devotee Type:</strong> {{ $devotee->devoteeType->name }}</p>
                    @endif

                    @if($devotee->is_coordinator_willing == 2)
                        <p><strong>Role:</strong>
                            <span class="badge bg-primary">Mandal Coordinator</span>
                        </p>
                    @endif

                    @if($devotee->attending_for == 'Koti Namarchana')
                        <p><strong>No. of Deeksha Taken:</strong> {{ $devotee->no_times_sabarimala }}</p>
                        <p><strong>Time Slot:</strong> {{ ucfirst($devotee->time_slot) }}</p>
              
                    @endif

                    @if($devotee->slot_location)
                        <p><strong>Slot Location:</strong>
                            <span class="badge
                                @if($devotee->slot_location == 'Ground') bg-dark
                                @elseif($devotee->slot_location == 'Gallery') bg-warning text-dark
                                @else bg-secondary @endif">
                                {{ $devotee->slot_location }}
                            </span>
                        </p>
                    @endif

                    @if($devotee->coordinator)
                        <p><strong>Coordinator:</strong>
                            {{ $devotee->coordinator->name }} ({{ $devotee->coordinator->mobile }})
                        </p>
                    @endif

                    <hr>
                    <h6><strong>Address</strong></h6>
                    @if($devotee->address)
                        @if($devotee->address->house_name)
                            <p><strong>House Name:</strong> {{ $devotee->address->house_name }}</p>
                        @endif
                        @if($devotee->address->street_name)
                            <p><strong>Street:</strong> {{ $devotee->address->street_name }}</p>
                        @endif
                    
                        <p><strong>District:</strong> {{ $devotee->address->district->name ?? ($devotee->address->district ?? '-') }}</p>
                        <p><strong>Mandal:</strong> {{ $devotee->address->mandal->name ?? '-' }}</p>
                        <p><strong>State:</strong> {{ $devotee->address->state ?? '-' }}</p>
                    
                    @else
                        <p class="text-muted">No address on record.</p>
                    @endif

                </div>

                {{-- Right: Photo --}}
                <div class="col-md-6 text-center">
                    <p><strong>Profile Photo</strong></p>
                    <img src="{{ asset($devotee->photo ?? 'assets/img/id-photo.png') }}"
                         class="rounded-circle mb-3"
                         style="width:150px; height:150px; object-fit:cover;">
                </div>

            </div>
        </div>
    </div>

    {{-- ==================== EDIT PROFILE ==================== --}}
    <div id="editProfileContent" class="d-none">

        <h4>Edit Profile</h4>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card p-4">

            <form method="POST" action="{{ route('devotee.profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- ===== LEFT COLUMN ===== --}}
                    <div class="col-md-6">

                        {{-- Basic Info --}}
                        <h5 class="mb-3">Basic Info</h5>

                        <div class="mb-3">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $devotee->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label>Mobile</label>
                            <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                   value="{{ old('mobile', $devotee->mobile) }}">
                            @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $devotee->email) }}">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                     <div class="mb-3">
    <label>Age</label>
    <input type="number" name="age" id="age" class="form-control @error('age') is-invalid @enderror"
           value="{{ old('age', $devotee->age) }}" min="12">
    <div id="ageError" class="text-danger mt-1" style="display:none; font-size:14px;">
        Sorry, age below 12 is not allowed.
    </div>
    @error('age')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>


                        <div class="mb-3">
                            <label>Gender</label>
                            <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                                <option value="Male"   {{ old('gender', $devotee->gender) == 'Male'   ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $devotee->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other"  {{ old('gender', $devotee->gender) == 'Other'  ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!--<div class="mb-3">-->
                        <!--    <label>Attending For</label>-->
                        <!--    <select name="attending_for" id="attending_for" class="form-control @error('attending_for') is-invalid @enderror">-->
                        <!--        <option value="">Select</option>-->
                        <!--        <option value="Devotee"                    {{ old('attending_for', $devotee->attending_for) == 'Devotee'                    ? 'selected' : '' }}>Devotee</option>-->
                        <!--        <option value="Koti Namarchana"            {{ old('attending_for', $devotee->attending_for) == 'Koti Namarchana'            ? 'selected' : '' }}>Koti Namarchana</option>-->
                        <!--        <option value="Soundarya Lahari Parayanam" {{ old('attending_for', $devotee->attending_for) == 'Soundarya Lahari Parayanam' ? 'selected' : '' }}>Soundarya Lahari Parayanam</option>-->
                        <!--        <option value="Sevadal"                    {{ old('attending_for', $devotee->attending_for) == 'Sevadal'                    ? 'selected' : '' }}>Sevadal</option>-->
                        <!--    </select>-->
                        <!--    @error('attending_for')<div class="invalid-feedback">{{ $message }}</div>@enderror-->
                        <!--</div>-->

                        <div class="mb-3">
                            <label>Temple</label>
                            <select name="temple_id" class="form-control @error('temple_id') is-invalid @enderror">
                                <option value="">Select Temple</option>
                                @foreach($temples as $temple)
                                    <option value="{{ $temple->id }}"
                                        {{ old('temple_id', $devotee->temple_id) == $temple->id ? 'selected' : '' }}>
                                        {{ $temple->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('temple_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!--{{-- Koti Namarchana Fields (shown/hidden by JS) --}}-->
                        <!--<div id="kotiFields" style="{{ old('attending_for', $devotee->attending_for) == 'Koti Namarchana' ? '' : 'display:none;' }}">-->

                        <!--    <div class="mb-3">-->
                        <!--        <label>No. of Deeksha Taken</label>-->
                        <!--        <input type="number" name="no_times_sabarimala"-->
                        <!--               class="form-control @error('no_times_sabarimala') is-invalid @enderror"-->
                        <!--               value="{{ old('no_times_sabarimala', $devotee->no_times_sabarimala) }}" min="0">-->
                        <!--        @error('no_times_sabarimala')<div class="invalid-feedback">{{ $message }}</div>@enderror-->
                        <!--    </div>-->

                        <!--    <div class="mb-3">-->
                        <!--        <label>Time Slot</label>-->
                        <!--        <select name="time_slot" class="form-control @error('time_slot') is-invalid @enderror">-->
                        <!--            <option value="">Select Time</option>-->
                        <!--            <option value="morning"   {{ old('time_slot', $devotee->time_slot) == 'morning'   ? 'selected' : '' }}>09:00 am to 12:00 pm</option>-->
                        <!--            <option value="afternoon" {{ old('time_slot', $devotee->time_slot) == 'afternoon' ? 'selected' : '' }}>02:00 pm to 05:00 pm</option>-->
                        <!--            <option value="both"      {{ old('time_slot', $devotee->time_slot) == 'both'      ? 'selected' : '' }}>Both</option>-->
                        <!--        </select>-->
                        <!--        @error('time_slot')<div class="invalid-feedback">{{ $message }}</div>@enderror-->
                        <!--    </div>-->

                        <!--</div>-->
                        <!--{{-- End Koti Fields --}}-->

                        <hr>
                  
<h5 class="mb-3">Address</h5>

{{-- House & Street: hidden for Devotee --}}
<div id="fullAddressFields" style="{{ old('attending_for', $devotee->attending_for) == 'Devotee' ? 'display:none;' : '' }}">
    <div class="mb-3">
        <label>House Name</label>
        <input type="text" name="house_name" class="form-control"
               value="{{ old('house_name', $devotee->address->house_name ?? '') }}">
    </div>
    <div class="mb-3">
        <label>Street Name</label>
        <input type="text" name="street_name" class="form-control"
               value="{{ old('street_name', $devotee->address->street_name ?? '') }}">
    </div>
</div>

<!--{{-- State --}}-->
<!--<div class="mb-3">-->
<!--    <label>State</label>-->
<!--    <input type="text" name="state" class="form-control"-->
<!--           value="{{ old('state', $devotee->address->state ?? 'Telangana') }}" readonly>-->
<!--</div>-->
<!--{{-- District Dropdown --}}-->
<!--<div class="mb-3">-->
<!--    <label>District <span class="text-danger">*</span></label>-->
<!--    <select id="edit_district_id" name="district_id"-->
<!--            class="form-control @error('district_id') is-invalid @enderror">-->
<!--        <option value="">-- Select District --</option>-->
<!--        @foreach($districts as $district)-->
<!--            <option value="{{ $district->id }}"-->
<!--                {{ old('district_id', $devotee->address->district_id ?? '') == $district->id ? 'selected' : '' }}>-->
<!--                {{ $district->name }}-->
<!--            </option>-->
<!--        @endforeach-->
<!--    </select>-->
<!--    @error('district_id')<div class="invalid-feedback">{{ $message }}</div>@enderror-->
<!--</div>-->

<!--{{-- Mandal Dropdown --}}-->
<!--<div class="mb-3">-->
<!--    <label>Mandal <span class="text-danger">*</span></label>-->
<!--    <select id="edit_mandal_id" name="mandal_id"-->
<!--            class="form-control @error('mandal_id') is-invalid @enderror">-->
<!--        <option value="">-- Select Mandal --</option>-->
<!--        @if(!empty($mandals))-->
<!--            @foreach($mandals as $mandal)-->
<!--                <option value="{{ $mandal->id }}"-->
<!--                    {{ old('mandal_id', $devotee->address->mandal_id ?? '') == $mandal->id ? 'selected' : '' }}>-->
<!--                    {{ $mandal->name }}-->
<!--                </option>-->
<!--            @endforeach-->
<!--        @endif-->
<!--    </select>-->
<!--    @error('mandal_id')<div class="invalid-feedback">{{ $message }}</div>@enderror-->
<!--</div>-->

<!--{{-- Coordinator Dropdown --}}-->
<!--<div class="mb-3">-->
<!--    <label>Coordinator</label>-->
<!--    <select id="edit_coordinator_id" name="coordinator_id"-->
<!--            class="form-control @error('coordinator_id') is-invalid @enderror">-->
<!--        <option value="">-- Select Coordinator --</option>-->
<!--        @if(!empty($coordinators))-->
<!--            @foreach($coordinators as $coord)-->
<!--                <option value="{{ $coord->id }}"-->
<!--                    {{ old('coordinator_id', $devotee->coordinator_id ?? '') == $coord->id ? 'selected' : '' }}>-->
<!--                    {{ $coord->name }} ({{ $coord->mobile }})-->
<!--                </option>-->
<!--            @endforeach-->
<!--        @endif-->
<!--    </select>-->
<!--    @error('coordinator_id')<div class="invalid-feedback">{{ $message }}</div>@enderror-->
<!--</div>-->
                       

                    </div>
                    {{-- End Left Column --}}

                    {{-- ===== RIGHT COLUMN ===== --}}
                    <div class="col-md-6">

                        {{-- Photo --}}
                        <div class="mb-4 text-center">
                            <label><strong>Profile Photo</strong></label><br>
                            <img src="{{ asset($devotee->photo ?? 'assets/img/id-photo.png') }}"
                                 class="rounded-circle mb-3"
                                 style="width:130px; height:130px; object-fit:cover;">
                            <input type="file" name="photo" class="form-control mt-2"
                                   accept="image/jpeg,image/jpg,image/png">
                            <small class="text-muted">Upload new photo only if you want to change it.</small>
                        </div>

                      {{-- System Info --}}
{{-- System Info --}}
<!--<div class="card bg-light p-3">-->
<!--    <h6 class="mb-3 text-muted">System Info</h6>-->

<!--    {{-- Unique ID - not editable --}}-->
<!--    <p class="mb-2"><strong>Unique ID:</strong>-->
<!--        <span class="text-primary fw-bold">{{ $devotee->unique_number }}</span>-->
<!--    </p>-->

<!--    {{-- Devotee Type - editable --}}-->
<!--    <div class="mb-3">-->
<!--        <label><strong>Devotee Type</strong></label>-->
<!--        <select name="devotee_type_id" class="form-control @error('devotee_type_id') is-invalid @enderror">-->
<!--            <option value="">-- Select Type --</option>-->
<!--            @foreach($devoteeTypes as $type)-->
<!--                <option value="{{ $type->id }}"-->
<!--                    {{ old('devotee_type_id', $devotee->devotee_type_id) == $type->id ? 'selected' : '' }}>-->
<!--                    {{ $type->name }}-->
<!--                </option>-->
<!--            @endforeach-->
<!--        </select>-->
<!--        @error('devotee_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror-->
<!--    </div>-->

<!--    {{-- Slot Location - editable --}}-->
<!--    <div class="mb-3">-->
<!--        <label><strong>Slot Location</strong></label>-->
<!--        <select name="slot_location" class="form-control @error('slot_location') is-invalid @enderror">-->
<!--            <option value="">-- Select Location --</option>-->
<!--            <option value="Ground"  {{ old('slot_location', $devotee->slot_location) == 'Ground'  ? 'selected' : '' }}>Ground</option>-->
<!--            <option value="Gallery" {{ old('slot_location', $devotee->slot_location) == 'Gallery' ? 'selected' : '' }}>Gallery</option>-->
<!--        </select>-->
<!--        @error('slot_location')<div class="invalid-feedback">{{ $message }}</div>@enderror-->
<!--    </div>-->

{{-- Coordinator Willing --}}
@if($devotee->is_coordinator_willing == 2)
    <div class="mb-3">
        <label><strong>Role</strong></label>
        <small class="text-muted d-block mb-1">
            ⚠️ మీరు మండల కోఆర్డినేటర్‌గా కొనసాగడం ఇష్టం లేకపోతే, దయచేసి <strong>"Not Willing"</strong> ని ఎంచుకోండి.
            <br>If you do not wish to continue as Mandal Coordinator, please select <strong>"Not Willing"</strong>.
        </small>
        <select name="is_coordinator_willing" class="form-control">
            <option value="2" {{ old('is_coordinator_willing', $devotee->is_coordinator_willing) == 2 ? 'selected' : '' }}>
                Mandal Coordinator
            </option>
            <option value="0" {{ old('is_coordinator_willing', $devotee->is_coordinator_willing) == 0 ? 'selected' : '' }}>
                Not Willing
            </option>
        </select>
    </div>
@endif

    <!--{{-- Guruswamy - display only --}}-->
    <!--@if($devotee->attending_for == 'Koti Namarchana' && $devotee->guruSwamy)-->
    <!--    <p class="mb-2"><strong>Guruswamy:</strong>-->
    <!--        {{ $devotee->guruSwamy->name }}-->
    <!--    </p>-->
    <!--@endif-->

</div>
</div>
                    {{-- End Right Column --}}

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Update Profile</button>
                    <button type="button" class="btn btn-secondary ms-2"
                            onclick="showContent('profile')">Cancel</button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
function showContent(type) {
    const profile = document.getElementById('profileContent');
    const edit    = document.getElementById('editProfileContent');
    if (type === 'editProfile') {
        profile.classList.add('d-none');
        edit.classList.remove('d-none');
    } else {
        edit.classList.add('d-none');
        profile.classList.remove('d-none');
    }
}

// Show/hide conditional fields when Attending For changes
document.getElementById('attending_for').addEventListener('change', function () {
    const val          = this.value;
    const kotiFields   = document.getElementById('kotiFields');
    const fullAddress  = document.getElementById('fullAddressFields');

    // Koti Namarchana fields
    kotiFields.style.display  = (val === 'Koti Namarchana') ? '' : 'none';

    // House & Street hidden only for Devotee
    fullAddress.style.display = (val === 'Devotee') ? 'none' : '';
});

// Auto-open edit form if validation errors exist
@if($errors->any())
    document.addEventListener('DOMContentLoaded', function () {
        showContent('editProfile');
    });
@endif

















// ===== EDIT PROFILE: District → Mandal → Coordinator cascade =====

const editDistrict    = document.getElementById('edit_district_id');
const editMandal      = document.getElementById('edit_mandal_id');
const editCoordinator = document.getElementById('edit_coordinator_id');

if (editDistrict) {

    // District changes → reload mandals
    editDistrict.addEventListener('change', function () {
        const districtId = this.value;

        editMandal.innerHTML      = '<option value="">-- Select Mandal --</option>';
        editCoordinator.innerHTML = '<option value="">-- Select Coordinator --</option>';

        if (!districtId) return;

        fetch(`/mandals/district/${districtId}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(mandal => {
                    const option = document.createElement('option');
                    option.value       = mandal.id;
                    option.textContent = mandal.name;
                    editMandal.appendChild(option);
                });
            })
            .catch(err => console.error('Error loading mandals:', err));
    });

    // Mandal changes → reload coordinators
    editMandal.addEventListener('change', function () {
        const mandalId = this.value;

        editCoordinator.innerHTML = '<option value="">-- Select Coordinator --</option>';

        if (!mandalId) return;

        fetch(`/coordinators/mandal/${mandalId}`)
            .then(res => res.json())
            .then(data => {
                if (data.length === 0) {
                    const option = document.createElement('option');
                    option.value       = '';
                    option.textContent = 'No coordinator for this mandal';
                    editCoordinator.appendChild(option);
                    return;
                }
                data.forEach(coord => {
                    const option = document.createElement('option');
                    option.value       = coord.id;
                    option.textContent = coord.name + ' (' + coord.mobile + ')';
                    editCoordinator.appendChild(option);
                });
            })
            .catch(err => console.error('Error loading coordinators:', err));
    });
}


(function () {
    const MIN_AGE  = 12;
    const ageInput = document.getElementById('age');
    const ageError = document.getElementById('ageError');
    if (!ageInput || !ageError) return;

    ageInput.addEventListener('input', function () {
        const val = parseInt(ageInput.value, 10);
        if (!isNaN(val) && val < MIN_AGE) {
            ageError.style.display = 'block';
            ageInput.classList.add('is-invalid');
        } else {
            ageError.style.display = 'none';
            ageInput.classList.remove('is-invalid');
        }
    });

    const editForm = ageInput.closest('form');
    if (editForm) {
        editForm.addEventListener('submit', function (e) {
            const val = parseInt(ageInput.value, 10);
            if (!isNaN(val) && val < MIN_AGE) {
                e.preventDefault();
                alert('Sorry, age below 12 is not allowed.');
            }
        });
    }
})();






</script>

@endsection