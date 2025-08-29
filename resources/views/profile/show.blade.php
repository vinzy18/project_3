@extends('backend.layout.app-master')
@section('css')
<link href="{!! url('assets/vendor/lightgallery/css/lightgallery.min.css') !!}" rel="stylesheet">
@endsection
@section('content')
<!-- row -->
<div class="row">
    <div class="col-lg-12">
        <div class="profile card card-body px-3 pt-3 pb-0">
            <div class="profile-head">
                <div class="photo-content">
                    <div class="cover-photo rounded"></div>
                </div>
                <div class="profile-info">
                    <div class="profile-photo">
                        <img src="https://hris.medikaplaza.com/upload/doc_profile/{{ $data['employee']->photo ?? url('assets/images/profile/12.png') }}"
                            class="img-fluid rounded-circle" alt="" style="width: 100px; height: 100px;">
                    </div>
                    <div class="profile-details">
                        <div class="profile-name px-3 pt-2">
                            <h4 class="text-primary mb-0">{{ $data['employee']->nama_karyawan ?? '' }}</h4>
                            <p>{{ $data['employee']->position ?? '' }} / {{ $data['employee']->department_name ?? '' }}
                            </p>
                        </div>
                        <div class="profile-email px-2 pt-2">
                            <h4 class="text-muted mb-0">
                                {{ $data['employee']->corporate_mail ?? $data['employee']->personal_email }}</h4>
                            <p>Email</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-4">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="profile-statistics">
                            <div class="text-center">
                                <div class="row">
                                    <div class="col">
                                        <h3 class="m-b-0">{{ $data['ticket_all'] }}</h3><span>Ticket Created</span>
                                    </div>
                                    <div class="col">
                                        <h3 class="m-b-0">{{ $data['ticket_close'] }}</h3><span>Ticket Close</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <div class="col">
                            <h4 class="card-title">Signature</h4>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-info btn-xs mb-2 mdi mdi-pencil" data-bs-toggle="modal"
                                data-bs-target="#modalEditSignature"> Edit Signature</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="lightgallery" class="row">
                            <a href="{{ $data['user']->user_ttd ?? '' }}"
                                data-exthumbimage="{{ $data['user']->user_ttd ?? '' }}"
                                data-src="{{ $data['user']->user_ttd ?? '' }}" class="col-sm-12 col-md-12 mb-12">
                                <img src="{{ $data['user']->user_ttd ?? '' }}" class="w-100 rounded"
                                    style="height:200px;" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-primary">Personal Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="profile-tab">
                            <div class="custom-tab-1">
                                <div class="tab-content">
                                    <div id="about-me" class="tab-pane fade active show">
                                        <div class="profile-personal-info">
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Employee No</h5>
                                                </div>
                                                <div class="col-sm-9 col-7">:
                                                    <span>{{ $data['employee']->nik_karyawan ?? '' }}</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Employee Name</h5>
                                                </div>
                                                <div class="col-sm-9 col-7">:
                                                    <span>{{ $data['employee']->nama_karyawan ?? '' }}</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Email</h5>
                                                </div>
                                                <div class="col-sm-9 col-7">:
                                                    <span>{{ $data['employee']->corporate_mail ?? $data['employee']->personal_email }}</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Division</h5>
                                                </div>
                                                <div class="col-sm-9 col-7">:
                                                    <span>{{ $data['employee']->division_name ?? '' }}</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Department </h5>
                                                </div>
                                                <div class="col-sm-9 col-7">:
                                                    <span>{{ $data['employee']->department_name ?? '' }}</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Job Position</h5>
                                                </div>
                                                <div class="col-sm-9 col-7">:
                                                    <span>{{ $data['employee']->position ?? '' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if ($data['manager'] == auth()->user()->employee_id)
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="text-primary">Asset Approval</h4>
                        </div>
                        <div class="card-body">
                            <div class="asset-tab">
                                <div class="custom-tab-1">
                                    <div class="tab-content">
                                        <div id="asset" class="tab-pane fade active show table-responsive">
                                            <table id="datatable-approval" class="display" style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th>Emp Name</th>
                                                        <th>Asset Name</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-primary">Assets</h4>
                    </div>
                    <div class="card-body">
                        <div class="asset-tab">
                            <div class="custom-tab-1">
                                <div class="tab-content">
                                    <div id="asset" class="tab-pane fade active show table-responsive">
                                        <table id="datatable" class="display" style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Asset Code</th>
                                                    <th>Asset Name</th>
                                                    <th>Hostname</th>
                                                    <th>Status</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-primary">PIC Assets</h4>
                    </div>
                    <div class="card-body">
                        <div class="asset-tab">
                            <div class="custom-tab-1">
                                <div class="tab-content">
                                    <div id="asset" class="tab-pane fade active show table-responsive">
                                        <table id="datatable-2" class="display" style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Asset Code</th>
                                                    <th>Asset Name</th>
                                                    <th>Location</th>
                                                    <th>Status</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<form action="{{ route('pengembalian.asset.ict.return_form') }}" id="return_form" method="POST">
    @csrf
    <div id="return_form_modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Pengembalian Asset</h5>
                    <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <input type="hidden" id="form_id" name="form_id">
                        <input type="hidden" id="asset_user_id" name="asset_user_id">
                        <div class="form-group mb-5">
                            <h4 class="mb-4">1. Asset Assesment</h4>
                            <h5><b>Saya menyatakkan bahwasannya asset tersebut sudah sesuai dengan asset yang dipinjamkan kepada saya, dan akan dikembalikan ke bagian IT Asset</b></h5>
                            <div class="mb-4 mb-1">
                                <label class="radio-inline  me-3"><input type="radio" name="isReturned" class="form-check-input" value="true"> Ya</label>
                                <label class="radio-inline  me-3"><input type="radio" name="isReturned" class="form-check-input" value="false"> Tidak</label>
                            </div>
                            <span>Asset yang saya terima berupa :</span>
                            <textarea name="asset_received" class="form-control" cols="30" rows="10"></textarea>
                        </div>
                        <div class="form-group mb-5">
                            <h4 class="mb-4">2. Data File Assesment</h4>
                            <h5><b>Saya menyatakkan bahwasannya tidak ada data yang saya sembunyikan ataupun saya ambil tanpa sepengetahuan dari Perusahaan, dan saya sudah menginfokan dengan sebenar benarnya mengenai lokasi dimana data di backup</b></h5>
                            <div class="mb-4 mb-1">
                                <label class="radio-inline  me-3"><input type="radio" name="isFile" value="true" class="form-check-input"> Ya</label>
                                <label class="radio-inline  me-3"><input type="radio" name="isFile" value="false" class="form-check-input"> Tidak</label>
                            </div>
                            <!-- File Table -->
                            <div class="col-md-12 mb-4">
                                <span>Data Backup Karyawan</span>
                                <div class="table-responsive">
                                    <table class="table table-bordered dtFile">
                                        <thead>
                                            <tr>
                                                <th>Nama File</th>
                                                <th>Lokasi File</th>
                                                <th style="width: 300px;">Periode File</th>
                                                <th>Size (Kb)</th>
                                                <th>Keterangan</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dynamic rows will be appended here -->
                                        </tbody>
                                    </table>
                                </div>
                                <br>
                                <button type="button" id="addRowFile" class="btn btn-primary btn-xs">
                                    Add a line
                                </button>
                                </br>
                            </div>
                            <!-- App Table -->
                            <div class="col-md-12 mb-3">
                                <span>User Aplikasi yang dimiliki</span>
                                <div class="table-responsive">
                                    <table class="table table-bordered dtApp">
                                        <thead>
                                            <tr>
                                                <th>Nama Aplikasi</th>
                                                <th>User</th>
                                                <th>Password</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dynamic rows will be appended here -->
                                        </tbody>
                                    </table>
                                </div>
                                <br>
                                <button type="button" id="addRowApp" class="btn btn-primary btn-xs">
                                    Add a line
                                </button>
                                </br>
                            </div>
                        </div>
                        <div class="form-group mb-5">
                            <h4 class="mb-4">3. Sangsi</h4>
                            <h5><b>Saya bersedia jika ternyata ada data yang saya ambil ataupun saya sembunyikan tanpa sepengetahuan dari perusahaan saya siap untuk dikenakan konsekuensi yang diberikan oleh perusahaan</b></h5>
                            <div class="mb-4 mb-1">
                                <label class="radio-inline  me-3"><input type="radio" name="isConsequence" value="true" class="form-check-input"> Ya</label>
                                <label class="radio-inline  me-3"><input type="radio" name="isConsequence" value="false" class="form-check-input"> Tidak</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="button_save" class="btn btn-primary">Submit</button>
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div id="modalEditSignature" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Signature</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <strong>Signature Type <span class="text-danger">*</span></strong>
                    <select id="type_sign" name="type_sign" class="form-control required" placeholder="Signature Type">
                        <option value="canvas">Draw a Signature</option>
                        <option value="upload">Upload Signature</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="canvas-block" style="display:none;">
                        <strong>Sign Here <span class="text-danger">*</span></strong><br>
                    </label>
                    <div class="row justify-content-center">
                        <div class="col-md-7 canvas-block" style="display:none;">
                            <canvas id="sig-canvas" class="sig-canvas" style="background-color: #F1F1F1" width="470"
                                height="350">
                                Get a better browser, bro.
                            </canvas>
                        </div>
                        <div class="col-md-5 text-center">
                            <img id="sig-image" src="" alt="Your signature will go here!" style="width: 350px;"
                                class="sig-canvas" />
                        </div>
                    </div>
                </div>
                <div class="form-group canvas-block" style="display:none;">
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-primary btn-sm btn-square" id="sig-submitBtn">Capture</button>
                            <button class="btn btn-dark btn-sm btn-square" id="sig-clearBtn">Clear
                                Signature</button>
                        </div>
                    </div>
                </div>
                <div class="form-group file-block" style="display:none;">
                    <input type="file" id="file_signature" class="form-control" name="file_signature"
                        placeholder="Data URL for your signature will go here!" accept=".jpg,.gif,.png">
                </div>
                <div class="form-group">
                    <input type="hidden" id="sig-dataUrl" class="form-control"
                        placeholder="Data URL for your signature will go here!">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success btn-sm btn-square" id="btn_save">Save Signature</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
@parent
<script src="{!! url('assets/vendor/lightgallery/js/lightgallery-all.min.js') !!}"></script>
<script>
        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('profile.asset.data') }}",
            columns: [
                { data: 'no' },
                { data: 'asset_code' },
                { data: 'asset_name' },
                { data: 'hostname' },
                { data: 'status' },
                { data: 'action', orderable: false, searchable: false },
                // Add more columns if needed
            ]
        });

        var table2 = $('#datatable-2').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('profile.asset.pic.data') }}",
            columns: [
                { data: 'no' },
                { data: 'asset_code' },
                { data: 'asset_name' },
                { data: 'location' },
                { data: 'status' },
                { data: 'action', orderable: false, searchable: false },
                // Add more columns if needed
            ]
        });

        var tableApproval = $('#datatable-approval').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('pengembalian.asset.ict.approval.manager.data') }}",
            columns: [
                { data: 'action', orderable: false, searchable: false },
                { data: 'emp_name' },
                { data: 'asset_name' },
                { data: 'status' },
                // Add more columns if needed
            ]
        });

