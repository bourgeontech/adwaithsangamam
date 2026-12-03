@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Guest Groups</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('special-guests.index') }}" title="Click here to go to special guests">Special Guests</a></li>
                            <li class="breadcrumb-item active">Guest Groups</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('guest-groups.create') }}" class="btn btn-danger bg-beanred" title="Click here to add new guest group">
                            Add Guest Group <i data-feather="plus" class="align-self-center icon-xs ms-1"></i>
                        </a>
                        <a href="{{ route('special-guests.index') }}" class="btn btn-secondary bg-purple" title="Click here to go to special guests">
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
                    <h4 class="card-title"><i class="fas fa-layer-group me-2"></i>Sub groups on the Special Guests page</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('guest-groups.index') }}" method="get">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter group name and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('guest-groups.index') }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </form>

                    <div class="mt-2 table-responsive">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Group Name</th>
                                    <th class="text-white">Guests</th>
                                    <th class="text-white">Order</th>
                                    <th class="text-white">Status</th>
                                    <th class="text-end text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($groups as $key => $group)
                                <tr>
                                    <th scope="row">{{ $groups->firstItem() + $key }}</th>
                                    <td>
                                        <strong>{{ $group->name }}</strong>
                                        @if($group->description)
                                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($group->description, 80) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('special-guests.index', ['group' => $group->id]) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-star me-1"></i>{{ $group->guests_count }} Guests
                                        </a>
                                    </td>
                                    <td>{{ $group->sort_order }}</td>
                                    <td>
                                        @if($group->is_active)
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
                                                <a class="dropdown-item" href="{{ route('special-guests.index', ['group' => $group->id]) }}">View Guests</a>
                                                <a class="dropdown-item" href="{{ route('special-guests.create', ['group' => $group->id]) }}">Add Guest</a>
                                                <a class="dropdown-item" href="{{ route('guest-groups.edit', $group) }}">Edit Group</a>
                                                <div class="dropdown-divider mb-0"></div>
                                                <form action="{{ route('guest-groups.destroy', $group) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Delete this group? Its {{ $group->guests_count }} guests will be kept without a group.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">Delete Group</button>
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
                                                <br> No guest groups yet. Click "Add Guest Group" to create one (e.g. Peethadhipathis, Dignitaries, Chief Guests).
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        {{ $groups->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div><!--end row-->
</div><!-- container -->
@endsection
