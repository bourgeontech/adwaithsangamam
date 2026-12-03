@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Committees</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Committees</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('committees.create') }}" class="btn btn-danger bg-beanred" title="Click here to add new committee">
                            Add New Committee <i data-feather="plus" class="align-self-center icon-xs ms-1"></i>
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

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-sitemap me-2"></i>Organizing Committees shown on the website</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('committees.index') }}" method="get">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter committee name and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('committees.index') }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </form>

                    <div class="mt-2 table-responsive">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Committee Name</th>
                                    <th class="text-white">Members</th>
                                    <th class="text-white">Order</th>
                                    <th class="text-white">Status</th>
                                    <th class="text-end text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($committees as $key => $committee)
                                <tr>
                                    <th scope="row">{{ $committees->firstItem() + $key }}</th>
                                    <td>
                                        <strong>{{ $committee->name }}</strong>
                                        @if($committee->is_core)
                                            <span class="badge bg-info ms-1">Core</span>
                                        @endif
                                        @if($committee->description)
                                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($committee->description, 80) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('committees.members.index', $committee) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-users me-1"></i>{{ $committee->members_count }} Members
                                        </a>
                                    </td>
                                    <td>{{ $committee->sort_order }}</td>
                                    <td>
                                        @if($committee->is_active)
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
                                                <a class="dropdown-item" href="{{ route('committees.members.index', $committee) }}">Manage Members</a>
                                                <a class="dropdown-item" href="{{ route('committees.members.create', $committee) }}">Add Member</a>
                                                <a class="dropdown-item" href="{{ route('committees.edit', $committee) }}">Edit Committee</a>
                                                <div class="dropdown-divider mb-0"></div>
                                                <form action="{{ route('committees.destroy', $committee) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Delete this committee AND all its {{ $committee->members_count }} members?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">Delete Committee</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block" src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                                <br> No committees yet. Click "Add New Committee" to create one (e.g. Organized By, Trust Board Members, Core Committee).
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        {{ $committees->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div><!--end row-->
</div><!-- container -->
@endsection
