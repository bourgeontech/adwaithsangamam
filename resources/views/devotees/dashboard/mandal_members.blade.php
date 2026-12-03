@extends('devotees.layouts.app')
@section('content')
<div class="col-md-9">
<div class="container pt-100 pb-100">
    <div class="card p-4">
        <h4 class="mb-3">Members under your Mandal — Koti Namarchana</h4>
        <a href="{{ route('devotees.dashboard') }}" class="btn btn-secondary mb-3">
            &larr; Back to Dashboard
        </a>

        {{-- ✅ Count boxes --}}
        <div class="row mb-4 g-3">
            <div class="col-md-4">
                <div class="card p-3 text-center">
                    <h6>Koti Namarchana</h6>
                    <h3>{{ $kotiNamarchanaCount }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 text-center">
                    <h6>Sevadal</h6>
                    <h3>{{ $sevadalCount }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 text-center">
                    <h6>Koti Kumkumarchana</h6>
                    <h3>{{ $soundaryaLahariCount }}</h3>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th class="text-white">#</th>
                        <th class="text-white">Name</th>
                        <th class="text-white">Phone</th>
                        <th class="text-white">Attending For</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $key => $member)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->mobile ?? '-' }}</td>
                        <td>{{ $member->attending_for_label }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">No members found under your mandal for Koti Namarchana.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
@endsection