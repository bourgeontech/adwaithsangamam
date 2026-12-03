@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Members</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Members</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple" title="Go to dashboard">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>All Members</h2>
                <a href="{{ route('members.print') }}" class="btn btn-danger">
                    <i class="fa fa-file-pdf-o"></i> Download Member Data
                </a>
            </div>
            <form action="{{ route('registrations.allMembers') }}" method="get">
                <div class="row g-2 align-items-end">

                    <div class="col-md-2">
                        <label for="bloodGroupSelect" class="form-label">Blood Group</label>
                        <select id="bloodGroupSelect" class="form-select" name="blood_group">
                            <option value="">All</option>
                            <option value="A+" {{ request()->blood_group == 'A+' ? 'selected' : '' }}>A+</option>
                            <option value="A-" {{ request()->blood_group == 'A-' ? 'selected' : '' }}>A-</option>
                            <option value="B+" {{ request()->blood_group == 'B+' ? 'selected' : '' }}>B+</option>
                            <option value="B-" {{ request()->blood_group == 'B-' ? 'selected' : '' }}>B-</option>
                            <option value="AB+" {{ request()->blood_group == 'AB+' ? 'selected' : '' }}>AB+</option>
                            <option value="AB-" {{ request()->blood_group == 'AB-' ? 'selected' : '' }}>AB-</option>
                            <option value="O+" {{ request()->blood_group == 'O+' ? 'selected' : '' }}>O+</option>
                            <option value="O-" {{ request()->blood_group == 'O-' ? 'selected' : '' }}>O-</option>
                        </select>
                    </div>

                    <div class="col-md-1">
                        <label for="fromAge" class="form-label">From Age</label>
                        <input type="number" min="0" step="1" 
                            oninput="this.value=this.value.replace(/[^0-9]/g,'');"
                            class="form-control" id="fromAge" name="from_age" 
                            value="{{ request()->from_age }}">
                    </div>

                    <div class="col-md-1">
                        <label for="toAge" class="form-label">To Age</label>
                        <input type="number" min="1" step="1" 
                            oninput="this.value=this.value.replace(/[^0-9]/g,'');"
                            class="form-control" id="toAge" name="to_age" 
                            value="{{ request()->to_age }}">
                    </div>

                    <div class="col-md-4">
                        <label for="keyword" class="form-label">Keyword</label>
                        <input type="text" id="keyword" class="form-control" name="keyword" 
                               value="{{ request()->keyword ?? '' }}" placeholder="Enter name or phone">
                    </div>

                    <div class="col-md-2 d-flex align-items-center">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" value="1" id="noImageOnly" name="no_image_only" {{ request()->has('no_image_only') ? 'checked' : '' }}>
                            <label class="form-check-label" for="noImageOnly">
                                Families Without Image
                            </label>
                        </div>
                    </div>

                    <div class="col-md-2 text-end">
                        <div class="input-group-append">
                            <button class="btn btn-pink" type="submit">Search</button>
                            <a class="btn btn-orange" href="{{ route('registrations.allMembers') }}" title="Refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Members Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-list me-2"></i>List Of Members</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">Name</th>
                                    <th class="text-white">Blood Group</th>
                                    <th class="text-white">Age</th>
                                    <th class="text-white">Phone</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($allMembers as $member)
                                <tr>
                                    <td>{{ $member->name }}</td>
                                    <td>{{ $member->blood_group }}</td>
                                    <td>{{ $member->age }}</td>
                                    <td>{{ $member->phone }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block" src="{{ asset('assets/admin/images/noresult.png') }}" alt="No result">
                                                <br> No Data Found!
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-2">
        {{ $allMembers->appends(request()->all())->links('admin.layouts.pagination') }}
    </div>   
</div>
@endsection
