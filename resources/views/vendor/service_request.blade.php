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
    <link href="{!! url('assets/vendor/sweetalert2/dist/sweetalert2.min.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/css/style.css') !!}" rel="stylesheet">
    <style>
        .sig-canvas {
            border: 2px dotted #CCCCCC;
            border-radius: 15px;
            cursor: crosshair;
        }
    </style>
</head>

<body class="vh-100">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                @if ((!empty($data['service_report']->vendor_ttd) && !empty($data['service_report']->vendor_name)) || $data['service_report']->page_load_count > 5)
                <div class="col-md-5">
                    <div class="form-input-content text-center error-page">
                        <h1 class="error-text  font-weight-bold">403</h1>
                        <h4><i class="fa fa-times-circle text-danger"></i> Forbidden Error!</h4>
                        <p>You do not have permission to view this resource.</p>
                    </div>
                </div>
                @else
                <div class="col-xl-12">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <h4 class="text-center mb-4">Confirm Service Report</h4>
                                    <div class="form-group">
                                        <strong>Vendor Name <span class="text-danger">*</span></strong><br>
                                        <input type="text" id="vendor_name" class="form-control required"
                                            value=""
                                            placeholder="Vendor Name">
                                    </div>
                                    <div class="form-group">
                                        <strong>Sign Here <span class="text-danger">*</span></strong><br>
                                        <div class="row justify-content-center">
                                            <div class="col-md-7">
                                                <canvas id="sig-canvas" class="sig-canvas" width="600" height="350">
                                                    Get a better browser, bro.
                                                </canvas>
                                            </div>
                                            <div class="col-md-5 text-center">
                                                <img id="sig-image" src="{{ auth()->user()->user_ttd ?? ''}}"
                                                    alt="Your signature will go here!" style="width: 350px;"
                                                    class="sig-canvas" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <button class="btn btn-primary btn-sm btn-square"
                                                    id="sig-submitBtn">Capture</button>
                                                <button class="btn btn-dark btn-sm btn-square" id="sig-clearBtn">Clear
                                                    Signature</button>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <button class="btn btn-success btn-sm btn-square" id="btn_close">Confirm</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <input type="hidden" id="sig-dataUrl" class="form-control"
                                            value=""
                                            placeholder="Data URL for your signature will go here!">
                                    </div>
                                    <hr>
                                    <div class="form-group">
                                        <iframe id="iframe" frameborder="0"
                                            style="width: 100%; height: 800px;"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="{!! url('assets/vendor/jquery/jquery.slim.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/global/global.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/moment/moment.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/sweetalert2/dist/sweetalert2.min.js') !!}"></script>
    <script src="{!! url('assets/js/custom.min.js') !!}"></script>
    <script src="{!! url('assets/js/deznav-init.js') !!}"></script>
    <script src="{!! url('assets/js/demo.js') !!}"></script>
</body>
@if ((!empty($data['service_report']->vendor_ttd) && !empty($data['service_report']->vendor_name)) || $data['service_report']->page_load_count > 5)
@else
<script>
    jQuery(window).on('load',function(){
        // Get the iframe element
        var iframe = document.getElementById('iframe');
        Swal.fire({
            title: 'Generating Document',
            text: 'Please Wait....',
            allowOutsideClick: false,
            allowEscapeKey: false
        })
        Swal.showLoading();

        // Set the src attribute of the iframe
        iframe.src = "{{ route('service.request.document', encrypt($data['ticket']->id)) }}"; // URL to load in the iframe

        // Optionally, add an onload event to the iframe to check when it has loaded
        iframe.onload = function() {
            Swal.close();
        };
    });

    $('#btn_close').click(function(e) {
        e.preventDefault();
        if ($('#vendor_name').val() == '') {
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please input vendor name!",
                confirmButtonText: "Close",
            });

            return false;
        }

        let vendor_name = $('#vendor_name').val();
        let sign_url = $('#sig-dataUrl').val();
        if (sign_url == '' ) {
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please capture sign first!",
                confirmButtonText: "Close",
            });

            return false;
        }

        Swal.fire({
            title: 'Are you sure to confirm this service report?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                Swal.fire('Please wait');
                Swal.showLoading();
            },
        }).then((result) => {
            console.log(result);
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('service.request.confirm', encrypt($data['ticket']->id)) }}",
                    method: "POST",
                    headers: {
                        'x-csrf-token': '{{ csrf_token() }}',
                    },
                    data: {
                        sign_url: sign_url,
                        vendor_name: vendor_name,
                    },
                    dataType: "json",
                    beforeSend: function() {
                        Swal.fire('Please wait');
                        Swal.showLoading();
                    },
                    success: function(res) {
                        if (res.error == false) {
                            swal.fire({
                                title: "Success!",
                                text: res.message,
                                icon: "success",
                                timer: 1000,
                                showConfirmButton: false,
                            }).then(() => {
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                            });
                        } else if (res.error == true) {
                            swal.fire({
                                title: "Failed!",
                                text: res.message,
                                icon: "error",
                            });
                        }
                    },
                    error: function(data) {
                        swal.fire({
                            title: "Failed!",
                            text: data.message,
                            icon: "error",
                        });
                    }
                });
            }
        });
    });
