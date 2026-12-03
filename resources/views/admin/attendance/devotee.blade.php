@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">{{ $devotee->name }}: Scans</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.attendance.index', ['event_id' => $event->id]) }}">Attendance Report</a></li>
                            <li class="breadcrumb-item active">{{ $devotee->unique_number }}</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary bg-purple" title="Go back">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    <div class="row">
        <!-- Devotee + attendance (marked once) -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-user me-2"></i>Devotee</h4>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr><th>Event</th><td>{{ $event->title ?: $event->name }}</td></tr>
                        <tr><th>Unique No</th><td>{{ $devotee->unique_number }}</td></tr>
                        <tr><th>Name</th><td>{{ $devotee->name }}</td></tr>
                        <tr><th>Mobile</th><td>{{ $devotee->mobile }}</td></tr>
                        <tr>
                            <th>Attendance</th>
                            <td>
                                @if(!$attendance)
                                    <span class="badge bg-warning text-dark">Not Marked</span>
                                @elseif($attendance->status === 'yes')
                                    <span class="badge bg-success">Present</span>
                                @else
                                    <span class="badge bg-danger">Absent</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th>Marked By</th><td>{{ $attendance->markedBy->name ?? '-' }}</td></tr>
                        <tr><th>Marked At</th><td>{{ $attendance && $attendance->marked_at ? $attendance->marked_at->format('d M Y, h:i A') : '-' }}</td></tr>
                        <tr><th>Total Scans</th><td><span class="badge bg-primary">{{ $scans->count() }}</span></td></tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Every scan -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-qrcode me-2"></i>Every Scan</h4>
                </div>
                <div class="card-body">
                    <table class="table mb-0 table-centered">
                        <thead>
                            <tr class="table-dark">
                                <th class="text-white">Entry</th>
                                <th class="text-white">Scanned At</th>
                                <th class="text-white">Scanned By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($scans as $i => $s)
                            <tr>
                                <td>
                                    @if($i === 0)
                                        <span class="badge bg-success">1st entry</span>
                                    @else
                                        <span class="badge bg-info">Re-entry (entry #{{ $i + 1 }})</span>
                                    @endif
                                </td>
                                <td>{{ optional($s->scanned_at)->format('d M Y, h:i:s A') }}</td>
                                <td>{{ $s->scannedBy->name ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">Not scanned yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div><!-- container -->
@endsection
