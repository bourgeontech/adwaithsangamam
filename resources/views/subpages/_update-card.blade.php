<a class="nw-card" href="{{ route('updates.show', $brochure->id) }}">
    @if($brochure->image)
    <div class="nw-img">
        <img src="{{ asset($brochure->image) }}" alt="{{ $brochure->title }}" loading="lazy">
    </div>
    @endif
    <span class="nw-kicker">Latest Update</span>
    <h3 class="nw-card-title">{{ $brochure->title }}</h3>
    @if($brochure->content)
    <p class="nw-card-text">{{ \Illuminate\Support\Str::limit($brochure->content, 110) }}</p>
    @endif
    <span class="nw-date"><i class="far fa-calendar-alt"></i>{{ $brochure->created_at->format('d M Y') }}</span>
</a>
