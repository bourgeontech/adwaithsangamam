@extends('layouts.app')
@section('content')
        <!-- hero-area-start -->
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
        <!-- hero-area-end -->

        <!-- td-countdown-area-start -->
        <div class="td-contact-form-area pt-115 pb-115">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="td-contact-form-wrap">
                           
                                <div class="td-contact-form-box">
                                    <h3 class="td-postbox-form-title mb-15">“Be part of a historic spiritual convergence — Adwaitha Sangamam.”</h3>
                                    <h3 class="td-postbox-form-title mb-15"> "చారిత్రక ఆధ్యాత్మిక సమ్మేళనం - అద్వైత సంగమం" లో భాగం అవ్వండి."</h3>
                                    <div class="row">
                                        
<div class="card-body">
<form id='registrationform' method="POST" action="{{ route('verify.otp') }}">
    @csrf

    <div class="row mb-3">

        <div class="col-md-4">
            <label class="form-label">Mobile Number *</label>
          <input type="text" id="mobile" name="mobile" class="form-control" required>
        </div>

        <div class="col-md-3">
            <label class="form-label">&nbsp;</label>
            <button type="button" onclick="sendOtp()" class="btn btn-warning w-100">
                Click Here to Receive OTP
            </button>
        </div>

        <div class="col-md-3">
            <label class="form-label">Enter OTP *</label>
            <input type="text" name="otp" class="form-control" required>
        </div>

        <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-dark w-100">
                Proceed
            </button>
        </div>

    </div>
</form>
</div>
                                    </div>
                                    
                                    
                                    
                                </div>
                 
                        </div>
                    </div>
                </div>
            </div>
        </div>
       <script>
function sendOtp() {

    let mobile = document.getElementById('mobile').value;

    if (mobile.length != 10) {
        alert("Enter valid 10 digit mobile number");
        return;
    }

    fetch("{{ route('send.otp') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            mobile: mobile
        })
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
    })
    .catch(error => {
        alert("Error sending OTP");
    });
}
</script>

        @endsection
