@extends('layouts.app')
@section('content')

@include('subpages._updates-style')
@include('subpages._committee-style')

<div class="nw cm-page">
    <div class="nw-masthead">
        <div class="container">
            <div class="nw-masthead-inner">
                <h1>Organizing <span>Committee</span></h1>
                <div class="nw-masthead-meta">Adwaitha Sangamam</div>
            </div>
            <div class="nw-crumb"><a href="{{ route('welcome') }}">Home</a> / Organizing Committee</div>

            @if($committees->count() || $coreCount)
            <nav class="cm-tabs">
                @foreach($committees as $committee)
                    <a href="#committee-{{ $committee->id }}">{{ $committee->name }}</a>
                @endforeach
                @if($coreCount)
                    <a class="cm-tab-gold" href="{{ route('core-committees.page') }}">Core Committees ({{ $coreCount }}) &rarr;</a>
                @endif
            </nav>
            @endif
        </div>
    </div>

    <div class="nw-bg pb-60">
        <div class="container">

            @forelse($committees as $committee)
            <section class="cm-section" id="committee-{{ $committee->id }}">
                <div class="nw-section-label">{{ $committee->name }}</div>
                @if($committee->description)
                    <p class="cm-section-desc">{{ $committee->description }}</p>
                @endif
                <div class="row justify-content-center">
                    @foreach($committee->members as $member)
                    <div class="col-xl-3 col-lg-4 col-6 mb-30">
                        <div class="cm-card">
                            <div class="cm-photo">
                                @if($member->photo)
                                    <img src="{{ asset($member->photo) }}" alt="{{ $member->name }}" loading="lazy">
                                @else
                                    <span>{{ $member->initials }}</span>
                                @endif
                            </div>
                            <h4 class="cm-name">{{ $member->name }}</h4>
                            @if($member->designation)
                                <div class="cm-desig">{{ $member->designation }}</div>
                            @endif
                            @if($member->place)
                                <div class="cm-place"><i class="fas fa-map-marker-alt me-1"></i>{{ $member->place }}</div>
                            @endif
                            @if($member->about)
                                <p class="cm-about">{{ $member->about }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>
            @empty
                @unless($coreCount)
                <p class="text-center py-5">Committee details will be published soon.</p>
                @endunless
            @endforelse

            @if($coreCount)
            <section class="cm-section">
                <div class="nw-section-label">
                    <span>Core Committees</span>
                    <a class="nw-readmore" href="{{ route('core-committees.page') }}" style="margin-left:auto">View all {{ $coreCount }} &rarr;</a>
                </div>
                <p class="cm-section-desc">{{ $coreCount }} core committees working on the ground for Adwaitha Sangamam. Open the list to see each committee's members.</p>
                <div class="text-center">
                    <a class="td-btn td-left-right" href="{{ route('core-committees.page') }}">View Core Committees</a>
                </div>
            </section>
            @endif

        </div>
    </div>
</div>

@endsection
