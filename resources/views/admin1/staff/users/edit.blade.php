@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Page-Title -->
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="row">
                        <div class="col">
                            <h4 class="page-title">Staff Management</h4>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Staff Management</a></li>
                                <li class="breadcrumb-item active">Edit Staff</li>
                            </ol>
                        </div>
                        <!--end col-->  
                        <div class="col-auto align-self-center">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary bg-purple">
                                Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                            </a>
                        </div>
                        <!--end col-->  
                    </div>
                    <!--end row-->                                                              
                </div>
                <!--end page-title-box-->
            </div>
            <!--end col-->
        </div>
        <!--end row-->
        <!-- end page title end breadcrumb -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-edit me-2"></i>Edit Staff</h4>
                    </div>   
                    <div class="card-body">
                        <form action="{{ route('users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label class="form-label">Name *</label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid state-invalid @enderror" placeholder="Enter staff name" value="{{ old('name') ?? $user->name ?? '' }}" required autofocus/>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror    
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Email *</label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid state-invalid @enderror" placeholder="Enter email address" value="{{ old('email') ?? $user->email ?? '' }}" />
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror  
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">Branch *</label>
                                        <select name="branch_id" class="form-select @error('branch_id') is-invalid state-invalid @enderror">
                                            <option value="">Select Category</option>
                                            @foreach($branches as $key => $branch)
                                            <option {{ $user->branch_id == $branch->id ? 'selected' : '' }} value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @endforeach
                                        </select> 
                                        @error('branch_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror    
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">Mobile *</label>
                                        <input type="text" name="mobile" class="form-control @error('mobile') is-invalid state-invalid @enderror" 
                                        onkeypress="return onlyNumberKey(event)" placeholder="Enter mobile number" value="{{ old('mobile') ?? $user->mobile ?? '' }}" required/>
                                        @error('mobile')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror  
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                    <label class="form-label">Role *</label>
                                        <select class="form-select @error('role_id') is-invalid state-invalid @enderror" id="role_id" name="role_id" >
                                            <option value="">Select role</option>
                                            @foreach ($roles as $key => $role)
                                                <option {{ $user->roles->pluck('id')->contains($role->id) ? 'selected' : '' }} value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('role_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Address Line 1</label>
                                        <input type="text" name="address_line_1" class="form-control @error('address_line_1') is-invalid state-invalid @enderror" placeholder="Enter address line 1" value="{{ old('address_line_1') ?? $user->address_line_1 ?? '' }}" />
                                        @error('address_line_1')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror  
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Address Line 2</label>
                                        <input type="text" name="address_line_2" class="form-control @error('address_line_2') is-invalid state-invalid @enderror" placeholder="Enter address line 2" value="{{ old('address_line_2') ?? $user->address_line_2 ?? '' }}" />
                                        @error('address_line_2')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror  
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">City</label>
                                        <input type="text" name="city" class="form-control @error('city') is-invalid state-invalid @enderror" placeholder="Enter city" value="{{ old('city') ?? $user->city ?? '' }}" />
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror  
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">State</label>
                                        <input type="text" name="state" class="form-control @error('state') is-invalid state-invalid @enderror" placeholder="Enter state" value="{{ old('state') ?? $user->state ?? '' }}" />
                                        @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror  
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" name="pincode" class="form-control @error('pincode') is-invalid state-invalid @enderror"
                                        placeholder="Enter pincode" value="{{ old('pincode') ?? $user->pincode ?? '' }}" />
                                        @error('pincode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror  
                                    </div>
                                </div>

                                <div class="col-md-12 text-end">
                                    <a href="{{ route('users.index') }}" class="btn btn-danger">
                                        <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
                                    </a>
                                    <button class="btn btn-success" type="submit">
                                        <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>  
                </div>
            </div>
        </div>
    </div><!-- container -->

    @push('scripts')
        <script>
            function onlyNumberKey(evt) {
                
                // Only ASCII character in that range allowed
                var ASCIICode = (evt.which) ? evt.which : evt.keyCode
                if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
                    return false;
                return true;
            }

        </script>
    @endpush
@endsection

