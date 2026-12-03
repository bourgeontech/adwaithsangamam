@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Coordinator Management</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Coordinators</li>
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

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i data-feather="check-circle" class="align-self-center icon-xs me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

   {{-- Stats / Tab Switcher --}}
<div class="row mb-4">
    <div class="col-md-4" style="cursor:pointer;" onclick="showTab('pending')">
        <div class="card tab-card" id="tab-pending" style="border-left:4px solid #f39c12; transition:all 0.2s;">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:50px;height:50px;background:#fff8e1;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;">
                    <i data-feather="clock" style="color:#f39c12;"></i>
                </div>
                <div>
                    <div style="font-size:28px;font-weight:700;color:#f39c12;">{{ $pendingCount }}</div>
                    <div class="text-muted">Pending Approvals</div>
                    <small style="color:#f39c12; font-weight:600;">Click to view →</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4" style="cursor:pointer;" onclick="showTab('approved')">
        <div class="card tab-card" id="tab-approved" style="border-left:4px solid #27ae60; transition:all 0.2s;">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:50px;height:50px;background:#eafaf1;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;">
                    <i data-feather="user-check" style="color:#27ae60;"></i>
                </div>
                <div>
                    <div style="font-size:28px;font-weight:700;color:#27ae60;">{{ $approvedCount }}</div>
                    <div class="text-muted">Active Coordinators</div>
                    <small style="color:#27ae60; font-weight:600;">Click to view →</small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===================== LIST 1: PENDING APPROVAL ===================== --}}
