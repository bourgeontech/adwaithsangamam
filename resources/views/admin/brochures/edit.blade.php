@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Latest Updates</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('brochures.index') }}" title="Click here to go to latest updates">Latest Updates</a></li>
                            <li class="breadcrumb-item active">Edit Update</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('brochures.index') }}" class="btn btn-secondary bg-purple" title="Click here to go back">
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
                    <h4 class="card-title"><i class="fas fa-edit me-2"></i>Edit Update</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('brochures.update', $brochure->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('admin.brochures._form', ['brochure' => $brochure])
                    </form>
                </div>
            </div>
        </div>
    </div><!--end row-->
</div><!-- container -->
@endsection
