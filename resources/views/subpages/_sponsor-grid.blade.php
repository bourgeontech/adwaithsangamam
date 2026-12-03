{{-- Sponsor / partner logo grid, grouped by type. Used on the welcome page and the Partners / Sponsors page. --}}
@foreach(\App\Models\Sponsor::TYPES as $type)
    @php $group = $sponsors->where('type', $type); @endphp
    @if($group->count())
    @if($sponsors->pluck('type')->unique()->count() > 1)
        <h4 class="sp-group-title">Our {{ \Illuminate\Support\Str::plural($type) }}</h4>
    @endif
    <div class="row justify-content-center mb-20">
        @foreach($group as $sponsor)
        <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-25">
            @include('subpages._sponsor-card', ['sponsor' => $sponsor])
        </div>
        @endforeach
    </div>
    @endif
@endforeach

@include('subpages._sponsor-style')
