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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

<!--</div>-->
<div class="mb-4">
<label class="fw-bold"  style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    Registration for / నమోదు*
</label>
<br><br>

<label class="radio-card" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Koti Namarchana"
        {{ old('attending_for') == 'Koti Namarchana' ? 'checked' : '' }}
        onchange="toggleForm(this.value)">
    Koti Namarchana / కోటి నామార్చన
</label>

<label class="radio-card" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Soundarya Lahari Parayanam"
        {{ old('attending_for') == 'Soundarya Lahari Parayanam' ? 'checked' : '' }}
        onchange="toggleForm(this.value)">
    Soundarya Lahari Parayanam / సౌందర్య లహరి పారాయణం
</label>

<label class="radio-card" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Sevadal"
        {{ old('attending_for') == 'Sevadal' ? 'checked' : '' }}
        onchange="toggleForm(this.value)">
    Sevadal / సేవాదళ్
</label>

<label class="radio-card" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Devotee"
        {{ old('attending_for') == 'Devotee' ? 'checked' : '' }}
        onchange="toggleForm(this.value)">
    Devotee / భక్తుడు
</label>

<label class="radio-card" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    <input type="radio" name="attending_for" value="Temple"
        {{ old('attending_for') == 'Temple' ? 'checked' : '' }}
        onchange="toggleForm(this.value)">
    Temple / దేవాలయం నమోదు
