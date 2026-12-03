<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>Adwaitha Sangamam</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="" name="description" />
        <meta content="Bourgeon Innovations Pvt Ltd" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('assets/admin/images/logo-sm.png') }}">

        <link href="{{ asset('manifest.json') }}" rel="manifest">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="msapplication-starturl" content="/">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="theme-color" content="#e5e5e5">


        <!-- DataTables -->
        <link href="{{ asset('assets/admin/plugins/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/admin/plugins/datatables/buttons.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- Responsive datatable examples -->
        <link href="{{ asset('assets/admin/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- App css -->
        <link href="{{ asset('assets/admin/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/admin/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/admin/css/metisMenu.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/admin/css/app.min.css') }}" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{ asset('assets/admin/plugins/multipleselect/multiple-select.css') }}">
        <link href="{{ asset('assets/admin/plugins/select2/select.min.css') }}" rel="stylesheet"/>
        
         <!-- Sweet Alert -->
        <link href="{{ asset('assets/admin/plugins/sweet-alert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('assets/admin/plugins/animate/animate.css') }}" rel="stylesheet" type="text/css">

        <!-- External CSS -->
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
        <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
        <link rel="stylesheet" type="text/css"  href="{{ asset('custom/css/custom.css') }}">
    </head>

    <body data-layout="horizontal">
        
        
            <!-- Top Bar Start -->
                <div class="topbar bg-dark">  
                <!-- LOGO -->
                <div class="brand bg-dark">
                    <!-- <a href="{{ route('dashboard') }}" class="logo">
                        <span>
                            <img src="{{ asset('assets/admin/images/logo-sm.png') }}" alt="logo-small" class="logo-sm">
                        </span>
                        <span>
                            <img src="{{ asset('assets/admin/images/logo.png') }}" alt="logo-large" class="logo-lg logo-light">
                            <img src="{{ asset('assets/admin/images/logo-dark.png') }}" alt="logo-large" class="logo-lg logo-dark">
                        </span>
                    </a> -->
                </div>
                <!--end logo-->  
                <!-- Navbar -->
                <nav class="navbar-custom bg-dark">    
                    <ul class="list-unstyled topbar-nav float-end mb-0"> 
                        <!-- <li class="dropdown hide-phone">
                            <a class="nav-link dropdown-toggle arrow-none waves-light waves-effect" data-bs-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">
                                <i data-feather="search" class="topbar-icon"></i>
                            </a>
                            
                            <div class="dropdown-menu dropdown-menu-end dropdown-lg p-0">
                                <div class="app-search-topbar">
                                    <form action="#" method="get">
                                        <input type="search" name="search" class="from-control top-search mb-0" placeholder="Type text...">
                                        <button type="submit"><i class="ti-search"></i></button>
                                    </form>
                                </div>
                            </div>
                        </li>  -->

                        <!-- <li class="dropdown notification-list">
                            <a class="nav-link dropdown-toggle arrow-none waves-light waves-effect" data-bs-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">
                                <i data-feather="bell" class="align-self-center topbar-icon"></i>
                                <span class="badge bg-danger rounded-pill noti-icon-badge">2</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-lg pt-0">
                            
                                <h6 class="dropdown-item-text font-15 m-0 py-3 border-bottom d-flex justify-content-between align-items-center">
                                    Notifications <span class="badge bg-primary rounded-pill">2</span>
                                </h6> 
                                <div class="notification-menu" data-simplebar>
                                    
                                    <a href="#" class="dropdown-item py-3">
                                        <small class="float-end text-muted ps-2">2 min ago</small>
                                        <div class="media">
                                            <div class="avatar-md bg-soft-primary">
                                                <i data-feather="shopping-cart" class="align-self-center icon-xs"></i>
                                            </div>
                                            <div class="media-body align-self-center ms-2 text-truncate">
                                                <h6 class="my-0 fw-normal text-dark">Your order is placed</h6>
                                                <small class="text-muted mb-0">Dummy text of the printing and industry.</small>
                                            </div>
                                        </div>
                                    </a>
                                    
                                    <a href="#" class="dropdown-item py-3">
                                        <small class="float-end text-muted ps-2">2 hrs ago</small>
                                        <div class="media">
                                            <div class="avatar-md bg-soft-primary">
                                                <i data-feather="check-circle" class="align-self-center icon-xs"></i>
                                            </div>
                                            <div class="media-body align-self-center ms-2 text-truncate">
                                                <h6 class="my-0 fw-normal text-dark">Payment Successfull</h6>
                                                <small class="text-muted mb-0">Dummy text of the printing.</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            
                                <a href="javascript:void(0);" class="dropdown-item text-center text-primary">
                                    View all <i class="fi-arrow-right"></i>
                                </a>
                            </div>
                        </li> -->

                        <li class="dropdown">
                            <a class="nav-link dropdown-toggle waves-effect waves-light nav-user" data-bs-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">
                                <span class="ms-1 nav-user-name hidden-sm">{{ auth()->user()->name ?? '' }}</span>                               
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                @guest
                                    @if (Route::has('login'))
                                        <a class="dropdown-item" href="{{ route('login') }}"><i data-feather="user" class="align-self-center icon-xs icon-dual me-1"></i> {{ __('Login') }}</a>
                                    @endif

                                    @if (Route::has('register'))    
                                        <a class="dropdown-item" href="{{ route('register') }}"><i data-feather="user" class="align-self-center icon-xs icon-dual me-1"></i> {{ __('Register') }}</a>
                                    @endif
                                @else
                                    <a class="dropdown-item" href="{{ route('profiles.index') }}"><i data-feather="user" class="align-self-center icon-xs icon-dual me-1"></i> Profile</a>
                                    <a class="dropdown-item" href="{{ route('activity-log') }}"><i data-feather="activity" class="align-self-center icon-xs icon-dual me-1"></i> Activity Log</a>
                                    {{-- <a class="dropdown-item" href="{{ route('help-center') }}"><i data-feather="help-circle" class="align-self-center icon-xs icon-dual me-1"></i> Help Center</a> --}}
                                    <div class="dropdown-divider mb-0"></div>
                                    <a class="dropdown-item text-danger"  data-bs-toggle="modal" data-bs-target="#logOutModel"><i data-feather="power" class="align-self-center icon-xs icon-dual me-1"></i> Logout</a>
                                @endguest
                            </div>
                        </li>
                        <li class="menu-item">
                            <!-- Mobile menu toggle-->
                            <a class="navbar-toggle nav-link" id="mobileToggle">
                                <div class="lines">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </a><!-- End mobile menu toggle-->
                        </li> <!--end menu item-->   
                    </ul><!--end topbar-nav-->

                    <div class="navbar-custom-menu">
                        <div id="navigation">
                            <!-- Navigation Menu-->
                            <ul class="navigation-menu" style="background-color:#1d2c48">
                                <li>
                                    <a href="{{ route('dashboard') }}" class="text-white">
                                        <span><i data-feather="home" class="align-self-center hori-menu-icon"></i>Dashboard</span>
                                    </a>
                                </li><!--end has-submenu-->
                                


                                <li class="has-submenu">
                                    <a href="{{ route('registrations.index') }}" class="text-white">
                                        <span><i data-feather="archive" class="align-self-center hori-menu-icon"></i>{{ __('Registration') }}</span>
                                    </a>
                                    
                                </li>
                                    
                                    <li class="has-submenu">
                                    <a href="{{ route('temples.index') }}" class="text-white">
                                        <span><i data-feather="archive" class="align-self-center hori-menu-icon"></i>{{ __('Temples') }}</span>
                                    </a>
                                    
                                </li>
                                    
                                    <li class="has-submenu">
                                    <a href="{{ route('admin.guruswami.groups') }}" class="text-white">
                                        <span><i data-feather="archive" class="align-self-center hori-menu-icon"></i>{{ __('Groups') }}</span>
                                    </a>
                                    
                                </li>
                                    
                                    
                                    <li class="has-submenu">
    <a href="{{ route('mandals.index') }}" class="text-white">
        <span><i data-feather="map-pin" class="align-self-center hori-menu-icon"></i>{{ __('Mandals') }}</span>
    </a>
