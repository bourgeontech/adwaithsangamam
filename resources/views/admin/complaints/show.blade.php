@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Complaint Details</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}" title="Go to Dashboard">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('complaints.index') }}" title="Go to Complaints">Complaints</a>
                            </li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('complaints.index') }}" class="btn btn-secondary bg-purple" title="Go back to complaints list">
                            <i data-feather="arrow-left" class="align-self-center icon-xs"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Complaint Details -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0"><i class="fas fa-file-alt me-2"></i> Complaint Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Residence No.:</strong> {{ $complaint->family->residence_number ?? '-' }}</p>
                    <p><strong>Member Name:</strong> {{ $complaint->family->family_name ?? '-' }}</p>
                    <p><strong>Subject:</strong> {{ $complaint->subject }}</p>
                    <p><strong>Description:</strong> {{ $complaint->description }}</p>
                    <p><strong>Status:</strong>
                        @if($complaint->status == 1)
                            <span class="badge bg-success">Resolved</span>
                        @else
                            <span class="badge bg-danger">Pending</span>
                        @endif
                    </p>
                    <p><strong>Created At:</strong> {{ $complaint->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Updated At:</strong> {{ $complaint->updated_at->format('d M Y, h:i A') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title mb-0"><i class="fas fa-comments me-2"></i> Remarks</h5>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y:auto;">
                    @if($complaint->remarks)
                        <pre class="mb-0" style="white-space: pre-wrap;">{{ $complaint->remarks }}</pre>
                    @else
                        <p class="text-muted">No remarks available.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($complaint->status == 0)
    <div class="card mt-4">
        <div class="card-header bg-dark text-white">
            <h5 class="card-title mb-0"><i class="fas fa-edit me-2"></i> Update Status</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('complaints.updateStatus', $complaint->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="status" class="form-label">Complaint Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="0" {{ $complaint->status == 0 ? 'selected' : '' }}>Pending</option>
                        <option value="1" {{ $complaint->status == 1 ? 'selected' : '' }}>Resolved</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="remarks" class="form-label">Add Remarks</label>
                    <textarea name="remarks" id="remarks" class="form-control" rows="4"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
