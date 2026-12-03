@extends('devotees.layouts.app')

@section('content') 



<div class="col-md-9">
    
    
<div id="passContent">

<h4>Generate Visitor Pass</h4>

<div class="row mt-4">



<div class="col-md-6">
<div class="card text-center p-4">



<h5>Create pass for friends / visitors</h5>

<button class="btn btn-success"
onclick="showContent('visitorForm')">
Add Visitor
</button>

</div>
</div>

</div>

</div>


<div id="visitorFormContent" class="d-none">

<h4>Generate Visitor Pass</h4>
<div class="card p-4">
<form id="visitorPassForm" enctype="multipart/form-data">
@csrf

<div class="row">
    <div class="col-md-4 form-group">
        <label>Name <span style="color:red;">*</span></label>
        <input type="text" name="name_soundarya" id="name_soundarya" class="form-control" value="{{ old('name_soundarya') }}">
        @error('name_soundarya')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label>Age <span style="color:red;">*</span></label>
        <input type="number" name="age_soundarya" id="age_soundarya" class="form-control" value="{{ old('age_soundarya') }}">
        @error('age_soundarya')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label>Gender <span style="color:red;">*</span></label>
        <select name="gender_soundarya" id="gender_soundarya" class="form-control">
            <option value="">Select</option>
            <option {{ old('gender_soundarya')=='Male'?'selected':'' }}>Male</option>
            <option {{ old('gender_soundarya')=='Female'?'selected':'' }}>Female</option>
        </select>
        @error('gender_soundarya')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-4 form-group">
    <label>Mobile <span style="color:red;">*</span></label>

    <input type="text" name="mobile" id="mobile" 
        class="form-control" 
        value="{{ old('mobile') }}">

    <!-- Blade error (normal submit) -->
    @error('mobile')
        <small class="text-danger">{{ $message }}</small>
    @enderror

    <!-- AJAX error -->
    <small class="text-danger error" id="error_mobile"></small>
</div>

    <div class="col-md-4 form-group">
        <label>Email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
        @error('email')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label>PIN Code<span style="color:red;">*</span></label>
        <input type="text" id="pincode" name="pincode" class="form-control" value="{{ old('pincode') }}">
        @error('pincode')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-4 form-group">
        <label>State</label>
        <input type="text" id="state" name="state" class="form-control" value="{{ old('state') }}">
    </div>

    <div class="col-md-4 form-group">
        <label>District</label>
        <input type="text" id="district" name="district" class="form-control" value="{{ old('district') }}">
    </div>

    <div class="col-md-4 form-group">
        <label>Area</label>
        <select id="area" name="area" class="form-control"></select>
        @error('area')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-4 form-group">
        <label>Photo<span style="color:red;">*</span></label>

        <small class="text-muted d-block mb-1">
            Allowed: JPG, PNG | Min: 5KB | Max: 5MB
        </small>

        <input type="file" name="photo" id="photo" class="form-control" accept="image/jpeg,image/png">

        @error('photo')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<button type="button" onclick="generateVisitorPass()" class="btn btn-success mt-3">
    Generate Pass
</button>

</form>
</div>
</div>
</div>



<script>
function generateVisitorPass(){

let form = document.getElementById('visitorPassForm');
let formData = new FormData(form);

// ðŸ”¥ clear old errors
document.querySelectorAll('.error').forEach(el => el.innerHTML = '');
document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));

fetch("{{ route('devotee.store.ajax') }}",{
method:"POST",
headers:{
"X-CSRF-TOKEN": document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
},
body:formData
})
.then(response => response.json())
.then(data => {

if(data.status){

alert(data.message);
window.location.href = data.redirect;

}else{

// âœ… SHOW VALIDATION ERRORS
if(data.errors){

Object.keys(data.errors).forEach(function (key) {

    let input = document.getElementById(key);
    let errorDiv = document.getElementById('error_' + key);

    if(input){
        input.classList.add('is-invalid'); // bootstrap red border
    }

    if(errorDiv){
        errorDiv.innerHTML = data.errors[key][0];
    }

});

}else{
    alert("Something went wrong");
}

}

})
.catch(error => {
console.log(error);
alert("Server Error");
});

}
</script>



<script>

@if(session('visitor'))
document.addEventListener("DOMContentLoaded", function(){
    showContent('visitorForm');
});
@endif