</script>
<script>
    (function() {
        window.requestAnimFrame = (function(callback) {
            return window.requestAnimationFrame ||
                window.webkitRequestAnimationFrame ||
                window.mozRequestAnimationFrame ||
                window.oRequestAnimationFrame ||
                window.msRequestAnimaitonFrame ||
                function(callback) {
                    window.setTimeout(callback, 1000 / 60);
                };
        })();

        var canvas = document.getElementById("sig-canvas");
        var ctx = canvas.getContext("2d");
        ctx.strokeStyle = "#222222";
        ctx.lineWidth = 4;

        var drawing = false;
        var mousePos = {
            x: 0,
            y: 0
        };
        var lastPos = mousePos;

        canvas.addEventListener("mousedown", function(e) {
            drawing = true;
            lastPos = getMousePos(canvas, e);
        }, false);

        canvas.addEventListener("mouseup", function(e) {
            drawing = false;
        }, false);

        canvas.addEventListener("mousemove", function(e) {
            mousePos = getMousePos(canvas, e);
        }, false);

        // Add touch event support for mobile
        canvas.addEventListener("touchstart", function(e) {

        }, false);

        canvas.addEventListener("touchmove", function(e) {
            var touch = e.touches[0];
            var me = new MouseEvent("mousemove", {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(me);
        }, false);

        canvas.addEventListener("touchstart", function(e) {
            mousePos = getTouchPos(canvas, e);
            var touch = e.touches[0];
            var me = new MouseEvent("mousedown", {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(me);
        }, false);

        canvas.addEventListener("touchend", function(e) {
            var me = new MouseEvent("mouseup", {});
            canvas.dispatchEvent(me);
        }, false);

        function getMousePos(canvasDom, mouseEvent) {
            var rect = canvasDom.getBoundingClientRect();
            return {
                x: mouseEvent.clientX - rect.left,
                y: mouseEvent.clientY - rect.top
            }
        }

        function getTouchPos(canvasDom, touchEvent) {
            var rect = canvasDom.getBoundingClientRect();
            return {
                x: touchEvent.touches[0].clientX - rect.left,
                y: touchEvent.touches[0].clientY - rect.top
            }
        }

        function renderCanvas() {
            if (drawing) {
                ctx.moveTo(lastPos.x, lastPos.y);
                ctx.lineTo(mousePos.x, mousePos.y);
                ctx.stroke();
                lastPos = mousePos;
            }
        }

        // Prevent scrolling when touching the canvas
        document.body.addEventListener("touchstart", function(e) {
            if (e.target == canvas) {
                e.preventDefault();
            }
        }, false);
        document.body.addEventListener("touchend", function(e) {
            if (e.target == canvas) {
                e.preventDefault();
            }
        }, false);
        document.body.addEventListener("touchmove", function(e) {
            if (e.target == canvas) {
                e.preventDefault();
            }
        }, false);

        (function drawLoop() {
            requestAnimFrame(drawLoop);
            renderCanvas();
        })();

        function clearCanvas() {
            canvas.width = canvas.width;
        }

        // Set up the UI
        var sigText = document.getElementById("sig-dataUrl");
        var sigImage = document.getElementById("sig-image");
        var clearBtn = document.getElementById("sig-clearBtn");
        var submitBtn = document.getElementById("sig-submitBtn");
        clearBtn.addEventListener("click", function(e) {
            clearCanvas();
            sigText.value = "";
            sigImage.setAttribute("src", "");
        }, false);
        submitBtn.addEventListener("click", function(e) {
            var dataUrl = canvas.toDataURL();
            sigText.value = dataUrl;
            sigImage.setAttribute("src", dataUrl);
        }, false);

    })();
</script>
@endif
</html>