{{-- Shared site header: desktop menu, action buttons and mobile menu.
     Included by welcome, home, layouts.app and the standalone public pages so every menu stays identical. --}}
<style>
    /* Keep the main menu on one line on laptop-size screens */
    @media (min-width: 1200px) {
        .tdmenu__navbar-wrap > ul { flex-wrap: nowrap; }
        .tdmenu__navbar-wrap > ul > li > a { white-space: nowrap; }
    }
    @media (min-width: 1200px) and (max-width: 1599px) {
        .tdmenu__navbar-wrap > ul > li > a { margin: 0 9px; font-size: 13px; }
    }
    @media (min-width: 1200px) and (max-width: 1399px) {
        .tdmenu__wrap .logo { flex-shrink: 0; }
        .tdmenu__wrap .logo img { max-width: 190px; }
        .tdmenu__navbar-wrap > ul > li > a { margin: 0 6px; font-size: 12px; }
    }
</style>
<div id="header-sticky" class="header-mobile-spacing">
    <div class="container-fluid container-1680">
        <div class="row align-items-center">
            <div class="col-xxl-9 col-xl-9 col-6">
                <div class="tdmenu__wrap d-flex align-items-center justify-content-between">
                    <div class="logo">
                        <a class="logo-1 logo-sticky-none" href="{{ route('home') }}"><img src="{{ asset('assets/img/main-logo.png')}}" alt="Logo"></a>
                        <a class="logo-2 d-none" href="{{ route('home') }}"><img src="{{ asset('assets/img/main-logo-down.png')}}" alt="Logo"></a>
                    </div>
                    <nav class="tdmenu__nav tdmenu-3 mr-10 d-none d-xl-flex">
                        <div class="tdmenu__navbar-wrap tdmenu__main-menu">
                            <ul class="navigation">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('committees.page') }}">Organized By</a></li>
                                <li><a href="{{ route('sponsors.page') }}">Partners / Sponsors</a></li>
                                <li><a href="{{ route('guests.page') }}">Special Guests</a></li>
                                <li class="menu-item-has-children">
                                    <a href="">Adwaitha Sangamam</a>
                                    <ul class="sub-menu">
                                          <li><a href="{{ route('yathra') }}">Adwaitha Yathra</a></li>
                                        <li><a href="{{ route('kotinamarchana') }}">Koti Namarchana</a></li>
                                        <li><a href="{{ route('soundarya') }}">Koti Kumkumarchana</a></li>
                                        <li><a href="{{ route('sabha') }}">Adwaitha Sabha</a></li>
                                      
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
 
            <div class="col-xxl-3 col-xl-3 col-6">
                <div class="td-menu-right-action td-menu-right-action-3 d-flex align-items-center justify-content-end" style="flex-wrap:nowrap; gap:6px;">
 
                    {{-- Register --}}
                    <div class="td-header-menu-bar lh-1 p-relative ml-5">
                        <a class="td-btn td-left-right d-none d-xl-block" href="{{ route('devotees.registerfor') }}">
                            <span class="td-text d-inline-block">Register</span>
                        </a>
                        <button class="tdmenu-offcanvas-open-btn mobile-nav-toggler d-block d-xl-none">
                            <span></span><span></span><span></span>
                        </button>
                    </div>
 
                    {{-- Login --}}
                    <div class="td-header-menu-bar lh-1 p-relative ml-5">
                        <a class="td-btn td-left-right d-none d-xl-block" href="{{ route('devotee.login') }}">
                            <span class="td-text d-inline-block">Login</span>
                        </a>
                    </div>
 
                    {{-- Donate --}}
                    <div class="td-header-menu-bar lh-1 p-relative ml-5">
                        <a class="td-btn td-left-right d-none d-xl-flex align-items-center"
                           href="http://donate.adwaithasevafoundation.org/donate?cause=3CMS3Y"
                           target="_blank"
                           rel="noopener noreferrer"
                           style="background: #16a34a; border-color: #16a34a; color: #fff; gap: 5px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                 fill="#fff" style="flex-shrink:0; margin-top:1px;">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                                         2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09
                                         C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5
                                         c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                            </svg>
                            <span class="td-text d-inline-block">Donate</span>
                        </a>
                    </div>
 
                    {{-- Share --}}
