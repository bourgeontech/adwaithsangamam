<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
</head>
<style>
/* TOP DESIGN */
.top-design{
height:60px;
border-radius:10px 10px 0 0;
}

/* BOTTOM DESIGN */
.bottom-design{
height:25px;
border-radius:0 0 10px 10px;
margin-top:10px;
}
.contact-number{
    font-size:12px;
    margin-top:3px;
    font-weight:500;
    color:#444;
}
/* PROFILE IMAGE */
.profile{
width:140px;
height:140px;
border-radius:50%;
object-fit:cover;
border:5px solid #ddd; /* default */
margin-top:-60px;
background:#fff;
}
.line{
height:3px;
width:80%;
margin:12px auto;
border-radius:3px;
background:#ccc;
}
.category-text{
    font-size:22px;
    color:#1c6ea4;
    letter-spacing:4px;
    margin-bottom:15px;
    font-weight:700;
    text-transform:uppercase;
    text-align:center;
}
.name{
    font-size:18px;
    font-weight:600;
    letter-spacing:1px;
    margin-top:8px;
}
.number{
    font-size:16px;
    color:#000;
    font-weight:600;
    letter-spacing:3px;
    margin-bottom:8px;
}
.logo{
    width:185px;
    height:auto;
    margin:10px auto;
    display:block;
}
/* =========================
CATEGORY COLORS
========================= */

/* KANNI SWAMI */
.kanni-color{
background:black;
}
.profile.kanni-color{
border-color:black;
}

/* SWAMI */
.swami-color{
background:#fff176;
}
.profile.swami-color{
border-color:#fff176;
}

/* GURUSWAMI */
.guru-color{
background:#1e88e5;
}
.profile.guru-color{
border-color:#1e88e5;
}

/* PEDDA GURUSWAMI */
.pedda-guru-color{
background:orange;
}
.profile.pedda-guru-color{
border-color:orange;
}

/* SOUNDARYA */
.soundarya-color{
background:pink;
}
.profile.soundarya-color{
border-color:pink;
}

/* SEVADAL */
.sevadal-color{
background:green;
}
.profile.sevadal-color{
border-color:green;
}

