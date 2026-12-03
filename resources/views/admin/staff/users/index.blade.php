@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Staff Management</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Staff Management</li>
                        </ol>
                    </div>
                    <!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('users.create') }}" class="btn btn-danger bg-beanred">
                           Create New Staff &nbsp; <i data-feather="plus" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                    <!--end col-->  
                    <div class="col-auto align-self-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                    <!--end col-->  
                </div>
                <!--end row-->                                                              
            </div>
            <!--end page-title-box-->
        </div>
        <!--end col-->
    </div>
    <!--end row-->
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="col-md-3">
                        <h4 class="card-title"><i class="fas fa-list-ul"></i>&nbsp; List of Staffs</h4>
                    </div>
                </div> 
                <div class="card-body">
                    <form action="{{ route('users.index') }}" method="get">  
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter name and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('users.index') }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </form> 
                    <div class="mt-2">
                        <table class="table mb-0 table-centered">
                            <thead> 
                                <tr class="table-dark">
                                <th class="text-white">#</th>
                                <th class="text-white">Name</th>
                                <th class="text-white">Email</th>
                                <th class="text-white">Role</th>
                                <th class="text-white">Branch</th>
                                <th class="text-end"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $key => $user)
                                <tr>
                                    <td scope="row">{{ $users->firstItem() + $key }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->roles->pluck('name')->implode(', ') }}</td>
                                    <td>{{ $user->branch->name ?? ''}}</td>
                                    <td class="text-end">
                                        <div class="dropdown d-inline-block">
                                            <a class="dropdown-toggle arrow-none btn btn-outline-dark" id="dLabel11" data-bs-toggle="dropdown" href="#" user="button" aria-haspopup="false" aria-expanded="false">
                                                Action <i class="las la-cog font-15 text-muted"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dLabel11">
                                                <a class="dropdown-item" href="{{ route('users.edit', $user->id) }}">Edit Staff</a>
                                                <!-- <form action="{{ route('users.update.status', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    @if ($user->status == 1)
                                                        <button type="submit" class="dropdown-item" name="status" value="0">Disable Staff</button>
                                                    @else
                                                        <button type="submit" class="dropdown-item" name="status" value="1">Enable Staff</button>
                                                    @endif
                                                </form> -->
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block " src="{{ asset('assets/admin/images/noresult.png') }}" alt=""> 
                                                <br> No Data Found!
                                            </div>
                                        </div>  
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        {{ $users->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><!-- container -->

@endsection

