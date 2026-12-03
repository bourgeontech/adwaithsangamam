@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Memberships</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Memberships</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->  
                </div><!--end row-->                                                              
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    <!-- Data Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><i class="fas fa-users me-2"></i>Membership Families</h4>
                    <form method="get" action="{{ route('memberships.index') }}" class="d-flex">
                        <select name="status" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">-- All --</option>
                            <option value="active" {{ request('status')=='active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status')=='inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <a href="{{ route('memberships.index') }}" class="btn btn-orange"><i class="fas fa-redo"></i></a>
                    </form>
                </div>   

                <div class="card-body">
                    <div class="mt-2">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Family Name</th>
                                    <th class="text-white">Residence Number</th>
                                    <th class="text-white">Membership Status</th>
                                    <th class="text-white">Start Date</th>
                                    <th class="text-white">End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($families as $key => $family)
                                @php
                                    $membership = $family->memberships->first();
                                    $isActive = $membership && $membership->start_date <= now() && $membership->end_date >= now();
                                @endphp
                                <tr>
                                    <td>{{ $families->firstItem() + $key }}</td>
                                    <td>{{ $family->family_name }}</td>
                                    <td>{{ $family->residence_number }}</td>
                                    <td>
                                        @if($isActive)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $membership?->start_date ? \Carbon\Carbon::parse($membership->start_date)->format('d M Y') : '-' }}
                                    </td>
                                    <td>
                                        {{ $membership?->end_date ? \Carbon\Carbon::parse($membership->end_date)->format('d M Y') : '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                                <br> No Families Found!
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        {{ $families->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>        
    </div><!--end row-->
</div><!-- container -->
@endsection