/* DEVOTEE */
.devotee-color{
background:brown;
}
.profile.devotee-color{
border-color:brown;
}
</style>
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
            <div id="header-sticky" class="header-mobile-spacing">
                <div class="container-fluid container-1680">
                    <div class="row align-items-center">
                        <div class="col-xxl-8 col-xl-8 col-6">
                            <div class="tdmenu__wrap d-flex align-items-center justify-content-between">
                                <div class="logo">
                                    <a class="logo-1 logo-sticky-none" href="index.html"><img src="{{ asset('assets/img/main-logo.png')}}" alt="Logo"></a>
                                    <a class="logo-2 d-none" href="index.html"><img src="{{ asset('assets/img/main-logo-down.png')}}" alt="Logo"></a>
                                </div>
                                <nav class="tdmenu__nav tdmenu-3 mr-10 d-none d-xl-flex">
                                    <div class="tdmenu__navbar-wrap tdmenu__main-menu">
                                        <ul class="navigation">
                                            <!-- <li class="active"><a href="{{ route('home') }}">Home</a></li>-->
                                            <!--<li class=""><a href="{{ route('sangamam')}}">Adwaitha Sangamam</a></li>-->
                                            <!--<li class=""><a href="{{ route('sabha')}}">Adwaitha Sabha</a></li>-->
                                            <!--<li class=""><a href="{{ route('contact') }}">Contact Us</a></li>-->
                                        </ul>
                                    </div>
                                </nav>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-xl-4 col-6">
                            <div class="td-menu-right-action td-menu-right-action-3 d-flex align-items-center justify-content-end">
                               
                                
                                <div class="td-header-menu-bar lh-1 p-relative ml-5">
                                    <!--<a class="td-btn td-left-right d-none d-xl-block" href="{{ route('devotees.registerfor') }}">-->
                                    <!--    <span class="mr10 td-text d-inline-block mr-5">Register for free</span>-->
                                    <!--    <span class="td-arrow-angle">-->
                                    <!--        <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                    <!--            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />-->
                                    <!--            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />-->
                                    <!--        </svg>-->
                                    <!--    </span>-->
                                    <!--</a>-->
                                    
                                    <button class="tdmenu-offcanvas-open-btn mobile-nav-toggler d-block d-xl-none">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </button>
                                </div>
                                <div class="td-header-menu-bar lh-1 p-relative ml-5">
                                    <!--<a class="td-btn td-left-right d-none d-xl-block" href="{{ route('devotee.login') }}">-->
                                    <!--    <span class="mr10 td-text d-inline-block mr-5">Click here to login</span>-->
                                    <!--    <span class="td-arrow-angle">-->
                                    <!--        <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                    <!--            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />-->
                                    <!--            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />-->
                                    <!--        </svg>-->
                                    <!--    </span>-->
                                    <!--</a>-->
                                    
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu  -->
        <div class="tdmobile__menu">
            <nav class="tdmobile__menu-box">
                <div class="close-btn"><i class="fa-solid fa-xmark"></i></div>
                <div class="nav-logo">
                    <a href="index.html"><img src="{{ asset('assets/img/main-logo-down.png')}}" alt="logo"></a>
                </div>
                
                <div class="tdmobile__menu-outer">
                    <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                </div>
                <div class="mt-30 ml-25 mr-25">
                    <a class="td-btn td-left-right w-100 text-center" href="#">
                        <span class="mr10 td-text d-inline-block mr-5">Regsister for free</span>
                        <span class="td-arrow-angle">
                            <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                            </svg>
                        </span>
                    </a>
                    
                </div>
                <div class="mt-10 ml-25 mr-25">
                    <a class="td-btn td-left-right w-100 text-center" href="login.html">
                        <span class="mr10 td-text d-inline-block mr-5">Click here to login</span>
                        <span class="td-arrow-angle">
                            <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                                <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                            </svg>
                        </span>
                    </a>
                    
                </div>
                
            </nav>
        </div>
        <div class="tdmobile__menu-backdrop"></div>
        <!-- End Mobile Menu -->

        <!-- offCanvas-menu -->
        
        <div class="offCanvas__overly"></div>
        <!-- offCanvas-menu-end -->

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


    <!-- Dashboard Section --><!-- Dashboard Section -->
<div class="container pt-100 pb-100">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-3 p-0"
             style="background:#2c4379;
                    border-top-left-radius:10px;
                    border-bottom-left-radius:10px;">

            <h5 class="text-white text-center py-3"
                style="margin:0;">
                ADWAITHA SANGAM
            </h5>

            <a href="{{ route('devotees.dashboard') }}"
              
               style="color:#fff;
                      display:block;
                      padding:12px 15px;
                      text-decoration:none;
                      border-top:1px solid #595e68;"
               onmouseover="this.style.background='#0c5d8c'"
               onmouseout="this.style.background='transparent'">
               Dashboard
            </a>

<a href="{{ route('my.profile') }}"
   style="color:#fff;
          display:block;
          padding:12px 15px;
          text-decoration:none;
          border-top:1px solid #595e68;"
   onmouseover="this.style.background='#0c5d8c'"
   onmouseout="this.style.background='transparent'">
   My Profile
</a>

          <a href="{{route('download.idcard')}}"
   style="color:#fff;
          display:block;
          padding:12px 15px;
          text-decoration:none;
          border-top:1px solid #595e68;"
   onmouseover="this.style.background='#0c5d8c'"
   onmouseout="this.style.background='transparent'">
   Download ID Card
</a>

{{-- ✅ Members Details — only visible to mandal coordinators --}}
@if(Auth::guard('devotee')->user()->is_coordinator_willing == 2)
<a href="{{ route('mandal.members') }}"
   style="color:#fff;
          display:block;
          padding:12px 15px;
          text-decoration:none;
          border-top:1px solid #595e68;"
   onmouseover="this.style.background='#0c5d8c'"
   onmouseout="this.style.background='transparent'">
   Members Details
</a>
@endif

          <a href="#"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
   style="color:#fff;
          display:block;
          padding:12px 15px;
          text-decoration:none;
          border-top:1px solid #595e68;"
   onmouseover="this.style.background='#0c5d8c'"
   onmouseout="this.style.background='transparent'">
   Logout
</a>

