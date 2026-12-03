<{{ $sponsor->website ? 'a' : 'div' }} class="sp-card"
    @if($sponsor->website) href="{{ $sponsor->website }}" target="_blank" rel="noopener noreferrer" @endif
    title="{{ $sponsor->name }}">
    <div class="sp-logo">
        @if($sponsor->logo)
            <img src="{{ asset($sponsor->logo) }}" alt="{{ $sponsor->name }}" loading="lazy">
        @endif
    </div>
    <div class="sp-name">{{ $sponsor->name }}</div>
    @if($sponsor->category)
        <div class="sp-cat">{{ $sponsor->category }}</div>
    @endif
</{{ $sponsor->website ? 'a' : 'div' }}>
