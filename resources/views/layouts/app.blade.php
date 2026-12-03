<!doctype html>
<html class="no-js" lang="en">



<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Adwaitha Sangamam</title>
   
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/flaticon_mycollection.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/odometer.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/default.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.new-counter-area {
    position: relative;
    z-index: 5;
    margin-top: 2rem;
}

@keyframes pop {
    0%, 100% { transform: scale(1); color: inherit; }
    50%       { transform: scale(1.22); color: #e63946; }
}

#coordinators-box {
    cursor: pointer;
    border-radius: 4px;
    transition: background 0.2s ease;
}

#coordinators-box:hover {
    background: #ffeaea;
}

#coordinators-box a {
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
}

#coordinators-box h2 {
    display: inline-block;
    animation: pop 1.4s ease-in-out infinite;
}
.adwaitha-share-toggle svg { color: inherit; }
    .adwaitha-share-toggle:hover svg { color: #16a34a; }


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
    <!-- header-area-end -->

    <!-- main-area -->
    <main>
            </main>
        @yield('content')
    <!-- footer-area-start -->
    <footer>
        <div class="td-footer-area bg-position pt-100 ">
            <div class="container">
                <div class="row mb-30">
                    <div class="col-lg-12 col-md-5">
                        <div class="td-footer-widget mb-20">
                            <div class="td-footer-logo mb-20">
                                <a href="{{ route('home') }}">
    <img src="{{ asset('assets/img/footer-logo.png') }}" alt="logo">
</a>
                            </div>
                            <p class="text mb-10">SATURDAY 12-12-2026 - 06:00 AM to 07:00 PM<br>
AT
 GMR CONVENTION GROUND 
NEAR ORR, PATANCHERU HYDERABAD</p>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#templeSelect').select2({
        placeholder: "Search Temple by name or pincode",
        allowClear: true
    });
});
</script>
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
<script>
(function () {
    document.addEventListener('click', function (e) {
        const toggle = e.target.closest('.adwaitha-share-toggle');
        const copyBtn = e.target.closest('.adwaitha-copy-link');
        const popup = e.target.closest('.adwaitha-share-popup');

        // Toggle popup
        if (toggle) {
            e.stopPropagation();
            const wrapper = toggle.closest('.td-header-menu-bar');
            const thisPopup = wrapper.querySelector('.adwaitha-share-popup');

            // close any other open popups first
            document.querySelectorAll('.adwaitha-share-popup').forEach(function (p) {
                if (p !== thisPopup) p.style.display = 'none';
            });

            thisPopup.style.display = (thisPopup.style.display === 'block') ? 'none' : 'block';
            return;
        }

        // Copy link
        if (copyBtn) {
            e.stopPropagation();
            const url = copyBtn.getAttribute('data-url');
            copyToClipboard(url, copyBtn);
            return;
        }

        // Clicked inside popup but not on toggle/copy -> keep it open
        if (popup) {
            e.stopPropagation();
            return;
        }

        // Clicked outside -> close all popups
        document.querySelectorAll('.adwaitha-share-popup').forEach(function (p) {
            p.style.display = 'none';
        });
    });

    function copyToClipboard(url, btn) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(function () {
                showFeedback(btn);
            }).catch(function () {
                fallbackCopy(url, btn);
            });
        } else {
            fallbackCopy(url, btn);
        }
    }

    function fallbackCopy(url, btn) {
        const temp = document.createElement('input');
        temp.value = url;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        showFeedback(btn);
    }

    function showFeedback(btn) {
        const popup = btn.closest('.adwaitha-share-popup');
        const feedback = popup.querySelector('.adwaitha-copy-feedback');
        feedback.style.display = 'block';
        setTimeout(function () {
            feedback.style.display = 'none';
        }, 1500);
    }
})();
</script>
<!-- AddToAny script (only include ONCE per page — remove if already loaded elsewhere) -->
<script async src="https://static.addtoany.com/menu/page.js"></script>
</body>



</html>
