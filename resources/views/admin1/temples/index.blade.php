@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Temple Management</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Temples</li>
                        </ol>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-place-of-worship me-2"></i>List Of Temples</h4>
                </div>   

                <div class="card-body">
                    <form action="{{ route('temples.index') }}" method="get">  
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword"
                                   value="{{ request()->keyword ?? '' }}"
                                   placeholder="Search by name, mobile, state, or district...">
                            <div class="input-group-append">
                                <button class="btn btn-pink" type="submit">Search</button>
                                <a class="btn btn-orange" href="{{ route('temples.index') }}">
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
                                    <th class="text-white">Temple Name</th>
                                    <th class="text-white">Mobile</th>
                                    <th class="text-white">District/State</th>
                                    <th class="text-white">Area/Pincode</th>
                               
                                    <th class="text-white text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($temples as $key => $temple) 
                                <tr>
                                    <td>{{ $temples->firstItem() + $key }}</td>
                                    <td>
                                        @if(!empty($temple->photo) && file_exists(public_path($temple->photo)))
                                            <img src="{{ asset($temple->photo) }}" width="60" class="rounded shadow-sm">
                                        @else
                                            <img src="{{ asset('no_image.jpg') }}" width="60" class="rounded shadow-sm">
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $temple->name }}</strong><br>
                                        <small class="text-muted">{{ Str::limit($temple->address, 30) }}</small>
                                    </td>
                                    <td>{{ $temple->mobile }}</td>
                                    <td>{{ $temple->district }}, {{ $temple->state }}</td>
                                    <td>{{ $temple->area }} - {{ $temple->pincode }}</td>
                                    
                                    <td class="text-end">
                                        <div class="dropdown d-inline-block">
                                            <a class="dropdown-toggle arrow-none btn btn-outline-dark btn-sm"
                                               data-bs-toggle="dropdown" href="#" role="button">
                                                Action <i class="las la-cog font-15 text-muted"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="{{ route('temples.show', $temple->id) }}">View Details</a>
                                                <a class="dropdown-item" href="{{ route('temples.edit', $temple->id) }}">Edit</a>
                                                <div class="dropdown-divider"></div>
                                                </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="py-4">
                                            <img src="{{ asset('assets/admin/images/noresult.png') }}" alt="No result" style="max-width: 150px;">
                                            <p class="mt-2 text-muted">No Temples Found!</p>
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

    <div class="mt-2">
        {{ $temples->appends(request()->all())->links('admin.layouts.pagination') }}
    </div>
</div>
@endsection