</label>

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
            <input type="number" name="age" class="form-control" value="{{ old('age') }}">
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
{{-- ===== Guru Swamy Logic ===== --}}
<div class="row mt-3">

    <div id="guruDiv" class="col-md-4 form-group" style="display:none;">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            Select Guru Swamy <span style="color:red;">*</span>
        </label>

        <!-- ✅ Added id -->
        <select id="guruswami_select" name="guruswamy_id" class="form-control">
            <option value="">Select Guru Swamy</option>

            @foreach($guruswamis as $g)
                <option value="{{ $g->id }}"
                    {{ old('guruswamy_id') == $g->id ? 'selected' : '' }}>
                    {{ $g->name }} ({{ $g->no_times_sabarimala }})
                </option>
            @endforeach

        </select>

        <!-- ✅ Added for API error display -->
        <div id="guru-error" class="text-danger mt-2"></div>

        @error('guruswamy_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <small class="text-primary" style="cursor:pointer;" onclick="openSwamiModal()">
            + Add New Guru Swamy
        </small>

    </div>

</div>
<!--// <div class="col-md-4 form-group">-->
<!--//     <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">-->
<!--//         Select Convenient Time <span style="color:red;">*</span>-->
<!--//     </label>-->
<!--//     <select name="time_slot" class="form-control">-->
<!--//         <option value="">Select Time</option>-->
<!--//         <option value="09:00-12:00 pm" {{ old('time_slot') == '09:00-12:00 pm' ? 'selected' : '' }}>-->
<!--//             09:00 am to 12:00 pm-->
<!--//         </option>-->
<!--//         <option value="02:00-05:00 pm" {{ old('time_slot') == '02:00-05:00 pm' ? 'selected' : '' }}>-->
<!--//             02:00 pm to 05:00 pm-->
<!--//         </option>-->
<!--//         <option value="both" {{ old('time_slot') == 'both' ? 'selected' : '' }}>-->
<!--//             Both-->
<!--//         </option>-->
<!--//     </select>-->
<!--//     @error('time_slot')-->
<!--//         <div class="text-danger">{{ $message }}</div>-->
<!--//     @enderror-->
<!--// </div>-->

<!--// </div>-->
<div class="col-md-4 form-group">
    <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
        Select Convenient Time <span style="color:red;">*</span>
    </label>
    <select name="time_slot" id="time_slot" class="form-control">
        <option value="">Select Time</option>
        <option value="09:00-12:00 pm" {{ old('time_slot') == '09:00-12:00 pm' ? 'selected' : '' }}>
            09:00 am to 12:00 pm
        </option>
        <option value="02:00-05:00 pm" {{ old('time_slot') == '02:00-05:00 pm' ? 'selected' : '' }}>
            02:00 pm to 05:00 pm
        </option>
        <option value="both" {{ old('time_slot') == 'both' ? 'selected' : '' }}>
            Both
        </option>
    </select>

    {{-- ✅ Alert message box --}}
    <div id="timeSlotAlert" style="display:none; margin-top:8px; padding:10px; border-radius:6px;"></div>

    @error('time_slot')
        <div class="text-danger">{{ $message }}</div>
    @enderror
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
        <input type="number" name="age_soundarya" class="form-control" value="{{ old('age_soundarya') }}">
        @error('age_soundarya')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            Gender<span style="color:red;">*</span>
        </label>
        <select name="gender_soundarya" class="form-control">
            <option value="">Select</option>
            <option value="Male" {{ old('gender_soundarya') == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender_soundarya') == 'Female' ? 'selected' : '' }}>Female</option>
        </select>
        @error('gender_soundarya')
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


<div class="row mt-3">

<div class="col-md-3 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    PIN Code<span style="color:red;">*</span>
</label>
<input type="text" id="temple_pincode" name="temple_pincode" class="form-control" value="{{ old('temple_pincode') }}">
@error('temple_pincode')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>

<div class="col-md-3 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">State</label>
<input type="text" id="temple_state" name="temple_state" class="form-control" readonly value="{{ old('temple_state') }}">
@error('temple_state')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>

<div class="col-md-3 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">District</label>
<input type="text" id="temple_district" name="temple_district" class="form-control" readonly value="{{ old('temple_district') }}">
@error('temple_district')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>

<div class="col-md-3 form-group">
<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
    Area <span style="color:red;">*</span>
</label>
<input type="text" id="temple_area" name="temple_area" class="form-control" value="{{ old('temple_area') }}">
@error('temple_area')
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
   
    <div class="col-md-3 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            PIN Code<span style="color:red;">*</span>
        </label>
        <input type="text" id="pincode" name="pincode" class="form-control" maxlength="6" value="{{ old('pincode') }}">
        @error('pincode')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">State</label>
        <input type="text" id="state" name="state" class="form-control"  value="{{ old('state') }}">
        @error('state')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">District</label>
        <input type="text" id="district" name="district" class="form-control"  value="{{ old('district') }}">
        @error('district')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

<div class="col-md-3 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            Area <span style="color:red;">*</span>
        </label>
        <input type="text" id="area" name="area" class="form-control" placeholder="Enter Area" value="{{ old('area') }}">
        @error('area')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div> <!-- ✅ CLOSE ROW -->

<!--<div class="col-md-3 form-group">-->
<!--<label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">-->
<!--    Area <span style="color:red;">*</span>-->
<!--</label>-->
<!--<input type="text" id="temple_area" name="temple_area" class="form-control" value="{{ old('temple_area') }}">-->
<!--@error('temple_area')-->
<!--    <div class="text-danger">{{ $message }}</div>-->
<!--@enderror-->
<!--</div>-->
<!--</div>-->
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

<div class="row mt-3">
    <div class="col-md-6 form-group">
        <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">Email ID</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

   <div class="col-md-6 form-group">
    <label style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
      Upload Photo<span style="color:red;">*</span> /మీ ఫోటోను అప్‌లోడ్ చేయండి*
    </label>

    <small class="text-muted d-block mb-1">
        Allowed: JPG, PNG | Min: 5KB | Max: 5MB
    </small>

    <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png">

    @if($errors->any())
     <small class="text-danger d-block mt-1">
    Please re-upload the photo
</small>
    @endif

    @error('photo')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
</div>
<div class="row mt-3">
    <div class="col-md-6 form-group">
        <label class="d-flex align-items-center" style="font-family:var(--td-ff-body); font-size:16px; font-weight:400;">
            <span>Select Ayyappa Temple</span>
        
        </label>

        <select name="temple_id" id="templeSelect" class="form-control">
            <option value="">Select Temple</option>
           @foreach($temples as $temple)
    <option value="{{ $temple->id }}"
        {{ old('temple_id') == $temple->id ? 'selected' : '' }}>
        {{ $temple->name }} - {{ $temple->pincode ?? '' }}
    </option>
@endforeach
        </select>
        <!--  <select name="temple_id" id="templeSelect" class="form-control">-->
        <!--    <option value="">Select Temple</option>-->
        <!--    @foreach($temples as $temple)-->
        <!--        <option value="{{ $temple->id }}"-->
        <!--            {{ old('temple_id') == $temple->id ? 'selected' : '' }}>-->
        <!--            {{ $temple->name }}-->
        <!--        </option>-->
        <!--    @endforeach-->
        <!--</select>-->

        @error('temple_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

</div> <!-- ✅ CLOSE commonSection -->

<!-- ✅ BUTTON OUTSIDE -->
<button type="submit" class="btn btn-dark w-100 mt-4">
    Register
</button>

</form>
</div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="swamiModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
    <h5 class="modal-title">Add Guru Swami</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form id="swamiForm">

    {{-- ✅ Mandal error appears here dynamically --}}
    <div id="modal-mandal-error" style="display:none; background:#ffe0e0; border:1px solid #f44336;
         color:#c0392b; padding:12px; border-radius:6px; margin-bottom:12px; font-size:14px;"></div>

    {{-- Row 1: Name, Age, Gender --}}
    <div class="row">

        <div class="col-md-4 form-group">
            <label>Name <span style="color:red;">*</span></label>
            <input type="text" id="guru_name" name="name" class="form-control" value="{{ old('name') }}">
            <small class="text-danger error-text name_error"></small>
            @error('name')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4 form-group">
            <label>Age <span style="color:red;">*</span></label>
            <input type="number" name="age" id="guru_age" class="form-control" value="{{ old('age') }}">
            <small class="text-danger error-text age_error"></small>
            @error('age')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4 form-group">
            <label>Gender <span style="color:red;">*</span></label>
            <select name="gender" id="guru_gender" class="form-control">
                <option value="">Select</option>
                <option {{ old('gender') == 'Male'   ? 'selected' : '' }}>Male</option>
                <option {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            <small class="text-danger error-text gender_error"></small>
            @error('gender')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

    </div>{{-- end row 1 --}}

    {{-- Row 2: No. of Times --}}
    <div class="row mt-3">

        <div class="col-md-4 form-group">
            <label>No. of Times Ayyappa Deeksha Taken <span style="color:red;">*</span></label>
            <input type="number"
                   id="guru_no_times"
                   name="no_times_sabarimala"
                   class="form-control"
                   min="0"
                   value="{{ old('no_times_sabarimala') }}">
            <small class="text-danger error-text no_times_sabarimala_error"></small>
            @error('no_times_sabarimala')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

    </div>{{-- end row 2 --}}

    {{-- Row 3: Guru Swamy (conditional, shows when times 1–17) --}}
    <div class="row mt-3">

        <div id="guruDiv" class="col-md-4 form-group" style="display:none;">
            <label>Select Guru Swamy</label>
            {{-- ✅ id added for JS targeting --}}
            <select id="modal_guruswami_select" name="guruswamy_id" class="form-control">
                <option value="">Select Guru Swamy</option>
                @foreach($guruswamis as $g)
                    <option value="{{ $g->id }}" {{ old('guruswamy_id') == $g->id ? 'selected' : '' }}>
                        {{ $g->name }} ({{ $g->no_times_sabarimala }})
                    </option>
                @endforeach
            </select>
            {{-- ✅ Inline slot error --}}
            <div id="modal-guru-error" class="text-danger mt-2"></div>
            <small class="text-danger error-text guruswamy_id_error"></small>
            @error('guruswamy_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

    </div>{{-- end row 3 --}}

    {{-- Row 4: Time Slot, Mobile --}}
    <div class="row mt-3">

        <div class="col-md-4 form-group">
            <label>Select Convenient Time <span style="color:red;">*</span></label>
            {{-- ✅ Fixed values: was 'morning'/'afternoon', now matches backend --}}
            <select name="time_slot" id="guru_time_slot" class="form-control">
                <option value="">Select Time</option>
                <option value="09:00-12:00 pm" {{ old('time_slot') == '09:00-12:00 pm' ? 'selected' : '' }}>
                    09:00 am to 12:00 pm
                </option>
                <option value="02:00-05:00 pm" {{ old('time_slot') == '02:00-05:00 pm' ? 'selected' : '' }}>
                    02:00 pm to 05:00 pm
                </option>
                <option value="both" {{ old('time_slot') == 'both' ? 'selected' : '' }}>
                    Both
                </option>
            </select>
            {{-- ✅ Time slot AJAX alert box --}}
            <div id="timeSlotAlertModal" style="display:none; margin-top:8px; padding:10px; border-radius:6px;"></div>
            <small class="text-danger error-text time_slot_error"></small>
            @error('time_slot')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4 form-group">
            <label>Mobile <span style="color:red;">*</span></label>
            <input type="text" name="mobile" id="guru_mobile" class="form-control" value="{{ old('mobile') }}">
            <small class="text-danger error-text mobile_error"></small>
            @error('mobile')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

    </div>{{-- end row 4 --}}

    <hr>

    {{-- Row 5: Pincode, State, District, Area --}}
    <div class="row mt-3">

        <div class="col-md-3 form-group">
            <label>PIN Code <span style="color:red;">*</span></label>
            <input type="text" id="pincode" name="pincode" class="form-control" maxlength="6" value="{{ old('pincode') }}">
            <small class="text-danger error-text pincode_error"></small>
            @error('pincode')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-3 form-group">
            <label>State</label>
            <input type="text" id="state" name="state" class="form-control"  value="{{ old('state') }}">
        </div>

        <div class="col-md-3 form-group">
            <label>District</label>
            <input type="text" id="district" name="district" class="form-control"  value="{{ old('district') }}">
        </div>

       <div class="col-md-3 form-group">
    <label>Area</label>
    <input type="text" id="area" name="area" class="form-control" placeholder="Enter Area">
    
    <small class="text-danger error-text area_error"></small>
    
    @error('area')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

    </div>{{-- end row 5 --}}

    {{-- Row 6: House Name, Street Name --}}
    <div class="row mt-3">

        <div class="col-md-6 form-group">
            <label>House Name</label>
            <input type="text" name="house_name" class="form-control" value="{{ old('house_name') }}">
        </div>

        <div class="col-md-6 form-group">
            <label>Street Name</label>
            <input type="text" name="street_name" class="form-control" value="{{ old('street_name') }}">
        </div>

    </div>{{-- end row 6 --}}

    {{-- Row 7: Email, Photo --}}
    <div class="row mt-3">

        <div class="col-md-6 form-group">
            <label>Email ID</label>
            <input type="email" id="guru_email" name="email" class="form-control" value="{{ old('email') }}">
            <small class="text-danger error-text email_error"></small>
            @error('email')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6 form-group">
            <label>Upload Photo <span style="color:red;">*</span></label>
            <small class="text-muted d-block mb-1">Allowed: JPG, PNG | Min: 10KB | Max: 5MB</small>
            <input type="file" id="guru_photo" name="photo" class="form-control" accept="image/jpeg,image/png">
            <small class="text-danger error-text photo_error"></small>
            @error('photo')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

    </div>{{-- end row 7 --}}

    {{-- Row 8: Temple --}}
    <div class="row mt-3">

        <div class="col-md-12 form-group">
            <label class="d-flex align-items-center">
                <span>Select Ayyappa Temple <span style="color:red;">*</span></span>
            </label>
            <select name="temple_id" id="guru_temple" class="form-control">
                <option value="">Select Temple</option>
                @foreach($temples as $temple)
                    <option value="{{ $temple->id }}" {{ old('temple_id') == $temple->id ? 'selected' : '' }}>
                        {{ $temple->name }}
                    </option>
                @endforeach
            </select>
            <small class="text-danger error-text temple_id_error"></small>
            @error('temple_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

    </div>{{-- end row 8 --}}

</form>
</div>{{-- end modal-body --}}

<div class="modal-footer">
    <button type="button" id="saveGuruBtn" class="btn btn-primary" onclick="saveGuru()">
        Save Swami
    </button>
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

document.getElementById('guru_no_times').addEventListener('input', function () {

    let v = parseInt(this.value);

    let guruDiv = document.getElementById('guruDiv');

    guruDiv.style.display = 'none';

    if (v >= 1 && v <= 17) {
        guruDiv.style.display = 'block';
    }

});

</script>

<script>

document.addEventListener("DOMContentLoaded", function(){

let noTimes = document.getElementById('guru_no_times');
let guruDiv = document.getElementById('guruDiv');

noTimes.addEventListener('input', function(){

    let v = parseInt(this.value);

    guruDiv.style.display = "none";

    if(v >= 1 && v <= 17){
        guruDiv.style.display = "block";
    }

});

});

</script>
<script>
function openGuruPopup(){
    document.getElementById('guruPopup').style.display='block';
}

function closeGuruPopup(){
    document.getElementById('guruPopup').style.display='none';
}
</script>

<meta name="csrf-token" content="{{ csrf_token() }}">
<script>

/* ─────────────────────────────────────────
   HELPERS
───────────────────────────────────────── */
function getCsrf() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

function clearModalErrors() {
    // Clear all small error texts
    document.querySelectorAll('#swamiModal .error-text').forEach(el => el.innerText = '');
    // Clear mandal error
    const mandalErr = document.getElementById('modal-mandal-error');
    if (mandalErr) { mandalErr.style.display = 'none'; mandalErr.innerHTML = ''; }
    // Clear guru slot error
    const guruErr = document.getElementById('modal-guru-error');
    if (guruErr) guruErr.innerText = '';
    // Clear time slot alert
    const timeAlert = document.getElementById('timeSlotAlertModal');
    if (timeAlert) { timeAlert.style.display = 'none'; timeAlert.innerHTML = ''; }
}

function showFieldError(field, message) {
    // Try class-based error span first (e.g. name_error, mobile_error)
    const byClass = document.querySelector('#swamiModal .' + field + '_error');
    if (byClass) { byClass.innerText = message; return; }

    // Try id-based: guru_{field} first, then #{field}
    const popup = document.getElementById('swamiModal');
    let input = popup.querySelector('#guru_' + field)
             || popup.querySelector('#' + field);

    if (field === 'no_times_sabarimala') {
        input = popup.querySelector('#guru_no_times');
    }

    if (input) {
        // Find or create the small error element right after the input
        let errorEl = input.parentNode.querySelector('.error-text');
        if (!errorEl) {
            errorEl = document.createElement('small');
            errorEl.classList.add('text-danger', 'error-text');
            input.parentNode.appendChild(errorEl);
        }
        errorEl.innerText = message;
    }
}


/* ─────────────────────────────────────────
   SAVE GURU
───────────────────────────────────────── */
function saveGuru() {
    const saveBtn = document.getElementById('saveGuruBtn');

    // Clear all previous errors
    clearModalErrors();

    // Build FormData
    const popup    = document.getElementById('swamiModal');
    const formData = new FormData();

    formData.append('name',               document.getElementById('guru_name').value);
    formData.append('age',                document.getElementById('guru_age').value);
    formData.append('gender',             document.getElementById('guru_gender').value);
    formData.append('mobile',             document.getElementById('guru_mobile').value);
    formData.append('email',              document.getElementById('guru_email').value);
    formData.append('time_slot',          document.getElementById('guru_time_slot').value);
    formData.append('no_times_sabarimala',document.getElementById('guru_no_times').value);
    formData.append('pincode',            popup.querySelector('#pincode').value);
    formData.append('state',              popup.querySelector('#state').value);
    formData.append('district',           popup.querySelector('#district').value);
    formData.append('area',               popup.querySelector('#area').value);
    formData.append('temple_id',          document.getElementById('guru_temple').value);

    // Guru select (only visible when times 1–17)
    const guruSelect = document.getElementById('modal_guruswami_select');
    if (guruSelect && guruSelect.value) {
        formData.append('guruswamy_id', guruSelect.value);
    }

    // Photo
    const photo = document.getElementById('guru_photo').files[0];
    if (photo) formData.append('photo', photo);

    // Disable button to prevent double submit
    if (saveBtn) { saveBtn.disabled = true; saveBtn.textContent = 'Saving...'; }

    fetch("{{ route('store.guruswami.ajax') }}", {
        method: "POST",
        headers: { 'X-CSRF-TOKEN': getCsrf() },
        body: formData
    })
    .then(res => {
        // Parse JSON regardless of status
        return res.json().then(data => ({ status: res.status, data }));
    })
    .then(({ status, data }) => {

        if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Swami'; }

        // ✅ SUCCESS
        if (data.status === true) {
            // Add new guru to ALL guruswamy_id selects on the page
            document.querySelectorAll('select[name="guruswamy_id"]').forEach(select => {
                const opt  = document.createElement('option');
                opt.value  = data.id;
                opt.text   = data.name;
                opt.selected = true;
                select.appendChild(opt);
            });

            alert("Guru Swamy Added Successfully");

            // ✅ Properly close modal via Bootstrap API
            const modalInstance = bootstrap.Modal.getInstance(
                document.getElementById('swamiModal')
            );
            if (modalInstance) modalInstance.hide();

        // ✅ MANDAL ERROR (one Guruswami per pincode)
        } else if (data.mandal_error) {
            const mandalErr = document.getElementById('modal-mandal-error');
            if (mandalErr) {
                mandalErr.innerHTML = '⚠️ ' + data.mandal_error;
                mandalErr.style.display = 'block';
            }
            // Scroll modal body to top so user sees the error
            popup.querySelector('.modal-body').scrollTop = 0;

        // ✅ VALIDATION ERRORS
        } else if (data.errors) {
            Object.keys(data.errors).forEach(field => {
                showFieldError(field, data.errors[field][0]);
            });
        }
    })
    .catch(err => {
        console.error("saveGuru error:", err);
        alert("Error saving Guru Swamy. Please try again.");
        if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Swami'; }
    });
}


/* ─────────────────────────────────────────
   NO. OF TIMES → show/hide guruDiv + slot checks
───────────────────────────────────────── */
document.addEventListener("DOMContentLoaded", function () {

    const noTimesInput    = document.getElementById('guru_no_times');
    const guruDiv         = document.getElementById('guruDiv');
    const modalGuruSelect = document.getElementById('modal_guruswami_select');
    const modalGuruError  = document.getElementById('modal-guru-error');
    const modalTimeSlot   = document.getElementById('guru_time_slot');
    const timeAlertBox    = document.getElementById('timeSlotAlertModal');
    const swamiModal      = document.getElementById('swamiModal');

    /* ── show/hide guruDiv ── */
    function handleNoTimesChange() {
        if (!noTimesInput || !guruDiv) return;
        const v = parseInt(noTimesInput.value);
        guruDiv.style.display = (v >= 1 && v <= 17) ? 'block' : 'none';

        if (!(v >= 1 && v <= 17)) {
            if (modalGuruSelect) modalGuruSelect.value = '';
            if (modalGuruError)  modalGuruError.innerText = '';
        }
        if (modalGuruSelect && modalGuruSelect.value) checkModalGuruSlot();
        if (modalTimeSlot   && modalTimeSlot.value)   checkModalTimeSlot();
    }

    if (noTimesInput) noTimesInput.addEventListener('input', handleNoTimesChange);

    /* ── guruswami slot check ── */
    function checkModalGuruSlot() {
        const guruId = modalGuruSelect ? modalGuruSelect.value : '';
        const times  = noTimesInput    ? noTimesInput.value    : '';

        if (modalGuruError) modalGuruError.innerText = '';
        if (!guruId) return;

        if (!times) {
            alert("Please enter No. of Times first");
            if (modalGuruSelect) modalGuruSelect.value = '';
            return;
        }

        fetch("{{ route('check.guruswami.slot') }}", {
            method: "POST",
            headers: { "X-CSRF-TOKEN": getCsrf() },
            body: new URLSearchParams({ guru_id: guruId, times: times })
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'error') {
                if (modalGuruError) modalGuruError.innerText = data.message;
                alert(data.message);
                if (modalGuruSelect) modalGuruSelect.value = '';
            } else {
                if (modalGuruError) modalGuruError.innerText = '';
            }
        })
        .catch(err => console.error("Guru slot check error:", err));
    }

    if (modalGuruSelect) modalGuruSelect.addEventListener('change', checkModalGuruSlot);

    /* ── time slot check ── */
    function checkModalTimeSlot() {
        const timeSlot = modalTimeSlot ? modalTimeSlot.value          : '';
        const times    = noTimesInput  ? parseInt(noTimesInput.value) : 0;

        if (timeAlertBox) { timeAlertBox.style.display = 'none'; timeAlertBox.innerHTML = ''; }
        if (!timeSlot || !times) return;

        fetch("{{ route('check.timeslot') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": getCsrf() },
            body: JSON.stringify({ time_slot: timeSlot, times: times })
        })
        .then(r => r.json())
        .then(data => {
            if (!timeAlertBox) return;
            if (data.status === 'error') {
                timeAlertBox.style.cssText =
                    'display:block;margin-top:8px;padding:10px;border-radius:6px;' +
                    'background-color:#ffe0e0;border:1px solid #f44336;color:#c0392b;';
                timeAlertBox.innerHTML = '❌ ' + data.message;
                if (modalTimeSlot) modalTimeSlot.value = '';
            } else if (data.status === 'warning') {
                timeAlertBox.style.cssText =
                    'display:block;margin-top:8px;padding:10px;border-radius:6px;' +
                    'background-color:#fff8e1;border:1px solid #ffc107;color:#856404;';
                timeAlertBox.innerHTML = '⚠️ ' + data.message;
            } else {
                timeAlertBox.style.display = 'none';
            }
        })
        .catch(err => console.error("Time slot check error:", err));
    }

    if (modalTimeSlot) modalTimeSlot.addEventListener('change', checkModalTimeSlot);

    /* ── photo validation ── */
    const photoInput = document.getElementById('guru_photo');
    if (photoInput) {
        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                alert('Photo must be less than 5MB'); this.value = ''; return;
            }
            if (file.size < 5 * 1024) {
                alert('Photo must be at least 5KB'); this.value = ''; return;
            }
            if (!file.type.startsWith('image/')) {
                alert('Only image files are allowed'); this.value = '';
            }
        });
    }

    /* ── pincode autocomplete (attach once on modal open) ── */
    if (swamiModal) {
        swamiModal.addEventListener('shown.bs.modal', function () {
            if (swamiModal.dataset.pincodeReady) return;
            swamiModal.dataset.pincodeReady = "1";

            const pincodeInput = swamiModal.querySelector('#pincode');
            if (!pincodeInput) return;

            pincodeInput.addEventListener("keyup", function () {
                if (this.value.length !== 6) return;
                fetch("https://api.postalpincode.in/pincode/" + this.value)
                    .then(r => r.json())
                    .then(data => {
                        if (data[0].Status === "Success") {
                            const po = data[0].PostOffice[0];
                            swamiModal.querySelector('#state').value    = po.State;
                            swamiModal.querySelector('#district').value = po.District;
                            const areaSelect = swamiModal.querySelector('#area');
                            areaSelect.innerHTML = '<option value="">Select Area</option>';
                            data[0].PostOffice.forEach(item => {
                                const opt = document.createElement('option');
                                opt.value = item.Name;
                                opt.text  = item.Name;
                                areaSelect.appendChild(opt);
                            });
                        } else {
                            alert("Invalid Pincode");
                        }
                    });
            });
        });
    }

});
</script>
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
    }
}
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    let selected = document.querySelector('input[name="attending_for"]:checked');

    if(selected){
        toggleForm(selected.value);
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

<script>
document.getElementById('temple_pincode').addEventListener('keyup', function () {

    let pincode = this.value;

    if (pincode.length === 6) {

        fetch('https://api.postalpincode.in/pincode/' + pincode)
            .then(response => response.json())
            .then(data => {

                if (data[0].Status === "Success") {

                    let postOffices = data[0].PostOffice;

                    // Set State
                    document.getElementById('temple_state').value = postOffices[0].State;

                    // Set District
                    document.getElementById('temple_district').value = postOffices[0].District;

                    // Set Area automatically (first result)
                    document.getElementById('temple_area').value = postOffices[0].Name;

                } else {

                    alert("Invalid PIN Code");

                }

            })
            .catch(error => {
                console.log("Error:", error);
            });
    }

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    let pincodeInput = document.getElementById('temple_pincode');

    if (pincodeInput) {

        pincodeInput.addEventListener('input', function () {

            let pincode = this.value;

            if (pincode.length === 6) {

                fetch('https://api.postalpincode.in/pincode/' + pincode)
                .then(response => response.json())
                .then(data => {

                    if (data[0].Status === "Success") {

                        let postOffice = data[0].PostOffice[0];

                        document.getElementById('temple_state').value = postOffice.State;
                        document.getElementById('temple_district').value = postOffice.District;
                        document.getElementById('temple_area').value = postOffice.Name;

                    } else {

                        alert("Invalid PIN Code");

                        document.getElementById('temple_state').value = "";
                        document.getElementById('temple_district').value = "";
                        document.getElementById('temple_area').value = "";

                    }

                })
                .catch(error => {
                    console.log("Error:", error);
                });

            }

        });

    }

});
</script>

<script>

function getTempleLocation(pincode){

    if(pincode.length === 6){

        fetch("https://api.postalpincode.in/pincode/" + pincode)
        .then(response => response.json())
        .then(data => {

            if(data[0].Status === "Success"){

                let office = data[0].PostOffice[0];

                document.getElementById("temple_state").value = office.State;
                document.getElementById("temple_district").value = office.District;
                document.getElementById("temple_area").value = office.Name;

            }else{

                alert("Invalid PIN Code");

                document.getElementById("temple_state").value = "";
                document.getElementById("temple_district").value = "";
                document.getElementById("temple_area").value = "";

            }

        })
        .catch(error => console.log(error));

    }

}

document.addEventListener("DOMContentLoaded", function(){

    let pincodeField = document.getElementById("temple_pincode");

    if(pincodeField){

        pincodeField.addEventListener("keyup", function(){

            getTempleLocation(this.value);

        });

    }

});

</script>


<script>
function openSwamiModal(){
    var modal = new bootstrap.Modal(document.getElementById('swamiModal'));
    modal.show();
}
</script>



<script>

document.addEventListener("DOMContentLoaded", function () {

let pincodeInput = document.getElementById("pincode");

if(pincodeInput){

pincodeInput.addEventListener("input", function () {

    let pincode = this.value;

    if (pincode.length === 6) {

        fetch("https://api.postalpincode.in/pincode/" + pincode)

        .then(response => response.json())

        .then(data => {

            if (data[0].Status === "Success") {

                let postOffices = data[0].PostOffice;

                /* STATE */
                document.getElementById("state").value = postOffices[0].State;

                /* DISTRICT */
                document.getElementById("district").value = postOffices[0].District;

                /* AREA DROPDOWN */
                let areaSelect = document.getElementById("area");

                areaSelect.innerHTML = '<option value="">Select Area</option>';

                postOffices.forEach(function(office){

                    let option = document.createElement("option");

                    option.value = office.Name;

                    option.text  = office.Name;

                    areaSelect.appendChild(option);

                });

            } 
            else {

                alert("Invalid PIN Code");

            }

        })

        .catch(error => {

            console.log("Pincode API Error:", error);

        });

    }

});


/* ✅ ADD THIS BLOCK ONLY (re-run after validation fail) */

let oldPincode = "{{ old('pincode') }}";

if(oldPincode.length === 6){

    fetch("https://api.postalpincode.in/pincode/" + oldPincode)

    .then(response => response.json())

    .then(data => {

        if (data[0].Status === "Success") {

            let postOffices = data[0].PostOffice;

            /* STATE */
            document.getElementById("state").value = postOffices[0].State;

            /* DISTRICT */
            document.getElementById("district").value = postOffices[0].District;

            /* AREA DROPDOWN */
            let areaSelect = document.getElementById("area");

            areaSelect.innerHTML = '<option value="">Select Area</option>';

            postOffices.forEach(function(office){

                let option = document.createElement("option");

                option.value = office.Name;
                option.text  = office.Name;

                /* ✅ retain selected area */
                if("{{ old('area') }}" === office.Name){
                    option.selected = true;
                }

                areaSelect.appendChild(option);

            });

        }

    })
    .catch(error => {
        console.log("Pincode API Error:", error);
    });

}

}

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
<script>

document.addEventListener("input", function(e){

if(e.target.id === "pincode"){

let pincode = e.target.value;

if(pincode.length === 6){

fetch("https://api.postalpincode.in/pincode/" + pincode)
.then(res => res.json())
.then(data => {

if(data[0].Status === "Success"){

let postOffices = data[0].PostOffice;

/* GET MODAL */
let modal = document.getElementById("swamiModal");

/* STATE */
modal.querySelector("#state").value = postOffices[0].State;

/* DISTRICT */
modal.querySelector("#district").value = postOffices[0].District;

/* AREA */
let areaSelect = modal.querySelector("#area");

areaSelect.innerHTML = '<option value="">Select Area</option>';

postOffices.forEach(function(office){

let option = document.createElement("option");

option.value = office.Name;
option.text  = office.Name;

areaSelect.appendChild(option);

});

}

})
.catch(error => console.log(error));

}

}

});


/* ✅ ADD THIS BLOCK ONLY (re-run after validation fail) */
document.addEventListener("DOMContentLoaded", function(){

let oldPincode = "{{ old('pincode') }}";

if(oldPincode.length === 6){

fetch("https://api.postalpincode.in/pincode/" + oldPincode)
.then(res => res.json())
.then(data => {

if(data[0].Status === "Success"){

let postOffices = data[0].PostOffice;

/* GET MODAL */
let modal = document.getElementById("swamiModal");

/* STATE */
modal.querySelector("#state").value = postOffices[0].State;

/* DISTRICT */
modal.querySelector("#district").value = postOffices[0].District;

/* AREA */
let areaSelect = modal.querySelector("#area");

areaSelect.innerHTML = '<option value="">Select Area</option>';

postOffices.forEach(function(office){

let option = document.createElement("option");

option.value = office.Name;
option.text  = office.Name;

/* ✅ retain selected area */
if("{{ old('area') }}" === office.Name){
    option.selected = true;
}

areaSelect.appendChild(option);

});

}

})
.catch(error => console.log(error));

}

});

</script>
<div id="templeModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:#00000080; z-index:9999;">

<div style="background:#fff; width:700px; margin:6% auto; padding:25px; border-radius:8px; position:relative;">

<h5 class="mb-3">Add New Temple</h5>

<div class="row">

<div class="col-md-6 form-group">
<label>Temple Name *</label>
<input type="text" id="temple_name" class="form-control">
</div>

<div class="col-md-6 form-group">
<label>Temple Photo *</label>
<input type="file" id="temple_photo" class="form-control">
</div>

</div>


<div class="row mt-3">

<div class="col-md-3 form-group">
<label>PIN Code *</label>
<input type="text" id="temple_pincode" class="form-control" maxlength="6">
</div>

<div class="col-md-3 form-group">
<label>State</label>
<input type="text" id="temple_state" class="form-control" readonly>
</div>

<div class="col-md-3 form-group">
<label>District</label>
<input type="text" id="temple_district" class="form-control" readonly>
</div>

<div class="col-md-3 form-group">
<label>Area</label>
<select id="temple_area" class="form-control">
<option value="">Select Area</option>
</select>
</div>

</div>


<div class="row mt-3">

<div class="col-md-6 form-group">
<label>Mobile Number *</label>
<input type="text" id="temple_mobile" class="form-control">
</div>



</div>


<div class="row mt-3">

<div class="col-md-12 form-group">
<label>Street Address / Plot Number *</label>
<textarea id="temple_address" class="form-control"></textarea>
</div>

</div>


<div class="mt-4">
<button type="button" class="btn btn-success w-100" onclick="saveTemple()">Save Temple</button>

<button type="button" class="btn btn-secondary w-100 mt-2" onclick="closeTempleModal()">Cancel</button>
</div>

</div>
</div>



<script>

function openTempleModal() {
    document.getElementById('templeModal').style.display = 'block';
}

function closeTempleModal() {
    document.getElementById('templeModal').style.display = 'none';
}

function saveTemple() {

let name     = document.getElementById('temple_name').value;
let pincode  = document.getElementById('temple_pincode').value;
let state    = document.getElementById('temple_state').value;
let district = document.getElementById('temple_district').value;
let area     = document.getElementById('temple_area').value;
let mobile   = document.getElementById('temple_mobile').value;
// let contactPerson = document.getElementById('temple_contact_person').value;
let address  = document.getElementById('temple_address').value;

let photo = document.getElementById('temple_photo').files[0];


/* VALIDATION */

if (!name || !pincode || !state || !district || !area || !mobile) {
    alert("Please fill all required fields");
    return;
}


/* FORM DATA */

let formData = new FormData();

formData.append('name', name);
formData.append('pincode', pincode);
formData.append('state', state);
formData.append('district', district);
formData.append('area', area);
formData.append('mobile', mobile);
// formData.append('contact_person', contactPerson);
formData.append('address', address);

if(photo){
    formData.append('photo', photo);
}


/* AJAX CALL */

fetch("{{ route('temples.store.ajax') }}", {

method: "POST",

headers: {
"X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
},

body: formData

})
.then(res => res.json())

.then(data => {

if (data.status) {

let select = document.querySelector('select[name="temple_id"]');

let option = document.createElement("option");

option.value = data.temple.id;
option.text  = data.temple.name;

option.selected = true;

select.appendChild(option);

closeTempleModal();

alert("Temple Added Successfully");

} 
else {

alert("Error saving temple");

}

})

.catch(err => {

console.log(err);
alert("Something went wrong");

});

}

</script>



<script>
document.getElementById('temple_pincode').addEventListener('keyup', function () {

    let pincode = this.value;

    if (pincode.length === 6) {

        fetch('https://api.postalpincode.in/pincode/' + pincode)
        .then(response => response.json())
        .then(data => {

            if (data[0].Status === "Success") {

                let postOffices = data[0].PostOffice;

                // Set State
                document.getElementById('temple_state').value = postOffices[0].State;

                // Set District
                document.getElementById('temple_district').value = postOffices[0].District;

                // Area Dropdown
                let areaSelect = document.getElementById('temple_area');
                areaSelect.innerHTML = '<option value="">Select Area</option>';

                postOffices.forEach(function (office) {

                    let option = document.createElement('option');
                    option.value = office.Name;
                    option.text = office.Name;

                    areaSelect.appendChild(option);

                });

            } else {

                alert("Invalid PIN Code");

            }

        })
        .catch(error => {
            console.log("Error:", error);
        });

    }

});


/* ✅ ADD THIS BLOCK ONLY (re-run after validation fail) */

document.addEventListener("DOMContentLoaded", function(){

    let oldPincode = "{{ old('temple_pincode') }}";

    if(oldPincode.length === 6){

        fetch('https://api.postalpincode.in/pincode/' + oldPincode)
        .then(response => response.json())
        .then(data => {

            if (data[0].Status === "Success") {

                let postOffices = data[0].PostOffice;

                // Set State
                document.getElementById('temple_state').value = postOffices[0].State;

                // Set District
                document.getElementById('temple_district').value = postOffices[0].District;

                // Area Dropdown
                let areaSelect = document.getElementById('temple_area');
                areaSelect.innerHTML = '<option value="">Select Area</option>';

                postOffices.forEach(function (office) {

                    let option = document.createElement('option');
                    option.value = office.Name;
                    option.text = office.Name;

                    // ✅ retain selected area
                    if("{{ old('temple_area') }}" === office.Name){
                        option.selected = true;
                    }

                    areaSelect.appendChild(option);

                });

            }

        })
        .catch(error => {
            console.log("Error:", error);
        });

    }

});
</script>

<script>
document.querySelector('input[name="photo"]').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    // Max 2MB
    if (file.size > 5 * 1024 * 1024) {
        alert('File must be less than 5MB');
        this.value = '';
        return;
    }

    // Min 5KB
    if (file.size < 5 * 1024) {
        alert('File must be at least 5KB');
        this.value = '';
        return;
    }

    // Only images
    if (!file.type.startsWith('image/')) {
        alert('Only image files are allowed');
        this.value = '';
        return;
    }
});
</script>

<script>
document.querySelector('input[name="temple_photo"]').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    // Max 5MB
    if (file.size > 5 * 1024 * 1024) {
        alert('Temple photo must be less than 5MB');
        this.value = '';
        return;
    }

    // Min 10KB
    if (file.size < 5 * 1024) {
        alert('Temple photo must be at least 5KB');
        this.value = '';
        return;
    }

    // Only images
    if (!file.type.startsWith('image/')) {
        alert('Only image files are allowed');
        this.value = '';
        return;
    }
});
</script>


