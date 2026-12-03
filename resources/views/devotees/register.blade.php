@extends('layouts.app')
@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<style>
    .radio-card {
    border: 2px solid #ddd;
    border-radius: 10px;
    padding: 12px 15px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #fff;
}

.radio-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border-color: #999;
}

.radio-card input[type="radio"] {
    margin-right: 10px;
}

.radio-card.active {
    border-color: #000;
    background: #f7f7f7;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}

.radio-card-locked {
    cursor: not-allowed;
    opacity: 0.5;
}

.radio-card-locked:hover {
    box-shadow: none;
    border-color: #ddd;
}
</style>
 <div class="td-breadcrumb-area td-breadcrumb-spacing bg-position" data-background="{{ asset('assets/img/inner-banner-1.jpg') }}">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="td-breadcrumb-title-wrap">
                            <!--<h2 class="td-breadcrumb-title mb-10 wow td-animetion-left" data-wow-duration="1.5s" data-wow-delay="0.3s">Registration form</h2>-->
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

<div class="td-contact-form-area pt-115 pb-115">
    <div class="container">
        <div class="td-contact-form-wrap">
            <div class="td-contact-form-box">
<form id="registrationForm" method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data">
@csrf
 <input type="hidden" name="mobile" value="{{ session('mobile_verified') }}">
<h3 class="mb-4 text-center">Adwaitha Sangamam Registration</h3>

{{-- ================= ATTENDING FOR ================= --}}

@php
    // Falls back to the type carried over from the OTP step (e.g. the
    // "Koti Kumkumarchana" badge on the home page) when there's no old() input yet.
    $selectedAttendingFor = old('attending_for', $preselectAttendingFor ?? null);
    // When that carried-over type exists, the choice is locked: the devotee
    // picked it before OTP verification, so the other options are disabled.
    $lockAttendingFor = !empty($preselectAttendingFor);
@endphp

<!--</div>-->
<div class="mb-4">
<label class="fw-bold"  style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    Registration for / నమోదు*
</label>
<br><br>



{{-- When locked, only the pre-selected option is shown; the rest are hidden --}}
@if(!$lockAttendingFor || $preselectAttendingFor == 'Koti Namarchana')
<label class="radio-card {{ $lockAttendingFor && $selectedAttendingFor != 'Koti Namarchana' ? 'radio-card-locked' : '' }}" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Koti Namarchana"
        {{ $selectedAttendingFor == 'Koti Namarchana' ? 'checked' : '' }}
        {{ $lockAttendingFor && $selectedAttendingFor != 'Koti Namarchana' ? 'disabled' : '' }}
        onchange="toggleForm(this.value)">
    Koti Namarchana / కోటి నామార్చన (10.00 am) /only for ayyappa swamies
</label>
@endif

@if(!$lockAttendingFor || $preselectAttendingFor == 'Soundarya Lahari Parayanam')
<label class="radio-card {{ $lockAttendingFor && $selectedAttendingFor != 'Soundarya Lahari Parayanam' ? 'radio-card-locked' : '' }}" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Soundarya Lahari Parayanam"
        {{ $selectedAttendingFor == 'Soundarya Lahari Parayanam' ? 'checked' : '' }}
        {{ $lockAttendingFor && $selectedAttendingFor != 'Soundarya Lahari Parayanam' ? 'disabled' : '' }}
        onchange="toggleForm(this.value)">
    Koti Kumkumarchana / కోటి కుంకుమార్చన (4.00 pm) /only for ladies
</label>
@endif

@if(!$lockAttendingFor)
<label class="radio-card {{ $lockAttendingFor && $selectedAttendingFor != 'Sevadal' ? 'radio-card-locked' : '' }}" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Sevadal"
        {{ $selectedAttendingFor == 'Sevadal' ? 'checked' : '' }}
        {{ $lockAttendingFor && $selectedAttendingFor != 'Sevadal' ? 'disabled' : '' }}
        onchange="toggleForm(this.value)">
    Sevadal / సేవాదళ్
</label>

<label class="radio-card {{ $lockAttendingFor && $selectedAttendingFor != 'Devotee' ? 'radio-card-locked' : '' }}" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Devotee"
        {{ $selectedAttendingFor == 'Devotee' ? 'checked' : '' }}
        {{ $lockAttendingFor && $selectedAttendingFor != 'Devotee' ? 'disabled' : '' }}
        onchange="toggleForm(this.value)">
    Devotee / భక్తుడు
</label>

<label class="radio-card {{ $lockAttendingFor && $selectedAttendingFor != 'Temple' ? 'radio-card-locked' : '' }}" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Temple"
        {{ $selectedAttendingFor == 'Temple' ? 'checked' : '' }}
        {{ $lockAttendingFor && $selectedAttendingFor != 'Temple' ? 'disabled' : '' }}
        onchange="toggleForm(this.value)">
    Temple / దేవాలయం నమోదు
</label>
@endif

{{-- ✅ Validation Error --}}
@error('attending_for')
    <div class="text-danger mt-2">{{ $message }}</div>
@enderror

</div>

{{-- ================= ADWAITHA SECTION ================= --}}
<div id="adwaithaSection" style="display:none;">


  
<div class="row">
    <div class="col-md-4 form-group">
        <div class="form-group">
            <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
                Name<span style="color:red;">*</span>
            </label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

   <div class="col-md-4 form-group">
    <div class="form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            Age <span style="color:red;">*</span>
        </label>
        <input type="number" name="age" id="age" class="form-control" value="{{ old('age') }}" min="0">
        <div id="ageError" class="text-danger mt-1" style="display:none; font-size:14px;">
            Sorry, registration is not allowed for age below 12.
        </div>
        @error('age')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

    <div class="col-md-4 form-group">
        <div class="form-group">
            <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
                Gender <span style="color:red;">*</span>
            </label>
            <select name="gender" class="form-control">
                <option value="">Select</option>
                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            @error('gender')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="col-md-4 form-group">
    <div class="form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            No. of Times Ayyappa Deeksha Taken<span style="color:red;">*</span> 
        </label>
        <label>మీరు అయ్యప్ప దీక్షను ఎన్నిసార్లు చేసారుు చే</label>
        <input type="number" id="guru_no_times" name="no_times_sabarimala"
               class="form-control" min="0" value="{{ old('no_times_sabarimala') }}">
        @error('no_times_sabarimala')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>


</div>

{{-- END ADWAITHA SECTION --}}

{{-- ================= SOUNDARYA SECTION ================= --}}




<div id="soundaryaSection" style="display:none;">

<div class="row">
    <div class="col-md-4 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            Name<span style="color:red;">*</span>
        </label>
        <input type="text" name="name_soundarya" class="form-control" value="{{ old('name_soundarya') }}">
        @error('name_soundarya')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

 
<div class="col-md-4 form-group">
    <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
        Age<span style="color:red;">*</span>
    </label>
    <input type="number" name="age_soundarya" id="age_soundarya" class="form-control" value="{{ old('age_soundarya') }}" min="0">
    <div id="ageSoundaryaError" class="text-danger mt-1" style="display:none; font-size:14px;">
        Sorry, registration is not allowed for age below 12.
    </div>
    @error('age_soundarya')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>


    <div class="col-md-4 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            Gender<span style="color:red;">*</span>
        </label>
        <select name="gender_soundarya" id="gender_soundarya" class="form-control">
            <option value="">Select</option>
            <option value="Male" {{ old('gender_soundarya') == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender_soundarya') == 'Female' ? 'selected' : '' }}>Female</option>
        </select>
        {{-- Koti Kumkumarchana: shown instead of the dropdown above, which is hidden --}}
        <input type="text" id="gender_soundarya_readonly" class="form-control" value="Female" readonly
               style="display:none; background:#e9ecef;">
        <small id="genderSoundaryaLockNote" class="text-muted d-block mt-1" style="display:none;">
            <!-- 🔒 Koti Kumkumarchana is open to women only — gender is set to Female. -->
        </small>
        @error('gender_soundarya')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

{{-- ================= KOTI KUMKUMARCHANA-ONLY: REGISTRATION MODE ================= --}}
<div id="registrationModeDiv" class="row mt-3" style="display:none;">
    <div class="col-md-4 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            Participation Mode <span style="color:red;">*</span>
        </label>
        <div>
            <label style="font-weight:400; margin-right:20px;">
                <input type="radio" name="registration_mode" value="Online"
                    {{ old('registration_mode') == 'Online' ? 'checked' : '' }}> Online
            </label>
            <label style="font-weight:400;">
                <input type="radio" name="registration_mode" value="Offline"
                    {{ old('registration_mode') == 'Offline' ? 'checked' : '' }}> Offline
            </label>
        </div>
        @error('registration_mode')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

{{-- ================= DEVOTEE-ONLY TIME SLOT ================= --}}
<div id="devoteeTimeSlotDiv" class="row mt-3" style="display:none;">
    <div class="col-md-4 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            Select Convenient Time
        </label>
        <select name="time_slot_devotee" id="time_slot_devotee" class="form-control">
            <option value="">Select Time</option>
            <option value="08:00-12:00 pm" {{ old('time_slot_devotee') == '08:00-12:00 pm' ? 'selected' : '' }}>
                08:00 am to 12:00 pm
            </option>
            <option value="01:00-05:00 pm" {{ old('time_slot_devotee') == '01:00-05:00 pm' ? 'selected' : '' }}>
                01:00 pm to 05:00 pm
            </option>
        </select>
        @error('time_slot_devotee')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

</div>
{{-- ================= TEMPLE SECTION ================= --}}




<div id="templeSection" style="display:none;">
<div class="row mt-3">
<div class="col-md-6 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    Temple Name <span style="color:red;">*</span>
</label>
<input type="text" name="temple_name" class="form-control" value="{{ old('temple_name') }}">
@error('temple_name')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>
<div class="col-md-6 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    Temple Photo<span style="color:red;">*</span>
</label>
<input type="file" name="temple_photo" class="form-control">
@error('temple_photo')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>
</div>
 
{{-- ===== Updated: State / District (dropdown) / Mandal (dropdown) / Area ===== --}}
<div class="row mt-3">
<div class="col-md-3 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">State</label>
<input type="text" id="temple_state" name="temple_state" class="form-control" value="Telangana" readonly>
</div>
 
<div class="col-md-3 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    District <span style="color:red;">*</span>
</label>
<select id="temple_district_id" name="temple_district_id" class="form-control" data-old-mandal="{{ old('temple_mandal_id') }}">
    <option value="">-- Select District --</option>
    @foreach($districts as $district)
        <option value="{{ $district->id }}" {{ old('temple_district_id') == $district->id ? 'selected' : '' }}>
            {{ $district->name }}
        </option>
    @endforeach
</select>
@error('temple_district_id')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>
 
<div class="col-md-3 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    Mandal <span style="color:red;">*</span>
</label>
<select id="temple_mandal_id" name="temple_mandal_id" class="form-control">
    <option value="">-- Select Mandal --</option>
</select>
@error('temple_mandal_id')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>
 

</div>
 
<div class="row mt-3">
<div class="col-md-12 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    Street Address / Plot Number<span style="color:red;">*</span>
</label>
<textarea name="temple_address" class="form-control">{{ old('temple_address') }}</textarea>
@error('temple_address')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>
</div>
</div>
 
{{-- ================= COMMON ADDRESS FIELDS ================= --}}
<div id="commonSection">
<hr class="mt-4">
<div class="row mt-3">
    {{-- State (Fixed: Telangana) --}}
    <div class="col-md-4 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">State</label>
        <input type="text" id="state" name="state" class="form-control" value="Telangana" readonly>
    </div>
    {{-- District Dropdown --}}
<div class="col-md-4 form-group" id="districtField">
    <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
        District <span style="color:red;">*</span>
    </label>
    <select id="district_id" name="district_id" class="form-control" data-old-mandal="{{ old('mandal_id') }}">
        <option value="">-- Select District --</option>
        @foreach($districts as $district)
            <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                {{ $district->name }}
            </option>
        @endforeach
    </select>
    @error('district_id')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
    {{-- Mandal Dropdown --}}
    <div class="col-md-4 form-group" id="mandalField">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            Temple/Samithi <span style="color:red;">*</span>
        </label>
        <select id="mandal_id" name="mandal_id" class="form-control">
            <option value="">-- Select temple/samithi --</option>
        </select>
        <div id="mandalAllocationAlert" style="display:none; margin-top:8px; padding:10px; border-radius:6px;"></div>
        @error('mandal_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="row mt-3">
    <div class="col-md-6 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">House Name</label>
        <input type="text" name="house_name" class="form-control" value="{{ old('house_name') }}">
        @error('house_name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">Street Name</label>
        <input type="text" name="street_name" class="form-control" value="{{ old('street_name') }}">
        @error('street_name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>
<!-- <div class="row mt-3">
    <div class="col-md-6 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">Email ID</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div> -->
{{-- Photo upload moved to a dedicated step right after registration
     (devotees.uploadPhoto) — see RegistrationController@store. Koti
     Kumkumarchana is the only type that never needs a photo (it has its own
     female-icon fallback on the ID card), so it skips that step entirely. --}}
</div>
</div>

<!-- ✅ BUTTON OUTSIDE -->
<button type="submit" id="registerSubmitBtn" class="btn btn-dark w-100 mt-4">
    Register
</button>

</form>
</div>
            </div>
        </div>
    </div>
</div>


@if(session('mandal_error'))

<div class="modal fade" id="mandalErrorModal" tabindex="-1" aria-labelledby="mandalErrorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: 2px solid #f44336; border-radius: 10px;">

            <div class="modal-header" style="background:#f44336; color:#fff;">
                <h5 class="modal-title" id="mandalErrorLabel">
                    ❌ Registration Not Allowed
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" style="line-height:2; font-size:15px;">

                @php
                    $parts = explode('|', session('mandal_error'));
                @endphp

                <p style="color:#333; font-weight:600;">
                    {{ trim($parts[0]) }}
                </p>

                <hr>

                <p style="color:#555;">
                    {{ trim($parts[1] ?? '') }}
                </p>

            </div>

            <div class="modal-footer">
                <a href="tel:8350903080" class="btn btn-danger">
                    📞 Call 8350903080
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ✅ Auto-open the modal on page load --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var modal = new bootstrap.Modal(document.getElementById('mandalErrorModal'));
        modal.show();
    });
</script>

@endif

<script>
function toggleForm(type)
{
    let form = document.getElementById('registrationForm');
    // Hide all sections
    document.getElementById('adwaithaSection').style.display = 'none';
    document.getElementById('soundaryaSection').style.display = 'none';
    document.getElementById('templeSection').style.display = 'none';
    document.getElementById('commonSection').style.display = 'none';
    // Disable all inputs
    document.querySelectorAll('#adwaithaSection input, #adwaithaSection select').forEach(el => el.disabled = true);
    document.querySelectorAll('#soundaryaSection input, #soundaryaSection select').forEach(el => el.disabled = true);
    document.querySelectorAll('#templeSection input, #templeSection select, #templeSection textarea').forEach(el => el.disabled = true);
    document.querySelectorAll('#commonSection input, #commonSection select').forEach(el => el.disabled = true);
    if(type === 'Temple')
    {
        form.action = "{{ route('registration.storeTemple') }}";
        document.getElementById('templeSection').style.display = 'block';
        document.querySelectorAll('#templeSection input, #templeSection select, #templeSection textarea')
            .forEach(el => el.disabled = false);
    }
    else if(type === 'Koti Namarchana')
    {
        form.action = "{{ route('registration.store') }}";
        document.getElementById('adwaithaSection').style.display = 'block';
        document.getElementById('commonSection').style.display = 'block';
        document.querySelectorAll('#adwaithaSection input, #adwaithaSection select')
            .forEach(el => el.disabled = false);
        document.querySelectorAll('#commonSection input, #commonSection select')
            .forEach(el => el.disabled = false);

        setDistrictMandalPhotoRequired(true);
    }
    else if(type === 'Soundarya Lahari Parayanam' || type === 'Sevadal' || type === 'Devotee')
    {
        form.action = "{{ route('registration.store') }}";
        document.getElementById('soundaryaSection').style.display = 'block';
        document.getElementById('commonSection').style.display = 'block';
        document.querySelectorAll('#soundaryaSection input, #soundaryaSection select')
            .forEach(el => el.disabled = false);
        document.querySelectorAll('#commonSection input, #commonSection select')
            .forEach(el => el.disabled = false);

        // ✅ NEW: Devotee-only time slot show/hide
        const devoteeSlotDiv    = document.getElementById('devoteeTimeSlotDiv');
        const devoteeSlotSelect = document.getElementById('time_slot_devotee');

        if (type === 'Devotee') {
            devoteeSlotDiv.style.display = 'block';
            devoteeSlotSelect.disabled = false;
        } else {
            devoteeSlotDiv.style.display = 'none';
            devoteeSlotSelect.disabled = true;
            devoteeSlotSelect.value = '';
        }

        // ✅ Koti Kumkumarchana only: gender is fixed to Female (ladies-only
        // event) — shown as read-only text, dropdown hidden (but still in the
        // DOM so it still submits "Female"). Sevadal / Devotee keep the normal
        // Male/Female dropdown, untouched.
        const genderSoundarya         = document.getElementById('gender_soundarya');
        const genderSoundaryaReadonly = document.getElementById('gender_soundarya_readonly');
        const genderLockNote          = document.getElementById('genderSoundaryaLockNote');

        if (type === 'Soundarya Lahari Parayanam') {
            if (genderSoundarya) {
                genderSoundarya.value = 'Female';
                genderSoundarya.style.display = 'none';
                genderSoundarya.dataset.forced = '1'; // remember this value was auto-set, not picked by the devotee
            }
            if (genderSoundaryaReadonly) genderSoundaryaReadonly.style.display = 'block';
            if (genderLockNote)          genderLockNote.style.display = 'block';
        } else {
            if (genderSoundarya) {
                genderSoundarya.style.display = '';
                // Only clear it if we were the ones who forced it earlier —
                // never touch a value the devotee picked for Sevadal/Devotee.
                if (genderSoundarya.dataset.forced === '1') {
                    genderSoundarya.value = '';
                    delete genderSoundarya.dataset.forced;
                }
            }
            if (genderSoundaryaReadonly) genderSoundaryaReadonly.style.display = 'none';
            if (genderLockNote)          genderLockNote.style.display = 'none';
        }

        // ✅ Koti Kumkumarchana only: District / Temple-Samithi aren't asked,
        // and the photo isn't mandatory. Sevadal / Devotee keep both as before.
        setDistrictMandalPhotoRequired(type !== 'Soundarya Lahari Parayanam');

        // ✅ Koti Kumkumarchana only: Registration Mode (Online/Offline).
        // Sevadal / Devotee don't ask this at all.
        const registrationModeDiv = document.getElementById('registrationModeDiv');
        const registrationModeRadios = document.querySelectorAll('input[name="registration_mode"]');
        if (type === 'Soundarya Lahari Parayanam') {
            registrationModeDiv.style.display = 'block';
            registrationModeRadios.forEach(r => r.disabled = false);
        } else {
            registrationModeDiv.style.display = 'none';
            registrationModeRadios.forEach(r => { r.disabled = true; r.checked = false; });
        }
    }
}

function setDistrictMandalPhotoRequired(required)
{
    const districtField = document.getElementById('districtField');
    const mandalField    = document.getElementById('mandalField');
    const districtSelect = document.getElementById('district_id');
    const mandalSelect   = document.getElementById('mandal_id');
    const photoMark      = document.getElementById('photoRequiredMark');
    const photoOptional  = document.getElementById('photoOptionalNote');

    const display = required ? '' : 'none';
    if (districtField) districtField.style.display = display;
    if (mandalField)   mandalField.style.display   = display;

    // Only disable (so they're not submitted / not re-required) when hiding;
    // re-enable when showing again so Koti Namarchana / Sevadal / Devotee work as before.
    if (districtSelect) districtSelect.disabled = !required;
    if (mandalSelect)   mandalSelect.disabled   = !required;

    if (photoMark)     photoMark.style.display     = required ? '' : 'none';
    if (photoOptional) photoOptional.style.display = required ? 'none' : '';
}
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    let selected = document.querySelector('input[name="attending_for"]:checked');

    if(selected){
        toggleForm(selected.value);
        selected.closest('.radio-card').classList.add('active');
    }

});
</script>
<script>
    document.querySelectorAll('.radio-card input').forEach(radio => {

    radio.addEventListener('change', function(){

        document.querySelectorAll('.radio-card').forEach(card=>{
            card.classList.remove('active');
        });

        this.closest('.radio-card').classList.add('active');

    });

});
</script>


<div id="reg-overlay" style="display:none;
    position:fixed; inset:0; z-index:9999;
    background:rgba(0,0,0,0.72);
    display:none; flex-direction:column;
    align-items:center; justify-content:center;
    font-family:sans-serif;">

  
    <div style="
        width:64px; height:64px;
        border:6px solid rgba(255,255,255,0.25);
        border-top-color:#fff;
        border-radius:50%;
        animation:spin 0.9s linear infinite;">
    </div>

    <p style="color:#fff; margin-top:22px; font-size:1.25rem; font-weight:600; text-align:center;">
        ⏳ Please be patient…
    </p>
    <p style="color:#fde68a; margin-top:8px; font-size:1rem; text-align:center; max-width:300px; line-height:1.5;">
        Your registration is being processed.<br>
        <small>Do not close or refresh this page.</small>
    </p>
    <p id="reg-timer" style="color:#a7f3d0; margin-top:12px; font-size:0.9rem;"></p>
</div>

<style>
@keyframes spin { to { transform: rotate(360deg); } }
</style>

<script>
(function () {
    // Find your registration form — adjust selector if needed
    const form = document.querySelector('form#registration-form')
               ?? document.querySelector('form[action*="register"]')
               ?? document.querySelector('form');

    if (!form) return;

    const overlay = document.getElementById('reg-overlay');
    const timerEl = document.getElementById('reg-timer');
    let submitted  = false;

    form.addEventListener('submit', function (e) {
        if (submitted) {
            e.preventDefault(); // block double submit
            return;
        }

        // Basic HTML5 check passes — show overlay
        submitted = true;
        overlay.style.display = 'flex';

        // Disable all submit buttons
        form.querySelectorAll('[type=submit]').forEach(btn => {
            btn.disabled = true;
            btn.textContent = 'Processing…';
        });

        // Live elapsed timer so users know it's working
        let secs = 0;
        const interval = setInterval(() => {
            secs++;
            timerEl.textContent = `Time elapsed: ${secs}s`;
            if (secs >= 60) {
                clearInterval(interval);
                timerEl.textContent = 'Still processing — please wait…';
            }
        }, 1000);
    });

    // Hide overlay if browser navigates back (bfcache)
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            overlay.style.display = 'none';
            submitted = false;
            form.querySelectorAll('[type=submit]').forEach(btn => {
                btn.disabled = false;
            });
        }
    });
})();
</script>