$('#lightgallery').lightGallery({
    loop: true,
    thumbnail: true,
    exThumbImage: 'data-exthumbimage'
});

document.getElementById('file_signature').addEventListener('change', function() {
    const file = this.files[0];

    document.getElementById('sig-dataUrl').value = '';
    document.getElementById("sig-image").setAttribute("src", "")
    if (file) {
        const reader = new FileReader();

        reader.onload = function(event) {
            const base64String = event.target.result;
            document.getElementById('sig-dataUrl').value = base64String;
            document.getElementById("sig-image").setAttribute("src", base64String)
        };

        reader.readAsDataURL(file);
    }
});

$('#type_sign').change(function() {
    let sign_type = $('#type_sign').val();
    if (sign_type == 'canvas') {
        $('.canvas-block').show();
        $('.file-block').hide();
    } else if (sign_type == 'upload') {
        $('.canvas-block').hide();
        $('.file-block').show();
    } else {
        $('.canvas-block').hide();
        $('.file-block').hide();
    }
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
    sigText.value = "{{ $data['user']->user_ttd ?? '' }}";
    sigImage.setAttribute("src", "{{ $data['user']->user_ttd ?? '' }}");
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
<script>
$('#addRowFile').on('click', function() {
    var fileId = new Date().getTime();

    var newRow = `
    <tr id="file-${fileId}">
        <td>
            <input type="text" name="file_name[]" id="file_name" class="form-control" placeholder="File Name" style="background-color: #e9ecef;">
        </td>
        <td>
            <input type="text" name="file_loc[]" id="file_loc" class="form-control" placeholder="File Loc" style="background-color: #e9ecef;">
        </td>
        <td>
            <div class="row">
                <div class="col-6">
                    <input type="date" name="start_period[]" id="file_period" class="form-control" placeholder="File Period" style="background-color: #e9ecef;">
                </div>
                <div class="col-6">
                    <input type="date" name="end_period[]" id="file_period" class="form-control" placeholder="File Period" style="background-color: #e9ecef;">
                </div>
            </div>
        </td>
        <td>
            <input type="number" name="file_size[]" id="file_size" class="form-control" placeholder="File Size" style="background-color: #e9ecef;"/>
        <td>
            <textarea name="description[]" id="description" class="form-control" placeholder="Remark"></textarea>
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-xs" style="font-size: 12px; padding: 5px 10px;" onclick="removeAssetRow(${fileId})"><span class="mdi mdi-delete"></span></button>
        </td>
    </tr>`;

    $('.dtFile tbody').append(newRow);

    window.removeAssetRow = function(fileId) {
        $('#file-' + fileId).remove();
    };
});

$('#addRowApp').on('click', function() {
    var appId = new Date().getTime();

    var newRow = `
    <tr id="app-${appId}">
        <td>
            <input type="text" name="app_name[]" id="app_name" class="form-control" placeholder="App Name" style="background-color: #e9ecef;">
        </td>
        <td>
            <input type="text" name="username[]" id="username" class="form-control" placeholder="Username" style="background-color: #e9ecef;">
        </td>
        <td>
            <input type="text" name="password[]" id="password" class="form-control" placeholder="Password" style="background-color: #e9ecef;">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-xs" style="font-size: 12px; padding: 5px 10px;" onclick="removeAssetRow(${appId})"><span class="mdi mdi-delete"></span></button>
        </td>
    </tr>`;

    $('.dtApp tbody').append(newRow);

    window.removeAssetRow = function(appId) {
        $('#app-' + appId).remove();
    };
});

$('#addRowFile').on('click', function() {
    var fileId = new Date().getTime();

    var newRow = `
    <tr id="file-${fileId}">
        <td>
            <input type="text" name="file_name[]" id="file_name" class="form-control" placeholder="File Name" style="background-color: #e9ecef;">
        </td>
        <td>
            <input type="text" name="file_loc[]" id="file_loc" class="form-control" placeholder="File Loc" style="background-color: #e9ecef;">
        </td>
        <td>
            <div class="row">
                <div class="col-6">
                    <input type="date" name="start_period[]" id="file_period" class="form-control" placeholder="File Period" style="background-color: #e9ecef;">
                </div>
                <div class="col-6">
                    <input type="date" name="end_period[]" id="file_period" class="form-control" placeholder="File Period" style="background-color: #e9ecef;">
                </div>
            </div>
        </td>
        <td>
            <input type="number" name="file_size[]" id="file_size" class="form-control" placeholder="File Size" style="background-color: #e9ecef;"/>
        <td>
            <textarea name="description[]" id="description" class="form-control" placeholder="Remark"></textarea>
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-xs" style="font-size: 12px; padding: 5px 10px;" onclick="removeAssetRow(${fileId})"><span class="mdi mdi-delete"></span></button>
        </td>
    </tr>`;

    $('.dtFile tbody').append(newRow);

    window.removeAssetRow = function(fileId) {
        $('#file-' + fileId).remove();
    };
});

$('#addRowApp').on('click', function() {
    var appId = new Date().getTime();

    var newRow = `
    <tr id="app-${appId}">
        <td>
            <input type="text" name="app_name[]" id="app_name" class="form-control" placeholder="App Name" style="background-color: #e9ecef;">
        </td>
        <td>
            <input type="text" name="username[]" id="username" class="form-control" placeholder="Username" style="background-color: #e9ecef;">
        </td>
        <td>
            <input type="text" name="password[]" id="password" class="form-control" placeholder="Password" style="background-color: #e9ecef;">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-xs" style="font-size: 12px; padding: 5px 10px;" onclick="removeAssetRow(${appId})"><span class="mdi mdi-delete"></span></button>
        </td>
    </tr>`;

    $('.dtApp tbody').append(newRow);

    window.removeAssetRow = function(appId) {
        $('#app-' + appId).remove();
    };
});

$('#btn_save').click(function() {
    let type_sign = $('#type_sign').val();
    let sign_url = $('#sig-dataUrl').val();
    if (type_sign == '') {
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please select signature type first!",
            confirmButtonText: "Close",
        });

        return false;
    }
    if (sign_url == '') {
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please draw or select sign first!",
            confirmButtonText: "Close",
        });

        return false;
    }
    $('#modalEditSignature').modal('hide');
    Swal.fire({
        title: 'Are you sure to replace signature?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ok',
        showLoaderOnConfirm: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                url: "{{ route('profile.update') }}",
                method: "PATCH",
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                data: {
                    sign_url: sign_url,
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
                            }, 500);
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

$('#datatable').on('click', '.btn_approve', function() {
    var id = $(this).data('id');
    var form_number = $(this).data('form');

    Swal.fire({
        title: 'Are you sure want to approve Handover Form Number ' + form_number + '?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ok',
        showLoaderOnConfirm: true,
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('penyerahan.asset.ict.approve') }}",
                method: "POST",
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: id,
                    user_type: 'user',
                },
                dataType: "json",
                beforeSend :function() {
                    Swal.fire('Please wait')
                    Swal.showLoading()
                },
                success:function(res)
                {
                    swal.fire({
                        title: "Success!",
                        text: res.message,
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false,
                    });
                    table.ajax.reload();
                },
                error:function(res)
                {
                    swal.fire({
                        title: "Failed!",
                        text: res.responseJSON.error,
                        icon: "error",
                    });
                }
            });
        }
    })
});

