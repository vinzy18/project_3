<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="admin, dashboard">
    <meta name="author" content="ICT Medika Plaza">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Helpdesk 3.0 Medika Plaza">
    <meta property="og:title" content="Helpdesk 3.0 Medika Plaza">
    <meta property="og:description" content="Helpdesk 3.0 Medika Plaza">
    <title>Helpdesk 3 - Medika Plaza Ticketing </title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{!! url('assets/images/25.png') !!}">
    <link href="{!! url('assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/css/style.css') !!}" rel="stylesheet">

</head>

<body class="vh-100" data-typography="poppins" data-theme-version="light" data-layout="vertical" data-primary="color_14"
    data-new-gr-c-s-check-loaded="14.1163.0" data-gr-ext-installed="">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <div class="text-center mb-3">
                                        <a href="{{ route('home') }}" class="text-center justify-content-center">
                                            <center>
                                                <img id="brand-logo"
                                                    src="{!! url('assets/images/mp-full-color.png') !!}" width="160"
                                                    alt="">
                                            </center>
                                        </a>
                                    </div>
                                    <h4 class="text-center mb-4">Sign in your account</h4>
                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf
                                        <div class="form-group">
                                            <label class="mb-1"><strong>Username</strong></label>
                                            <input type="text" class="form-control" name="username"
                                                value="{{ old('username') }}" placeholder="Username" required="required"
                                                autofocus>
                                            @if ($errors->has('username'))
                                            <span class="text-danger text-left">{{ $errors->first('username') }}</span>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1"><strong>Password</strong></label>
                                            <input type="password" class="form-control" name="password"
                                                value="{{ old('password') }}" placeholder="Password"
                                                required="required">
                                            @if ($errors->has('password'))
                                            <span class="text-danger text-left">{{ $errors->first('password') }}</span>
                                            @endif
                                        </div>
                                        <div class="form-row d-flex justify-content-between mt-4 mb-2">
                                            <div class="form-group">
                                                <div class="form-check custom-checkbox ms-1">
                                                    <input type="checkbox" class="form-check-input"
                                                        id="basic_checkbox_1">
                                                    <label class="form-check-label" for="basic_checkbox_1">Remember my
                                                        preference</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <a href="page-forgot-password.html">Forgot Password?</a>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary btn-block">Sign Me In</button>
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


    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="{!! url('assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') !!}"></script>
    <script src="{!! url('assets/js/custom.min.js') !!}"></script>
    <script src="{!! url('assets/js/deznav-init.js') !!}"></script>
    <script src="{!! url('assets/js/demo.js') !!}"></script>

</body>

</html>