// <script>
// document.querySelector('input[name="temple_photo"]').addEventListener('change', function () {
//     const file = this.files[0];
//     if (!file) return;

//     // Max 5MB
//     if (file.size > 5 * 1024 * 1024) {
//         alert('Temple photo must be less than 5MB');
//         this.value = '';
//         return;
//     }

//     // Min 10KB
//     if (file.size < 5 * 1024) {
//         alert('Temple photo must be at least 5KB');
//         this.value = '';
//         return;
//     }

//     // Only images
//     if (!file.type.startsWith('image/')) {
//         alert('Only image files are allowed');
//         this.value = '';
//         return;
//     }
// });
// </script>




<script>
// Generic mandal loader, reused by both the common section and the temple section.
// mandalSelectId tells it WHICH dropdown to populate.
function loadMandals(districtId, selectedMandalId, mandalSelectId) {
    const mandalSelect = document.getElementById(mandalSelectId);
    mandalSelect.innerHTML = '<option value="">-- Select Mandal --</option>';
    if (!districtId) return;

    // The 150 cap only applies to Koti Namarchana, so only that dropdown
    // hides full mandals outright — Soundarya/Sevadal/Devotee and the
    // Temple section aren't capped, so they still see every mandal.
    const attendingFor = document.querySelector('input[name="attending_for"]:checked')?.value;
    const hideFullMandals = (mandalSelectId === 'mandal_id') && (attendingFor === 'Koti Namarchana');

    fetch(`/mandals/district/${districtId}`)
        .then(res => res.json())
        .then(data => {
            data.forEach(mandal => {
                if (hideFullMandals && mandal.is_full) return;

                const option = document.createElement('option');
                option.value = mandal.id;
                option.textContent = mandal.name;
                if (selectedMandalId && String(mandal.id) === String(selectedMandalId)) {
                    option.selected = true;
                }
                mandalSelect.appendChild(option);
            });
        })
        .catch(err => console.error('Error loading mandals:', err));
}
 
