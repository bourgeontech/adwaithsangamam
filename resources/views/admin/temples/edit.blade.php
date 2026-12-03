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
        <input type="text" name="state" class="form-control" value="{{ $temple->state }}" readonly>
    </div>

    {{-- District Dropdown --}}
    <div class="col-md-6 mb-3">
        <label>District</label>
        <select id="edit_district_id" name="district_id" class="form-control" data-old-mandal="{{ $temple->mandal_id }}">
            <option value="">-- Select District --</option>
            @foreach($districts as $district)
                <option value="{{ $district->id }}" {{ $temple->district_id == $district->id ? 'selected' : '' }}>
                    {{ $district->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Mandal Dropdown --}}
    <div class="col-md-6 mb-3">
        <label>Mandal</label>
        <select id="edit_mandal_id" name="mandal_id" class="form-control">
            <option value="">-- Select Mandal --</option>
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control">{{ $temple->address }}</textarea>
    </div>
    <div class="col-md-6 mb-3">
        <label>Photo</label>
        @if($temple->photo)
            <div class="mb-2">
                <img src="{{ asset($temple->photo) }}" width="120" height="120" style="object-fit:cover; border-radius:8px;">
            </div>
        @endif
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


<script>
document.getElementById('edit_district_id').addEventListener('change', function () {
    loadMandals(this.value, null, 'edit_mandal_id');
});

document.addEventListener('DOMContentLoaded', function () {
    const districtSelect = document.getElementById('edit_district_id');
    const currentDistrictId = districtSelect.value;
    const currentMandalId = districtSelect.dataset.oldMandal;
    if (currentDistrictId) {
        loadMandals(currentDistrictId, currentMandalId, 'edit_mandal_id');
    }
});
</script>

<script>
function loadMandals(districtId, selectedMandalId, mandalSelectId) {
    const mandalSelect = document.getElementById(mandalSelectId);
    mandalSelect.innerHTML = '<option value="">-- Select Mandal --</option>';
    if (!districtId) return;

    fetch(`/mandals/district/${districtId}`)
        .then(res => res.json())
        .then(data => {
            data.forEach(mandal => {
                const option = document.createElement('option');
                option.value = mandal.id;
                option.textContent = mandal.name;
                if (selectedMandalId && String(mandal.id) === String(selectedMandalId)) {
                    option.selected = true;
                }
                mandalSelect.appendChild(option);
            });
        })
        .catch(err => console.error('Error loading mandals:', err));
}

document.getElementById('edit_district_id').addEventListener('change', function () {
    loadMandals(this.value, null, 'edit_mandal_id');
});

document.addEventListener('DOMContentLoaded', function () {
    const districtSelect = document.getElementById('edit_district_id');
    const currentDistrictId = districtSelect.value;
    const currentMandalId = districtSelect.dataset.oldMandal;
    console.log('district:', currentDistrictId, 'old mandal:', currentMandalId); // temp debug line
    if (currentDistrictId) {
        loadMandals(currentDistrictId, currentMandalId, 'edit_mandal_id');
    }
});
</script>

@endsection@extends('admin.layouts.app')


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