@extends('devotees.layouts.app')

@section('content')
<style>

.id-card {
    width: 452px;
    background: #ffffff;
    border-radius: 0;
    text-align: left;
    padding: 0;
    margin: 0 auto;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    overflow: hidden;
    font-family: 'Segoe UI', Arial, sans-serif;
}

/* ========== TOP / BOTTOM STRIP ========== */
.top-design {
    height: 28px;
    width: 100%;
    display: block;
}
.bottom-design {
    height: 28px;
    width: 100%;
    display: block;
    margin-top: 10px;
}
.logo-title-img {
    height: 80px; /* adjust to match your previous text size */
    width: auto;
}

/* ========== LOGO ROW ========== */
.logo-row {
    display: flex;
    align-items: center;
    padding: 14px 16px 12px 16px;
    gap: 12px;
    /*border-bottom: 1px solid #eee;*/
}
.logo-img {
    height: 91px;
    width: auto;
    flex-shrink: 0;
}
.logo-text-wrap {
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.logo-title {
    font-size: 26px;
    font-weight: 900;
    color: #7a3b10;
    font-family: Georgia, serif;
    line-height: 1.1;
}
.logo-subtitle {
    font-size: 13px;
    color: #555;
    margin-top: 4px;
    font-weight: 400;
    letter-spacing: 0.5px;
        margin-top: -19px;
    margin-bottom: -2px;
        margin-left: 25px;
}

/* ========== PROFILE PHOTO ========== */
.profile-wrap {
    text-align: center;
    margin: 14px 0 8px;
}
.profile {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #3a2fbf;
    display: inline-block;
}

/* ========== NAME ========== */
.name {
    font-size: 18px;
    font-weight: 800;
    color: #111;
    text-align: center;
    margin: 8px 16px 4px;
    letter-spacing: 0.5px;
}
/* Sevasamithi � Peacock */
.peacock-color {
    background: linear-gradient(135deg, #0a5c5c 0%, #0f7c7c 35%, #1a8fa3 65%, #3b1f6b 100%) !important;
}
.profile.peacock-color {
    border-color: #0f7c7c !important;
}
.line.peacock-color {
    background: linear-gradient(90deg, #0a5c5c, #1a8fa3, #3b1f6b) !important;
}
.peacock-color-text {
    color: #0f7c7c !important;
}
/* ========== INFO ROWS ========== */
.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 18px;
    font-size: 13px;
    font-weight: 700;
    color: #111;
    line-height: 1.5;
    gap: 8px;
}
.info-row .left  { white-space: nowrap; flex: 0 0 auto; }
.info-row .right { white-space: nowrap; flex: 0 0 auto; margin-left: auto; text-align: right; }
.info-row .mobile-val { color: #3a2fbf; font-weight: 800; }

/* District/Mandal row: when the mandal name is too long to fit next to the
   district on one line, wrap it onto its own line instead of overflowing
   past the card's edge. */
.info-row.wrap-row {
    flex-wrap: wrap;
    row-gap: 2px;
}
.info-row.wrap-row .left,
.info-row.wrap-row .right {
    white-space: normal;
    overflow-wrap: break-word;
    max-width: 100%;
}
.info-row.wrap-row .right {
    margin-left: 0;
    text-align: left;
}

/* ========== COORDINATOR LABEL ========== */
.coordinator-label {
    font-size: 26px;
    font-weight: 900;
    color: #3a2fbf;
    text-align: center;
    padding: 2px 18px 4px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    line-height: 1.15;
}

/* ========== SPECIAL GUEST LABEL ========== */
.special-guest-label {
    text-align: center;
    margin: 2px 18px 6px;
}
.special-guest-badge {
    display: inline-block;
    background: #c0392b;
    color: #ffffff;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.5px;
    padding: 3px 14px;
    border-radius: 12px;
    text-transform: uppercase;
}

.sevasamithi-badge {
    display: inline-block;
    background: #1a7a3c;
    color: #ffffff;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.5px;
    padding: 3px 14px;
    border-radius: 12px;
    text-transform: uppercase;
}

/* ========== DIVIDER LINE ========== */
.line {
    height: 2px;
    margin: 10px 18px 8px;
    border-radius: 2px;
}

/* ========== BOTTOM SECTION ========== */
.bottom-section {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    padding: 8px 16px 10px;
}
.kalady-logo-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    align-self: flex-end;
}
.kalady-logo {
    width: 80px;
    height: auto;
}
.qr-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    align-self: flex-end;
}
.qr {
    width: 125px;
    height: 125px;
    display: block;
    margin: 0 auto;
}
.helpline {
    font-size: 13px;
    font-weight: 900;
    color: #3a2fbf;
    text-align: center;
    margin-top: 6px;
    letter-spacing: 0.3px;
}

/* ========== COLOR THEMES ========== */

/* Coordinator � Purple/Blue */
.coordinator-color                { background: #4a2cc7 !important; }
.profile.coordinator-color        { border-color: #4a2cc7 !important; }
.line.coordinator-color           { background: #f4a7b9 !important; }

/* Ground � Black */
.ground-color                     { background: #1a1a1a !important; }
.profile.ground-color             { border-color: #1a1a1a !important; }
.line.ground-color                { background: #aaaaaa !important; }

/* Gallery � Gold */
.gallery-color                    { background: #edd14b !important; }
.profile.gallery-color            { border-color: #edd14b !important; }
.line.gallery-color               { background: #edd14b !important; }

/* Soundarya */
.soundarya-color                  { background: #8e44ad !important; }
.profile.soundarya-color          { border-color: #8e44ad !important; }
.line.soundarya-color             { background: #8e44ad !important; }

/* Sevadal */
.sevadal-color                    { background: #27ae60 !important; }
.profile.sevadal-color            { border-color: #27ae60 !important; }
.line.sevadal-color               { background: #27ae60 !important; }

/* Devotee */
.devotee-color                    { background: #e74c3c !important; }
.profile.devotee-color            { border-color: #e74c3c !important; }
.line.devotee-color               { background: #e74c3c !important; }

/* Default */
.default-color                    { background: #1c6ea4 !important; }
.profile.default-color            { border-color: #1c6ea4 !important; }
.line.default-color               { background: #1c6ea4 !important; }


/* Category text colors for coordinator-label */
.ground-color-text    { color: #1a1a1a !important; }
.gallery-color-text   { color: #edd14b !important; }
.soundarya-color-text { color: #8e44ad !important; }
.sevadal-color-text   { color: #27ae60 !important; }
.devotee-color-text   { color: #e74c3c !important; }
.default-color-text   { color: #1c6ea4 !important; }
.coordinator-color-text { color: #4a2cc7 !important; }
</style>

<div class="col-md-9">
<div id="idcardContent">
<h4>Download ID Card</h4>
<div class="card card-custom p-4 text-center">
<div class="row">
<div class="col-md-6">
    
   @php
$topClass = 'default-color';

if ($devotee->is_sevasamithi) {
    // ? Sevasamithi always gets peacock color � highest priority
    $topClass = 'peacock-color';

} elseif ($devotee->is_coordinator_willing == 2) {
    $topClass = 'coordinator-color';

} elseif (in_array($devotee->attending_for, ['Soundarya Lahari Parayanam', 'Sevadal', 'Devotee'])) {
    switch ($devotee->attending_for) {
        case 'Soundarya Lahari Parayanam': $topClass = 'soundarya-color'; break;
        case 'Sevadal':                    $topClass = 'sevadal-color';   break;
        case 'Devotee':                    $topClass = 'devotee-color';   break;
    }

} elseif ($devotee->attending_for === 'Koti Namarchana') {
    if ($devotee->slot_location === 'Ground') {
        $topClass = 'ground-color';
    } elseif ($devotee->slot_location === 'Gallery') {
        $topClass = 'gallery-color';
    }
}
@endphp


<div class="id-card" id="idCard">

    {{-- Top Strip --}}
    <div class="top-design {{ $topClass }}"></div>

{{-- Logo Row --}}
<div class="logo-row">
    <img src="{{ asset('assets/img/ADWAITHA MURTHY.jpg') }}" class="logo-img" alt="Logo">
    <div class="logo-text-wrap">
        <img src="{{ asset('assets/img/ADWITHA _SANGAMAM _NAME.png') }}" class="logo-title-img" alt="adwaitha sangamam">
        <div class="logo-subtitle">Many Voices � One Truth</div>
    </div>
</div>
    {{-- Profile Photo --}}
    <div class="profile-wrap">
        <img src="{{ asset($devotee->photo ?? 'assets/img/female-icon.jpg') }}"
             class="profile {{ $topClass }}" alt="Photo">
    </div>

    {{-- Name --}}
    <div class="name">{{ strtoupper($devotee->name) }}</div>

    {{-- Koti Namarchana only: continuous registration-order number (1, 2, 3...)
         among Koti Namarchana devotees — stays gap-free even when earlier
         records get deleted, unlike unique_number which is based on a raw
         incrementing id and so has gaps. --}}
    @if($devotee->attending_for === 'Koti Namarchana')
    @php
        $continuousNumber = \App\Models\Devotee::where('attending_for', 'Koti Namarchana')
            ->where('id', '<=', $devotee->id)
            ->count();
    @endphp
    <div class="info-row">
        <span class="left">ID Card Number :- {{ $continuousNumber }}</span>
    </div>
    @endif

    {{-- Type (left) + ID (right) --}}
    <div class="info-row" style="margin-top:2px;">
        <span class="left">
            @if($devotee->devotee_type_id && $devotee->devoteeType)
                {{ $devotee->devoteeType->name }}
                @if(!is_null($devotee->no_times_sabarimala))
                    ({{ $devotee->no_times_sabarimala }} Times)
                @endif
            @else
                {{ ucfirst($devotee->attending_for_label) }}
                @if(!is_null($devotee->no_times_sabarimala))
                    ({{ $devotee->no_times_sabarimala }} Times)
                @endif
            @endif
        </span>
        @php
            // Display-only: stored as KSMT02654AS, shown as KSMT/AS/02654.
            $displayId = $devotee->unique_number;
            if (preg_match('/^KSMT(\d+)AS$/', $devotee->unique_number, $m)) {
                $displayId = 'KSMT/AS/' . $m[1];
            }
        @endphp
        <span class="right">{{ $displayId }}</span>
    </div>

@php
    // Sevadal devotees aged 15-30: shown as "Yuvaseva" on the card instead
    // of "Sevadal" — display-only, the stored attending_for is untouched.
    $cardTypeLabel = strtoupper($devotee->attending_for_label);
    if ($devotee->attending_for === 'Sevadal' && $devotee->age >= 15 && $devotee->age <= 30) {
        $cardTypeLabel = 'YUVASEVA';
    }
    // Koti Kumkumarchana: show the Online/Offline registration mode in
    // brackets next to the heading.
    if ($devotee->attending_for === 'Soundarya Lahari Parayanam' && !empty($devotee->registration_mode)) {
        $cardTypeLabel .= ' (' . strtoupper($devotee->registration_mode) . ')';
    }
@endphp
@if($devotee->is_coordinator_willing == 2)
    <div class="coordinator-label">TEMPLE/SAMITHI COORDINATOR</div>
@else
    <div class="coordinator-label {{ $topClass }}-text">
        {{ $cardTypeLabel }}
    </div>
@endif

   
    {{-- ? NEW: Special Guest label --}}
    @if($devotee->is_special_guest)
    <div class="special-guest-label">
        <span class="special-guest-badge"> Special Guest</span>
    </div>
    @endif

    {{-- ? NEW: Sevasamithi label --}}
    @if($devotee->is_sevasamithi)
    <div class="special-guest-label">
        <span class="sevasamithi-badge"> Sevasamithi</span>
    </div>
    @endif
    {{-- District + Mandal: hidden entirely when neither is set (e.g. Koti Kumkumarchana, where they're optional) --}}
    @if($devotee->address && ($devotee->address->district || $devotee->address->mandal))
    <div class="info-row wrap-row" style="margin-top:6px;">
        <span class="left">
            <strong>DISTRICT:</strong> {{ strtoupper($devotee->address->district->name ?? 'N/A') }}
        </span>
        <span class="right">
            <strong>MANDAL-</strong> {{ strtoupper($devotee->address->mandal->name ?? 'N/A') }}
        </span>
    </div>
    @endif

   
 @php
    $entryTimes = [
        '10:00-12:00 pm' => '05:30 am - 09:30 am',
        '01:00-03:00 pm' => '09:30 am - 12:30 pm',
    ];
    $entryTime = $entryTimes[$devotee->time_slot] ?? null;
@endphp

{{-- Coordinator Info --}}
@if($devotee->coordinator_id && $devotee->coordinator)
<div class="info-row" style="margin-top:2px;">
    <span class="left" style="width:100%; text-align:center; color:#3a2fbf;">
        <strong class="{{ $topClass }}-text">
            COORDINATOR- {{ strtoupper($devotee->coordinator->name) }}-{{ $devotee->coordinator->mobile }}
        </strong>
    </span>
</div>
@endif
    {{-- Divider --}}
    <div class="line {{ $topClass }}"></div>

    {{-- Time Slot + Entry Time (Koti Namarchana / Devotee) or just the seat
         location (Koti Kumkumarchana / Sevadal, which have no time_slot):
         shown below the divider line --}}
    @if(!empty($devotee->time_slot) || !empty($devotee->slot_location))
    <div class="info-row" style="margin-top:4px;">
        <span class="left">
            @if(!empty($devotee->time_slot))
                <strong>TIME SLOT :-</strong>
                {{ strtoupper($devotee->time_slot === 'both' ? 'BOTH' : $devotee->time_slot_label) }}
                @if($entryTime)
                    <br><small>Entry Time: {{ $entryTime }}</small>
                @endif
            @endif
        </span>
        <span class="right mobile-val" style="color: inherit;">
            <strong class="{{ $topClass }}-text">{{ $devotee->slot_location }}</strong>
        </span>
    </div>
    @endif

    {{-- Bottom: Kalady Logo + QR --}}
  <div class="bottom-section">
    <div class="kalady-logo-wrap">
        <img src="{{ asset('assets/img/madomLogo.png') }}" class="kalady-logo" alt="Kalady">
    </div>
    <div class="qr-wrap">
        <img src="{{ asset($devotee->qr_code ?? 'assets/img/id-qrcode.png') }}"
             class="qr" alt="QR">
        <div class="helpline">HELPLINE NUMBER - 8350903080</div>
    </div>
</div>

    {{-- Bottom Strip --}}
    <div class="bottom-design {{ $topClass }}"></div>

</div>
{{-- END ID CARD --}}

<br>
<p style="font-size:13px; color:#555; text-align:center; margin-bottom:10px;">
    Happy with your photo? Click <strong>Download</strong> to save your ID card, or 
    <a href="{{ route('my.profile') }}">edit your profile</a> to update your photo.
</p>
<button class="btn btn-primary" onclick="downloadIDCard()">Download</button>
</div>
</div>
</div>
</div>
</div>

<script>
function downloadIDCard() {
    const card = document.getElementById('idCard');
    html2canvas(card, { scale: 3, useCORS: true }).then(canvas => {
        const link = document.createElement('a');
        link.download = '{{ $devotee->unique_number }}-id-card.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
}
</script>

@endsection