<div class="td-header-menu-bar lh-1 p-relative ml-5">
    <a href="javascript:void(0);"
       class="adwaitha-share-toggle"
       title="Share this link"
       style="display:inline-flex; align-items:center; justify-content:center; line-height:1;">
        <img src="{{ asset('assets/img/share-icon.png') }}" alt="Share" class="adwaitha-share-icon" style="display:block;">
    </a>

    {{-- Share popup (hidden by default) --}}
    <div class="adwaitha-share-popup"
         style="display:none; position:absolute; top:100%; right:0; z-index:999; background:#fff; border-radius:8px; box-shadow:0 6px 20px rgba(0,0,0,0.15); padding:12px 16px; white-space:nowrap;">

        <div class="a2a_kit a2a_kit_size_32 a2a_default_style"
             style="display:flex; justify-content:center; align-items:center; gap:10px;">
            <a class="a2a_dd" href="https://www.addtoany.com/share" data-a2a-url="{{ route('sabha') }}" data-a2a-title="Adwaitha Sangamam"></a>
            <a class="a2a_button_facebook" data-a2a-url="{{ route('sabha') }}" data-a2a-title="Adwaitha Sangamam"></a>
            <a class="a2a_button_email" data-a2a-url="{{ route('sabha') }}" data-a2a-title="Adwaitha Sangamam"></a>
            <a class="a2a_button_whatsapp" data-a2a-url="{{ route('sabha') }}" data-a2a-title="Adwaitha Sangamam"></a>
            <a class="a2a_button_twitter" data-a2a-url="{{ route('sabha') }}" data-a2a-title="Adwaitha Sangamam"></a>
            <a class="a2a_button_sms" data-a2a-url="{{ route('sabha') }}" data-a2a-title="Adwaitha Sangamam"></a>

            {{-- Copy Link button --}}
            <a href="javascript:void(0);"
               class="adwaitha-copy-link"
               data-url="{{ route('sabha') }}"
               title="Copy link"
               style="display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:50%; background:#f1f1f1; flex-shrink:0;">
                <i class="fa fa-link" style="font-size:14px; color:#333;"></i>
            </a>
        </div>

        {{-- Feedback message shown briefly after copying --}}
        <div class="adwaitha-copy-feedback"
             style="display:none; text-align:center; font-size:12px; color:green; margin-top:8px;">
            Link copied!
        </div>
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
            <a href="{{ route('home') }}"><img src="{{ asset('assets/img/main-logo-down.png') }}" alt="logo"></a>
        </div>
 
        <div class="tdmobile__menu-outer">
          
        </div>
 
        {{-- Register --}}
        <div class="mt-30 ml-25 mr-25">
            <a class="td-btn td-left-right w-100 text-center" href="{{ route('devotees.registerfor') }}">
                <span class="mr10 td-text d-inline-block mr-5">Register</span>
                <span class="td-arrow-angle">
                    <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white"/>
                        <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white"/>
                    </svg>
                </span>
            </a>
        </div>
 
        {{-- Login --}}
        <div class="mt-10 ml-25 mr-25">
            <a class="td-btn td-left-right w-100 text-center" href="{{ route('devotee.login') }}">
                <span class="mr10 td-text d-inline-block mr-5">Login</span>
                <span class="td-arrow-angle">
                    <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white"/>
                        <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white"/>
                    </svg>
                </span>
            </a>
        </div>
 
        {{-- Donate --}}
        <div class="mt-10 ml-25 mr-25 mb-30">
            <a class="td-btn td-left-right w-100 text-center"
               href="http://donate.adwaithasevafoundation.org/donate?cause=3CMS3Y"
               target="_blank"
               rel="noopener noreferrer"
               style="background:#16a34a; border-color:#16a34a; color:#fff; display:flex; align-items:center; justify-content:center; gap:6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="#fff" style="flex-shrink:0;">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                             2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09
                             C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5
                             c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                <span class="td-text d-inline-block">Donate</span>
            </a>
        </div>
 
    </nav>
</div>
        <div class="tdmobile__menu-backdrop"></div>
 
        <!-- offCanvas-menu -->
        
        <div class="offCanvas__overly"></div>
        <!-- offCanvas-menu-end -->
