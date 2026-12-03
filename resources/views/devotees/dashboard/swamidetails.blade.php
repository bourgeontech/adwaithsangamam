@extends('devotees.layouts.app')

@section('content')

<div class="col-md-9">
<div id="swamiContent">

<h4 class="mb-4">Swami Details</h4>

<div style="max-width:350px;" class="d-grid gap-3">

    <button class="btn btn-success"
            style="background-color:#2a5491;"
            onclick="openSwamiModal()">
        Add Swami
    </button>
<button class="btn btn-primary"
        onclick="toggleSection('changeGuruContent')"
        style="background-color:#2a5491;">
    Change Guruswami
</button>

<div id="changeGuruContent" class="d-none mt-2">
    <div class="card p-3">
        <form method="POST" action="{{ route('devotee.change.guru') }}">
            @csrf
            <div class="mb-3">
                <label>Select Guruswami</label>
                <select name="guruswamy_id" id="change_guruswami_select" class="form-control" required>
                    <option value="">Select Guru</option>
                    @foreach($guruswamis as $guru)
                        <option value="{{ $guru->id }}">
                            {{ $guru->name }} ({{ $guru->no_times_sabarimala }})
                        </option>
                    @endforeach
                </select>
                {{-- ✅ Inline error div --}}
                <div id="change-guru-error" class="text-danger mt-2"></div>
            </div>
            {{-- ✅ Give the button an id to disable it when slots full --}}
            <button type="submit" id="change_guru_save_btn" class="btn btn-success btn-sm">
                Save Guruswami
            </button>
        </form>
    </div>
