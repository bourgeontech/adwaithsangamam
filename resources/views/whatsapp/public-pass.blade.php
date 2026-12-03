<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Entry Pass – Adwaitha Sangamam</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <style>
        body { background: #f6f1ea; font-family: 'Segoe UI', Arial, sans-serif; }
        .wrap { max-width: 640px; margin: 0 auto; padding: 24px 12px 48px; }
        .card-scale { display: flex; justify-content: center; }
        @media (max-width: 480px) {
            .card-scale { transform: scale(.78); transform-origin: top center; margin-bottom: -140px; }
        }
        .head-count { text-align: center; font-weight: 700; margin: 14px 0 6px; font-size: 15px; }
        .panel { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 16px rgba(0,0,0,.08); margin-top: 22px; }
        .panel h5 { color: #7a3b10; font-weight: 800; }
        .te { color: #666; font-size: 13px; }
        label { font-weight: 600; font-size: 14px; }
    </style>
</head>
<body>
<div class="wrap">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card-scale">
        @include('devotees.partials.idcard-card', ['devotee' => $devotee])
    </div>

    <div class="head-count">
        సంఖ్య / People: {{ $devotee->head_count ?? 1 }}
    </div>

    <div class="text-center mt-2">
        <button class="btn btn-primary" onclick="downloadPass()">Download Pass</button>
        @if($devotee->qr_code)
            <a class="btn btn-outline-secondary" href="{{ asset($devotee->qr_code) }}" download="{{ $devotee->unique_number }}-qr.png">Download QR only</a>
        @endif
        <p class="te mt-2">ప్రవేశ ద్వారం వద్ద ఈ QR కోడ్ చూపించండి. / Please show this QR code at the entry gate.</p>
    </div>

    @if(!$devotee->details_completed)
    <div class="panel">
        <h5>Complete your details</h5>
        <p class="te">మిగతా వివరాలు నింపండి. Your pass above is already valid; these details help us arrange seating and coordinators.</p>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @php
            $isNamarchana = $devotee->attending_for === 'Koti Namarchana';
            $isKumkum     = $devotee->attending_for === 'Soundarya Lahari Parayanam';
        @endphp

        <form method="POST" action="{{ route('wa.pass.details', $token) }}">
            @csrf
            <div class="row">
                <div class="col-6 form-group mb-3">
                    <label>Age *</label>
                    <input type="number" name="age" class="form-control" min="{{ $isNamarchana ? 12 : 1 }}" max="120" value="{{ old('age') }}" required>
                </div>

                @if($isNamarchana)
                <div class="col-6 form-group mb-3">
                    <label>Gender *</label>
                    <select name="gender" class="form-control" required>
                        <option value="">Select</option>
                        @foreach(['Male','Female','Other'] as $g)
                            <option value="{{ $g }}" {{ old('gender') === $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 form-group mb-3">
                    <label>How many times have you visited Sabarimala? *</label>
                    <input type="number" name="no_times_sabarimala" class="form-control" min="0" max="100" value="{{ old('no_times_sabarimala') }}" required>
                </div>
                @endif

                @if($isKumkum)
                <div class="col-6 form-group mb-3">
                    <label>Registration mode *</label>
                    <select name="registration_mode" class="form-control" required>
                        <option value="">Select</option>
                        @foreach(['Online','Offline'] as $m)
                            <option value="{{ $m }}" {{ old('registration_mode') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="col-12 form-group mb-3">
                    <label>State</label>
                    <input type="text" class="form-control" value="Telangana" readonly>
                </div>

                <div class="col-6 form-group mb-3">
                    <label>District {{ $isKumkum ? '' : '*' }}</label>
                    <select name="district_id" id="district_id" class="form-control" {{ $isKumkum ? '' : 'required' }}>
                        <option value="">Select District</option>
                        @foreach($districts as $d)
                            <option value="{{ $d->id }}" {{ old('district_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 form-group mb-3">
                    <label>Mandal {{ $isKumkum ? '' : '*' }}</label>
                    <select name="mandal_id" id="mandal_id" class="form-control" data-old="{{ old('mandal_id') }}" {{ $isKumkum ? '' : 'required' }}>
                        <option value="">Select Mandal</option>
                    </select>
                </div>

                <div class="col-6 form-group mb-3">
                    <label>House / Village</label>
                    <input type="text" name="house_name" class="form-control" maxlength="255" value="{{ old('house_name') }}">
                </div>
                <div class="col-6 form-group mb-3">
                    <label>Street</label>
                    <input type="text" name="street_name" class="form-control" maxlength="255" value="{{ old('street_name') }}">
                </div>
                <div class="col-12 form-group mb-3">
                    <label>Email (optional)</label>
                    <input type="email" name="email" class="form-control" maxlength="150" value="{{ old('email') }}">
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100">Save details</button>
        </form>
    </div>
    @endif

    <p class="te text-center mt-4">Helpline: 8350903080</p>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function downloadPass() {
    const card = document.getElementById('idCard');
    html2canvas(card, { scale: 3, useCORS: true }).then(canvas => {
        const link = document.createElement('a');
        link.download = @json($devotee->unique_number . '-pass.png');
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
}

@if(!$devotee->details_completed)
(function () {
    const district = document.getElementById('district_id');
    const mandal   = document.getElementById('mandal_id');
    const hideFull = @json($devotee->attending_for === 'Koti Namarchana');
    const baseUrl  = @json(url('mandals/district'));

    function load(districtId, selected) {
        mandal.innerHTML = '<option value="">Select Mandal</option>';
        if (!districtId) return;
        fetch(baseUrl + '/' + encodeURIComponent(districtId))
            .then(r => r.json())
            .then(list => list.forEach(m => {
                if (hideFull && m.is_full && String(m.id) !== String(selected)) return;
                const o = document.createElement('option');
                o.value = m.id;
                o.textContent = m.name;
                if (String(m.id) === String(selected)) o.selected = true;
                mandal.appendChild(o);
            }));
    }

    district.addEventListener('change', () => load(district.value, null));
    if (district.value) load(district.value, mandal.dataset.old);
})();
@endif
</script>
</body>
</html>
