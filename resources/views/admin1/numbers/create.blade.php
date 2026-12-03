@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Numbers</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('numbers.index') }}" title="Click here to go to numbers">Numbers</a></li>
                            <li class="breadcrumb-item active">Add New Number</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('numbers.index') }}" class="btn btn-secondary bg-purple" title="Click here to go back">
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
                    <h4 class="card-title"><i class="fas fa-plus me-2"></i>Add New Number</h4>
                </div>   
                <div class="card-body">
                    <form action="{{ route('numbers.store') }}" method="post" >  
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Name *</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid state-invalid @enderror"
                                        placeholder="Enter name" value="{{ old('name') }}" required autofocus/>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror    
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Number *</label>
                                    <input type="number" name="number" class="form-control @error('number') is-invalid state-invalid @enderror"
                                        placeholder="Enter number" value="{{ old('number') }}" required/>
                                    @error('number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror    
                                </div>
                            </div>
                            <div class="col-md-12 text-end">
                                <a href="{{ route('numbers.index') }}" class="btn btn-danger" title="Click here to cancel">
                                    <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
                                </a>
                                <button class="btn btn-success" type="submit" title="Click here to save">
                                    <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
                                </button>
                            </div>
                        </div>    
                    </form>    
                </div>  
            </div>
        </div>        
    </div><!--end row-->
</div><!-- container -->
@endsection
