@extends('devotees.layouts.app')

@section('content') 



<div class="col-md-9">

<div id="swamiContent">

<h4 class="mb-4">Swami Details</h4>

<div style="max-width:350px;" class="d-grid gap-3">

    <!-- Add Swami -->
    <button class="btn btn-success"
            style="background-color:#2a5491;"
            onclick="openSwamiModal()">
        Add Swami
    </button>

    <!-- Change Guruswami -->
    <button class="btn btn-primary"
            onclick="toggleSection('changeGuruContent')"
            style="background-color:#2a5491;">
        Change Guruswami
    </button>

    <!-- Change Guru Content -->
    <div id="changeGuruContent" class="d-none mt-2">
        <div class="card p-3">

            <form method="POST" action="{{ route('devotee.change.guru') }}">
                @csrf

                <div class="mb-3">
                    <label>Select Guruswami</label>

                    <select name="guruswamy_id" class="form-control" required>
                        <option value="">Select Guru</option>

                        @foreach($guruswamis as $guru)
                            <option value="{{ $guru->id }}">
                                {{ $guru->name }} ({{ $guru->no_times_sabarimala}})
                            </option>
                        @endforeach

                    </select>
                </div>

                <button class="btn btn-success btn-sm">
                    Save Guruswami
                </button>

            </form>

        </div>
    </div>

    <!-- View Swamis -->
 @if(!is_null($devotee->devotee_type_id))

    <button class="btn btn-info"
            onclick="toggleSection('viewSwamisContent')"
            style="background-color:#2a5491;color:#fff;">
        View Swamis
    </button>

    <!-- View Swamis Content -->
    <div id="viewSwamisContent" class="d-none mt-2">

        <div class="card p-3">

            <h5 class="mb-3">Batch Details</h5>

           <p><strong>Guruswami :</strong> 
    {{ $devotee->guruswamy_id 
        ? ($devotee->guruSwamy->name ?? 'Not Assigned') 
        : $devotee->name 
    }}
</p>

<p><strong>Guru Mobile :</strong> 
    {{ $devotee->guruswamy_id 
        ? ($devotee->guruSwamy->mobile ?? '-') 
        : $devotee->mobile 
    }}
</p>

