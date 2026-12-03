@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Settings</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Profile</li>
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
    <!-- end page title end breadcrumb -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-user me-2"></i>Profile</h4>
                </div>   

                <div class="card-body">
                    <div class="dastone-profile">
                    <div class="col-auto align-self-center" style="float: right;">
                        <a href="{{ route('profiles.edit', $user->id) }}" class="btn btn-warning">
                            Edit <i data-feather="edit" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                        <div class="row">
                            <div class="col-lg-6 align-self-center mb-3 mb-lg-0">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="dastone-profile-main mb-3">
                                        <!-- <div class="dastone-profile-main-pic">
                                            <img src="{{ asset('assets/admin/images/users/user-4.jpg') }}" alt="" height="128" class="rounded-circle">
                                            <span class="dastone-profile_main-pic-change">
                                                <i class="fas fa-camera"></i>
                                            </span>
                                        </div> -->
                                        <div class="dastone-profile_user-detail text-center">
                                            <h5 class="dastone-user-name font-weight-bold">{{$user->name}}</h5>                                                        
                                            <p class="mb-0 dastone-user-name-post">{{ $user->roles->pluck('name')->implode(', ') }}</p>                                                        
                                        </div>
                                    </div>
                                </div>                                                
                            </div><!--end col-->
                            <div class="col-lg-6 ms-auto align-self-center">
                                <ul class="list-unstyled personal-detail mb-0">
                                    <li class=""><i class="ti ti-mobile me-2 text-secondary font-16 align-middle"></i> <b> Phone </b> :{{$user->mobile}}</li>
                                    <li class="mt-2"><i class="ti ti-email text-secondary font-16 align-middle me-2"></i> <b> Email </b> : {{ $user->email ?? '' }}</li>
                                    <li class="mt-2"><i class="ti ti-world text-secondary font-16 align-middle me-2"></i> <b> Role Description </b> : {{ $user->roles->pluck('description')->implode(', ') }} </li>                                                   
                                </ul>
                            </div><!--end col-->
                        </div><!--end row-->
                    </div><!--end f_profile-->                                                                                
                </div><!--end card-body-->   
            </div>



            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Change Password</h4>
                        </div>   
                        <div class="card-body">
                            <form method="POST" action="{{ route('profiles.updatepassword', $user->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="form-group row">
                                    <label for="old_password" class="col-sm-3 col-form-label text-end">Old Password</label>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control @error('old_password') is-invalid @enderror" id="old_password" name="old_password" value="{{ old('old_password') }}">
                                        @error('old_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="password" class="col-sm-3 col-form-label text-end">New Password</label>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="password_confirmation" class="col-sm-3 col-form-label text-end">Confirm Password</label>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation">
                                        @error('password_confirmation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 text-end mt-4">
                                    <a href="{{ route('profiles.index') }}" class="btn btn-danger">
                                        <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
                                    </a>
                                    <button class="btn btn-success" type="submit">
                                        <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
                                    </button>
                                </div>
                            </form>

                            </div>
                        </div>
                </div>
            </div>



        </div>        
    </div><!--end row-->
</div><!-- container -->
@endsection

