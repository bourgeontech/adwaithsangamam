@extends('layouts.app')
@section('content')

@include('subpages._updates-style')

@php
    $shareUrl   = urlencode(route('updates.show', $brochure->id));
    $shareTitle = urlencode($brochure->title);
    $readMins   = max(1, (int) ceil(str_word_count(strip_tags($brochure->content ?? '')) / 200));
@endphp

<div class="nw">
    <div class="nw-masthead">
        <div class="container">
            <div class="nw-masthead-inner">
                <h1>Latest <span>Updates</span></h1>
                <div class="nw-masthead-meta">News &amp; Announcements</div>
            </div>
            <div class="nw-crumb">
                <a href="{{ route('welcome') }}">Home</a> /
                <a href="{{ route('updates.index') }}">Latest Updates</a>
            </div>
        </div>
    </div>

    <div class="nw-bg pb-60">
        <div class="container">
            <div class="row">
                <article class="{{ $others->count() ? 'col-lg-8' : 'col-lg-9 mx-auto' }}">
                    <header class="nw-article-head">
                        <span class="nw-kicker">Latest Update</span>
                        <h2 class="nw-article-title">{{ $brochure->title }}</h2>
                        <div class="nw-byline">
                            <span>By <strong>Adwaitha Sangamam</strong></span>
                            <span><i class="far fa-calendar-alt"></i> {{ $brochure->created_at->format('d F Y') }}</span>
                            <span><i class="far fa-clock"></i> {{ $readMins }} min read</span>
                            @include('subpages._update-share')
                        </div>
                    </header>

                    @if($brochure->image)
                    <figure class="nw-figure">
                        <a class="nw-img d-block" href="{{ asset($brochure->image) }}" target="_blank">
                            <img src="{{ asset($brochure->image) }}" alt="{{ $brochure->title }}">
                        </a>
                        <figcaption>{{ $brochure->title }}</figcaption>
                    </figure>
                    @endif

                    @if($brochure->content)
                    <div class="nw-story">{!! nl2br(e($brochure->content)) !!}</div>
                    @endif

                    <div class="nw-article-foot">
                        <a class="nw-back" href="{{ route('updates.index') }}">&larr; All Updates</a>
                        @include('subpages._update-share')
                    </div>
                </article>

                @if($others->count())
                <aside class="col-lg-4">
                    <div class="nw-side pt-30">
                        <div class="nw-section-label">More Updates</div>
                        @foreach($others as $i => $other)
                        <a class="nw-side-item" href="{{ route('updates.show', $other->id) }}">
                            <span class="nw-side-num">{{ $i + 1 }}</span>
                            <div>
                                <h4 class="nw-side-title">{{ $other->title }}</h4>
                                <span class="nw-date">{{ $other->created_at->format('d M Y') }}</span>
                            </div>
                            @if($other->image)
                            <div class="nw-img"><img src="{{ asset($other->image) }}" alt="" loading="lazy"></div>
                            @endif
                        </a>
                        @endforeach
                    </div>
                </aside>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