<script>
document.getElementById('guru_photo').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    // Max 2MB
    if (file.size > 5 * 1024 * 1024) {
        alert('Photo must be less than 5MB');
        this.value = '';
        return;
    }

    // Min 10KB
    if (file.size < 5 * 1024) {
        alert('Photo must be at least 5KB');
        this.value = '';
        return;
    }

    // Only images
    if (!file.type.startsWith('image/')) {
        alert('Only image files are allowed');
        this.value = '';
        return;
    }
});
</script>



<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
document.addEventListener("DOMContentLoaded", function () {

    const guruSelect = document.getElementById('guruswami_select');
    const timesInput = document.getElementById('guru_no_times');
    const errorDiv   = document.getElementById('guru-error');
    const submitBtn  = document.querySelector("button[type='submit']");

    function checkGuruSlot() {

    let guruId = guruSelect.value;
    let times  = timesInput.value;

    console.log("CALLING API:", guruId, times);

    // ❗ Ensure times exists
    if (!times) {
        alert("Please enter No. of Times first");
        guruSelect.value = '';
        return;
    }

    // ❗ Ensure guru selected
    if (!guruId) return;

    fetch("{{ route('check.guruswami.slot') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: new URLSearchParams({
            guru_id: guruId,
            times: times
        })
    })
    .then(res => res.json())
    .then(data => {

        console.log("DATA:", data);

        if (data.status === 'error') {

            // 🔥 SHOW ALERT
            alert(data.message);

            // ❌ Clear selection
            guruSelect.value = '';

            // ❌ Disable submit
            document.querySelector("button[type='submit']").disabled = true;

        } else {
            document.getElementById('guru-error').innerText = '';
            document.querySelector("button[type='submit']").disabled = false;
        }

    })
    .catch(err => console.log("ERROR:", err));
}
    // ✅ Events
    guruSelect.addEventListener('change', checkGuruSlot);
    timesInput.addEventListener('input', checkGuruSlot);

});
</script>