<div id="section-pending" style="display:none;">
    <div class="row">
        <div class="col-lg-12">
            <div class="card" style="border-top:3px solid #f39c12;">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        ⏳ Pending Approval
                        @if($pendingCount > 0)
                            <span style="background:#e74c3c;color:#fff;font-size:12px;
                                         padding:3px 9px;border-radius:12px;margin-left:6px;">
                                {{ $pendingCount }} new
                            </span>
                        @endif
                    </h4>
                    <button onclick="showTab(null)" class="btn btn-sm btn-outline-secondary">
                        ✕ Close
                    </button>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.coordinators.index') }}" method="GET" class="mb-3">
                        <input type="hidden" name="active_tab" value="pending">
                        <div class="input-group">
                            <input type="text" class="form-control" name="pending_keyword"
                                   value="{{ request('pending_keyword') }}"
                                   placeholder="Search by name / mobile / ID...">
                            <div class="input-group-append">
                                <button class="btn btn-pink" type="submit">Search</button>
                                <a class="btn btn-orange" href="{{ route('admin.coordinators.index', ['active_tab' => 'pending']) }}">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Photo</th>
                                    <th class="text-white">Unique ID</th>
                                    <th class="text-white">Name</th>
                                    <th class="text-white">Mobile</th>
                                    <th class="text-white">Times Deeksha</th>
                                    <th class="text-white">District</th>
                                    <th class="text-white">Mandal</th>
                                    <th class="text-white text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingList as $key => $devotee)
                                <tr>
                                    <td>{{ $pendingList->firstItem() + $key }}</td>
                                    <td>
                                        @if(!empty($devotee->photo) && file_exists(public_path($devotee->photo)))
                                            <img src="{{ asset($devotee->photo) }}" width="50" class="rounded-circle">
                                        @else
                                            <img src="{{ asset('no_image.jpg') }}" width="50" class="rounded-circle">
                                        @endif
                                    </td>
                                    <td><strong>{{ $devotee->unique_number }}</strong></td>
                                    <td>{{ $devotee->name }}</td>
                                    <td>{{ $devotee->mobile }}</td>
                                    <td>{{ $devotee->no_times_sabarimala ?? '-' }}</td>
                                    <td>{{ $devotee->address->district ?? 'N/A' }}</td>
                                    <td>{{ $devotee->address->mandal ?? 'N/A' }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.coordinators.approve', $devotee->id) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Approve {{ $devotee->name }} as Coordinator?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm px-3">
                                                <i data-feather="check" class="icon-xs me-1"></i> Approve
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <img src="{{ asset('assets/admin/images/noresult.png') }}" alt="" style="height:60px;"><br>
                                        <span class="text-muted mt-2 d-block">No pending approvals</span>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        {{ $pendingList->appends(request()->except('pending_page'))->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- ===================== LIST 2: APPROVED COORDINATORS ===================== --}}
<div id="section-approved" style="display:none;">
<div class="row">
  <div class="col-lg-12">
    <div class="card" style="border-top:3px solid #27ae60;">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">
          ✅ Active Coordinators
          <span style="background:#27ae60;color:#fff;font-size:12px;
                       padding:3px 9px;border-radius:12px;margin-left:6px;">
            {{ $approvedCount }} total
          </span>
        </h4>
        <button onclick="showTab(null)" class="btn btn-sm btn-outline-secondary">✕ Close</button>
      </div>

      <div class="card-body">

        {{-- Search --}}
        <form action="{{ route('admin.coordinators.index') }}" method="GET" class="mb-3">
          <input type="hidden" name="active_tab" value="approved">
          <div class="input-group">
            <input type="text" class="form-control" name="approved_keyword"
                   value="{{ request('approved_keyword') }}"
                   placeholder="Search by name / mobile / ID...">
            <div class="input-group-append">
              <button class="btn btn-pink" type="submit">Search</button>
              <a class="btn btn-orange"
                 href="{{ route('admin.coordinators.index', ['active_tab' => 'approved']) }}">
                <i class="fas fa-redo"></i>
              </a>
            </div>
          </div>
        </form>

        @if(session('success'))
          <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
          <table class="table table-striped mb-0">
            <thead>
              <tr class="table-dark">
                <th class="text-white">#</th>
                <th class="text-white">Photo</th>
                <th class="text-white">Unique ID</th>
                <th class="text-white">Name</th>
                <th class="text-white">Mobile</th>
                <th class="text-white">Times Deeksha</th>
                <th class="text-white">District</th>
                <th class="text-white">Mandal</th>
                <th class="text-white text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($approvedList as $key => $devotee)
              <tr id="row-{{ $devotee->id }}">
                <td>{{ $approvedList->firstItem() + $key }}</td>
                <td>
                  @if(!empty($devotee->photo) && file_exists(public_path($devotee->photo)))
                    <img src="{{ asset($devotee->photo) }}" width="50" class="rounded-circle"
                         style="border:2px solid #27ae60;">
                  @else
                    <img src="{{ asset('no_image.jpg') }}" width="50" class="rounded-circle"
                         style="border:2px solid #27ae60;">
                  @endif
                </td>
                <td><strong>{{ $devotee->unique_number }}</strong></td>
                <td>
                  {{ $devotee->name }}
                  <span style="background:#27ae60;color:#fff;font-size:10px;
                               padding:2px 6px;border-radius:8px;margin-left:4px;">
                    Coordinator
                  </span>
                </td>
                <td>{{ $devotee->mobile }}</td>
                <td>{{ $devotee->no_times_sabarimala ?? '-' }}</td>
                <td>{{ $devotee->address?->district?->name ?? 'N/A' }}</td>
                <td>{{ $devotee->address?->mandal?->name ?? 'N/A' }}</td>
                <td class="text-end">
                  <form action="{{ route('admin.coordinators.revoke', $devotee->id) }}"
                        method="POST" class="d-inline"
                        onsubmit="return confirm('Revoke coordinator status of {{ $devotee->name }}?')">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm px-3">
                      <i data-feather="x" class="icon-xs me-1"></i> Revoke
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="9" class="text-center py-4">
                  <img src="{{ asset('assets/admin/images/noresult.png') }}" alt="" style="height:60px;"><br>
                  <span class="text-muted mt-2 d-block">No approved coordinators yet</span>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-2">
          {{ $approvedList->appends(request()->except('approved_page'))
              ->links('admin.layouts.pagination') }}
        </div>

      </div>
    </div>
  </div>
</div>
</div>

{{-- Tab JS --}}
<script>
function showTab(tab) {
    document.getElementById('section-pending').style.display  = 'none';
    document.getElementById('section-approved').style.display = 'none';

    // Reset card highlight
    document.getElementById('tab-pending').style.boxShadow  = '';
    document.getElementById('tab-approved').style.boxShadow = '';

    if (tab === 'pending') {
        document.getElementById('section-pending').style.display = 'block';
        document.getElementById('tab-pending').style.boxShadow   = '0 0 0 3px #f39c12';
    } else if (tab === 'approved') {
        document.getElementById('section-approved').style.display = 'block';
        document.getElementById('tab-approved').style.boxShadow   = '0 0 0 3px #27ae60';
    }
}

// ✅ Restore active tab after search or approve/revoke redirect
document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('active_tab');
    if (activeTab) {
        showTab(activeTab);
    }
});
</script>
@endsection