// ----- Common section district -> mandal -----
document.getElementById('district_id').addEventListener('change', function () {
    loadMandals(this.value, null, 'mandal_id'); // manual change, no old mandal to preserve
});
 
// ----- Temple section district -> mandal -----
document.getElementById('temple_district_id').addEventListener('change', function () {
    loadMandals(this.value, null, 'temple_mandal_id');
});
 
document.addEventListener('DOMContentLoaded', function () {
    // Restore common section on validation-error reload
    const districtSelect = document.getElementById('district_id');
    const oldDistrictId = districtSelect.value;
    const oldMandalId = districtSelect.dataset.oldMandal;
    if (oldDistrictId) {
        loadMandals(oldDistrictId, oldMandalId, 'mandal_id');
    }
 
    // Restore temple section on validation-error reload
    const templeDistrictSelect = document.getElementById('temple_district_id');
    const templeOldDistrictId = templeDistrictSelect.value;
    const templeOldMandalId = templeDistrictSelect.dataset.oldMandal;
    if (templeOldDistrictId) {
        loadMandals(templeOldDistrictId, templeOldMandalId, 'temple_mandal_id');
    }
});
</script>
<script>
// ✅ Koti Namarchana seat allocation preview — shown next to the Mandal field
// Tracks whether the currently-selected mandal is full, so the submit
// handler can block early — without this, a devotee could ignore the red
// warning, fill out the rest of the form, and only discover the mandal was
// full after the full submit/server round-trip.
window.mandalIsFull = false;