</li>
                                
                                    <!--end has-submenu-->
                                <!--<li class="has-submenu">-->
                                <!--    <a href="{{ route('registrations.allMembers') }}" class="text-white">-->
                                <!--        <span><i data-feather="archive" class="align-self-center hori-menu-icon"></i>{{ __('All Members') }}</span>-->
                                <!--    </a>                                    -->
                                <!--</li><!--end has-submenu-->-->

                                <!--<li class="has-submenu">-->
                                <!--    <a href="{{ route('events.index') }}" class="text-white">-->
                                <!--        <span><i data-feather="archive" class="align-self-center hori-menu-icon"></i>{{ __('Events') }}</span>-->
                                <!--    </a>                                    -->
                                <!--</li><!--end has-submenu-->-->

                                <!--<li class="has-submenu">-->
                                <!--    <a href="{{ route('complaints.index') }}" class="text-white">-->
                                <!--        <span><i data-feather="archive" class="align-self-center hori-menu-icon"></i>{{ __('Complaints') }}</span>-->
                                <!--    </a>                                    -->
                                <!--</li><!--end has-submenu-->-->

                                <!--<li class="has-submenu">-->
                                <!--    <a href="{{ route('settings.index') }}" class="text-white">-->
                                <!--        <span><i data-feather="archive" class="align-self-center hori-menu-icon"></i>{{ __('Settings') }}</span>-->
                                <!--    </a>                                    -->
                                <!--</li><!--end has-submenu-->-->

                                <!--<li class="has-submenu">-->
                                <!--    <a href="{{ route('numbers.index') }}" class="text-white">-->
                                <!--        <span><i data-feather="archive" class="align-self-center hori-menu-icon"></i>{{ __('Numbers') }}</span>-->
                                <!--    </a>                                    -->
                                <!--</li><!--end has-submenu-->-->

                                <!--<li class="has-submenu">-->
                                <!--    <a href="{{ route('memberships.index') }}" class="text-white">-->
                                <!--        <span><i data-feather="archive" class="align-self-center hori-menu-icon"></i>{{ __('Membership') }}</span>-->
                                <!--    </a>                                    -->
                                <!--</li><!--end has-submenu-->-->

                                <!--<li class="has-submenu">-->
                                <!--    <a href="#" class="text-white">-->
                                <!--        <span><i data-feather="shield" class="align-self-center hori-menu-icon"></i>-->
                                <!--            Masters</span>-->
                                <!--    </a>-->
                                <!--    <ul class="submenu">-->
                                <!--        <li><a href="{{ route('skills.index') }}"><i class="ti ti-minus"></i>Skills</a></li>-->
                                <!--        <li><a href="{{ route('groups.index') }}"><i class="ti ti-minus"></i>Groups</a></li>-->
                                <!--        <li><a href="{{ route('designations.index') }}"><i class="ti ti-minus"></i>Designations</a></li>-->
                                <!--    </ul>-->
                                <!--</li>-->

                            </ul><!-- End navigation menu -->
                        </div> <!-- end navigation -->
                    </div>
                    <!-- Navbar -->
                </nav>
                <!-- end navbar-->
            </div>
            <!-- Top Bar End -->

            <div class="page-wrapper">
            <!-- Page Content-->
            <div class="page-content">
                @yield('content')
                <footer class="footer text-center text-sm-start">
                    &copy; <script>
                        document.write(new Date().getFullYear())
                    </script> <span class="text-muted d-none d-sm-inline-block float-end">Developed by Bourgeon Innovations Pvt Ltd</span>
                </footer><!--end footer-->
            </div>
            <!-- end page content -->
        </div>
        <!-- end page-wrapper -->

         <!-- Logout Modal -->                                   
    
         <div class="modal fade bd-example-modal-sm" id="logOutModel" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title m-0" id="mySmallModalLabel">Logout</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div><!--end modal-header-->
                    <div class="modal-body text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-power align-self-center icon-xs icon-dual me-1"><path d="M18.36 6.64a9 9 0 1 1-12.73 0"></path><line x1="12" y1="2" x2="12" y2="12"></line></svg>
                        <h5 class="mb-1"></h5> 
                        <p class="mb-0 text-muted">Are you sure you want to log-off?.</p>                                                   
                    </div><!--end modal-body-->
                    <div class="modal-footer">   
                        <form id="logout-form" action="" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-soft-danger btn-sm">Logout</button>
                            <button type="button" class="btn btn-soft-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                        </form>                                                 
                    </div><!--end modal-footer-->
                </div><!--end modal-content-->
            </div><!--end modal-dialog-->
        </div><!--end modal-->

        <input type="hidden" id="translate-url" value="{{ route('translate') }}" />

        <!-- jQuery  -->
        <script src="{{ asset('assets/admin/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/metismenu.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/waves.js') }}"></script>
        <script src="{{ asset('assets/admin/js/feather.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/moment.js') }}"></script>
        <script src="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.js') }}"></script>

        <!-- Sweet Alert -->
        <script src="{{ asset('assets/admin/plugins/sweet-alert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/admin/pages/jquery.sweet-alert.init.js') }}"></script>
        
        <!-- App js -->
        <script src="{{ asset('assets/admin/js/app.js') }}"></script>
        <script src="{{ asset('custom/js/common.js') }}"></script>

        <!-- External JS -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

        <!-- Datatables -->
        <script src="{{ asset('assets/admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('assets/admin/plugins/datatables/dataTables.bootstrap5.min.js') }}"></script>

        <script src="{{ asset('assets/admin/plugins/datatables/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('assets/admin/plugins/datatables/buttons.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('assets/admin/plugins/datatables/jszip.min.js') }}"></script>
        <script src="{{ asset('assets/admin/plugins/datatables/pdfmake.min.js') }}"></script>
        <script src="{{ asset('assets/admin/plugins/datatables/vfs_fonts.js') }}"></script>
        <script src="{{ asset('assets/admin/plugins/datatables/buttons.html5.min.js') }}"></script>
        <script src="{{ asset('assets/admin/plugins/datatables/buttons.print.min.js') }}"></script>
        <script src="{{ asset('assets/admin/plugins/datatables/buttons.colVis.min.js') }}"></script>
        
        <script src="{{ asset('assets/admin/plugins/multipleselect/multiple-select.js') }}"></script>
		<script src="{{ asset('assets/admin/plugins/multipleselect/multi-select.js') }}"></script>
        
        <script src="{{ asset('custom/js/schedule_table.js') }}"></script>
        <script src="{{ asset('custom/js/bill_table.js') }}"></script>
        <script src="{{ asset('custom/js/payment_history_table.js') }}"></script>

        <!-- Axios -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.4.0/axios.min.js" integrity="sha512-uMtXmF28A2Ab/JJO2t/vYhlaa/3ahUOgj1Zf27M5rOo8/+fcTUVH0/E0ll68njmjrLqOBjXM3V9NiPFL5ywWPQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <script src="{{ asset('assets/admin/plugins/select2/select2.full.min.js') }}"></script>
		<script src="{{ asset('assets/admin/js/select2.js') }}"></script>
		<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

        

        <script>

            @if(Session::has('success'))
                Swal.mixin({
                    toast: !0,
                    position: "top-end",
                    showConfirmButton: !1,
                    timer: 3e3,
                    timerProgressBar: !0,
                    onOpen: function(t) {
                        t.addEventListener("mouseenter", Swal.stopTimer), t.addEventListener("mouseleave", Swal.resumeTimer)
                    }
                }).fire({
                    icon: "success",
                    title: "{{ session('success') }}"
                });
            @endif

            @if(Session::has('error'))
                Swal.mixin({
                    toast: !0,
                    position: "top-end",
                    showConfirmButton: !1,
                    timer: 3e3,
                    timerProgressBar: !0,
                    onOpen: function(t) {
                        t.addEventListener("mouseenter", Swal.stopTimer), t.addEventListener("mouseleave", Swal.resumeTimer)
                    }
                }).fire({
                    icon: "danger",
                    title: "{{ session('error') }}"
                });
            @endif

            @if(Session::has('warning'))
                Swal.mixin({
                    toast: !0,
                    position: "top-end",
                    showConfirmButton: !1,
                    timer: 3e3,
                    timerProgressBar: !0,
                    onOpen: function(t) {
                        t.addEventListener("mouseenter", Swal.stopTimer), t.addEventListener("mouseleave", Swal.resumeTimer)
                    }
                }).fire({
                    icon: "warning",
                    title: "{{ session('warning') }}"
                });
            @endif

            $('#close-counter-btn').on('click', (e) => {
                Swal.fire({
                title: 'Are you sure about closing this counter?',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                }).then((result) => {
                    if(result.value) {
                        window.location.href = e.target.getAttribute('href')
                    }
                })
            })
            
            
        </script>



        @stack('scripts')
        
    </body>

</html>
