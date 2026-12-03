@extends('layouts.app')
@section('content')

@include('subpages._updates-style')
@include('subpages._committee-style')

<div class="nw sg-page">
    <div class="nw-masthead">
        <div class="container">
            <div class="nw-masthead-inner">
                <h1>Special <span>Guests</span></h1>
                <div class="nw-masthead-meta">Distinguished Invitees &middot; Adwaitha Sangamam</div>
            </div>
            <div class="nw-crumb">
                <a href="{{ route('welcome') }}">Home</a> / Special Guests
            </div>

            {{-- Tabs to jump to each sub group (only when groups are used) --}}
            @if($groups->count())
            <nav class="cm-tabs">
                @foreach($groups as $group)
                    <a href="#guest-group-{{ $group->id }}">{{ $group->name }}</a>
                @endforeach
                @if($others->count())
                    <a href="#guest-group-others">Other Guests</a>
                @endif
            </nav>
            @endif
        </div>
    </div>

    <div class="nw-bg {{ $groups->count() ? '' : 'pt-40' }} pb-60">
        <div class="container">
            @if($guests->count())
                @foreach($groups as $group)
                <section class="cm-section" id="guest-group-{{ $group->id }}">
                    <div class="nw-section-label">{{ $group->name }}</div>
                    @if($group->description)
                        <p class="cm-section-desc">{{ $group->description }}</p>
                    @endif
                    <div class="row justify-content-center">
                        @foreach($group->guests as $guest)
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
                            @include('subpages._guest-card', ['guest' => $guest])
                        </div>
                        @endforeach
                    </div>
                </section>
                @endforeach

                @if($others->count())
                <section class="{{ $groups->count() ? 'cm-section' : '' }}" id="guest-group-others">
                    @if($groups->count())
                        <div class="nw-section-label">Other Guests</div>
                    @endif
                    <div class="row justify-content-center">
                        @foreach($others as $guest)
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-30">
                            @include('subpages._guest-card', ['guest' => $guest])
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif
            @else
                <p class="text-center py-5">Special guest details will be announced soon.</p>
            @endif
        </div>
    </div>
</div>

@endsection