<p><strong>Total Swamis in Batch :</strong> {{ $totalSwamis }}</p>
            <hr>

            <input type="text"
                   id="swamiSearch"
                   class="form-control mb-3"
                   placeholder="Search Swami"
                   onkeyup="filterSwamis()">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Mobile</th>
                    </tr>
                </thead>

                <tbody id="swamiTable">
                    @foreach($swamis as $key => $swami)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $swami->name }}</td>
                            <td>{{ $swami->mobile }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>

@endif

    <!-- Contact -->
    <button class="btn btn-secondary"
            style="background-color:#2a5491;">
        Contact Number : {{ $devotee->mobile }}
    </button>

</div>

</div>

</div>








<div class="modal fade" id="swamiModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Add Swami</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form id="swamiForm">

<div class="row">

<div class="col-md-4 form-group">
<label>Name *</label>
<input type="text"  id="guru_name" name="name" class="form-control">
</div>

<div class="col-md-4 form-group">
<label>Age *</label>
<input type="number" name="age"  id="guru_age" class="form-control">
</div>

<div class="col-md-4 form-group">
<label>Gender *</label>
<select name="gender" id="guru_gender" class="form-control">
<option value="">Select</option>
<option>Male</option>
<option>Female</option>
</select>
</div>

</div>
<div class="row mt-3">

<div class="col-md-4 form-group">
<label>No. of Times Ayyappa Deeksha Taken *</label>


<input type="number"
       id="no_times"
       name="no_times_sabarimala"
       class="form-control"
       min="0">
</div>

</div>


{{-- ===== Guru Swamy Logic ===== --}}
<div class="row mt-3">

<div id="guruDiv" class="col-md-4 form-group" style="display:none;">

<label>Select Guru Swamy</label>

<select name="guruswamy_id" class="form-control">
<option value="">Select Guru Swamy</option>

@foreach($guruswamis as $g)
<option value="{{ $g->id }}">
{{ $g->name }} ({{ $g->no_times_sabarimala }})
</option>
@endforeach

</select>

</div>

</div>
<div class="row mt-3">

<div class="col-md-4 form-group">
<label>Select Convenient Time *</label>
<select name="time_slot"  id="guru_time_slot" class="form-control">
<option value="">Select Time</option>
<option value="morning">09:00 am to 12:00 pm</option>
<option value="afternoon">02:00 pm to 05:00 pm</option>
<option value="both">Both</option>
</select>
</div>

<div class="col-md-4 form-group">
<label>Mobile *</label>
<input type="text" name="mobile"  id="guru_mobile"class="form-control">
</div>

</div>

<hr>

<div class="row mt-3">

<div class="col-md-3 form-group">
<label>PIN Code *</label>
<input type="text" id="pincode" name="pincode" class="form-control" maxlength="6">
</div>

<div class="col-md-3 form-group">
<label>State</label>
<input type="text" id="state" name="state" class="form-control" readonly>
</div>

<div class="col-md-3 form-group">
<label>District</label>
<input type="text" id="district" name="district" class="form-control" readonly>
</div>

<div class="col-md-3 form-group">
<label>Area</label>
<select id="area" name="area" class="form-control">
<option value="">Select Area</option>
</select>
</div>

</div>

<div class="row mt-3">

<div class="col-md-6 form-group">
<label>House Name</label>
<input type="text" name="house_name" class="form-control">
</div>

<div class="col-md-6 form-group">
<label>Street Name</label>
<input type="text" name="street_name" class="form-control">
</div>

</div>

<div class="row mt-3">

<div class="col-md-6 form-group">
<label>Email ID</label>
<input type="email"   id="guru_email"name="email" class="form-control">
</div>

<div class="col-md-6 form-group">
<label>Upload Photo *</label>
<input type="file" id="guru_photo" name="photo" class="form-control">
</div>

</div>

<div class="row mt-3">

<div class="col-md-12 form-group">

<label class="d-flex align-items-center">
<span>Select Ayyappa Temple</span>

</label>

<select name="temple_id"  id="guru_temple" class="form-control">
<option value="">Select Temple</option>
@foreach($temples as $temple)
<option value="{{ $temple->id }}">{{ $temple->name }}</option>
@endforeach
</select>

</div>

</div>

</form>

</div>

<div class="modal-footer">
<button type="button" class="btn btn-primary" onclick="saveGuru()">Save Swami</button>
</div>

</div>
</div>
</div>
<!-- JS -->
<script>
function toggleSection(id) {

    let section = document.getElementById(id);

    if (section.classList.contains('d-none')) {
        section.classList.remove('d-none');
    } else {
        section.classList.add('d-none');
    }
}

// Optional search
function filterSwamis() {
    let input = document.getElementById("swamiSearch").value.toLowerCase();
    let rows = document.querySelectorAll("#swamiTable tr");

    rows.forEach(row => {
        let name = row.cells[1].innerText.toLowerCase();
        row.style.display = name.includes(input) ? "" : "none";
    });
}
</script>

<script>
function openSwamiModal(){
    var modal = new bootstrap.Modal(document.getElementById('swamiModal'));
    modal.show();
}
</script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
function saveGuru(){

let form = document.getElementById('swamiForm');
let formData = new FormData(form);

fetch("{{ route('store.guruswami.ajax') }}",{

method:"POST",

headers:{
'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')
},

body:formData

})
.then(res => res.json())
.then(data => {

if(data.status){

let select = document.querySelector('select[name="guruswamy_id"]');

let option = document.createElement('option');

option.value = data.id;
option.text = data.name;

option.selected = true;

select.appendChild(option);

alert("Swami Added Successfully");

var modal = bootstrap.Modal.getInstance(document.getElementById('swamiModal'));
modal.hide();

}

})
.catch(error=>{
console.log(error);
alert("Error saving Swami");
});

}

</script>
<script>

document.addEventListener("DOMContentLoaded", function(){

let swamiModal = document.getElementById('swamiModal');

swamiModal.addEventListener('shown.bs.modal', function () {

let pincodeInput = swamiModal.querySelector('#pincode');

pincodeInput.addEventListener("keyup", function(){

let pincode = this.value;

if(pincode.length == 6){

fetch("https://api.postalpincode.in/pincode/" + pincode)

.then(response => response.json())

.then(data => {

console.log(data);

if(data[0].Status === "Success"){

let postOffice = data[0].PostOffice[0];

swamiModal.querySelector('#state').value = postOffice.State;
swamiModal.querySelector('#district').value = postOffice.District;

let areaSelect = swamiModal.querySelector('#area');

areaSelect.innerHTML = '<option value="">Select Area</option>';

data[0].PostOffice.forEach(function(item){

let option = document.createElement("option");

option.value = item.Name;
option.text = item.Name;

areaSelect.appendChild(option);

});

}else{

alert("Invalid Pincode");

}

});

}

});

});

});

</script>

<script>

document.getElementById('no_times').addEventListener('input', function () {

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

let noTimes = document.getElementById('no_times');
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

@endsection