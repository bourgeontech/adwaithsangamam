@extends('layouts.app')
@section('content')

@include('subpages._updates-style')
@include('subpages._committee-style')
@include('subpages._sponsor-style')

<div class="nw sg-page">
    <div class="nw-masthead">
        <div class="container">
            <div class="nw-masthead-inner">
                <h1>Our Partners <span>&amp; Sponsors</span></h1>
                <div class="nw-masthead-meta">With Gratitude &middot; Adwaitha Sangamam</div>
            </div>
            <div class="nw-crumb">
                <a href="{{ route('welcome') }}">Home</a> / Partners &amp; Sponsors
            </div>

            @if($sections->count() > 1)
            <nav class="cm-tabs">
                @foreach($sections as $type => $items)
                    <a href="#{{ strtolower(\Illuminate\Support\Str::plural($type)) }}">Our {{ \Illuminate\Support\Str::plural($type) }}</a>
                @endforeach
            </nav>
            @endif
        </div>
    </div>

    <div class="nw-bg pb-60">
        <div class="container">
            @forelse($sections as $type => $items)
            <div class="sp-type" id="{{ strtolower(\Illuminate\Support\Str::plural($type)) }}">
                <h2 class="sp-type-title">Our {{ \Illuminate\Support\Str::plural($type) }}</h2>
                <div class="row justify-content-center">
                    @foreach($items as $sponsor)
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-25">
                        @include('subpages._sponsor-card', ['sponsor' => $sponsor])
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
                <p class="text-center py-5">Partner and sponsor details will be published soon.</p>
            @endforelse
        </div>
    </div>
</div>

<style>
    .sp-type { padding-top:40px; scroll-margin-top:120px; }
    .sp-type + .sp-type { margin-top:30px; border-top:1px solid var(--nw-rule); }
    .sp-type-title { text-align:center; font-size:24px; font-weight:800; color:var(--nw-ink); margin:0; }
    .sp-type-title::after { content:''; display:block; width:60px; height:3px; background:var(--nw-gold); border-radius:2px; margin:10px auto 24px; }
</style>

@endsection
