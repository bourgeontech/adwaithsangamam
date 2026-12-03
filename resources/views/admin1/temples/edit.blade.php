@extends('admin.layouts.app')


@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col">
            <h4 class="page-title">Edit Temple</h4>
        </div>
        <div class="col-auto">
            <a href="{{ route('temples.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">

           <form action="{{ route('temples.update', $temple->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT') 

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Temple Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $temple->name }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Mobile</label>
                        <input type="text" name="mobile" class="form-control" value="{{ $temple->mobile }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>State</label>
                        <input type="text" name="state" class="form-control" value="{{ $temple->state }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>District</label>
                        <input type="text" name="district" class="form-control" value="{{ $temple->district }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Area</label>
                        <input type="text" name="area" class="form-control" value="{{ $temple->area }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Pincode</label>
                        <input type="text" name="pincode" class="form-control" value="{{ $temple->pincode }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control" >{{ $temple->address }}</textarea>
                    </div>

                 <div class="col-md-6 mb-3">
    <label>Photo</label>

    <!-- Show existing photo -->
    @if($temple->photo)
        <div class="mb-2">
            <img src="{{ asset($temple->photo) }}" width="120" height="120" style="object-fit:cover; border-radius:8px;">
        </div>
    @endif

    <!-- File input for new upload -->
    <input type="file" name="photo" class="form-control">
</div>

                    <div class="col-md-6 mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $temple->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $temple->status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">Update Temple</button>

            </form>

        </div>
    </div>

</div>
@endsection