@extends('layouts.app')
@section('content')

@include('subpages._updates-style')
@include('subpages._committee-style')
@include('subpages._core-style')

@php
    $index = $cores->search(fn ($c) => $c->id === $committee->id);
    $prev  = $index !== false && $index > 0 ? $cores[$index - 1] : null;
    $next  = $index !== false ? $cores->get($index + 1) : null;
@endphp

<div class="nw cm-page">
    <div class="nw-masthead">
        <div class="container">
            <div class="nw-masthead-inner">
                <h1>{{ $committee->name }}</h1>
                <div class="nw-masthead-meta">{{ $members->count() }} {{ \Illuminate\Support\Str::plural('Member', $members->count()) }} &middot; Core Committees</div>
            </div>
            <div class="nw-crumb">
                <a href="{{ route('welcome') }}">Home</a> /
                <a href="{{ route('committees.page') }}">Organizing Committee</a> /
                <a href="{{ route('core-committees.page') }}">Core Committees</a> / {{ $committee->name }}
            </div>

            {{-- Quick switch between core committees --}}
            <nav class="cm-tabs">
                @foreach($cores as $core)
                    <a href="{{ route('core-committee.page', $core) }}" class="{{ $core->id === $committee->id ? 'active' : '' }}">{{ $core->name }}</a>
                @endforeach
            </nav>
        </div>
    </div>

    <div class="nw-bg pt-40 pb-60">
        <div class="container">
            @if($members->count())
                @if($members->count() > 20)
                <div class="cc-search">
                    <input type="search" id="cc-search" placeholder="Search a name in {{ $committee->name }}" autocomplete="off">
                </div>
                <p class="cc-count" id="cc-count" style="display:none"></p>
                @endif

                <ol class="cc-names" id="cc-names">
                    @foreach($members as $member)
                        <li>
                            <div>
                                <div class="cc-name">{{ $member->name }}</div>
                                @if($member->designation)
                                    <div class="cc-desig">{{ $member->designation }}</div>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="text-center py-5">Members will be published soon.</p>
            @endif

            <div class="cc-nav">
                <a href="{{ $prev ? route('core-committee.page', $prev) : route('core-committees.page') }}">
                    &larr; {{ $prev ? $prev->name : 'All Core Committees' }}
                </a>
                <a href="{{ route('core-committees.page') }}">All Core Committees</a>
                @if($next)
                    <a href="{{ route('core-committee.page', $next) }}">{{ $next->name }} &rarr;</a>
                @endif
            </div>
        </div>
    </div>
</div>

@if($members->count() > 20)
<script>
    // Filter the name list as the visitor types
    document.getElementById('cc-search').addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        var items = document.querySelectorAll('#cc-names li');
        var shown = 0;
        items.forEach(function (li) {
            var match = !q || li.textContent.toLowerCase().indexOf(q) !== -1;
            li.classList.toggle('cc-hide', !match);
            if (match) shown++;
        });
        var count = document.getElementById('cc-count');
        count.style.display = q ? 'block' : 'none';
        count.textContent = shown + ' of ' + items.length + ' names match';
    });
</script>
@endif

@endsection
@extends('layouts.app')
@section('content')

@include('subpages._updates-style')
@include('subpages._committee-style')
@include('subpages._core-style')

@php
    $index = $cores->search(fn ($c) => $c->id === $committee->id);
    $prev  = $index !== false && $index > 0 ? $cores[$index - 1] : null;
    $next  = $index !== false ? $cores->get($index + 1) : null;
@endphp

<div class="nw cm-page">
    <div class="nw-masthead">
        <div class="container">
            <div class="nw-masthead-inner">
                <h1>{{ $committee->name }}</h1>
                <div class="nw-masthead-meta">{{ $members->count() }} {{ \Illuminate\Support\Str::plural('Member', $members->count()) }} &middot; Core Committees</div>
            </div>
            <div class="nw-crumb">
                <a href="{{ route('welcome') }}">Home</a> /
                <a href="{{ route('committees.page') }}">Organizing Committee</a> /
                <a href="{{ route('core-committees.page') }}">Core Committees</a> / {{ $committee->name }}
            </div>

            {{-- Quick switch between core committees --}}
            <nav class="cm-tabs">
                @foreach($cores as $core)
                    <a href="{{ route('core-committee.page', $core) }}" class="{{ $core->id === $committee->id ? 'active' : '' }}">{{ $core->name }}</a>
                @endforeach
            </nav>
        </div>
    </div>

    <div class="nw-bg pt-40 pb-60">
        <div class="container">
            @if($members->count())
                @if($members->count() > 20)
                <div class="cc-search">
                    <input type="search" id="cc-search" placeholder="Search a name in {{ $committee->name }}" autocomplete="off">
                </div>
                <p class="cc-count" id="cc-count" style="display:none"></p>
                @endif

                <ol class="cc-names" id="cc-names">
                    @foreach($members as $member)
                        <li>{{ $member->name }}</li>
                    @endforeach
                </ol>
            @else
                <p class="text-center py-5">Members will be published soon.</p>
            @endif

            <div class="cc-nav">
                <a href="{{ $prev ? route('core-committee.page', $prev) : route('core-committees.page') }}">
                    &larr; {{ $prev ? $prev->name : 'All Core Committees' }}
                </a>
                <a href="{{ route('core-committees.page') }}">All Core Committees</a>
                @if($next)
                    <a href="{{ route('core-committee.page', $next) }}">{{ $next->name }} &rarr;</a>
                @endif
            </div>
        </div>
    </div>
</div>

@if($members->count() > 20)
<script>
    // Filter the name list as the visitor types
    document.getElementById('cc-search').addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        var items = document.querySelectorAll('#cc-names li');
        var shown = 0;
        items.forEach(function (li) {
            var match = !q || li.textContent.toLowerCase().indexOf(q) !== -1;
            li.classList.toggle('cc-hide', !match);
            if (match) shown++;
        });
        var count = document.getElementById('cc-count');
        count.style.display = q ? 'block' : 'none';
        count.textContent = shown + ' of ' + items.length + ' names match';
    });
</script>
@endif

@endsection
