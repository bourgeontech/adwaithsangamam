@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Special Guests</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Special Guests</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('guest-groups.index') }}" class="btn btn-primary" title="Click here to manage guest groups">
                            Guest Groups <i data-feather="layers" class="align-self-center icon-xs ms-1"></i>
                        </a>
                        <a href="{{ route('special-guests.create', request()->only('group')) }}" class="btn btn-danger bg-beanred" title="Click here to add new special guest">
                            Add Special Guest <i data-feather="plus" class="align-self-center icon-xs ms-1"></i>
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
                    <h4 class="card-title"><i class="fas fa-star me-2"></i>Special Guests shown on the website</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('special-guests.index') }}" method="get">
                        <div class="input-group mb-3">
                            <select name="group" class="form-select" style="max-width:240px" onchange="this.form.submit()">
                                <option value="">All groups</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}" {{ (string) request('group') === (string) $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
                                @endforeach
                                <option value="none" {{ request('group') === 'none' ? 'selected' : '' }}>No group</option>
                            </select>
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter name or designation and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('special-guests.index') }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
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
                                    <th class="text-white">Group</th>
                                    <th class="text-white">Visit Date</th>
                                    <th class="text-white">Order</th>
                                    <th class="text-white">Status</th>
                                    <th class="text-end text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($guests as $key => $guest)
                                <tr>
                                    <th scope="row">{{ $guests->firstItem() + $key }}</th>
                                    <td>
                                        @if($guest->photo)
                                            <img src="{{ asset($guest->photo) }}" alt="" style="width:60px; height:72px; object-fit:cover; border-radius:6px;">
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $guest->name }}</strong>
                                        @if($guest->is_new)<span class="badge bg-warning text-dark ms-1">New</span>@endif
                                    </td>
                                    <td>{{ $guest->designation }}</td>
                                    <td>
                                        @if($guest->group)
                                            <span class="badge bg-info">{{ $guest->group->name }}</span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>{{ optional($guest->visit_date)->format('d M Y') }}</td>
                                    <td>{{ $guest->sort_order }}</td>
                                    <td>
                                        @if($guest->is_active)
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
                                                <a class="dropdown-item" href="{{ route('special-guests.edit', $guest) }}">Edit Guest</a>
                                                <div class="dropdown-divider mb-0"></div>
                                                <form action="{{ route('special-guests.destroy', $guest) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Delete this special guest?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">Delete Guest</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <img class="img-responsive center-block" src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                                <br> No special guests yet.
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        {{ $guests->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div><!--end row-->
</div><!-- container -->
@endsection
