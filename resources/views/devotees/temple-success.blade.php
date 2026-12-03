@extends('layouts.app')
@section('content')
         <div class="td-breadcrumb-area td-breadcrumb-spacing bg-position" data-background="{{ asset('assets/img/inner-banner-1.jpg') }}">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="td-breadcrumb-title-wrap">
                            <!--<h2 class="td-breadcrumb-title mb-10 wow td-animetion-left" data-wow-duration="1.5s" data-wow-delay="0.3s">Registration form</h2>-->
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

<div class="container mt-5" style="margin-top:125px !important;">

    <div class="card shadow p-4">

        <h2 class="text-success text-center">
            Temple Registered Successfully 🙏
        </h2>

        <hr>

        <div class="row">

            <div class="col-md-6">
                  <p><strong>Temple Name:</strong> {{ $temple->name }}</p>

              <p><strong>Mobile:</strong> {{ $temple->mobile }}</p>
<!--<p><strong>Pincode:</strong> {{ $temple->pincode }}</p>-->
<p><strong>State:</strong> {{ $temple->state }}</p>
<p><strong>District:</strong> {{ $temple->district->name ?? '-' }}</p>
<p><strong>Mandal:</strong> {{ $temple->mandal->name ?? '-' }}</p>
                <p><strong>Address:</strong> {{ $temple->address }}</p>

            </div>

            <div class="col-md-6 text-center">

                @if($temple->photo)
                    <p><strong>Temple Photo</strong></p>

                    <img src="{{ asset($temple->photo) }}"
                         class="img-fluid rounded shadow"
                         style="max-width:250px;">
                @endif

            </div>

        </div>

        <hr>

        <div class="text-center">

            <a href="{{ route('welcome') }}" class="btn btn-primary">
                Go to Home
            </a>

        </div>

    </div>

</div>
@endsection