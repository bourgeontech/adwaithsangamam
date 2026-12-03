@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">{{ $mandal->name }} — Group Members</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.guruswami.groups') }}">Groups</a></li>
                            <li class="breadcrumb-item active">{{ $mandal->name }}</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('admin.guruswami.groups') }}" class="btn btn-secondary bg-purple">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Mandal + Coordinator Info Card --}}
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card" style="border-left:4px solid #1d2c48;">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-4 flex-wrap justify-content-between">

                        {{-- Mandal Info --}}
                        <div>
                            <h5 class="mb-1">
                                <i data-feather="map-pin" class="icon-xs me-1"></i>
                                {{ $mandal->name }}
                                <span style="font-size:13px;color:#888;font-weight:400;">
                                    — {{ $mandal->district->name ?? 'N/A' }}
                                </span>
                            </h5>
                            <div class="text-muted" style="font-size:14px;">
                                Total Members: <strong>{{ $memberCount }}</strong> /150
                                &nbsp;|&nbsp;
                                Remaining: <strong>{{ max(0, $remaining) }}</strong> slots
                            </div>
                        </div>

                        {{-- Coordinator Info --}}
                        <div>
                            @if($coordinator)
                                <div class="d-flex align-items-center gap-2">
                                    @if(!empty($coordinator->photo) && file_exists(public_path($coordinator->photo)))
                                        <img src="{{ asset($coordinator->photo) }}" width="55"
                                             class="rounded-circle" style="border:3px solid #27ae60;">
                                    @else
                                        <img src="{{ asset('no_image.jpg') }}" width="55" class="rounded-circle">
                                    @endif
                                    <div>
                                        <div style="font-size:13px;color:#888;">Coordinator</div>
                                        <div style="font-weight:700;">{{ $coordinator->name }}</div>
                                        <div style="font-size:13px;color:#555;">
                                            📞 {{ $coordinator->mobile }}
                                            &nbsp;|&nbsp;
                                            🆔 {{ $coordinator->unique_number }}
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="badge bg-warning text-dark" style="font-size:13px;padding:8px 14px;">
                                    ⚠️ No Coordinator Assigned Yet
                                </span>
                            @endif
                        </div>

                        {{-- Progress --}}
                        @php
                            $percent = min(100, round(($memberCount / 150) * 100));
                            $color   = $percent >= 100 ? '#e74c3c'
                                     : ($percent >= 80  ? '#f39c12' : '#27ae60');
                        @endphp
                        <div class="text-end">
                            <div style="font-size:30px;font-weight:700;color:{{ $color }};">
                                {{ $memberCount }}
                                <span style="font-size:16px;color:#aaa;">/ 150</span>
                            </div>
                            <div style="background:#e9ecef;border-radius:8px;height:10px;width:200px;margin-left:auto;">
                                <div style="width:{{ $percent }}%;background:{{ $color }};
                                             height:10px;border-radius:8px;"></div>
                            </div>
                            <small class="text-muted">{{ max(0, $remaining) }} slots remaining</small>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Members Table --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-users me-2"></i>
                        Members
                        <span style="background:#1d2c48;color:#fff;font-size:12px;
                                     padding:3px 9px;border-radius:12px;margin-left:6px;">
                            {{ $memberCount }} total
                        </span>
                    </h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.groups.show', $mandal->id) }}" method="GET" class="mb-3">
                        <div class="input-group">
                            <input type="text" class="form-control" name="keyword"
                                   value="{{ request('keyword') }}"
                                   placeholder="Search by name / mobile / ID...">
                            <button class="btn btn-pink" type="submit">Go!</button>
                            <a class="btn btn-orange" href="{{ route('admin.groups.show', $mandal->id) }}">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Photo</th>
                                    <th class="text-white">Unique ID</th>
                                    <th class="text-white">Name</th>
                                    <th class="text-white">Devotee Type</th>
                                    <th class="text-white">Mobile</th>
                                    <th class="text-white">Time Slot</th>
                                    <th class="text-white">Location</th>
                                    <!--<th class="text-white">Coordinator</th>-->
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($members as $key => $member)
                                <tr>
                                    <td>{{ $members->firstItem() + $key }}</td>
                                    <td>
                                        @if(!empty($member->photo) && file_exists(public_path($member->photo)))
                                            <img src="{{ asset($member->photo) }}" width="45" class="rounded-circle">
                                        @else
                                            <img src="{{ asset('no_image.jpg') }}" width="45" class="rounded-circle">
                                        @endif
                                    </td>
                                    <td><strong>{{ $member->unique_number }}</strong></td>
                                    <td>
                                        {{ $member->name }}
                                        @if($coordinator && $member->id === $coordinator->id)
                                            <span style="background:#27ae60;color:#fff;font-size:10px;
                                                         padding:2px 6px;border-radius:8px;margin-left:4px;">
                                                Coordinator
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge" style="background:#1d2c48;font-size:12px;padding:4px 10px;">
                                            {{ $member->devoteeType->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td>{{ $member->mobile }}</td>
                                    <td>{{ $member->time_slot ?? '-' }}</td>
                                    <td>
                                        @if($member->slot_location === 'Ground')
                                            <span class="badge bg-success">Ground</span>
                                        @elseif($member->slot_location === 'Gallery')
                                            <span class="badge bg-info text-dark">Gallery</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <!--<td>-->
                                    <!--    @if($coordinator && $member->coordinator_id === $coordinator->id)-->
                                    <!--        <span class="badge bg-success">Assigned</span>-->
                                    <!--    @else-->
                                    <!--        <span class="badge bg-secondary">Unassigned</span>-->
                                    <!--    @endif-->
                                    <!--</td>-->
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block"
                                                     src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                                <br> No Members Found!
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-2">
                        {{ $members->appends(request()->all())->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection