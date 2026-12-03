@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Events</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('events.index') }}" title="Click here to go to events">Events</a></li>
                            <li class="breadcrumb-item active">Add New Event</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('events.index') }}" class="btn btn-secondary bg-purple" title="Click here to go back">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-plus me-2"></i>Add New Event</h4>
                </div>   
                <div class="card-body">
                    <form action="{{ route('events.store') }}" method="post" enctype="multipart/form-data">  
                        @csrf
                        <div class="row">
                            <div class="col-md-9">
                                <div class="form-group">
                                    <label class="form-label">Event Name *</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid state-invalid @enderror"
                                        placeholder="Enter name" value="{{ old('name') }}" required autofocus/>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror    
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Event Date *</label>
                                    <input type="datetime-local" name="datetime" class="form-control @error('datetime') is-invalid state-invalid @enderror"
                                        placeholder="Enter datetime" value="{{ old('datetime') }}" required />
                                    @error('datetime')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror    
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="form-label">Banner Image *</label>
                                    <input type="file" name="banner" class="form-control @error('banner') is-invalid state-invalid @enderror" required>
                                    @error('banner')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Notification DateTime </label>
                                    <input type="datetime-local" name="scheduled_time" class="form-control @error('scheduled_time') is-invalid state-invalid @enderror"
                                        placeholder="Enter scheduled_time" value="{{ old('scheduled_time') }}" required />
                                    @error('scheduled_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror    
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="group_id" class="form-label">Select Group</label>
                                <select name="group_id" id="group_id" class="form-control" >
                                    <option value="">-- Select Group --</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}" 
                                            {{ old('group_id') == $group->id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Event Description</label>
                                    <textarea name="description" class="form-control @error('description') is-invalid state-invalid @enderror" rows="4" placeholder="Enter description">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12 text-end">
                                <a href="{{ route('events.index') }}" class="btn btn-danger" title="Click here to cancel">
                                    <i data-feather="slash" class="align-self-center icon-xs me-2"></i>Cancel
                                </a>
                                <button class="btn btn-success" type="submit" title="Click here to save">
                                    <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
                                </button>
                            </div>
                        </div>    
                    </form>    
                </div>  
            </div>
        </div>        
    </div><!--end row-->
</div><!-- container -->
@endsection