<script>
document.getElementById('time_slot').addEventListener('change', function () {
    const timeSlot = this.value;
    
    // ✅ Fixed — correct id is guru_no_times
    const timesInput = document.getElementById('guru_no_times');
    const times = timesInput ? timesInput.value : 0;
    const alertBox = document.getElementById('timeSlotAlert');

    // Reset alert
    alertBox.style.display = 'none';
    alertBox.innerHTML = '';

    if (!timeSlot || !times) return;

    fetch('{{ route("check.timeslot") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            time_slot: timeSlot,
            times: parseInt(times)
        })
    })
    .then(res => {
        console.log('HTTP Status:', res.status);
        return res.json();
    })
    .then(data => {
        console.log('API Response:', data);

        if (data.status === 'error') {
            alertBox.style.display = 'block';
            alertBox.style.backgroundColor = '#ffe0e0';
            alertBox.style.border = '1px solid #f44336';
            alertBox.style.color = '#c0392b';
            alertBox.innerHTML = '❌ ' + data.message;

            // Reset dropdown
            document.getElementById('time_slot').value = '';

        } else if (data.status === 'warning') {
            alertBox.style.display = 'block';
            alertBox.style.backgroundColor = '#fff8e1';
            alertBox.style.border = '1px solid #ffc107';
            alertBox.style.color = '#856404';
            alertBox.innerHTML = '⚠️ ' + data.message;

        } else {
            alertBox.style.display = 'none';
        }
    })
    .catch(err => {
        console.log('Fetch Error:', err);
    });
});

// ✅ Also re-check time slot when times value changes
document.getElementById('guru_no_times').addEventListener('change', function () {
    const timeSlot = document.getElementById('time_slot').value;
    if (timeSlot) {
        document.getElementById('time_slot').dispatchEvent(new Event('change'));
    }
});
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




<script>
$(document).ready(function () {

    $('#guruswami_select').select2({
        placeholder: "Search Guru Swamy",
        allowClear: true,
        width: '100%'
    });

});
</script>
@endsection