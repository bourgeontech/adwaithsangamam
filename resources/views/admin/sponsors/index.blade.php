@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Sponsors / Partners</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Sponsors / Partners</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('sponsors.create') }}" class="btn btn-danger bg-beanred" title="Click here to add new sponsor">
                            Add New Sponsor <i data-feather="plus" class="align-self-center icon-xs ms-1"></i>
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
                    <h4 class="card-title"><i class="fas fa-handshake me-2"></i>Sponsors / Partners shown on the Home Page</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('sponsors.index') }}" method="get">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter name and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('sponsors.index') }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </form>

                    <div class="mt-2 table-responsive">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Logo</th>
                                    <th class="text-white">Name</th>
                                    <th class="text-white">Type</th>
                                    <th class="text-white">Website</th>
                                    <th class="text-white">Order</th>
                                    <th class="text-white">Status</th>
                                    <th class="text-end text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sponsors as $key => $sponsor)
                                <tr>
                                    <th scope="row">{{ $sponsors->firstItem() + $key }}</th>
                                    <td>
                                        @if($sponsor->logo)
                                            <img src="{{ asset($sponsor->logo) }}" alt="" style="width:90px; height:50px; object-fit:contain; background:#f8f8f8; border-radius:4px;">
                                        @endif
                                    </td>
                                    <td>{{ $sponsor->name }}</td>
                                    <td><span class="badge {{ $sponsor->type === 'Partner' ? 'bg-info' : 'bg-warning' }}">{{ $sponsor->type }}</span></td>
                                    <td>
                                        @if($sponsor->website)
                                            <a href="{{ $sponsor->website }}" target="_blank" rel="noopener">{{ \Illuminate\Support\Str::limit($sponsor->website, 35) }}</a>
                                        @endif
                                    </td>
                                    <td>{{ $sponsor->sort_order }}</td>
                                    <td>
                                        @if($sponsor->is_active)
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
                                                <a class="dropdown-item" href="{{ route('sponsors.edit', $sponsor) }}">
                                                    Edit Sponsor
                                                </a>
                                                <div class="dropdown-divider mb-0"></div>
                                                <form action="{{ route('sponsors.destroy', $sponsor) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Delete this sponsor?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        Delete Sponsor
                                                    </button>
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
                        {{ $sponsors->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div><!--end row-->
</div><!-- container -->
@endsection