$('#datatable-2').on('click', '.btn_approve_pic', function() {
    var id = $(this).data('id');
    var form_number = $(this).data('form');

    Swal.fire({
        title: 'Are you sure want to approve Handover Form Number ' + form_number + '?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ok',
        showLoaderOnConfirm: true,
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('penyerahan.asset.ict.approve') }}",
                method: "POST",
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: id,
                    user_type: 'user',
                },
                dataType: "json",
                beforeSend :function() {
                    Swal.fire('Please wait')
                    Swal.showLoading()
                },
                success:function(res)
                {
                    swal.fire({
                        title: "Success!",
                        text: res.message,
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false,
                    });
                    table.ajax.reload();
                    table2.ajax.reload();
                },
                error:function(res)
                {
                    swal.fire({
                        title: "Failed!",
                        text: res.responseJSON.error,
                        icon: "error",
                    });
                }
            });
        }
    })
});

$('#datatable').on('click', '.btn_return', function() {

    var form_id = $(this).data('id');
    var asset_user = $(this).data('asset_user');

    $('#form_id').val(form_id);
    $('#asset_user_id').val(asset_user);

    $('#return_form_modal').modal('toggle');
    // var id = $(this).data('id');

    // Swal.fire({
    //     title: 'Are you sure want to return asset ID ' + id + '?',
    //     icon: 'question',
    //     showCancelButton: true,
    //     confirmButtonText: 'Ok',
    //     showLoaderOnConfirm: true,
    // }).then((result) => {
    //     if (result.isConfirmed) {
    //         $.ajax({
    //             url: "{{ route('pengembalian.asset.ict.approve') }}",
    //             method: "POST",
    //             headers: {'x-csrf-token': "{{ csrf_token() }}" },
    //             data: {
    //                 id: id,
    //                 user_type: 'user',
    //             },
    //             dataType: "json",
    //             beforeSend :function() {
    //                 Swal.fire('Please wait')
    //                 Swal.showLoading()
    //             },
    //             success:function(res)
    //             {
    //                 swal.fire({
    //                     title: "Success!",
    //                     text: res.message,
    //                     icon: "success",
    //                     timer: 2000,
    //                     showConfirmButton: false,
    //                 });
    //                 table.ajax.reload();
    //             },
    //             error:function(res)
    //             {
    //                 swal.fire({
    //                     title: "Failed!",
    //                     text: res.responseJSON.error,
    //                     icon: "error",
    //                 });
    //             }
    //         });
    //     }
    // })
});

