@extends('layouts.app')
@section('content')



 <div id="contactus" class="td-location-area bg-position pt-140 pb-90" data-background="assets/img/location/bg.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-8">
                        <div class="td-location-2-wrap td-brands-title-wrap mb-45 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                           
                            <h2 class="td-section-title">Registration is Now Open! </h2>
                            <p class="td-section-text text-white mb-25">
                                Join the Historic Movement 
                            </p>
                             <div class="td-section-text text-white mb-25">

  <ul>

    <li> - All Registrations are Free.</li>

    <li> - Entry to Stadium is restricted only through QR Code.</li>

    <li> - All your Donations are Tax Exempted under section 80G of Income Tax act.</li>

  </ul>

 

</div>
                            <div class="td-location-2-addres">
                                <div class="mb-15">
                                    <span class="mb-5 d-inline-block">Registration</span>
                                    <p>Opens on 02-04-2026. It is Free! </p>
                                </div>
                                
                                 <div class="mb-15">
                                    <span class="mb-5 d-inline-block">Location</span>
                                   <p>GMR CONVENTION GROUND 
NEAR ORR, PATANCHERU HYDERABAD.</p>
                                </div>
                                
   <div class="mb-15">
    <span class="mb-5 d-inline-block">Organized by</span>
    <p>Kalady Sri Adi Shankara Madom, Telangana (Regd-NO 172/BK-IV/2024).</p>
    <a href="https://kaladyshankaramadomts.org/index.php/welcome/trustee_board" target="_blank" rel="noopener noreferrer" style="text-decoration: underline; display: inline-block;">Trust Board</a>
</div>
                                
                               
                                
                                <div class="mb-15">
                                    <span class="mb-5 d-inline-block">For more details call</span>
                                    <a href="tel:8350903080" class="d-block">83 50 90 30 80</a>
                                </div>
                            </div>
                            <a class="td-btn-square td-btn-square-xl" href="{{ route('devotees.registerfor') }}">Register for free</a>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-12">
                        <div class="td-location-2-map h-100 ml-90 pb-50">
                           <img src="assets/img/contact-img.jpg">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        












@endsection