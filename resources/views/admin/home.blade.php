@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="page-title fw-bold text-dark">Dashboard</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Kaladi Ayyappa Sangamam</a></li>
                        <li class="breadcrumb-item active text-dark">Dashboard</li>
                    </ol>
                </div>
                <div>
                    <a href="#" class="btn btn-outline-dark">
                        {{ \Carbon\Carbon::now()->format('d F Y') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if (session('status'))
    <div class="row mt-2">
        <div class="col">
            <div class="alert alert-success fw-bold">{{ session('status') }}</div>
        </div>
    </div>
    @endif

    {{-- The full-mandal modal itself now lives in admin.layouts.app, shared
         across every admin page, with a persistent "Full Mandals" nav badge
         that reopens it anytime. The dashboard just auto-opens it once on
         load, same as before — closing it no longer loses access to it. --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (window.maybeAutoShowMandalAlerts) {
            window.maybeAutoShowMandalAlerts();
        }
    });
</script>



    <!-- ===================== -->
    <!-- REGISTRATION STATS -->
    <!-- ===================== -->
    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas fa-users fa-2x text-dark mb-2"></i>
                    <h5 class="fw-bold text-dark">Total Registration</h5>
                    <h2 class="fw-bold text-dark">{{ $totalDevotees }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas fa-user-check fa-2x text-dark mb-2"></i>
                    <h5 class="fw-bold text-dark">Today's Registration</h5>
                    <h2 class="fw-bold text-dark">{{ $todayCount }}</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- ===================== -->
    <!-- SWAMI TYPES -->
    <!-- ===================== -->
    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas fa-user fa-2x text-dark mb-2"></i>
                    <h6 class="fw-bold text-dark">Swami</h6>
                    <h3 class="fw-bold text-dark">{{ $SwamiCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas fa-child fa-2x text-dark mb-2"></i>
                    <h6 class="fw-bold text-dark">Kanni Swami</h6>
                    <h3 class="fw-bold text-dark">{{ $kanniSwamiCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas fa-user-tie fa-2x text-dark mb-2"></i>
                    <h6 class="fw-bold text-dark">Guru Swami</h6>
                    <h3 class="fw-bold text-dark">{{ $guruSwamiCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas fa-crown fa-2x text-dark mb-2"></i>
                    <h6 class="fw-bold text-dark">Pedda Guruswami</h6>
                    <h3 class="fw-bold text-dark">{{ $peddaGuruswamiCount }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- ===================== -->
    <!-- PARTICIPATION TYPE -->
    <!-- ===================== -->
    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas fa-hands-praying fa-2x text-dark mb-2"></i>
                    <h6 class="fw-bold text-dark">Devotees</h6>
                    <h3 class="fw-bold text-dark">{{ $devoteesCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas fa-people-carry fa-2x text-dark mb-2"></i>
                    <h6 class="fw-bold text-dark">Sevadal</h6>
                    <h3 class="fw-bold text-dark">{{ $sevadalCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm border">
                <div class="card-body">
                    <i class="fas fa-om fa-2x text-dark mb-2"></i>
                    <h6 class="fw-bold text-dark">Soundarya Lahari</h6>
                    <h3 class="fw-bold text-dark">{{ $soundaryaCount }}</h3>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Optional Styling -->
<style>
.card {
    border-radius: 10px;
}
.card:hover {
    transform: translateY(-2px);
    transition: 0.2s;
}
</style>

@endsection