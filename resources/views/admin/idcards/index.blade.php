@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Download ID Card</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">ID Card</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search --}}
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.idcards.index') }}" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label" for="number">Mobile number or Unique ID</label>
                    <input type="text" name="number" id="number" class="form-control"
                           value="{{ $number }}" placeholder="e.g. 9876543210" autofocus required>
                    @error('number') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
        </div>
    </div>

    @if($number !== '' && $matches->isEmpty())
        <div class="alert alert-warning">No devotee found for <strong>{{ $number }}</strong>.</div>
    @endif

    {{-- Several devotees share this mobile number: pick one --}}
    @if($matches->count() > 1 && !$devotee)
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">{{ $matches->count() }} devotees found — select one</h5>
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr><th>#</th><th>Unique ID</th><th>Name</th><th>Mobile</th><th>Attending For</th><th></th></tr>
                        </thead>
                        <tbody>
                        @foreach($matches as $i => $m)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $m->unique_number }}</td>
                                <td>{{ $m->name }}</td>
                                <td>{{ $m->mobile }}</td>
                                <td>{{ $m->attending_for }}</td>
                                <td>
                                    <a href="{{ route('admin.idcards.show', $m->id) }}" class="btn btn-sm btn-primary">View ID Card</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- Single devotee: show card + download --}}
    @if($devotee)
        <div class="card">
            <div class="card-body text-center">
                <h5 class="mb-3">{{ $devotee->name }} ({{ $devotee->unique_number }})</h5>

                @include('devotees.partials.idcard-card')

                <br>
                <button class="btn btn-primary" onclick="downloadIDCard()">Download ID Card</button>
            </div>
        </div>
    @endif

</div>
@endsection

@if($devotee)
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function downloadIDCard() {
    const card = document.getElementById('idCard');
    html2canvas(card, { scale: 3, useCORS: true }).then(canvas => {
        const link = document.createElement('a');
        link.download = @json(($devotee->unique_number ?? 'devotee') . '-id-card.png');
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
}
</script>
@endpush
@endif