function checkMandalAllocation() {
    const alertBox    = document.getElementById('mandalAllocationAlert');
    const mandalSelect = document.getElementById('mandal_id');
    if (!alertBox || !mandalSelect) return;

    alertBox.style.display = 'none';
    alertBox.innerHTML = '';
    window.mandalIsFull = false;

    const attendingFor = document.querySelector('input[name="attending_for"]:checked')?.value;
    if (attendingFor !== 'Koti Namarchana') return;

    const mandalId   = mandalSelect.value || '';
    const timesInput = document.getElementById('guru_no_times');
    const times      = timesInput ? timesInput.value : '';
    const ageInput   = document.getElementById('age');
    const age        = ageInput ? ageInput.value : '';

    if (!mandalId || !times) return;

    fetch('{{ route("check.timeslot") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            time_slot: '10:00-12:00 pm',
            times:     parseInt(times),
            mandal_id: mandalId,
            age:       age ? parseInt(age) : null
        })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.message) { alertBox.style.display = 'none'; return; }

        window.mandalIsFull = (data.status === 'error');

        if (data.status === 'error') {
            alertBox.style.cssText = 'display:block;margin-top:8px;padding:10px;border-radius:6px;background:#ffe0e0;border:1px solid #f44336;color:#c0392b;';
            alertBox.innerHTML = data.message + ' Please select another Temple/Samithi from the list.';

            // Disable this specific mandal so it can't be picked again, and
            // clear the selection so the devotee must actively choose a
            // different one from the dropdown.
            const fullOption = mandalSelect.querySelector('option[value="' + mandalId + '"]');
            if (fullOption) {
                fullOption.disabled = true;
                if (!fullOption.textContent.includes('(Full)')) {
                    fullOption.textContent += ' (Full)';
                }
            }
            mandalSelect.value = '';
        } else if (data.status === 'warning') {
            alertBox.style.cssText = 'display:block;margin-top:8px;padding:10px;border-radius:6px;background:#fff8e1;border:1px solid #ffc107;color:#856404;';
            alertBox.innerHTML = data.message;
        } else {
            alertBox.style.cssText = 'display:block;margin-top:8px;padding:10px;border-radius:6px;background:#e8f5e9;border:1px solid #27ae60;color:#1a6b30;';
            alertBox.innerHTML = data.message;
        }
    })
    .catch(err => console.log('Fetch Error:', err));
}

