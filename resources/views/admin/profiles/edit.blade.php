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
                            <li class="breadcrumb-item"><a href="{{ route('profiles.index') }}">Profile</a></li>
                            <li class="breadcrumb-item active">Edit Profile</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('profiles.index') }}" class="btn btn-secondary bg-purple">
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
                    <h4 class="card-title"><i class="fas fa-user me-2"></i>Edit Profile</h4>
                </div>   

                <div class="card-body">
                <form action="{{ route('profiles.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="dastone-profile">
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
                                        <ul class="list-unstyled personal-detail mb-0">
                                            <li class="mt-2"><i class="ti ti-user text-secondary font-16 align-middle me-2"></i> <b> Name </b> :
                                                <div class="form-group">
                                                    <input type="text" name="name" class="form-control @error('name') is-invalid state-invalid @enderror" title="Enter Name"
                                                        placeholder="Enter Name" value="{{ old('name') ?? $user->name ?? '' }}" autofocus/>
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </li>
                                            <li class="mt-2"><i class="ti ti-tag text-secondary font-16 align-middle me-2"></i> <b> Role </b> :
                                                {{ $user->roles->pluck('name')->implode(', ') }}
                                            </li>      
                                        </ul>                                               
                                        </div>
                                    </div>
                                </div>                                                
                            </div><!--end col-->
                            <div class="col-lg-6 ms-auto align-self-center">
                                <ul class="list-unstyled personal-detail mb-0">
                                    <li class=""><i class="ti ti-mobile me-2 text-secondary font-16 align-middle"></i> <b> Phone </b> :
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="mobile" class="form-control @error('mobile') is-invalid state-invalid @enderror" title="Enter 10 digit mobile number"
                                                        placeholder="Enter 10 digit mobile no." value="{{ old('mobile') ?? $user->mobile ?? '' }}"  maxlength="10" pattern="[0-9]{10}" required/>
                                                @error('mobile')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror  
                                            </div>
                                        </div>
                                    </li>
                                    <li class="mt-2"><i class="ti ti-email text-secondary font-16 align-middle me-2"></i> <b> Email </b> : 
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="email" class="form-control @error('email') is-invalid state-invalid @enderror" title="Enter email"
                                                    placeholder="Enter email" value="{{ old('email') ?? $user->email ?? '' }}"/>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </li>
                                    <li class="mt-2"><i class="ti ti-world text-secondary font-16 align-middle me-2"></i> <b> Role Description </b> : {{ $user->roles->pluck('description')->implode(', ') }} </li>                                                   
                                </ul>
                            </div><!--end col-->
                            <div class="col-md-12 text-end">
                                <a href="{{ route('profiles.index') }}" class="btn btn-danger">
                                    <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
                                </a>
                                <button class="btn btn-success" type="submit">
                                    <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
                                </button>
                            </div>
                        </div><!--end row-->
                    </div><!--end f_profile-->    
                    </form>                                                                            
                </div><!--end card-body-->   
            </div>
        </div>        
    </div><!--end row-->
</div><!-- container -->
@endsection

