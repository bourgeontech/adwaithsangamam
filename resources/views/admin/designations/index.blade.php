@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Designations</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Designations</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('designations.create') }}" class="btn btn-danger bg-beanred" title="Click here to add new temple area">
                            Add New Designation <i data-feather="plus" class="align-self-center icon-xs ms-1"></i>
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple" title="Click here to go to dashboard">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->  
                </div><!--end row-->                                                              
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    <!-- Data Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-list me-2"></i>List of Designations</h4>
                </div>   
                <div class="card-body">
                    <form action="{{ route('designations.index') }}" method="get">  
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter designation name and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('designations.index') }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </form>    

                    <div class="mt-2">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Name</th>
                                    <th class="text-end text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($designations as $key => $designation)
                                <tr>
                                    <th scope="row">{{ $designations->firstItem() + $key }}</th>
                                    <td>{{ $designation->name }}</td>
                                    <td class="text-end">
                                        <div class="dropdown d-inline-block">
                                            <a class="dropdown-toggle arrow-none btn btn-outline-dark" id="dLabel11"
                                            data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                                Action <i class="las la-cog font-15 text-muted"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dLabel11">
                                                <a class="dropdown-item" href="{{ route('designations.edit', $designation->id) }}">
                                                    Edit Designation
                                                </a>
                                                <div class="dropdown-divider mb-0"></div>
                                                <form action="{{ route('designations.destroy', $designation->id) }}" method="POST" class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger delete-btn">
                                                        Delete Designation
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block" src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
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
                        {{ $designations->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>        
    </div><!--end row-->
</div><!-- container -->
@endsection
