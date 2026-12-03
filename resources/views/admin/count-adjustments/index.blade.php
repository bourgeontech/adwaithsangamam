@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Website Counts</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" title="Click here to go to dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Website Counts</li>
                        </ol>
                    </div><!--end col-->
                    <div class="col-auto align-self-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple" title="Click here to go to dashboard">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div><!--end row-->

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-calculator me-2"></i>Counts shown on the welcome page</h4>
                    <p class="text-muted mb-0 mt-1">The website shows <strong>real registrations + added count</strong>. Use a minus number to reduce it. Set the added count to 0 to show only real registrations.</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('count-adjustments.update') }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="table-responsive">
                            <table class="table mb-0 table-centered">
                                <thead>
                                    <tr class="table-dark">
                                        <th class="text-white">Counter</th>
                                        <th class="text-white text-center">Real Registrations</th>
                                        <th class="text-white text-center" style="min-width:260px">Added Count</th>
                                        <th class="text-white text-center">Shown on Website</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(\App\Models\CountAdjustment::COUNTERS as $counter => $label)
                                    <tr class="count-row" data-real="{{ $realCounts[$counter] }}">
                                        <td><strong>{{ $label }}</strong></td>
                                        <td class="text-center">{{ number_format($realCounts[$counter]) }}</td>
                                        <td>
                                            <input type="number" name="{{ $counter }}" step="1"
                                                class="form-control text-center count-input mx-auto @error($counter) is-invalid state-invalid @enderror"
                                                style="max-width:180px; font-size:18px; font-weight:700;"
                                                value="{{ old($counter, (int) $adjustment->{$counter}) }}" required>
                                            @error($counter)
                                                <div class="invalid-feedback d-block text-center">{{ $message }}</div>
                                            @enderror
                                            <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                                                @foreach([-100, -10, -3, -2, -1] as $step)
                                                    <button type="button" class="btn btn-sm btn-outline-danger count-step" data-step="{{ $step }}" title="Decrease by {{ abs($step) }}">&minus;{{ abs($step) }}</button>
                                                @endforeach
                                            </div>
                                            <div class="d-flex flex-wrap justify-content-center gap-1 mt-1">
                                                @foreach([1, 2, 3, 10, 100] as $step)
                                                    <button type="button" class="btn btn-sm btn-outline-success count-step" data-step="{{ $step }}" title="Increase by {{ $step }}">+{{ $step }}</button>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="badge bg-success font-14 count-total">{{ number_format($adjustment->apply($counter, $realCounts[$counter])) }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end mt-3">
                            @if($adjustment->updated_at)
                                <small class="text-muted me-3">Last saved {{ $adjustment->updated_at->format('d M Y, h:i A') }}</small>
                            @endif
                            <button class="btn btn-success" type="submit" title="Click here to save">
                                <i data-feather="save" class="align-self-center icon-xs me-2"></i>Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div><!--end row-->
</div><!-- container -->
@endsection

@push('scripts')
<script>
    // +/- buttons and the live "Shown on Website" preview
    document.querySelectorAll('.count-row').forEach(function (row) {
        var input = row.querySelector('.count-input');
        var total = row.querySelector('.count-total');
        var real  = parseInt(row.dataset.real, 10) || 0;

        function refresh() {
            var shown = Math.max(0, real + (parseInt(input.value, 10) || 0));
            total.textContent = shown.toLocaleString('en-US');
        }

        row.querySelectorAll('.count-step').forEach(function (btn) {
            btn.addEventListener('click', function () {
                input.value = (parseInt(input.value, 10) || 0) + parseInt(btn.dataset.step, 10);
                refresh();
            });
        });
        input.addEventListener('input', refresh);
    });
</script>
@endpush