document.getElementById('mandal_id').addEventListener('change', checkMandalAllocation);
document.getElementById('guru_no_times').addEventListener('input', checkMandalAllocation);
document.getElementById('age').addEventListener('input', checkMandalAllocation);
document.querySelectorAll('input[name="attending_for"]').forEach(radio => {
    radio.addEventListener('change', checkMandalAllocation);

    // Re-filter the mandal dropdown when switching types — e.g. the devotee
    // picked a district while on Sevadal (all mandals shown), then switches
    // to Koti Namarchana: the already-loaded list needs refreshing so full
    // mandals get hidden now that the cap actually applies.
    radio.addEventListener('change', function () {
        const districtId = document.getElementById('district_id')?.value;
        if (districtId && typeof loadMandals === 'function') {
            loadMandals(districtId, null, 'mandal_id');
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const MIN_AGE = 12;

    function setupAgeValidation(inputId, errorId) {
        const input = document.getElementById(inputId);
        const error = document.getElementById(errorId);
        if (!input || !error) return;

        input.addEventListener('input', function () {
            const val = parseInt(input.value, 10);
            if (!isNaN(val) && val < MIN_AGE) {
                error.style.display = 'block';
                input.classList.add('is-invalid');
            } else {
                error.style.display = 'none';
                input.classList.remove('is-invalid');
            }
        });
    }

    setupAgeValidation('age', 'ageError');
    setupAgeValidation('age_soundarya', 'ageSoundaryaError');

    // Block form submission if any visible age field is below 12, or the
    // selected mandal is full for Koti Namarchana (this is a safety net —
    // checkMandalAllocation() already disables the Register button itself
    // when the mandal is full, this just guards against that state getting
    // out of sync).
    const form = document.getElementById('registrationForm');
    form.addEventListener('submit', function (e) {
        const ageInput = document.getElementById('age');
        const ageSoundaryaInput = document.getElementById('age_soundarya');

        let blocked = false;
        let message = 'Sorry, registration is not allowed for age below 12.';

        // Only validate the field that's actually visible/active
        if (ageInput && ageInput.closest('#adwaithaSection').style.display !== 'none') {
            const val = parseInt(ageInput.value, 10);
            if (!isNaN(val) && val < MIN_AGE) blocked = true;

            if (!blocked && window.mandalIsFull) {
                blocked = true;
                message = 'Registrations are full for the selected Mandal. Please choose a different Temple/Samithi or contact the helpline.';
            }
        }
        if (ageSoundaryaInput && ageSoundaryaInput.closest('#soundaryaSection').style.display !== 'none') {
            const val = parseInt(ageSoundaryaInput.value, 10);
            if (!isNaN(val) && val < MIN_AGE) blocked = true;
        }

        if (blocked) {
            e.preventDefault();
            alert(message);
        }
    });
});
</script>
@endsection