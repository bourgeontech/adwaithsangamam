@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Attendance Report</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Attendance Report</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        @if($event)
                        <a href="{{ route('admin.attendance.export', request()->only(['event_id', 'status', 'keyword']) + ['event_id' => $event->id]) }}" class="btn btn-success" title="Download devotee list as Excel (CSV)">
                            Download Excel <i class="fas fa-file-excel ms-1"></i>
                        </a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple" title="Click here to go to dashboard">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    <!-- Event selector -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.attendance.index') }}" method="get" class="row g-2 align-items-end">
                        <input type="hidden" name="tab" value="{{ $tab }}">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Event</label>
                            <select name="event_id" class="form-select" onchange="this.form.submit()">
                                @foreach($events as $e)
                                    <option value="{{ $e->id }}" {{ $event && $event->id === $e->id ? 'selected' : '' }}>
                                        {{ $e->title ?: $e->name }}{{ $e->open_to_all ? ' (Pre-event: all registered)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(!$event)
        <div class="alert alert-warning">No events found.</div>
    @else

    <!-- Summary -->
    <div class="row">
        @foreach([
            ['Registered',  $summary['registered'], 'fa-users',        'text-dark'],
            ['Present',     $summary['present'],    'fa-user-check',   'text-success'],
            ['Absent',      $summary['absent'],     'fa-user-times',   'text-danger'],
            ['Not Marked',  $summary['not_marked'], 'fa-user-clock',   'text-warning'],
            ['Total Scans', $summary['scans'],      'fa-qrcode',       'text-primary'],
            ['Re-entries',  $summary['re_entries'], 'fa-redo',         'text-info'],
        ] as [$label, $value, $icon, $color])
        <div class="col-md-2 col-6">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas {{ $icon }} fa-2x {{ $color }} mb-2"></i>
                    <h6 class="fw-bold text-dark">{{ $label }}</h6>
                    <h3 class="fw-bold {{ $color }} mb-0">{{ number_format($value) }}</h3>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'devotees' ? 'active fw-bold' : '' }}" href="{{ route('admin.attendance.index', ['event_id' => $event->id]) }}">
                <i class="fas fa-list me-1"></i> Devotees
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'scans' ? 'active fw-bold' : '' }}" href="{{ route('admin.attendance.index', ['event_id' => $event->id, 'tab' => 'scans']) }}">
                <i class="fas fa-qrcode me-1"></i> Scan Log (every entry)
            </a>
        </li>
    </ul>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                @if($tab === 'devotees')
                    <form action="{{ route('admin.attendance.index') }}" method="get" class="row g-2 mb-3">
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All</option>
                                <option value="yes" {{ request('status') === 'yes' ? 'selected' : '' }}>Present</option>
                                <option value="no" {{ request('status') === 'no' ? 'selected' : '' }}>Absent</option>
                                <option value="not_marked" {{ request('status') === 'not_marked' ? 'selected' : '' }}>Not Marked</option>
                            </select>
                        </div>
                        <div class="col-md-9">
                            <div class="input-group">
                                <input type="text" class="form-control" name="keyword" value="{{ request('keyword') }}" placeholder="Search name, unique number or mobile">
                                <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                                <a class="btn btn-orange" href="{{ route('admin.attendance.index', ['event_id' => $event->id]) }}" title="Clear filters"><i class="fas fa-redo"></i></a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Unique No</th>
                                    <th class="text-white">Name</th>
                                    <th class="text-white">Mobile</th>
                                    <th class="text-white">Registered For</th>
                                    <th class="text-white">Attendance</th>
                                    <th class="text-white">Marked By</th>
                                    <th class="text-white">Marked At</th>
                                    <th class="text-white text-center">Scans</th>
                                    <th class="text-white">Last Scan</th>
                                    <th class="text-white text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($devotees as $key => $d)
                                @php $att = $d->attendances->first(); @endphp
                                <tr>
                                    <th scope="row">{{ $devotees->firstItem() + $key }}</th>
                                    <td>{{ $d->unique_number }}</td>
                                    <td>{{ $d->name }}</td>
                                    <td>{{ $d->mobile }}</td>
                                    <td>{{ $d->attending_for_label }}</td>
                                    <td>
                                        @if(!$att)
                                            <span class="badge bg-warning text-dark">Not Marked</span>
                                        @elseif($att->status === 'yes')
                                            <span class="badge bg-success">Present</span>
                                        @else
                                            <span class="badge bg-danger">Absent</span>
                                        @endif
                                    </td>
                                    <td>{{ $att->markedBy->name ?? '-' }}</td>
                                    <td>{{ $att && $att->marked_at ? $att->marked_at->format('d M Y, h:i A') : '-' }}</td>
                                    <td class="text-center"><span class="badge bg-primary">{{ (int) $d->scan_count }}</span></td>
                                    <td>{{ $d->last_scan_at ? \Carbon\Carbon::parse($d->last_scan_at)->format('d M, h:i A') : '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.attendance.devotee', ['devotee' => $d->id, 'event_id' => $event->id]) }}" class="btn btn-sm btn-outline-dark" title="View every scan">
                                            Scans <i class="fas fa-eye ms-1"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center">
                                        <img class="img-responsive center-block" src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                        <br> No Data Found!
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        {{ $devotees->links('admin.layouts.pagination') }}
                    </div>

                @else
                    <form action="{{ route('admin.attendance.index') }}" method="get" class="row g-2 mb-3">
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <input type="hidden" name="tab" value="scans">
                        <div class="col-md-4">
                            <div class="input-group">
                                <input type="date" class="form-control" name="date" value="{{ request('date') }}">
                                <button class="btn btn-pink" type="submit">Go!</button>
                                <a class="btn btn-orange" href="{{ route('admin.attendance.index', ['event_id' => $event->id, 'tab' => 'scans']) }}" title="Clear date"><i class="fas fa-redo"></i></a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">Scanned At</th>
                                    <th class="text-white">Unique No</th>
                                    <th class="text-white">Name</th>
                                    <th class="text-white">Mobile</th>
                                    <th class="text-white text-center">Entry</th>
                                    <th class="text-white">Scanned By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($scans as $s)
                                <tr>
                                    <td>{{ optional($s->scanned_at)->format('d M Y, h:i:s A') }}</td>
                                    <td>{{ $s->devotee->unique_number ?? '-' }}</td>
                                    <td>
                                        @if($s->devotee)
                                            <a href="{{ route('admin.attendance.devotee', ['devotee' => $s->devotee_id, 'event_id' => $event->id]) }}">{{ $s->devotee->name }}</a>
                                        @else - @endif
                                    </td>
                                    <td>{{ $s->devotee->mobile ?? '-' }}</td>
                                    <td class="text-center">
                                        @if((int) $s->scan_no === 1)
                                            <span class="badge bg-success">1st entry</span>
                                        @else
                                            <span class="badge bg-info">Re-entry (entry #{{ $s->scan_no }})</span>
                                        @endif
                                    </td>
                                    <td>{{ $s->scannedBy->name ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <img class="img-responsive center-block" src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                        <br> No scans yet!
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        {{ $scans->links('admin.layouts.pagination') }}
                    </div>
                @endif

                </div>
            </div>
        </div>
    </div><!--end row-->
    @endif
</div><!-- container -->
@endsection
