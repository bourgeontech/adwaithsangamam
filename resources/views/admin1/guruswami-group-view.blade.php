@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Page Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="page-title">Group Details</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        
                    </ol>
                </div>
                <div>
                    <a href="{{ route('admin.guruswami.groups') }}" 
                       class="btn btn-secondary bg-purple">
                        <i data-feather="arrow-left"></i> Go Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h5>Guruswami: {{ $guru->name }}</h5>
            <p>Total Members: {{ $members->count() }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Members List</h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Type</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($members as $key => $member)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $member->name }}</td>
                        <td>
                            @if($member->devotee_type_id == 1)
                                Kanni Swami
                            @elseif($member->devotee_type_id == 2)
                                Swami
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection