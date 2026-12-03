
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

        <style>
            /* Tighter top menu spacing so all items fit on one line */
            @media (min-width: 992px) {
                .topbar .navigation-menu > li > a { padding: 15px 2px; }
                .topbar .navigation-menu > li > a span { padding: 8px 9px; white-space: nowrap; }
            }
        </style>
    </head>

    <body data-layout="horizontal">
        
        
            <!-- Top Bar Start -->
                <div class="topbar bg-dark">  
                <!-- LOGO -->
                <div class="brand bg-dark">
                    
                    </a> -->
                </div>
                <!--end logo-->  
                <!-- Navbar -->
                <nav class="navbar-custom bg-dark">    
                    <ul class="list-unstyled topbar-nav float-end mb-0"> 
                       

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
                                   </li>
                                   <li class="has-submenu">
    <a href="{{ route('mandals.index') }}" class="text-white">
        <span><i data-feather="map-pin" class="align-self-center hori-menu-icon"></i>{{ __('Mandals') }}</span>
    </a>
</li>
    <li class="has-submenu">
        <a href="{{ route('count-adjustments.index') }}" class="text-white">
            <span><i data-feather="trending-up" class="align-self-center hori-menu-icon"></i>{{ __('Website Counts') }}</span>
        </a>
    </li>
    <li class="has-submenu">
        <a href="{{ route('admin.attendance.index') }}" class="text-white">
            <span><i data-feather="check-square" class="align-self-center hori-menu-icon"></i>{{ __('Attendance') }}</span>
        </a>
    </li>
    <li class="has-submenu">
        <a href="#" class="text-white">
            <span><i data-feather="layers" class="align-self-center hori-menu-icon"></i>{{ __('Organized By') }}</span>
        </a>
        <ul class="submenu">
            <li><a href="{{ route('committees.index') }}"><i class="ti ti-minus"></i>{{ __('Committees') }}</a></li>
            <li><a href="{{ route('special-guests.index') }}"><i class="ti ti-minus"></i>{{ __('Special Guests') }}</a></li>
            <li><a href="{{ route('guest-groups.index') }}"><i class="ti ti-minus"></i>{{ __('Guest Groups') }}</a></li>
            <li><a href="{{ route('sponsors.index') }}"><i class="ti ti-minus"></i>{{ __('Sponsors / Partners') }}</a></li>
        </ul>
    </li>
{{-- Download devotee ID card by mobile number (no OTP) --}}
    <li class="has-submenu">
        <a href="{{ route('admin.idcards.index') }}" class="text-white">
            <span>
                <i data-feather="credit-card" class="align-self-center hori-menu-icon"></i>
                {{ __('ID Card') }}
            </span>
        </a>
    </li>
{{-- ✅ Coordinator Approvals with pending badge --}}
    <li class="has-submenu">
        <a href="{{ route('admin.coordinators.index') }}" class="text-white">
            <span>

                <i data-feather="users" class="align-self-center hori-menu-icon"></i>
                {{ __('Coordinators') }}
                @php
                    $pendingCount = \App\Models\Devotee::where('is_coordinator_willing', 1)->count();
                @endphp
                @if($pendingCount > 0)
                    <span style="background:#e74c3c; color:#fff; font-size:11px; font-weight:700;
                                 padding:2px 7px; border-radius:10px; margin-left:5px;">
                        {{ $pendingCount }}
                    </span>
                @endif
            </span>
        </a>
    </li>

{{-- ✅ Mandal-capacity notification: persists across every admin page (not
     just the dashboard), so closing the dashboard's auto-popup doesn't lose
     it — click this anytime to see the list again. Covers both mandals that
     are already full (150 cap) and ones getting close (120+). --}}
@php
    $mandalCapacityAlerts = \App\Models\Mandal::withCount(['devoteeAddresses as member_count' => function ($q) {
            $q->whereHas('devotee', function ($d) {
                $d->where('attending_for', 'Koti Namarchana')
                  ->where('time_slot', '10:00-12:00 pm');
            });
        }])
        ->having('member_count', '>=', 120)
        ->orderByDesc('member_count')
        ->get();

    $fullMandalsForNotif       = $mandalCapacityAlerts->where('member_count', '>=', 150);
    $almostFullMandalsForNotif = $mandalCapacityAlerts->where('member_count', '<', 150);
@endphp
@if($mandalCapacityAlerts->isNotEmpty())
    <li class="has-submenu">
        <a href="javascript:void(0);" class="text-white" onclick="window.openFullMandalsModal && window.openFullMandalsModal(); return false;">
            <span>
                <i data-feather="bell" class="align-self-center hori-menu-icon"></i>
                {{ __('Mandal Alerts') }}
                {{-- Starts hidden; JS shows it with the count of only the
                     not-yet-dismissed alerts, so it drops to nothing once
                     every current alert has been seen — the link itself
                     stays clickable regardless, to view the list anytime. --}}
                <span id="mandalAlertsBadgeCount" style="display:none; background:#e74c3c; color:#fff; font-size:11px; font-weight:700;
                             padding:2px 7px; border-radius:10px; margin-left:5px;">
                </span>
            </span>
        </a>
    </li>

    {{-- Plain non-blocking toast (not a Bootstrap modal — no backdrop, no
         dimmed/blocked background, dashboard stays fully usable while it's
         showing). Also sidesteps this layout loading two conflicting
         Bootstrap versions (5, then 4.5.2 from a CDN later), which made the
         modal version of this unreliable to close. --}}
    <div id="fullMandalsToast" style="display:none; position:fixed; top:85px; right:20px; z-index:99999;
                max-width:380px; background:#fff; border:2px solid #f44336; border-radius:10px;
                box-shadow:0 6px 20px rgba(0,0,0,0.25); overflow:hidden; max-height:80vh; overflow-y:auto;">
        <div style="background:#f44336; color:#fff; padding:10px 14px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0;">
            <strong style="font-size:15px;">⚠️ Mandal Capacity Alerts</strong>
            <button type="button" id="fullMandalsToastClose" aria-label="Close"
                    style="background:none; border:none; color:#fff; font-size:20px; line-height:1; cursor:pointer; padding:0 0 0 10px;">&times;</button>
        </div>
        <div style="padding:12px 14px; font-size:14px; color:#333;">
            @if($fullMandalsForNotif->isNotEmpty())
                <p style="margin:0 0 6px; font-weight:700; color:#c0392b;">
                    🔴 {{ $fullMandalsForNotif->count() }} {{ $fullMandalsForNotif->count() === 1 ? 'Mandal' : 'Mandals' }} Full (150 cap reached)
                </p>
                <ul style="margin:0 0 12px; padding-left:18px;">
                    @foreach($fullMandalsForNotif as $mandal)
                        <li><strong>{{ $mandal->name }}</strong> — {{ $mandal->member_count }}/150</li>
                    @endforeach
                </ul>
            @endif
            @if($almostFullMandalsForNotif->isNotEmpty())
                <p style="margin:0 0 6px; font-weight:700; color:#b8860b;">
                    🟠 {{ $almostFullMandalsForNotif->count() }} {{ $almostFullMandalsForNotif->count() === 1 ? 'Mandal' : 'Mandals' }} Almost Full
                </p>
                <ul style="margin:0; padding-left:18px;">
                    @foreach($almostFullMandalsForNotif as $mandal)
                        <li><strong>{{ $mandal->name }}</strong> — {{ $mandal->member_count }}/150</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var toast = document.getElementById('fullMandalsToast');
            var STORAGE_KEY = 'dismissedMandalAlertIds';
            // All mandal IDs currently in the alert list (full + almost full).
            var currentIds = {!! $mandalCapacityAlerts->pluck('id')->values()->toJson() !!};

            function getDismissedIds() {
                try {
                    return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
                } catch (e) {
                    return [];
                }
            }

            function getNewIds() {
                var dismissed = getDismissedIds();
                return currentIds.filter(function (id) {
                    return dismissed.indexOf(id) === -1;
                });
            }

            // Badge shows only the count of not-yet-seen alerts; hidden
            // entirely (not "0") once everything currently alerting has
            // already been seen/dismissed.
            function updateBadge() {
                var badge = document.getElementById('mandalAlertsBadgeCount');
                if (!badge) return;
                var newCount = getNewIds().length;
                if (newCount > 0) {
                    badge.textContent = newCount;
                    badge.style.display = '';
                } else {
                    badge.style.display = 'none';
                }
            }
            updateBadge();

            // Always available — the nav badge uses this to show on demand,
            // regardless of dismissal state.
            window.openFullMandalsModal = function () {
                toast.style.display = 'block';
            };

            // Only auto-shows the first time a given mandal shows up in the
            // alert list; once dismissed, that mandal won't auto-popup again
            // — only a genuinely new mandal joining the list will.
            window.maybeAutoShowMandalAlerts = function () {
                if (getNewIds().length > 0) {
                    window.openFullMandalsModal();
                }
            };

            var closeBtn = document.getElementById('fullMandalsToastClose');
            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    toast.style.display = 'none';
                    // Remember every mandal currently shown as "seen" so it
                    // won't auto-popup again unless a new one shows up, and
                    // so the badge count drops accordingly.
                    try {
                        localStorage.setItem(STORAGE_KEY, JSON.stringify(currentIds));
                    } catch (e) {}
                    updateBadge();
                });
            }
        });
    </script>
@endif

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



        <script>
            // If the top menu still wraps to a second row (narrow screens), push the
            // page down by the menu's real height so it never hides the page content.
            (function () {
                var desktop = window.matchMedia('(min-width: 992px)');

                function fitPageBelowMenu() {
                    var topbar  = document.querySelector('.topbar');
                    var content = document.querySelector('.page-wrapper .page-content');
                    if (!topbar || !content) return;
                    content.style.marginTop = desktop.matches ? topbar.offsetHeight + 'px' : '';
                }

                window.addEventListener('load', fitPageBelowMenu);
                window.addEventListener('resize', fitPageBelowMenu);
                fitPageBelowMenu();
            })();
        </script>

        @stack('scripts')

    </body>

</html>
