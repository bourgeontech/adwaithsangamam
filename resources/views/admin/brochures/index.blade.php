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
                            <li class="breadcrumb-item active">Latest Updates</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('brochures.create') }}" class="btn btn-danger bg-beanred" title="Click here to add new update">
                            Add New Update <i data-feather="plus" class="align-self-center icon-xs ms-1"></i>
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple" title="Click here to go to dashboard">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Data Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-list me-2"></i>Brochure / Latest Updates shown on the Home Page</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('brochures.index') }}" method="get">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter title and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('brochures.index') }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </form>

                    <div class="mt-2 table-responsive">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Image</th>
                                    <th class="text-white">Title</th>
                                    <th class="text-white">Content</th>
                                    <th class="text-white">Order</th>
                                    <th class="text-white">Status</th>
                                    <th class="text-end text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($brochures as $key => $brochure)
                                <tr>
                                    <th scope="row">{{ $brochures->firstItem() + $key }}</th>
                                    <td>
                                        @if($brochure->image)
                                            <img src="{{ asset($brochure->image) }}" alt="" style="width:80px; height:60px; object-fit:cover; border-radius:4px;">
                                        @endif
                                    </td>
                                    <td>{{ $brochure->title }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($brochure->content, 80) }}</td>
                                    <td>{{ $brochure->sort_order }}</td>
                                    <td>
                                        @if($brochure->is_active)
                                            <span class="badge bg-success">Visible</span>
                                        @else
                                            <span class="badge bg-secondary">Hidden</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="dropdown d-inline-block">
                                            <a class="dropdown-toggle arrow-none btn btn-outline-dark"
                                            data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                                Action <i class="las la-cog font-15 text-muted"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="{{ route('brochures.edit', $brochure->id) }}">
                                                    Edit Update
                                                </a>
                                                <div class="dropdown-divider mb-0"></div>
                                                <form action="{{ route('brochures.destroy', $brochure->id) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Delete this update?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        Delete Update
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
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
                        {{ $brochures->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div><!--end row-->
</div><!-- container -->
@endsection
