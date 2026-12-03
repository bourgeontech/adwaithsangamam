
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>Simbill B Suite</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="Simbill B Suite" name="description" />
        <meta content="Bourgeon Innovations Pvt Ltd" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('assets/admin/images/logo-sm.png') }}">

        <link href="{{ asset('manifest.json') }}" rel="manifest">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="msapplication-starturl" content="/">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="theme-color" content="#e5e5e5">

        <!-- App css -->
        <link href="{{ asset('assets/admin/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/admin/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/admin/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    </head>

    <body class="account-body accountbg">
    <style>
        .auth-box{
            box-shadow: rgba(0, 0, 0, 0.56) 0px 22px 70px 4px;
            border: 0;
            border-radius:15px;
        }
    </style>
        <!-- Log In page -->
        <div class="container">
            <div class="row vh-100 d-flex justify-content-center">
                <div class="col-12 align-self-center">
                    <div class="row">
                        <div class="col-lg-5 mx-auto">
                            <div class="card auth-box">
                                <div class="card-body p-0 auth-header-box">
                                    <div class="text-center p-3">
                                        <a href="index.html" class="logo logo-admin">
                                            <img src="{{ asset('assets/admin/images/logo-sm-dark.png') }}" height="50" alt="logo" class="auth-logo">
                                        </a>
                                        <h4 class="mt-3 mb-1 fw-semibold text-white font-18">Simbill B Suite</h4>   
                                        <p class="text-muted  mb-0">The complete business management software.</p>  
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="nav-border nav nav-pills" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active fw-semibold" data-bs-toggle="tab" href="#LogIn_Tab" role="tab">{{ __('Register') }}</a>
                                        </li>
                                    </ul>
                                     <!-- Tab panes -->
                                    <div class="tab-content">
                                        <div class="tab-pane active p-3" id="LogIn_Tab" role="tabpanel"> 
                                        <form method="POST" action="{{ route('register') }}" class="form-horizontal auth-form">
                                            @csrf   
                                                <div class="form-group mb-2">
                                                    <label class="form-label" for="name">{{ __('Name') }} </label>
                                                    <div class="input-group">                                                                                         
                                                        <input type="text" class="form-control  @error('name') is-invalid @enderror" name="name" id="name" placeholder="Enter {{ __('Name') }}" value="{{ old('name') }}">
                                                    </div> 
                                                    @error('name')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror                                   
                                                </div><!--end form-group--> 
                                                
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-group mb-2">
                                                            <label class="form-label" for="mobile-no">{{ __('Mobile No') }} </label>
                                                            <div class="input-group">                                                                                         
                                                                <input type="text" class="form-control  @error('mobile') is-invalid @enderror" name="mobile" id="mobile-no" placeholder="Enter {{ __('Mobile No') }}" value="{{ old('mobile') }}">
                                                            </div> 
                                                            @error('mobile')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror                                   
                                                        </div><!--end form-group--> 
                                                    </div>   

                                                    <div class="col-6">
                                                        <div class="form-group mb-2">
                                                            <label class="form-label" for="email">{{ __('Email Address') }} </label>
                                                            <div class="input-group">                                                                                         
                                                                <input type="email" class="form-control  @error('email') is-invalid @enderror" name="email" id="email" placeholder="Enter {{ __('Email Address') }}" value="{{ old('email') }}">
                                                            </div> 
                                                            @error('email')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror                                   
                                                        </div><!--end form-group--> 
                                                    </div>
                                                </div>
                    
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-group mb-2">
                                                            <label class="form-label" for="password">{{ __('Password') }}</label>                                            
                                                            <div class="input-group">                                  
                                                                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" placeholder="Enter {{ __('Password') }}">
                                                            </div>
                                                            @error('password')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror                               
                                                        </div><!--end form-group--> 
                                                    </div>    

                                                    <div class="col-6">
                                                        <div class="form-group mb-2">
                                                            <label class="form-label" for="password-confirm">{{ __('Confirm Password') }}</label>                                            
                                                            <div class="input-group">                                  
                                                                <input type="password" class="form-control" name="password_confirmation" id="password-confirm" placeholder="Enter {{ __('Password') }}" required>
                                                            </div>                           
                                                        </div><!--end form-group--> 
                                                    </div>
                                                </div>
                    
                                                <div class="form-group mb-0 row">
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-primary w-100 waves-effect waves-light" type="button">{{ __('Register') }} <i class="fas fa-sign-in-alt ms-1"></i></button>
                                                    </div><!--end col--> 
                                                </div> <!--end form-group-->  
                                                
                                                <div class="account-social">
                                                    <h6 class="mb-3">Or Register With</h6>
                                                </div>
                                                <div class="btn-group w-100">
                                                    <a href="{{ url('login/facebook') }}" type="button" class="btn btn-sm btn-outline-secondary">Facebook</a>
                                                    <a href="{{ url('login/twitter') }}" type="button" class="btn btn-sm btn-outline-secondary">Twitter</a>
                                                    <a href="{{ url('login/google') }}" type="button" class="btn btn-sm btn-outline-secondary">Google</a>
                                                </div>

                                            </form><!--end form-->
                                        </div>
                                    </div>
                                </div><!--end card-body-->
                                <div class="card-body bg-light-alt text-center">
                                    <span class="text-muted d-none d-sm-inline-block">Punnyam Temple Suite © <script>
                                        document.write(new Date().getFullYear())
                                    </script></span>                                            
                                </div>
                            </div><!--end card-->
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end col-->
            </div><!--end row-->
        </div><!--end container-->
        <!-- End Log In page -->

        


        <!-- jQuery  -->
        <script src="{{ asset('assets/admin/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/waves.js') }}"></script>
        <script src="{{ asset('assets/admin/js/feather.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/simplebar.min.js') }}"></script>

        
    </body>

</html>