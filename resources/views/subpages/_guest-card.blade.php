<div class="sg-card">
    <div class="sg-photo">
        @if($guest->photo)
            <img src="{{ asset($guest->photo) }}" alt="{{ $guest->name }}" loading="lazy">
        @else
            <span class="sg-initials">{{ $guest->initials }}</span>
        @endif
    
    </div>
    <div class="sg-body">
        <h3 class="sg-name">{{ $guest->name }}</h3>
        @if($guest->designation)
            <div class="sg-desig">{{ $guest->designation }}</div>
        @endif
        @if($guest->visit_date)
            <div class="sg-date"><i class="far fa-calendar-alt"></i>{{ $guest->visit_date->format('d M Y') }}</div>
        @endif
        @if($guest->about)
            <p class="sg-about {{ ($clamp ?? false) ? 'clamp' : '' }}">{!! nl2br(e($guest->about)) !!}</p>
        @endif
    </div>
</div>
