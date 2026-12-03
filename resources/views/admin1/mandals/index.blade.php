@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Mandal Management</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Mandals</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('mandals.create') }}" class="btn btn-primary">
                            <i data-feather="plus-circle" class="align-self-center icon-xs me-1"></i> Add Mandal
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple ms-1">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i data-feather="check-circle" class="align-self-center icon-xs me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- List Card --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-list me-2"></i>List Of Mandals (Telangana)
                    </h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('mandals.index') }}" method="get">

                        <div class="row mb-3">
                            {{-- District Filter --}}
                            <div class="col-md-4">
                                <select name="district_id" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Filter by District --</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}"
                                            {{ request('district_id') == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Keyword Search --}}
                            <div class="col-md-8">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="keyword"
                                           value="{{ request('keyword') }}"
                                           placeholder="Search by mandal name or district...">
                                    <div class="input-group-append">
                                        <button class="btn btn-pink" type="submit">Search</button>
                                        <a class="btn btn-orange" href="{{ route('mandals.index') }}">
                                            <i class="fas fa-redo"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Mandal Name</th>
                                    <th class="text-white">District</th>
                                    <th class="text-white">State</th>
                                    <th class="text-white">Created At</th>
                                    <th class="text-white text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mandals as $key => $mandal)
                                <tr>
                                    <td>{{ $mandals->firstItem() + $key }}</td>
                                    <td><strong>{{ $mandal->name }}</strong></td>
                                    <td>{{ $mandal->district->name ?? '-' }}</td>
                                    <td>Telangana</td>
                                    <td>{{ $mandal->created_at->format('d M Y') }}</td>
                                    <td class="text-end">
                                        <div class="dropdown d-inline-block">
                                            <a class="dropdown-toggle arrow-none btn btn-outline-dark btn-sm"
                                               data-bs-toggle="dropdown" href="#" role="button">
                                                Action <i class="las la-cog font-15 text-muted"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item"
                                                   href="{{ route('mandals.edit', $mandal->id) }}">
                                                    <i data-feather="edit-2" class="align-self-center icon-xs me-1"></i> Edit
                                                </a>
                                                <div class="dropdown-divider mb-0"></div>
                                                <form action="{{ route('mandals.destroy', $mandal->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this mandal?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i data-feather="trash-2" class="align-self-center icon-xs me-1"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block"
                                                     src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                                <br> No Mandals Found!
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

    {{-- Pagination --}}
    <div class="mt-2">
        {{ $mandals->appends(request()->all())->links('admin.layouts.pagination') }}
    </div>

</div>
@endsection