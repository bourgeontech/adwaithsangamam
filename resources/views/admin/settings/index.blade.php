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
                            <li class="breadcrumb-item active">Application Settings</li>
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

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-cogs me-2"></i>Application Settings</h4>
                </div>   

                <div class="card-body">
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf

                        <div class="form-group row mb-3">
                            <label for="residence_name" class="col-sm-3 col-form-label text-end">Residence Name</label>
                            <div class="col-sm-6">
                                <input type="text" name="residence_name" id="residence_name" 
                                    value="{{ old('residence_name', $setting->residence_name ?? '') }}" 
                                    class="form-control @error('residence_name') is-invalid @enderror" required>
                                @error('residence_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="membership_amount" class="col-sm-3 col-form-label text-end">Membership Amount</label>
                            <div class="col-sm-6">
                                <input type="number" step="0.01" name="membership_amount" id="membership_amount" 
                                    value="{{ old('membership_amount', $setting->membership_amount ?? '') }}" 
                                    class="form-control @error('membership_amount') is-invalid @enderror" required>
                                @error('membership_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12 text-end mt-4">
                            <a href="{{ route('dashboard') }}" class="btn btn-danger">
                                <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
                            </a>
                            <button class="btn btn-success" type="submit">
                                <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
                            </button>
                        </div>
                    </form>
                </div><!--end card-body-->   
            </div>
        </div>        
    </div><!--end row-->
</div><!-- container -->
@endsection
