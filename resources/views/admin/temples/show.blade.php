@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Title -->
    <div class="row">
        <div class="col">
            <h4 class="page-title">Temple Details</h4>
        </div>
        <div class="col-auto">
            <a href="{{ route('temples.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">

                    <!-- Temple Photo -->
                    <div class="text-center mb-4">
                        @if(!empty($temple->photo) && file_exists(public_path($temple->photo)))
                            <img src="{{ asset($temple->photo) }}" width="150" class="rounded shadow">
                        @else
                            <img src="{{ asset('no_image.jpg') }}" width="150" class="rounded shadow">
                        @endif
                    </div>

                    <table class="table table-bordered">
                        <tr>
                            <th>Temple Name</th>
                            <td>{{ $temple->name }}</td>
                        </tr>
                        <tr>
                            <th>Mobile</th>
                            <td>{{ $temple->mobile }}</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>{{ $temple->address }}</td>
                        </tr>
                        <tr>
                            <th>Area</th>
                            <td>{{ $temple->area }}</td>
                        </tr>
                        <tr>
                            <th>District</th>
                            <td>{{ $temple->district }}</td>
                        </tr>
                        <tr>
                            <th>State</th>
                            <td>{{ $temple->state }}</td>
                        </tr>
                        <tr>
                            <th>Pincode</th>
                            <td>{{ $temple->pincode }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($temple->status == 1)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $temple->created_at }}</td>
                        </tr>
                    </table>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection