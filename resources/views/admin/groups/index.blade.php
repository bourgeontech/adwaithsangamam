@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Mandal Groups</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Groups</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-users me-2"></i>List of Mandal Groups
                    </h4>
                </div>

                <div class="card-body">
                    {{-- Search --}}
                    <form action="{{ route('admin.guruswami.groups') }}" method="GET" class="mb-3">
                        <div class="input-group">
                            <input type="text" class="form-control" name="keyword"
                                   value="{{ request('keyword') }}"
                                   placeholder="Search by mandal name / district...">
                            <button class="btn btn-pink" type="submit">Go!</button>
                            <a class="btn btn-orange" href="{{ route('admin.guruswami.groups') }}">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Mandal</th>
                                    <th class="text-white">District</th>
                                    <th class="text-white">Coordinator</th>
                                    <th class="text-white">Members</th>
                                    <th class="text-white">Status</th>
                                    <th class="text-end text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($groups as $key => $mandal)
                                @php
                                    // Find coordinator for this mandal
                                    $coordinator = \App\Models\Devotee::where('is_coordinator_willing', 2)
                                        ->whereHas('address', fn($q) => $q->where('mandal_id', $mandal->id))
                                        ->first();

                                    $count   = $mandal->member_count ?? 0;
                                    $percent = min(100, round(($count / 150) * 100));
                                    $color   = $percent >= 100 ? '#e74c3c'
                                             : ($percent >= 80  ? '#f39c12' : '#27ae60');
                                @endphp
                                <tr>
                                    <td>{{ $groups->firstItem() + $key }}</td>
                                    <td>
                                        <strong>{{ $mandal->name }}</strong>
                                    </td>
                                    <td>{{ $mandal->district->name ?? 'N/A' }}</td>
                                    <td>
                                        @if($coordinator)
                                            <div class="d-flex align-items-center gap-2">
                                                @if(!empty($coordinator->photo) && file_exists(public_path($coordinator->photo)))
                                                    <img src="{{ asset($coordinator->photo) }}" width="35"
                                                         class="rounded-circle" style="border:2px solid #27ae60;">
                                                @else
                                                    <img src="{{ asset('no_image.jpg') }}" width="35" class="rounded-circle">
                                                @endif
                                                <div>
                                                    <div style="font-size:13px;font-weight:600;">
                                                        {{ $coordinator->name }}
                                                    </div>
                                                    <div style="font-size:11px;color:#888;">
                                                        {{ $coordinator->mobile }}
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                No Coordinator Yet
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="min-width:130px;">
                                            <div style="font-size:13px;font-weight:600;margin-bottom:3px;">
                                                {{ $count }} / 150
                                            </div>
                                            <div style="background:#e9ecef;border-radius:6px;height:8px;">
                                                <div style="width:{{ $percent }}%;background:{{ $color }};
                                                             height:8px;border-radius:6px;">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($count >= 150)
                                            <span class="badge bg-danger">Full</span>
                                        @elseif($count >= 90)
                                            <span class="badge bg-warning text-dark">Almost Full</span>
                                        @else
                                            <span class="badge bg-success">Open</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.groups.show', $mandal->id) }}"
                                           class="btn btn-primary btn-sm px-3">
                                            <i data-feather="eye" class="align-self-center icon-xs me-1"></i>
                                            View Members
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block"
                                                     src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                                <br> No Groups Found!
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-2">
                        {{ $groups->appends(request()->all())->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection