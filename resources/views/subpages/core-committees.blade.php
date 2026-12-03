@extends('layouts.app')
@section('content')

@include('subpages._updates-style')
@include('subpages._committee-style')
@include('subpages._core-style')

<div class="nw cm-page">
    <div class="nw-masthead">
        <div class="container">
            <div class="nw-masthead-inner">
                <h1>Core <span>Committees</span></h1>
                <div class="nw-masthead-meta">{{ $cores->count() }} Committees &middot; Adwaitha Sangamam</div>
            </div>
            <div class="nw-crumb">
                <a href="{{ route('welcome') }}">Home</a> /
                <a href="{{ route('committees.page') }}">Organizing Committee</a> / Core Committees
            </div>
        </div>
    </div>

    <div class="nw-bg pt-40 pb-60">
        <div class="container">
            @if($cores->count())
            <div class="row">
                @foreach($cores as $core)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-25">
                    <a class="cc-tile" href="{{ route('core-committee.page', $core) }}">
                        <div>
                            <div class="cc-tile-name">{{ $core->name }}</div>
                            <div class="cc-tile-count">{{ $core->members_count }} {{ \Illuminate\Support\Str::plural('member', $core->members_count) }}</div>
                        </div>
                        <span class="cc-tile-arrow">&rarr;</span>
                    </a>
                </div>
                @endforeach
            </div>
            @else
                <p class="text-center py-5">Core committee details will be published soon.</p>
            @endif

            <div class="text-center mt-20">
                <a class="nw-readmore" href="{{ route('committees.page') }}">&larr; Back to Organizing Committee</a>
            </div>
        </div>
    </div>
</div>

@endsection
