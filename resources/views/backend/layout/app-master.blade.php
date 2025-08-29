<!DOCTYPE html>
<html lang="en">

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
    <!-- Custom Stylesheet -->
    <link href="{!! url('assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/vendor/select2/css/select2.min.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/vendor/select2/css/select2-bootstrap-5-theme.min.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/vendor/sweetalert2/dist/sweetalert2.min.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/vendor/owl-carousel/owl.carousel.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/css/style.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/css/LineIcons.css') !!}" rel="stylesheet">
    <link rel="stylesheet" href="{!! url('assets/css/icons.min.css') !!}">
    <!-- Datatable -->
    <link href="{!! url('assets/vendor/datatables/css/dataTables.bootstrap5.css') !!}" rel="stylesheet">
    @can('can_export_excel')
    <!-- Daterange picker -->
    <link href="{!! url('assets/vendor/bootstrap-daterangepicker/daterangepicker.css') !!}" rel="stylesheet">
    @endcan
    @yield('css')
    <style>
    /*body {
          background-color: #ffffff;
        }*/
    #LoadingOverlay {
        background: #ffffff;
        color: #666666;
        position: fixed;
        height: 100%;
        width: 100%;
        z-index: 5000;
        top: 0;
        left: 0;
        float: left;
        text-align: center;
        padding-top: 25%;
        opacity: .80;
    }

    #LoadingOverlay .spinner {
        margin: 0 auto;
        height: 64px;
        width: 64px;
        animation: rotate 0.8s infinite linear;
        border: 5px solid firebrick;
        border-right-color: transparent;
        border-radius: 50%;
    }

    @keyframes rotate {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .table thead tr:hover th {
        color: #000000 !important;
    }

    .table thead tr td:hover {
        color: #000000 !important;
    }

    .table tbody tr:hover td {
        color: #000000 !important;
    }

    div.dt-processing {
        height: 50px !important;
    }

    .bootstrap-select:not([class*=col-]):not([class*=form-control]):not(.input-group-btn) {
        width: 100px !important;
        margin-right: 10px !important;
    }

    div.dt-container div.dt-search input {
        width: 250px !important;
    }

    div.dt-length .dropdown-toggle:after {
        content: "";
    }
    </style>
</head>

<body class="vh-100" data-typography="poppins" data-theme-version="light" data-layout="vertical" data-primary="color_2"
    data-new-gr-c-s-check-loaded="14.1163.0" data-gr-ext-installed="" data-nav-headerbg="color_2"
    data-headerbg="color_2" data-sidebar-style="full" data-sibebarbg="color_9" data-sidebar-position="fixed"
    data-header-position="fixed" data-container="wide" direction="ltr">

    <div id="LoadingOverlay" style="display:none;">
        <div class="spinner"></div>
        <br />
        Loading...
    </div>
    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->


    <!--**********************************
        Main wrapper start
        ***********************************-->
    <div id="main-wrapper">
        <!--**********************************
            Nav header start
        ***********************************-->
        @include('backend.layout.navigation')
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        @include('backend.layout.sidebar')
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->

        <!--**********************************
            Footer start
        ***********************************-->
        @include('backend.layout.footer')
        <!--**********************************
            Footer end
        ***********************************-->
    </div>
    <!-- Required vendors -->
    <script src="{!! url('assets/vendor/jquery/jquery.slim.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/global/global.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/moment/moment.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/datatables/js/dataTables.js') !!}"></script>
    <script src="{!! url('assets/vendor/datatables/js/dataTables.bootstrap5.js') !!}"></script>
    <script src="{!! url('assets/vendor/select2/js/select2.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/sweetalert2/dist/sweetalert2.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/dropzone/dist/dropzone.js') !!}"></script>
    @can('can_export_excel')
    <script src="{!! url('assets/vendor/bootstrap-daterangepicker/daterangepicker.js') !!}"></script>
    @endcan
    <!-- Datatable -->
    <script src="{!! url('assets/js/custom.min.js') !!}"></script>
    <script src="{!! url('assets/js/deznav-init.js') !!}"></script>
    <script src="{!! url('assets/js/demo.js') !!}"></script>
    <script src="{!! url('assets/js/styleSwitcher.js') !!}"></script>
    <script>
    $(document).ready(function() {
        window.LoadingOverlay = {
            show: function() {
                $('#LoadingOverlay').fadeIn();
            },
            hide: function() {
                $('#LoadingOverlay').fadeOut();
            }
        }

        @can('can_export_excel')
        $('.input-limit-datepicker').daterangepicker({
            format: 'MM/DD/YYYY',
            minDate: '06/01/2015',
            maxDate: "<?= date('m/d/Y') ?>",
            buttonClasses: ['btn', 'btn-sm'],
            applyClass: 'btn-danger',
            cancelClass: 'btn-inverse',
            dateLimit: {
                days: 31
            }
        });

        $('#btn_export').on('click', function(event) {
            event.preventDefault();
            var error = false;
            $('#formExport').find('input.required, textarea.required').each(function() {
                if ($(this).val() === '') {
                    error = true;
                    return false;
                }
            });
            if (error == true) {
                $('#formExport').find('input.required, textarea.required').each(function() {
                    $(this).css("border-color", "red");
                    $('#formExport').find('.form-group .required .dropdown-toggle').css(
                        "border-color", "red");
                });
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Please complete this form!",
                    confirmButtonText: "Close",
                });

                return false;
            }

            if ($('#report_type').val() == '') {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Please select export type!",
                    confirmButtonText: "Close",
                });

                return false;
            }
            $('#formExport').submit();
        });
        @endcan
    });
    </script>
    <script>
    function toggleLogos() {
        const navControl = document.querySelector('.nav-control');
        const brandLogo = document.getElementById('brand-logo');
        const brandLogo2 = document.getElementById('brand-logo2');

        const hamburger = navControl.querySelector('.hamburger');
        if (hamburger.classList.contains('is-active')) {
            $('#brand-logo').show();
            $('#brand-logo2').hide();
        } else {
            $('#brand-logo').hide();
            $('#brand-logo2').show();
        }
    }

    function checkResolution() {
        if (window.innerWidth <= 1198) {
            $('#brand-logo').hide();
            $('#brand-logo2').show();
        } else {
            $('#brand-logo').show();
            $('#brand-logo2').hide();
        }
    }

    // Initial check
    checkResolution();

    // Event listener for window resize
    window.addEventListener('resize', checkResolution);

    document.querySelector('.nav-control').addEventListener('click', function() {
        var hamburger = this.querySelector('.hamburger');
        var brandLogo = document.getElementById('brand-logo');

        // Change the image based on the presence of the 'is-active' class
        if (hamburger.classList.contains('is-active')) {
            $('#brand-logo').show(); // New image URL
            $('#brand-logo2').hide(); // New image URL
        } else {
            $('#brand-logo').hide(); // New image URL
            $('#brand-logo2').show();
        }
    });
    </script>
    @yield('script')
</body>

</html>