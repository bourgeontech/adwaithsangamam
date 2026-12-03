<!doctype html>
<html class="no-js" lang="en">



<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Adwaitha Sangamam</title>
   
    <meta name="viewport" content="width=device-width, initial-scale=1">

   
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/flaticon_mycollection.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/odometer.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/default.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

<style>
.adwaitha-share-icon {
        width: 26px;
        height: 26px;
        min-width: 26px;
        min-height: 26px;
        object-fit: contain;
        background-color:#e16e66;
</style>
</head>

<body>

    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loader"></div>
    </div>
    <!-- Preloader End -->

    <!-- Scroll-top -->
    <button class="scroll__top scroll-to-target" data-target="html">
        <i class="fa-sharp fa-regular fa-arrow-up"></i>
    </button>
    <!-- Scroll-top-end-->

    
    
    
    <div class="body-overlay"></div>
    <!-- cart mini area end -->


    <!-- header-area -->
    <header class="td-header-height">

        <div class="td-header__area z-index-999 td-transparent ">
            <div class="td-header-3-top d-none d-lg-block">
                <div class="container-fluid container-1680">
                    <div class="row">
                        <div class="col-lg-6">
                            
                        </div>
                        <div class="col-lg-6">
                            <div class="d-none d-lg-block">
                                <div class="td-header-3-top-social d-flex align-items-center justify-content-end">
                                    <span class="td-phone"><a href="tel:8350903080"><i class="flaticon-mail"></i>For more details call - 83 50 90 30 80</a></span>
                                   
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @include('partials.site-header')
 
    </header>
    <!-- header-area-end -->

    <!-- main-area -->
    <main>

        <!-- hero-area-start -->
        <div class="td-breadcrumb-area td-breadcrumb-spacing bg-position" data-background="{{ asset('assets/img/inner-banner-1.jpg')}}">
            <div class="container">
                <!--<div class="row">
                    <div class="col-lg-12">
                        <div class="td-breadcrumb-title-wrap">
                            <h2 class="td-breadcrumb-title mb-10 wow td-animetion-left" data-wow-duration="1.5s" data-wow-delay="0.3s">Registration form</h2>
                            <div class="td-breadcrumb-list wow td-animetion-right" data-wow-duration="1.5s" data-wow-delay="0.3s">
                                <ul>
                                    <li><a href="index.html">Home</a></li>
                                    <li><i class="fa-sharp fa-solid fa-angle-right fa-fw"></i></li>
                                    <li class="pages">Registration form</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>-->
            </div>
        </div>
        <!-- hero-area-end -->

<!<!-- td-countdown-area-start -->
<div class="td-contact-form-area pt-115 pb-115 bg-position" data-background="{{ asset('assets/img/bg.jpg')}}">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="td-contact-form-wrap">

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success text-center">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error Messages --}}
                    @error('mobile')
                        <div class="text-danger text-center mb-2">{{ $message }}</div>
                    @enderror

                    @error('otp')
                        <div class="text-danger text-center mb-2">{{ $message }}</div>
                    @enderror

                    <div class="td-contact-form-box login-pagebg">

                        <div class="row justify-content-center align-items-center">
                            <div class="col-md-4">

                                <div class="card card-custom p-4">

                                    <h4 class="text-center mb-4">Swamy Login</h4>

                                    {{-- STEP 1 : Send OTP --}}
                                    @if(!session('login_mobile'))
                                    <form method="POST" action="{{ route('devotee.login.sendOtp') }}">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label">Mobile Number</label>
                                            <input type="text"
                                                   name="mobile"
                                                   class="form-control"
                                                   placeholder="Enter Mobile Number"
                                                   required>
                                        </div>

                                        <button type="submit" class="btn btn-success td-btn w-100">
                                            Send OTP
                                        </button>
                                    </form>
                                    @endif


                                    {{-- STEP 2 : Verify OTP --}}
                                    @if(session('login_mobile'))
                                    <form method="POST" action="{{ route('devotee.login.verifyOtp') }}" class="mt-3">
                                        @csrf

                                        <input type="hidden"
                                               name="mobile"
                                               value="{{ session('login_mobile') }}">

                                        <div class="mb-3">
                                            <label class="form-label">Enter OTP</label>
                                            <input type="text"
                                                   name="otp"
                                                   class="form-control"
                                                   placeholder="Enter OTP"
                                                   required>
                                        </div>

                                        <button type="submit" class="btn btn-success td-btn w-100">
                                            Verify & Login
                                        </button>
                                    </form>

                                    {{-- Resend OTP --}}
                                    <form method="POST" action="{{ route('devotee.login.resendOtp') }}" class="mt-2">
                                        @csrf
                                        <button type="submit" class="btn btn-warning w-100">
                                            Resend OTP
                                        </button>
                                    </form>

                                    {{-- Change Mobile Number --}}
                                    <a href="{{ route('devotee.login.reset') }}" class="btn btn-secondary w-100 mt-2">
                                        RESET
                                    </a>

                                    @endif

                                </div>

                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
   
        <!-- td-countdown-area-end -->

        <!-- td-feature-area-start -->
        
		
		

        <!-- td-about-area-start -->
        

        <!-- td-schedule-area-start -->
        

        
   
        
        

        
        

    </main>
    <!-- main-area-end -->

    <!-- footer-area-start -->
    <footer>
        <div class="td-footer-area bg-position pt-100 " data-background="{{ asset('assets/img/footer-bg.jpg')}}">
            <div class="container">
                <div class="row mb-30">
                    <div class="col-lg-12 col-md-5">
                        <div class="td-footer-widget mb-20">
                            <div class="td-footer-logo mb-20">
                                <a href="index.html"><img src="assets/img/footer-logo.png" alt="logo"></a>
                            </div>
                            <p class="text mb-10">SATURDAY 12-12-2026 - 06:00 AM to 07:00 PM<br>
AT
SCB-BISON POLO GROUND
NEAR PARADE GROUND, SECUNDERABAD</p>
                            <a class="number mb-10 d-inline-block" href="tel:8350903080">FOR MORE DETAILS CALL- 83 50 90 30 80</a>
                           
                        </div>
                    </div>
                    
                    
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="td-footer-bottom pt-20 pb-0">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="td-footer-bottom-copyright mb-30 text-center">
                                        <p>Copyright © 2026 ADWAITHA SANGAMA & KOTI NAMARCHANA. All rights reserved.</p>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer-area-end -->

  <!-- JS here -->
   <script src="{{ asset('assets/js/vendor/jquery.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/ion.rangeSlider.min.js') }}"></script>
<script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.odometer.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery-appear.js') }}"></script>
<script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/Jarallax.js') }}"></script>
<script src="{{ asset('assets/js/nice-select.js') }}"></script>
<script src="{{ asset('assets/js/ajax-form.js') }}"></script>
<script src="{{ asset('assets/js/wow.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toggleBtn = document.querySelector('.adwaitha-share-toggle');
        var popup = document.querySelector('.adwaitha-share-popup');

        if (toggleBtn && popup) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                var isOpen = popup.style.display === 'block';
                popup.style.display = isOpen ? 'none' : 'block';
            });

            // Close popup when clicking outside of it
            document.addEventListener('click', function (e) {
                if (!popup.contains(e.target) && e.target !== toggleBtn) {
                    popup.style.display = 'none';
                }
            });
        }
    });
</script>

<!-- AddToAny script (only include ONCE per page — remove if already loaded elsewhere) -->
<script async src="https://static.addtoany.com/menu/page.js"></script>
    
</body>



</html>

