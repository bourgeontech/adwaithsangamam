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
                            <li class="breadcrumb-item active">Events</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('events.create') }}" class="btn btn-danger bg-beanred" title="Click here to add new events">
                            Add New Event <i data-feather="plus" class="align-self-center icon-xs ms-1"></i>
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple" title="Click here to go to dashboard">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->  
                </div><!--end row-->                                                              
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    <!-- Data Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-list me-2"></i>List of Events</h4>
                </div>   
                <div class="card-body">
                    <form action="{{ route('events.index') }}" method="get">  
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword" value="{{ request()->keyword ?? '' }}" placeholder="Enter event name and press enter">
                            <button class="btn btn-pink" type="submit" title="Click here to search">Go!</button>
                            <a class="btn btn-orange" href="{{ route('events.index') }}" title="Click here to refresh page"><i class="fas fa-redo"></i></a>
                        </div>
                    </form>    

                    <div class="mt-2">
                        <table class="table mb-0 table-centered">
                            <thead>
                                <tr class="table-dark">
                                    <th class="text-white">#</th>
                                    <th class="text-white">Name</th>
                                    <th class="text-white">Date Time</th>
                                    <th class="text-white">Banner</th>
                                    <th class="text-white">Description</th>
                                    <th class="text-white">Notification Date Time</th>
                                    <th class="text-white">Group</th>
                                    <th class="text-end text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($events as $key => $event)
                                <tr>
                                    <th scope="row">{{ $events->firstItem() + $key }}</th>
                                    <td>{{ $event->name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($event->datetime)->format('d M Y, h:i A') }}</td>
                                    <td>
                                        @if($event->banner)
                                            <img src="{{ asset('storage/' . $event->banner) }}" alt="Banner" style="height: 60px;">
                                        @else
                                            <span class="text-muted">No Banner</span>
                                        @endif
                                    </td>
                                    <td>{{ \Illuminate\Support\Str::limit($event->description, 50) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($event->scheduled_time)->format('d M Y, h:i A') }}</td>
                                    <td>{{ $event->group->name ?? '' }}</td>
                                    <td class="text-end">
                                        <div class="dropdown d-inline-block">
                                            <a class="dropdown-toggle arrow-none btn btn-outline-dark" id="dLabel11"
                                            data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                                Action <i class="las la-cog font-15 text-muted"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dLabel11">
                                                <a class="dropdown-item" href="{{ route('events.edit', $event->id) }}">
                                                    Edit Event
                                                </a>
                                                <div class="dropdown-divider mb-0"></div>
                                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger delete-btn">
                                                        Delete Event
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">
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
                        {{ $events->links('admin.layouts.pagination') }}
                    </div>
                </div>
            </div>
        </div>        
    </div><!--end row-->
</div><!-- container -->
@endsection
