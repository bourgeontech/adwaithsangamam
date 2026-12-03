@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Settings</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Activity Log</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple">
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
                    <h4 class="card-title"><i class="fas fa-activity me-2"></i>Activity Log</h4>
                </div>   
                <div class="card-body">
                        <div class="row">
                            @if(auth()->guard('admin')->user()->id == 1)
                            <form action="{{ route('activity-log') }}" method="get">
                                <div class="input-group mb-3">
                                    <select class="form-select" name="user_id" id="inputGroupSelect04" aria-label="Example select with button addon">
                                        <option value=" ">All Users</option>
                                        @foreach($users as $key => $user)
                                        <option {{  $user->id == request()->user_id ? 'selected' : ''  }} value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="date" name="date" class="form-control" value="{{ request()->date ?? '' }}">
                                    <button class="btn btn-pink" type="submit">Go!</button>
                                    <a class="btn btn-orange" href="{{ route('activity-log') }}"><i class="fas fa-redo"></i></a>
                                </div>
                            </form>
                            @endif
                        </div>   
                        <div class="row">
                            <div class="slimscroll activity-scroll">
                                <div class="activity">
                                    @forelse($activities as $key => $activity)
                                    <div class="activity-info">
                                        <div class="icon-info-activity">
                                            @if($activity->method == 'POST')
                                                <i class="las la-plus bg-soft-success"></i>
                                            @elseif($activity->method == 'PUT')
                                                <i class="las la-pen bg-soft-warning"></i>
                                            @elseif($activity->method == 'DELETE')
                                                <i class="las la-trash-alt bg-soft-danger"></i>
                                            @else
                                                <i class="las la-check-circle bg-soft-primary"></i>
                                            @endif
                                        </div>
                                        <div class="activity-info-text">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="m-0 w-75">{{ $activity->subject }}</h6>
                                                <span class="text-muted d-block">{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</span>
                                            </div>
                                            <p class="text-muted mt-3">{{ $activity->user->name ?? '' }}</p>
                                        </div>
                                    </div> 
                                    @empty
                                    <div>
                                        No Activities Found!
                                    </div>
                                    @endforelse                                                                         
                                </div><!--end activity-->
                            </div><!--end activity-scroll-->
                            <div class="mt-2">
                                {{ $activities->links('admin.layouts.pagination') }}
                            </div>
                        </div> 
                    </div>
                </div>  
            </div>
        </div>        
    </div><!--end row-->
</div><!-- container -->
@endsection