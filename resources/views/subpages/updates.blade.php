@extends('layouts.app')
@section('content')

@include('subpages._updates-style')

<div class="nw">
    <div class="nw-masthead">
        <div class="container">
            <div class="nw-masthead-inner">
                <h1>Latest <span>Updates</span></h1>
                <div class="nw-masthead-meta">News &amp; Announcements &middot; {{ now()->format('l, d F Y') }}</div>
            </div>
            <div class="nw-crumb"><a href="{{ route('welcome') }}">Home</a> / Latest Updates</div>
        </div>
    </div>

    <div class="nw-bg pb-60">
        <div class="container">
            @if($brochures->count())
                @php
                    $showLead = $brochures->currentPage() === 1;
                    $lead = $showLead ? $brochures->first() : null;
                    $rest = $showLead ? $brochures->slice(1) : $brochures;
                @endphp

                @if($lead)
                <a class="nw-lead" href="{{ route('updates.show', $lead->id) }}">
                    @if($lead->image)
                    <div class="nw-img">
                        <img src="{{ asset($lead->image) }}" alt="{{ $lead->title }}">
                    </div>
                    @endif
                    <div class="nw-lead-body">
                        <span class="nw-kicker">Top Story</span>
                        <h2 class="nw-lead-title">{{ $lead->title }}</h2>
                        @if($lead->content)
                        <p class="nw-lead-text">{{ \Illuminate\Support\Str::limit($lead->content, 240) }}</p>
                        @endif
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <span class="nw-date"><i class="far fa-calendar-alt"></i>{{ $lead->created_at->format('d M Y') }}</span>
                            <span class="nw-readmore">Read full story &rarr;</span>
                        </div>
                    </div>
                </a>
                @else
                <div class="pt-30"></div>
                @endif

                @if($rest->count())
                <div class="nw-section-label">More Stories</div>
                <div class="row">
                    @foreach($rest as $brochure)
                    <div class="col-lg-4 col-md-6 mb-30">
                        @include('subpages._update-card', ['brochure' => $brochure])
                    </div>
                    @endforeach
                </div>
                @endif

                <div class="d-flex justify-content-center mt-20">
                    {{ $brochures->links('pagination::bootstrap-4') }}
                </div>
            @else
                <p class="text-center py-5">No updates yet. Please check back soon.</p>
            @endif
        </div>
    </div>
</div>

@endsection