<form id="logout-form" action="{{ route('devotee.logout') }}" method="POST" style="display:none;">
    @csrf
</form>

        </div>

            <!-- Main Content -->
            <div class="col-md-9 p-4 bg-light">

                <!-- Home -->
                <div id="homeContent">
                <h3>Welcome {{ Auth::guard('devotee')->user()->name }} 🙏</h3>

                    <div class="row mt-4 g-3">

<div class="col-md-3">
<div class="card p-3 text-center">
<h6>Total Swamis  in Your Batch</h6>
<h3>{{ $totalSwamis }}</h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 text-center">
<h6>Temples Added</h6>
<h3>{{ $templesAdded }}</h3>

<button class="btn btn-primary mt-2" style="padding:4px 10px; font-size:13px;" onclick="openTempleModal()">
+ Add Temple
</button>

</div>
</div>


<!--<div class="col-md-3">-->
<!--<div class="card p-3 text-center">-->
<!--<h6>Total Visitors Added</h6>-->
<!--<h3>{{ $totalVisitors }}</h3>-->
<!--</div>-->

<div class="col-md-3">
<a href="http://donate.adwaithasevafoundation.org/donate?cause=3CMS3Y" target="_blank" style="text-decoration:none;color:inherit;">
<div class="card p-3 text-center">
<h6>Support / Sponsor</h6>
<h5>Adwaitha Sangamam</h5>
</div>
</a>
</div>

</div>



</div>               
                </div>




</main>

    <!-- main-area-end -->

    <!-- footer-area-start -->
    <footer>
        <div class="td-footer-area bg-position pt-100 " data-background="assets/img/footer-bg.jpg">
            <div class="container">
                <div class="row mb-30">
                    <div class="col-lg-12 col-md-5">
                        <div class="td-footer-widget mb-20">
                            <div class="td-footer-logo mb-20">
                                <a href="index.html"><img src="{{ asset('assets/img/footer-logo.png') }}" alt="logo"></a>
                            </div>
                            <p class="text mb-10">SATURDAY 12-12-2026 - 06:00 AM to 07:00 PM<br>
AT
G.M.C. BALAYOGI STADIUM
GACHIBOWLI</p>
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

<script>
function login(){
    document.getElementById("loginPage").classList.add("d-none");
    document.getElementById("dashboardPage").classList.remove("d-none");
}

function logout(){
    document.getElementById("dashboardPage").classList.add("d-none");
    document.getElementById("loginPage").classList.remove("d-none");
}

function showContent(section){

    let sections = [
        "homeContent",
        "profileContent",
        "idcardContent",
        "messageContent",
        "swamiContent",
        "passContent",
        "swamiFormContent",
        "visitorFormContent",
        "editProfileContent"
    ];

    sections.forEach(function(id){
        let el = document.getElementById(id);
        if(el){
            el.classList.add("d-none");
        }
    });

    let active = document.getElementById(section + "Content");
    if(active){
        active.classList.remove("d-none");
    }
}

</script>
<script>

function filterSwamis() {

let input = document.getElementById("swamiSearch").value.toLowerCase();
let rows = document.querySelectorAll("#swamiTable tr");

rows.forEach(function(row){

let name = row.children[0].innerText.toLowerCase();

if(name.includes(input)){
row.style.display="";
}else{
row.style.display="none";
}

});

}

</script>

<script>

function toggleSection(id)
{
let element = document.getElementById(id);

if(element.classList.contains("d-none"))
{
element.classList.remove("d-none");
}
else
{
element.classList.add("d-none");
}

}

</script>

<script>

@if(session('visitor'))
document.addEventListener("DOMContentLoaded", function(){
    showContent('visitorForm');
});
@endif

</script>

<div id="templeModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:#00000080; z-index:9999;">

<div style="background:#fff; width:700px; margin:6% auto; padding:25px; border-radius:8px; position:relative;">

<h5 class="mb-3">Add New Temple</h5>

<div class="row">

<div class="col-md-6 form-group">
<label>Temple Name<span style="color:red;">*</span></label>
<input type="text" id="temple_name" class="form-control">
</div>

<div class="col-md-6 form-group">
<label>Temple Photo <span style="color:red;">*</span></label>
<input type="file" id="temple_photo" class="form-control">
</div>

</div>


