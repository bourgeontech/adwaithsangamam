@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">{{ $committee->name }} &mdash; Members</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('committees.index') }}" title="Click here to go to committees">Committees</a></li>
                            <li class="breadcrumb-item active">{{ $committee->name }}</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('committees.members.create', $committee) }}" class="btn btn-danger bg-beanred" title="Click here to add new member">
                            Add New Member <i data-feather="plus" class="align-self-center icon-xs ms-1"></i>
                        </a>
                        <a href="{{ route('committees.index') }}" class="btn btn-secondary bg-purple" title="Click here to go back">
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
                    <h4 class="card-title"><i class="fas fa-users me-2"></i>Members of {{ $committee->name }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('committees.members.index', $committee) }}" method="get">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter name or designation and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('committees.members.index', $committee) }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </form>

                    <div class="mt-2 table-responsive">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Photo</th>
                                    <th class="text-white">Name</th>
                                    <th class="text-white">Designation</th>
                                    <th class="text-white">Place</th>
                                    <th class="text-white">Order</th>
                                    <th class="text-white">Status</th>
                                    <th class="text-end text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($members as $key => $member)
                                <tr>
                                    <th scope="row">{{ $members->firstItem() + $key }}</th>
                                    <td>
                                        @if($member->photo)
                                            <img src="{{ asset($member->photo) }}" alt="" style="width:56px; height:56px; object-fit:cover; border-radius:50%;">
                                        @else
                                            <span style="width:56px; height:56px; border-radius:50%; background:#f1e6d6; color:#b5651d; font-weight:700; display:inline-flex; align-items:center; justify-content:center;">{{ $member->initials }}</span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $member->name }}</strong></td>
                                    <td>{{ $member->designation }}</td>
                                    <td>{{ $member->place }}</td>
                                    <td>{{ $member->sort_order }}</td>
                                    <td>
                                        @if($member->is_active)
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
                                                <a class="dropdown-item" href="{{ route('committees.members.edit', [$committee, $member]) }}">Edit Member</a>
                                                <div class="dropdown-divider mb-0"></div>
                                                <form action="{{ route('committees.members.destroy', [$committee, $member]) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Delete this member?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">Delete Member</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block" src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                                <br> No members in this committee yet.
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        {{ $members->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div><!--end row-->
</div><!-- container -->
@endsection