</script>
<script>
function showContent(type) {

    // Hide all sections first
    document.getElementById('passContent').classList.add('d-none');
    document.getElementById('visitorFormContent').classList.add('d-none');

    // Show selected section
    if(type === 'visitorForm'){
        document.getElementById('visitorFormContent').classList.remove('d-none');
    }
}
</script>



<script>

document.addEventListener("DOMContentLoaded", function () {

/* ✅ ADD THIS BLOCK ONLY (re-run after validation fail) */
let oldPincode = "{{ old('pincode') }}";

if(oldPincode && oldPincode.length === 6){

fetch("https://api.postalpincode.in/pincode/" + oldPincode)
.then(response => response.json())
.then(data => {

if(data[0].Status === "Success"){

let postOffices = data[0].PostOffice;

document.querySelectorAll('[name="pincode"]').forEach(function(input){

let form = input.closest("form");

form.querySelector('[name="state"]').value =
postOffices[0].State;

form.querySelector('[name="district"]').value =
postOffices[0].District;

let areaSelect = form.querySelector('[name="area"]');

areaSelect.innerHTML =
'<option value="">Select Area</option>';

postOffices.forEach(function(office){

let option = document.createElement("option");

option.value = office.Name;
option.text  = office.Name;

/* ✅ retain old selected area */
if("{{ old('area') }}" === office.Name){
    option.selected = true;
}

areaSelect.appendChild(option);

});

});

}

})
.catch(error=>{
console.log("Pincode API Error:",error);
});

}


/* EXISTING CODE (UNCHANGED) */
document.body.addEventListener("keyup", function(e){

if(e.target && e.target.name === "pincode"){

let pincode = e.target.value;

if(pincode.length === 6){

let form = e.target.closest("form");

fetch("https://api.postalpincode.in/pincode/" + pincode)

.then(response => response.json())

.then(data => {

if(data[0].Status === "Success"){

let postOffices = data[0].PostOffice;

form.querySelector('[name="state"]').value =
postOffices[0].State;

form.querySelector('[name="district"]').value =
postOffices[0].District;

let areaSelect = form.querySelector('[name="area"]');

areaSelect.innerHTML =
'<option value="">Select Area</option>';

postOffices.forEach(function(office){

let option = document.createElement("option");

option.value = office.Name;
option.text  = office.Name;

areaSelect.appendChild(option);

});

}
else{
alert("Invalid PIN Code");
}

})
.catch(error=>{
console.log("Pincode API Error:",error);
});

}

}

});

});

</script>
// <script>

// document.addEventListener("DOMContentLoaded", function () {

// document.body.addEventListener("keyup", function(e){

// if(e.target && e.target.name === "pincode"){

// let pincode = e.target.value;

// if(pincode.length === 6){

// let form = e.target.closest("form");

// fetch("https://api.postalpincode.in/pincode/" + pincode)

// .then(response => response.json())

// .then(data => {

// if(data[0].Status === "Success"){

// let postOffices = data[0].PostOffice;

// form.querySelector('[name="state"]').value =
// postOffices[0].State;

// form.querySelector('[name="district"]').value =
// postOffices[0].District;

// let areaSelect = form.querySelector('[name="area"]');

// areaSelect.innerHTML =
// '<option value="">Select Area</option>';

// postOffices.forEach(function(office){

// let option = document.createElement("option");

// option.value = office.Name;
// option.text  = office.Name;

// areaSelect.appendChild(option);

// });

// }
// else{
// alert("Invalid PIN Code");
// }

// })
// .catch(error=>{
// console.log("Pincode API Error:",error);
// });

// }

// }

// });

// });

// </script>
<script>
document.getElementById('photo').addEventListener('change', function () {
    const file = this.files[0];
    const error = document.getElementById('error_photo');
    error.innerText = '';

    if (!file) return;

    // Check file type
    if (!file.type.startsWith('image/')) {
        error.innerText = 'Only image files (JPG, PNG) are allowed';
        this.value = '';
        return;
    }

    // Check min size (10KB)
    if (file.size < 5 * 1024) {
        error.innerText = 'Image must be at least 5KB';
        this.value = '';
        return;
    }

    // Check max size (2MB)
    if (file.size > 5 * 1024 * 1024) {
        error.innerText = 'Image must be less than 5MB';
        this.value = '';
        return;
    }
});
</script>

    @endsection