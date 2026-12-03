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
                            <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Role Management</a></li>
                            <li class="breadcrumb-item active">View Role</li>
                        </ol>
                    </div>
                    <!--end col-->  
                    <div class="col-auto align-self-center">
                        <a href="{{ route('roles.edit',$role->id) }}" class="btn btn-warning">
                            Edit &nbsp;<i data-feather="edit" class="align-self-center icon-xs"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-danger " data-id="{{ $role->id }}" data-url="{{ route('roles.destroy', $role->id) }}">Delete
                            <i data-feather="slash" class="align-self-center icon-xs"></i>
                        </a>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary bg-purple">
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
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="dastone-profile">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="mb-1 row">
                                                        <div class="col-sm-10">
                                                            <p><h4  style="text-transform: capitalize">{{ $role->name }}</h4></p>
                                                        </div>
                                                    </div>
                                                    <div class="mb-1 row">
                                                        <div class="col-sm-10">
                                                            <p><h6> {{ $role->description }} </h6></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div><!--end dastone-profile-->
                    </div><!--end card-body-->
                </div> <!--end card-->
            </div><!--end col-->
        </div><!--end row-->
</div><!-- container -->

@endsection

