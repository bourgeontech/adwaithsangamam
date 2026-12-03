@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Devotee Registration Management</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Devotee Registrations</li>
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

    <!-- List Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-list me-2"></i>List Of Devotee Registrations
                    </h4>
                </div>   

                <div class="card-body">
                    <form action="{{ route('registrations.index') }}" method="get">  

                        <!-- ðŸ”½ Added Dropdown Filter -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <select name="devotee_type_id" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Select Devotee Type --</option>
                                    @foreach($devoteeTypes as $type)
                                        <option value="{{ $type->id }}"
                                            {{ request()->devotee_type_id == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Existing Search -->
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword"
                                   value="{{ request()->keyword ?? '' }}"
                                   placeholder="Search by name / phone / email / devotee type / attending for /pincode ">
                            <div class="input-group-append">
                                <button class="btn btn-pink" type="submit">Search</button>
                                <a class="btn btn-orange" href="{{ route('registrations.index') }}">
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
                                    <th class="text-white">Devotee Type</th>
                                    <th class="text-white">Attending For </th>
                                    <th class="text-white">Phone</th>
                                    <th class="text-white">State</th>
                                    <th class="text-white text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($devotees as $key => $devotee) 
                                <tr>
                                    <td>{{ $devotees->firstItem() + $key }}</td>

                                    <td>
                                        @if(!empty($devotee->photo) && file_exists(public_path($devotee->photo)))
                                            <img src="{{ asset($devotee->photo) }}" width="70" class="rounded">
                                        @else
                                            <img src="{{ asset('no_image.jpg') }}" width="70" class="rounded">
                                        @endif
                                    </td>

                                    <td>{{ $devotee->unique_number }}</td>
                                    <td>{{ $devotee->name }}</td>
                                    <td>{{ $devotee->devoteeType->name ?? '-' }}</td>
                                    <td>{{$devotee->attending_for}}</td>
                                    <td>{{ $devotee->mobile}}</td>
                                   <td>
        {{ $devotee->address->state ?? 'N/A' }}
    </td>

                                    <td class="text-end">
                                        <div class="dropdown d-inline-block">
                                            <a class="dropdown-toggle arrow-none btn btn-outline-dark"
                                               data-bs-toggle="dropdown" href="#" role="button">
                                                Action <i class="las la-cog font-15 text-muted"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item"
                                                   href="{{ route('registrations.show', $devotee->id) }}">
                                                    View Details
                                                </a>
                                                <a class="dropdown-item"
                                                   href="{{ route('registrations.edit', $devotee->id) }}">
                                                    Edit
                                                </a>
     <form action="{{ route('registrations.destroy', $devotee->id) }}" 
      method="POST"
      onsubmit="return confirm('Are you sure you want to delete this devotee?')">

    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger btn-sm">
        Delete
    </button>
</form>
                                                <div class="dropdown-divider mb-0"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block"
                                                     src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                                <br> No Devotee Registrations Found!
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
        {{ $devotees->appends(request()->all())->links('admin.layouts.pagination') }}
    </div>
</div>
@endsection