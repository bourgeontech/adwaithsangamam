@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Guruswami Group Management</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Guruswami Groups</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-users me-2"></i>Guruswami Groups List
                    </h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-striped mb-0">

                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Group</th>
                                    <th class="text-white">Guruswami Name</th>
                                    <th class="text-white">Kanni Swami</th>
                                    <th class="text-white">Swami</th>
                                    <th class="text-white">Total</th>
                                    <th class="text-white text-end">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($guruswamis as $key => $guru)
                                <tr>
    <td>{{ $guruswamis->firstItem() + $key }}</td>

    <td>
        <span class="badge bg-soft-primary">
            Group {{ $guruswamis->firstItem() + $key }}
        </span>
    </td>

    <td>
        <strong>{{ $guru->name }}</strong>
    </td>

    <td>
        <span class="badge bg-soft-info">
            {{ $guru->kanni_count }}
        </span>
    </td>

    <td>
        <span class="badge bg-soft-warning">
            {{ $guru->swami_count }}
        </span>
    </td>

    <td>
        <span class="badge bg-soft-success">
            {{ $guru->kanni_count + $guru->swami_count }}
        </span>
    </td>

    <td class="text-end">
        <a href="{{ route('admin.guruswami.groups.view', $guru->id) }}"
           class="btn btn-outline-primary btn-sm">
            <i class="fas fa-eye"></i> View
        </a>
    </td>
</tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="py-4">
                                            <img src="{{ asset('assets/admin/images/noresult.png') }}"
                                                 style="max-width:150px;">
                                            <p class="mt-2 text-muted">
                                                No Groups Found!
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-2">
        {{ $guruswamis->appends(request()->all())->links('admin.layouts.pagination') }}
    </div>

</div>
@endsection