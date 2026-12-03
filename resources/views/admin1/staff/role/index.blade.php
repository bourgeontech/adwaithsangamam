@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Role Management</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Role Management</li>
                        </ol>
                    </div>
                    <!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('roles.create') }}" class="btn btn-danger bg-beanred">
                           Add New Role &nbsp; <i data-feather="plus" class="align-self-center icon-xs"></i>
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
                        <h4 class="card-title"><i class="fas fa-list-ul"></i>&nbsp; List of roles</h4>
                    </div>
                </div> 
                <div class="card-body">
                    <form action="{{ route('roles.index') }}" method="get">  
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter name and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('roles.index') }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </form> 
                    <div class="mt-2">
                        <table class="table mb-0 table-centered">
                            <thead> 
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Name</th>
                                    <th class="text-white">Description</th>
                                    <th class="text-end"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $key => $role)
                                <tr>
                                    <td scope="row">{{ $roles->firstItem() + $key }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>{{ $role->description }}</td>                             
                                
                                    <td class="text-end">
                                        <div class="dropdown d-inline-block">
                                            <a class="dropdown-toggle arrow-none btn btn-outline-dark" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                                Action <i class="las la-cog font-15 text-muted"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dLabel11">
                                                <a class="dropdown-item" href="{{ route('roles.show', $role->id) }}">View role</a>
                                                <a class="dropdown-item" href="{{ route('roles.edit', $role->id) }}">Edit role</a>

                                                <div class="dropdown-divider mb-0"></div>
                                                <a href="#" class="dropdown-item text-danger delete" data-id="{{ $role->id }}" data-url="{{ route('roles.destroy', $role->id) }}">
                                                    Delete role
                                                </a>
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
                        {{ $roles->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><!-- container -->

@endsection