<div class="row mt-3">

<div class="col-md-3 form-group">
<label>PIN Code <span style="color:red;">*</span></label>
<input type="text" id="temple_pincode" class="form-control" maxlength="6">
</div>

<div class="col-md-3 form-group">
<label>State <span style="color:red;">*</span></label>
<input type="text" id="temple_state" class="form-control">
</div>

<div class="col-md-3 form-group">
<label>District <span style="color:red;">*</span></label>
<input type="text" id="temple_district" class="form-control">
</div>
<div class="col-md-3 form-group">
    <small style="color:red; display:none;" id="area_error">
        Please enter area
    </small>
    <label>Area <span style="color:red;">*</span></label>
    <input type="text" id="temple_area" name="area" class="form-control" placeholder="Enter Area">
</div>
</div>


<div class="row mt-3">

<div class="col-md-6 form-group">
<label>Mobile Number <span style="color:red;">*</span></label>
<input type="text" id="temple_mobile" class="form-control">
</div>



</div>


<div class="row mt-3">

<div class="col-md-12 form-group">
<label>Street Address / Plot Number<span style="color:red;">*</span></label>
<textarea id="temple_address" class="form-control"></textarea>
</div>

</div>


<div class="mt-4">
<button id="saveTempleBtn" type="button" class="btn btn-success w-100" onclick="saveTemple()">
    Save Temple
</button>

<button type="button" class="btn btn-secondary w-100 mt-2" onclick="closeTempleModal()">Cancel</button>
</div>

</div>
</div>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>

function openTempleModal() {
    document.getElementById('templeModal').style.display = 'block';
}

function closeTempleModal() {
    document.getElementById('templeModal').style.display = 'none';
}

async function saveTemple() {
    let btn = document.getElementById('saveTempleBtn');
    if (btn.disabled) return;

    btn.disabled = true;
    btn.innerText = "Uploading... Please wait ⏳";

    // ... (Your existing variable declarations) ...
    let name = document.getElementById('temple_name').value;
    let photo = document.getElementById('temple_photo').files[0];

    // Basic frontend validation check
    if (!name || !photo) {
        alert("Please fill name and upload a photo");
        return resetBtn();
    }

    try {
        let formData = new FormData();
        // Append all your fields here...
        formData.append('name', name);
        formData.append('pincode', document.getElementById('temple_pincode').value);
        formData.append('state', document.getElementById('temple_state').value);
        formData.append('district', document.getElementById('temple_district').value);
        formData.append('area', document.getElementById('temple_area').value);
        formData.append('mobile', document.getElementById('temple_mobile').value.trim());
        formData.append('address', document.getElementById('temple_address').value);

if (photo) {
    formData.append('photo', photo); // Just send the raw file
}

        let res = await fetch("{{ route('temples.store.ajax') }}", {
            method: "POST",
            headers: {
                "X-Requested-With": "XMLHttpRequest", // Good practice for Laravel
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        });

        let data = await res.json(); // Use .json() directly instead of .text() + parse

        if (!res.ok) {
            if (data.errors) {
                let firstError = Object.values(data.errors)[0][0];
                alert(firstError);
            } else {
                alert("Validation failed");
            }
            return resetBtn();
        }

        if (data.status) {
            alert("✅ Temple Added Successfully!"); // Changed from showSuccess
            closeTempleModal();
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            alert(data.error || "Error saving temple");
            resetBtn();
        }

    } catch (err) {
        console.error("Critical Error:", err); // Log the actual error to console
        alert("Something went wrong: " + err.message);
        resetBtn();
    }

    function resetBtn() {
        btn.disabled = false;
        btn.innerText = "Save Temple";
    }
}
</script>
<script>
document.getElementById('temple_pincode').addEventListener('keyup', function () {

    let pincode = this.value;

    if (pincode.length === 6) {

        fetch('https://api.postalpincode.in/pincode/' + pincode)
        .then(response => response.json())
        .then(data => {

            if (data[0].Status === "Success") {

                let postOffices = data[0].PostOffice;

              
                document.getElementById('temple_state').value = postOffices[0].State;

       
                document.getElementById('temple_district').value = postOffices[0].District;

         
                let areaSelect = document.getElementById('temple_area');
                areaSelect.innerHTML = '<option value="">Select Area</option>';

                postOffices.forEach(function (office) {

                    let option = document.createElement('option');
                    option.value = office.Name;
                    option.text = office.Name;

                    areaSelect.appendChild(option);

                });

            } else {

                alert("Invalid PIN Code");

            }

        })
        .catch(error => {
            console.log("Error:", error);
        });

    }

});
</script>


<script>
function openSwamiModal(){
    var modal = new bootstrap.Modal(document.getElementById('swamiModal'));
    modal.show();
}
</script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
function saveGuru(){

let form = document.getElementById('swamiForm');
let formData = new FormData(form);

fetch("{{ route('store.guruswami.ajax') }}",{

method:"POST",

headers:{
'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')
},

body:formData

})
.then(res => res.json())
.then(data => {

if(data.status){

let select = document.querySelector('select[name="guruswamy_id"]');

let option = document.createElement('option');

option.value = data.id;
option.text = data.name;

option.selected = true;

select.appendChild(option);

alert("Swami Added Successfully");

var modal = bootstrap.Modal.getInstance(document.getElementById('swamiModal'));
modal.hide();

}

})
.catch(error=>{
console.log(error);
alert("Error saving Swami");
});

}

