@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="page-title">Devotee Registration Details</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('registrations.index') }}">Registrations</a></li>
                        <li class="breadcrumb-item active">View Details</li>
                    </ol>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('registrations.edit', $devotee->id) }}" class="btn btn-warning">
                        <i data-feather="edit" class="icon-xs me-1"></i> Edit
                    </a>
                    <a href="{{ route('registrations.index') }}" class="btn btn-secondary bg-purple">
                        <i data-feather="arrow-left" class="icon-xs me-1"></i> Go Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row">

                        {{-- ===== LEFT: All Details ===== --}}
                        <div class="col-md-9">

                            {{-- Unique ID Badge --}}
                            <div class="mb-4">
                                <span class="badge bg-primary fs-6 px-3 py-2">
                                    <i class="fas fa-id-badge me-1"></i>
                                    ID: {{ $devotee->unique_number ?? 'N/A' }}
                                </span>
                                <span class="badge ms-2 {{ $devotee->status ? 'bg-success' : 'bg-danger' }} fs-6 px-3 py-2">
                                    {{ $devotee->status ? 'Active' : 'Inactive' }}
                                </span>
                                {{-- ✅ Coordinator Badge --}}
                                @if($devotee->is_coordinator_willing == 1)
                                    <span class="badge ms-2 bg-warning fs-6 px-3 py-2">Coordinator Willing</span>
                                @elseif($devotee->is_coordinator_willing == 2)
                                    <span class="badge ms-2 bg-success fs-6 px-3 py-2">Coordinator Approved</span>
                                @endif
                            </div>

                            {{-- Personal Information --}}
                            <h5 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-user me-2"></i>Personal Information
                            </h5>
                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Full Name</p>
                                    <p class="fw-bold mb-0">{{ $devotee->name ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-2 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Age</p>
                                    <p class="fw-bold mb-0">{{ $devotee->age ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Gender</p>
                                    <p class="fw-bold mb-0">{{ $devotee->gender ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Devotee Type</p>
                                    <p class="fw-bold mb-0">{{ $devotee->devoteeType->name ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Attending For</p>
                                    <p class="fw-bold mb-0">{{ $devotee->attending_for_label ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">No. of Times Sabarimala</p>
                                    <p class="fw-bold mb-0">{{ $devotee->no_times_sabarimala ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Time Slot</p>
                                    <p class="fw-bold mb-0">{{ $devotee->time_slot ?? 'N/A' }}</p>
                                </div>

                                {{-- ✅ Slot Location --}}
                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Slot Location</p>
                                    <p class="fw-bold mb-0">{{ $devotee->slot_location ?? 'N/A' }}</p>
                                </div>

                                @if($devotee->guruswamy_id)
                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Guruswamy ID</p>
                                    <p class="fw-bold mb-0">{{ $devotee->guruswamy_id }}</p>
                                </div>
                                @endif

                                @if($devotee->pedda_guruswamy_id)
                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Pedda Guruswamy ID</p>
                                    <p class="fw-bold mb-0">{{ $devotee->pedda_guruswamy_id }}</p>
                                </div>
                                @endif

                            </div>

                            {{-- Contact Information --}}
                            <h5 class="text-primary border-bottom pb-2 mb-3 mt-3">
                                <i class="fas fa-phone me-2"></i>Contact Information
                            </h5>
                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Mobile</p>
                                    <p class="fw-bold mb-0">{{ $devotee->mobile ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Email</p>
                                    <p class="fw-bold mb-0">{{ $devotee->email ?? 'N/A' }}</p>
                                </div>

                            </div>

                            {{-- Address Information --}}
                            <h5 class="text-primary border-bottom pb-2 mb-3 mt-3">
                                <i class="fas fa-map-marker-alt me-2"></i>Address Information
                            </h5>

                            @if($devotee->address)
                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">House Name</p>
                                    <p class="fw-bold mb-0">{{ $devotee->address->house_name ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Street Name</p>
                                    <p class="fw-bold mb-0">{{ $devotee->address->street_name ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">State</p>
                                    <p class="fw-bold mb-0">{{ $devotee->address->state ?? 'N/A' }}</p>
                                </div>

                                {{-- ✅ District via relationship --}}
                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">District</p>
                                    <p class="fw-bold mb-0">
                                        {{ $devotee->address->district->name ?? $devotee->address->district ?? 'N/A' }}
                                    </p>
                                </div>

                                {{-- ✅ Mandal via relationship --}}
                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Mandal</p>
                                    <p class="fw-bold mb-0">
                                        {{ $devotee->address->mandal->name ?? 'N/A' }}
                                    </p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Area</p>
                                    <p class="fw-bold mb-0">{{ $devotee->address->area ?? 'N/A' }}</p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Pincode</p>
                                    <p class="fw-bold mb-0">{{ $devotee->address->pincode ?? 'N/A' }}</p>
                                </div>

                            </div>
                            @else
                                <p class="text-muted fst-italic">No address information available.</p>
                            @endif

                            {{-- ID Proof --}}
                            <div class="row mt-2">
                                <div class="col-md-4 mb-3">
                                    @if(!empty($devotee->id_proof) && file_exists(public_path($devotee->id_proof)))
                                        <a href="{{ asset($devotee->id_proof) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye me-1"></i> View ID Proof
                                        </a>
                                    @else
                                        <p class="text-muted fst-italic mb-0">No ID proof uploaded.</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Other Info --}}
                            <h5 class="text-primary border-bottom pb-2 mb-3 mt-3">
                                <i class="fas fa-info-circle me-2"></i>Other Info
                            </h5>
                            <div class="row">

                                @if($devotee->group_id)
                                <div class="col-md-3 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Group ID</p>
                                    <p class="fw-bold mb-0">{{ $devotee->group_id }}</p>
                                </div>
                                @endif

                                @if($devotee->batch_id)
                                <div class="col-md-3 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Batch ID</p>
                                    <p class="fw-bold mb-0">{{ $devotee->batch_id }}</p>
                                </div>
                                @endif

                                <div class="col-md-3 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Registered On</p>
                                    <p class="fw-bold mb-0">
                                        {{ \Carbon\Carbon::parse($devotee->created_at)->format('d M Y, h:i A') }}
                                    </p>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <p class="text-muted mb-1 small fw-semibold">Last Updated</p>
                                    <p class="fw-bold mb-0">
                                        {{ \Carbon\Carbon::parse($devotee->updated_at)->format('d M Y, h:i A') }}
                                    </p>
                                </div>

                            </div>

                        </div>

                        {{-- ===== RIGHT: Photo ===== --}}
                        <div class="col-md-3 text-center">
                            <p class="text-muted mb-1 small fw-semibold">Devotee Photo</p>
                            @if(!empty($devotee->photo) && file_exists(public_path($devotee->photo)))
                                <img src="{{ asset($devotee->photo) }}"
                                     class="img-fluid img-thumbnail mb-3"
                                     style="width:160px;height:160px;object-fit:cover;border:3px solid #dee2e6;">
                            @else
                                <img src="{{ asset('no_image.jpg') }}"
                                     class="img-fluid img-thumbnail mb-3"
                                     style="max-height:220px;width:100%;object-fit:cover;">
                            @endif

                            {{-- QR Code --}}
                            @if(!empty($devotee->qr_code))
                            <div class="mt-3">
                                <p class="text-muted mb-1 small fw-semibold">QR Code</p>
                                <img src="{{ asset($devotee->qr_code) }}"
                                     class="img-fluid border p-1"
                                     style="max-height:150px;">
                            </div>
                            @endif

                            {{-- ✅ Coordinator Status --}}
                            <div class="mt-3">
                                <p class="text-muted mb-1 small fw-semibold">Coordinator Status</p>
                                @if($devotee->is_coordinator_willing == 0)
                                    <span class="badge bg-secondary">Not Willing</span>
                                @elseif($devotee->is_coordinator_willing == 1)
                                    <span class="badge bg-warning text-dark">Willing</span>
                                @elseif($devotee->is_coordinator_willing == 2)
                                    <span class="badge bg-success">Approved</span>
                                @endif
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection