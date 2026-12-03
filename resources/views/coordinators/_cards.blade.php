{{-- resources/views/coordinators/_cards.blade.php --}}
@if($coordinators->isEmpty())
    <div class="empty-state">No records found matching your search.</div>
@else
<div class="cards-grid" id="cardsGrid">
    @foreach($coordinators as $devotee)
    @php
        // Same color-theme logic as the individual ID card page
        $topClass = 'default-color';

        if ($devotee->is_sevasamithi) {
            // Sevasamithi always gets peacock color — highest priority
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

        // Display-only: stored as KSMT02654AS, shown as KSMT/AS/02654.
        $displayId = $devotee->unique_number;
        if (preg_match('/^KSMT(\d+)AS$/', $devotee->unique_number, $m)) {
            $displayId = 'KSMT/AS/' . $m[1];
        }

        // Sevadal devotees aged 15-30: shown as "Yuvaseva" on the card instead
        // of "Sevadal" — display-only, the stored attending_for is untouched.
        $cardTypeLabel = strtoupper($devotee->attending_for_label);
        if ($devotee->attending_for === 'Sevadal' && $devotee->age >= 15 && $devotee->age <= 30) {
            $cardTypeLabel = 'YUVASEVA';
        }

        $entryTimes = [
            '10:00-12:00 pm' => '05:30 am - 09:30 am',
            '01:00-03:00 pm' => '09:30 am - 12:30 pm',
        ];
        $entryTime = $entryTimes[$devotee->time_slot] ?? null;
    @endphp

    <div class="card-slot"
         data-name="{{ strtolower($devotee->name) }}"
         data-mandal="{{ strtolower($devotee->address->mandal->name ?? '') }}"
         data-mobile="{{ $devotee->mobile ?? '' }}">

        <div class="card-border">
            <div class="card-scale-wrap">
                <div class="id-card" id="idCard-{{ $devotee->id }}">

                    {{-- Top Strip --}}
                    <div class="top-design {{ $topClass }}"></div>

                    {{-- Logo Row --}}
                    <div class="logo-row">
                        <img src="{{ asset('assets/img/ADWAITHA MURTHY.jpg') }}" class="logo-img" alt="Logo">
                        <div class="logo-text-wrap">
                            <img src="{{ asset('assets/img/ADWITHA _SANGAMAM _NAME.png') }}" class="logo-title-img" alt="adwaitha sangamam">
                            <div class="logo-subtitle">Many Voices · One Truth</div>
                        </div>
                    </div>

                    {{-- Profile Photo --}}
                    <div class="profile-wrap">
                        <img src="{{ asset($devotee->photo ?? 'assets/img/female-icon.jpg') }}"
                             class="profile {{ $topClass }}" alt="Photo">
                    </div>

                    {{-- Name --}}
                    <div class="name">{{ strtoupper($devotee->name) }}</div>

                    {{-- Koti Namarchana only: continuous registration-order number (1, 2, 3...) --}}
                    @if($devotee->attending_for === 'Koti Namarchana')
                    @php
                        $continuousNumber = \App\Models\Devotee::where('attending_for', 'Koti Namarchana')
                            ->where('id', '<=', $devotee->id)
                            ->count();
                    @endphp
                    <div class="info-row">
                        <span class="left">SL NO :- {{ $continuousNumber }}</span>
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
                        <span class="right">{{ $displayId }}</span>
                    </div>

                    @if($devotee->is_coordinator_willing == 2)
                        <div class="coordinator-label">TEMPLE/SAMITHI COORDINATOR</div>
                    @else
                        <div class="coordinator-label {{ $topClass }}-text">
                            {{ $cardTypeLabel }}
                        </div>
                    @endif

                    {{-- Special Guest label --}}
                    @if($devotee->is_special_guest)
                    <div class="special-guest-label">
                        <span class="special-guest-badge"> Special Guest</span>
                    </div>
                    @endif

                    {{-- Sevasamithi label --}}
                    @if($devotee->is_sevasamithi)
                    <div class="special-guest-label">
                        <span class="sevasamithi-badge"> Sevasamithi</span>
                    </div>
                    @endif

                    {{-- District + Mandal: hidden entirely when neither is set --}}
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

                    {{-- Time Slot + Entry Time, or just the seat location: shown below the divider line --}}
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
                            <div class="helpline">HELPLINE NUMBER - 83509030880</div>
                        </div>
                    </div>

                    {{-- Bottom Strip --}}
                    <div class="bottom-design {{ $topClass }}"></div>

                </div>
            </div>
        </div>

        {{-- Download button (currently commented out) --}}
        {{-- <button class="download-btn" onclick="downloadCard({{ $devotee->id }}, '{{ $devotee->unique_number }}')">
            ⬇ Download ID Card
        </button> --}}

    </div>
    @endforeach
</div>
@endif