</script>
<script>

document.addEventListener("DOMContentLoaded", function(){

let swamiModal = document.getElementById('swamiModal');

swamiModal.addEventListener('shown.bs.modal', function () {

let pincodeInput = swamiModal.querySelector('#pincode');

pincodeInput.addEventListener("keyup", function(){

let pincode = this.value;

if(pincode.length == 6){

fetch("https://api.postalpincode.in/pincode/" + pincode)

.then(response => response.json())

.then(data => {

console.log(data);

if(data[0].Status === "Success"){

let postOffice = data[0].PostOffice[0];

swamiModal.querySelector('#state').value = postOffice.State;
swamiModal.querySelector('#district').value = postOffice.District;

let areaSelect = swamiModal.querySelector('#area');

areaSelect.innerHTML = '<option value="">Select Area</option>';

data[0].PostOffice.forEach(function(item){

let option = document.createElement("option");

option.value = item.Name;
option.text = item.Name;

areaSelect.appendChild(option);

});

}else{

alert("Invalid Pincode");

}

});

}

});

});

});

</script>

<script>

document.addEventListener("DOMContentLoaded", function () {

document.body.addEventListener("keyup", function(e){

if(e.target && e.target.name === "pincode"){

let pincode = e.target.value;

if(pincode.length === 6){

let form = e.target.closest("form");

fetch("https://api.postalpincode.in/pincode/" + pincode)

.then(response => response.json())

.then(data => {

if(data[0].Status === "Success"){

let postOffices = data[0].PostOffice;

form.querySelector('[name="state"]').value =
postOffices[0].State;

form.querySelector('[name="district"]').value =
postOffices[0].District;

let areaSelect = form.querySelector('[name="area"]');

areaSelect.innerHTML =
'<option value="">Select Area</option>';

postOffices.forEach(function(office){

let option = document.createElement("option");

option.value = office.Name;
option.text  = office.Name;

areaSelect.appendChild(option);

});

}
else{
alert("Invalid PIN Code");
}

})
.catch(error=>{
console.log("Pincode API Error:",error);
});

}

}

});

});

</script>

<script>

document.addEventListener("DOMContentLoaded", function(){

let noTimes = document.getElementById('no_times');
let guruDiv = document.getElementById('guruDiv');

noTimes.addEventListener('input', function(){

    let v = parseInt(this.value);

    guruDiv.style.display = "none";

    if(v >= 1 && v <= 17){
        guruDiv.style.display = "block";
    }

});

});

</script>

<script>
function generateVisitorPass(){

let form = document.getElementById('visitorPassForm');
let formData = new FormData(form);

fetch("{{ route('devotee.store.ajax') }}",{
method:"POST",
headers:{
"X-CSRF-TOKEN": document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
},
body:formData
})
.then(response => response.json())
.then(data => {

if(data.status){

alert(data.message);


window.location.href = data.redirect;

}else{

alert("Something went wrong");

}

})
.catch(error => {
console.log(error);
alert("Server Error");
});

}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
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
</body>



</html>