$('#datatable-2').on('click', '.btn_return', function() {

    var form_id = $(this).data('id');
    var asset_user = $(this).data('asset_user');

    $('#form_id').val(form_id);
    $('#asset_user_id').val(asset_user);

    $('#return_form_modal').modal('toggle');
});

$('#datatable-approval').on('click', '.btn_approve', function() {
    var id = $(this).data('id');
    var form_number = $(this).data('form');

    Swal.fire({
        title: 'Are you sure want to return asset with Form Number ' + form_number + '?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ok',
        showLoaderOnConfirm: true,
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('pengembalian.asset.ict.approve') }}",
                method: "POST",
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: id,
                    user_type: 'manager',
                },
                dataType: "json",
                beforeSend :function() {
                    Swal.fire('Please wait')
                    Swal.showLoading()
                },
                success:function(res)
                {
                    swal.fire({
                        title: "Success!",
                        text: res.message,
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false,
                    });
                    tableApproval.ajax.reload();
                    table.ajax.reload();
                },
                error:function(res)
                {
                    swal.fire({
                        title: "Failed!",
                        text: res.responseJSON.error,
                        icon: "error",
                    });
                }
            });
        }
    })
});

$('#return_form').on('submit', function (e) {
    const isReturned = $('input[name="isReturned"]:checked').val();
    const isFile = $('input[name="isFile"]:checked').val();
    const isConsequence = $('input[name="isConsequence"]:checked').val();

    if (isReturned !== 'true' || isFile !== 'true' || isConsequence !== 'true') {
        e.preventDefault();
        Swal.fire({
            title: "Invalid data",
            icon: "error",
            text: "You have to agree to all consents given",
            confirmButtonText: "Close",
        });
    }
})
</script>
@endsection