</div>

    @if(!is_null($devotee->devotee_type_id))
    <button class="btn btn-info"
            onclick="toggleSection('viewSwamisContent')"
            style="background-color:#2a5491;color:#fff;">
        View Swamis
    </button>

    <div id="viewSwamisContent" class="d-none mt-2">
        <div class="card p-3">
            <h5 class="mb-3">Batch Details</h5>
            <p><strong>Guruswami :</strong>
                {{ $devotee->guruswamy_id
                    ? ($devotee->guruSwamy->name ?? 'Not Assigned')
                    : $devotee->name }}
            </p>
            <p><strong>Guru Mobile :</strong>
                {{ $devotee->guruswamy_id
                    ? ($devotee->guruSwamy->mobile ?? '-')
                    : $devotee->mobile }}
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
                    <tr><th>#</th><th>Name</th><th>Mobile</th></tr>
                </thead>
                <tbody id="swamiTable">
                    @foreach($swamis as $key => $swami)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $swami->name }} ({{ $swami->no_times_sabarimala }})</td>
                            <td>{{ $swami->mobile }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <button class="btn btn-secondary" style="background-color:#2a5491;">
        Contact Number : {{ $devotee->mobile }}
    </button>

</div>
</div>
</div>


{{-- ==================== MODAL ==================== --}}
<div class="modal fade" id="swamiModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
    <h5 class="modal-title">Add Swami</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<form id="swamiForm">

    {{-- Row 1: Name, Age, Gender --}}
    <div class="row">
        <div class="col-md-4 form-group">
            <label>Name *</label>
            <input type="text" id="guru_name" name="name" class="form-control" value="{{ old('name') }}">
            <small class="text-danger error-text name_error"></small>
            @error('name')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 form-group">
            <label>Age *</label>
            <input type="number" name="age" id="guru_age" class="form-control" value="{{ old('age') }}">
            <small class="text-danger error-text age_error"></small>
            @error('age')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 form-group">
            <label>Gender *</label>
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
            <label>No. of Times Ayyappa Deeksha Taken *</label>
            <input type="number"
                   id="no_times"
                   name="no_times_sabarimala"
                   class="form-control"
                   min="0"
                   value="{{ old('no_times_sabarimala') }}">
            <small class="text-danger error-text no_times_sabarimala_error"></small>
            @error('no_times_sabarimala')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>{{-- end row 2 --}}

    {{-- Row 3: Guru Swamy (conditional) --}}
    <div class="row mt-3">
        <div id="guruDiv" class="col-md-4 form-group" style="display:none;">
            <label>Select Guru Swamy <span style="color:red;">*</span></label>
            <select id="modal_guruswami_select" name="guruswamy_id" class="form-control">
                <option value="">Select Guru Swamy</option>
                @foreach($guruswamis as $g)
                    <option value="{{ $g->id }}" {{ old('guruswamy_id') == $g->id ? 'selected' : '' }}>
                        {{ $g->name }} ({{ $g->no_times_sabarimala }})
                    </option>
                @endforeach
            </select>
            <div id="modal-guru-error" class="text-danger mt-2"></div>
            <small class="text-danger error-text guruswamy_id_error"></small>
            @error('guruswamy_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>{{-- end row 3 --}}

    {{-- Row 4: Time Slot, Mobile --}}
    <div class="row mt-3">
        <div class="col-md-4 form-group">
            <label>Select Convenient Time <span style="color:red;">*</span></label>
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
            <div id="timeSlotAlertModal" style="display:none; margin-top:8px; padding:10px; border-radius:6px;"></div>
            <small class="text-danger error-text time_slot_error"></small>
            @error('time_slot')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4 form-group">
            <label>Mobile *</label>
            <input type="text" name="mobile" id="guru_mobile" class="form-control" value="{{ old('mobile') }}">
            <small class="text-danger error-text mobile_error"></small>
            @error('mobile')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>{{-- end row 4 --}}

    <hr>

    {{-- Row 5: Pincode, State, District, Area --}}
    <div class="row mt-3">
        <div class="col-md-3 form-group">
            <label>PIN Code *</label>
            <input type="text" id="pincode" name="pincode" class="form-control" maxlength="6" value="{{ old('pincode') }}">
            <small class="text-danger error-text pincode_error"></small>
            @error('pincode')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3 form-group">
            <label>State</label>
            <input type="text" id="state" name="state" class="form-control" readonly value="{{ old('state') }}">
        </div>
        <div class="col-md-3 form-group">
            <label>District</label>
            <input type="text" id="district" name="district" class="form-control" readonly value="{{ old('district') }}">
        </div>
        <div class="col-md-3 form-group">
            <label>Area</label>
            <select id="area" name="area" class="form-control">
                <option value="">Select Area</option>
            </select>
            <small class="text-danger error-text area_error"></small>
            @error('area')<div class="text-danger">{{ $message }}</div>@enderror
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
            <label>Upload Photo *</label>
            <input type="file" id="guru_photo" name="photo" class="form-control">
            <small class="text-danger error-text photo_error"></small>
            @error('photo')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
    </div>{{-- end row 7 --}}

    {{-- Row 8: Temple --}}
    <div class="row mt-3">
        <div class="col-md-12 form-group">
            <label class="d-flex align-items-center">
                <span>Select Ayyappa Temple</span>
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
    <button type="button" class="btn btn-primary" onclick="saveGuru()">Save Swami</button>
</div>

</div>
</div>
</div>
{{-- ==================== END MODAL ==================== --}}


{{-- ==================== SINGLE CSRF META TAG ==================== --}}
<meta name="csrf-token" content="{{ csrf_token() }}">


{{-- ==================== ALL SCRIPTS (unified, no duplicates) ==================== --}}
<script>

/* ─────────────────────────────────────────────
   HELPERS
───────────────────────────────────────────── */
function getCsrf() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

function toggleSection(id) {
    document.getElementById(id).classList.toggle('d-none');
}

function filterSwamis() {
    const input = document.getElementById("swamiSearch").value.toLowerCase();
    document.querySelectorAll("#swamiTable tr").forEach(row => {
        row.style.display = row.cells[1].innerText.toLowerCase().includes(input) ? "" : "none";
    });
}

function openSwamiModal() {
    new bootstrap.Modal(document.getElementById('swamiModal')).show();
}


// /* ─────────────────────────────────────────────
//   SAVE GURU (AJAX)
// ───────────────────────────────────────────── */
// function saveGuru() {
//     const form     = document.getElementById('swamiForm');
//     const formData = new FormData(form);
//     const saveBtn  = document.querySelector('.modal-footer .btn-primary');

//     // Clear old errors
//     document.querySelectorAll('.error-text').forEach(el => el.innerText = '');

//     // Disable button to prevent double-submit
//     if (saveBtn) { saveBtn.disabled = true; saveBtn.textContent = 'Saving...'; }

//     fetch("{{ route('store.guruswami.ajax') }}", {
//         method: "POST",
//         headers: { 'X-CSRF-TOKEN': getCsrf() },
//         body: formData
//     })
//     .then(res => res.json())
//     .then(data => {

//         if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Swami'; }

//         if (data.status) {
//             alert("Swami Added Successfully");
//             bootstrap.Modal.getInstance(document.getElementById('swamiModal')).hide();
//             location.reload();

//         } else if (data.errors) {
//             Object.keys(data.errors).forEach(key => {
//                 const el = document.querySelector('.' + key + '_error');
//                 if (el) el.innerText = data.errors[key][0];
//             });
//         }
//     })
//     .catch(err => {
//         console.error(err);
//         alert("Error saving Swami");
//         if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Swami'; }
//     });
// }

function saveGuru() {
    const form     = document.getElementById('swamiForm');
    const formData = new FormData(form);
    const saveBtn  = document.querySelector('.modal-footer .btn-primary');
    // Clear old errors
    document.querySelectorAll('.error-text').forEach(el => el.innerText = '');
    // Disable button to prevent double-submit
    if (saveBtn) { saveBtn.disabled = true; saveBtn.textContent = 'Saving...'; }
    fetch("{{ route('store.guruswami.ajax') }}", {
        method: "POST",
        headers: { 'X-CSRF-TOKEN': getCsrf() },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Swami'; }
        if (data.status) {
            alert("Swami Added Successfully");
            bootstrap.Modal.getInstance(document.getElementById('swamiModal')).hide();
            location.reload();
        } else if (data.mandal_error) {
            alert(data.mandal_error);
        } else if (data.errors) {
            Object.keys(data.errors).forEach(key => {
                const el = document.querySelector('.' + key + '_error');
                if (el) el.innerText = data.errors[key][0];
            });
        }
    })
    .catch(err => {
        console.error(err);
        alert("Error saving Swami");
        if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Swami'; }
    });
}
/* ─────────────────────────────────────────────
   DOM READY — all event listeners here
───────────────────────────────────────────── */
document.addEventListener("DOMContentLoaded", function () {

    const noTimesInput      = document.getElementById('no_times');               // modal times input
    const guruDiv           = document.getElementById('guruDiv');                 // conditional guru section
    const modalGuruSelect   = document.getElementById('modal_guruswami_select'); // modal guru dropdown
    const modalGuruError    = document.getElementById('modal-guru-error');        // inline error under guru select
    const modalTimeSlot     = document.getElementById('guru_time_slot');          // modal time slot dropdown
    const timeAlertBox      = document.getElementById('timeSlotAlertModal');      // modal time slot alert div
    const swamiModal        = document.getElementById('swamiModal');


    /* ── 1. NO. OF TIMES → show/hide guruDiv ── */
    function handleNoTimesChange() {
        if (!noTimesInput || !guruDiv) return;
        const v = parseInt(noTimesInput.value);
        guruDiv.style.display = (v >= 1 && v <= 17) ? 'block' : 'none';

        // Clear guru selection and error when hidden
        if (!(v >= 1 && v <= 17)) {
            if (modalGuruSelect) modalGuruSelect.value = '';
            if (modalGuruError)  modalGuruError.innerText = '';
        }

        // Re-check slots if already selected
        if (modalGuruSelect && modalGuruSelect.value) checkModalGuruSlot();
        if (modalTimeSlot   && modalTimeSlot.value)   checkModalTimeSlot();
    }

    if (noTimesInput) {
        noTimesInput.addEventListener('input', handleNoTimesChange);
    }


    /* ── 2. GURUSWAMI SLOT CHECK ── */
    function checkModalGuruSlot() {
        const guruId = modalGuruSelect ? modalGuruSelect.value : '';
        const times  = noTimesInput    ? noTimesInput.value    : '';

        // Clear previous inline error
        if (modalGuruError) modalGuruError.innerText = '';

        if (!guruId) return;  // nothing selected — skip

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
                // Show inline error AND alert (matches registration behaviour)
                if (modalGuruError) modalGuruError.innerText = data.message;
                alert(data.message);
                if (modalGuruSelect) modalGuruSelect.value = '';
            } else {
                if (modalGuruError) modalGuruError.innerText = '';
            }
        })
        .catch(err => console.error("Guru slot check error:", err));
    }

    if (modalGuruSelect) {
        modalGuruSelect.addEventListener('change', checkModalGuruSlot);
    }


    /* ── 3. TIME SLOT CHECK ── */
    function checkModalTimeSlot() {
        const timeSlot = modalTimeSlot ? modalTimeSlot.value       : '';
        const times    = noTimesInput  ? parseInt(noTimesInput.value) : 0;

        // Reset alert box
        if (timeAlertBox) {
            timeAlertBox.style.display = 'none';
            timeAlertBox.innerHTML     = '';
        }

        if (!timeSlot || !times) return;

        fetch("{{ route('check.timeslot') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": getCsrf()
            },
            body: JSON.stringify({ time_slot: timeSlot, times: times })
        })
        .then(r => r.json())
        .then(data => {
            if (!timeAlertBox) return;

            if (data.status === 'error') {
                timeAlertBox.style.cssText =
                    'display:block; margin-top:8px; padding:10px; border-radius:6px;' +
                    'background-color:#ffe0e0; border:1px solid #f44336; color:#c0392b;';
                timeAlertBox.innerHTML = '❌ ' + data.message;
                if (modalTimeSlot) modalTimeSlot.value = '';

            } else if (data.status === 'warning') {
                timeAlertBox.style.cssText =
                    'display:block; margin-top:8px; padding:10px; border-radius:6px;' +
                    'background-color:#fff8e1; border:1px solid #ffc107; color:#856404;';
                timeAlertBox.innerHTML = '⚠️ ' + data.message;

            } else {
                timeAlertBox.style.display = 'none';
            }
        })
        .catch(err => console.error("Time slot check error:", err));
    }

    if (modalTimeSlot) {
        modalTimeSlot.addEventListener('change', checkModalTimeSlot);
    }


    /* ── 4. PHOTO VALIDATION ── */
    const photoInput = document.getElementById('guru_photo');
    if (photoInput) {
        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            if (file.size > 5 * 1024 * 1024) {
                alert('Photo must be less than 5MB');
                this.value = '';
                return;
            }
            if (file.size < 5 * 1024) {
                alert('Photo must be at least 5KB');
                this.value = '';
                return;
            }
            if (!file.type.startsWith('image/')) {
                alert('Only image files are allowed');
                this.value = '';
            }
        });
    }


    /* ── 5. PINCODE AUTOCOMPLETE (attach once when modal opens) ── */
    if (swamiModal) {
        swamiModal.addEventListener('shown.bs.modal', function () {

            // Guard: attach only once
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

}); // end DOMContentLoaded
/* ── CHANGE GURUSWAMI SLOT CHECK ── */
const changeGuruSelect  = document.getElementById('change_guruswami_select');
const changeGuruError   = document.getElementById('change-guru-error');
const changeGuruSaveBtn = document.getElementById('change_guru_save_btn');

if (changeGuruSelect) {
    changeGuruSelect.addEventListener('change', function () {

        const guruId = this.value;

        // Reset
        if (changeGuruError)   changeGuruError.innerText  = '';
        if (changeGuruSaveBtn) changeGuruSaveBtn.disabled = false;

        if (!guruId) return;

        // For "Change Guruswami" we need the current devotee's no_times_sabarimala
        // passed from blade so we don't need a times input here
        const times = {{ $devotee->no_times_sabarimala ?? 0 }};

        fetch("{{ route('check.guruswami.slot') }}", {
            method: "POST",
            headers: { "X-CSRF-TOKEN": getCsrf() },
            body: new URLSearchParams({ guru_id: guruId, times: times })
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'error') {
                if (changeGuruError)   changeGuruError.innerText  = data.message;
                if (changeGuruSaveBtn) changeGuruSaveBtn.disabled = true;
                changeGuruSelect.value = '';
            } else {
                if (changeGuruError)   changeGuruError.innerText  = '';
                if (changeGuruSaveBtn) changeGuruSaveBtn.disabled = false;
            }
        })
        .catch(err => console.error("Change guru slot check error:", err));
    });
}
</script>

@endsection