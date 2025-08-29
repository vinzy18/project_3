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
    <title>Helpdesk 3 - Medika Plaza Site Asset </title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{!! url('assets/images/25.png') !!}">
    <link href="{!! url('assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/vendor/sweetalert2/dist/sweetalert2.min.css') !!}" rel="stylesheet">
    <link href="{!! url('assets/css/style.css') !!}" rel="stylesheet">
</head>

@php
use Carbon\Carbon;
use App\Models\HRIS\LokasiKerja;
use App\Models\HRIS\MasterDepartment;
use App\Models\SAP\SAPProjectCode;
use App\Models\SAP\SAPWarehouse;
use App\Models\AssetManagement\ConfigurationAssetDepartment;

$warranty_start_date = $data['fix_assets']->warranty_start_date ? Carbon::parse($data['fix_assets']->warranty_start_date)->format('d/m/Y') : '-';
$warranty_end_date = $data['fix_assets']->warranty_end_date ? Carbon::parse($data['fix_assets']->warranty_end_date)->format('d/m/Y') : '-';

$purchase_date = $data['fix_assets']->purchase_date ? Carbon::parse($data['fix_assets']->purchase_date)->format('d/m/Y') : '-';
$last_calibration_date = $data['fix_assets']->last_calibration_date ? Carbon::parse($data['fix_assets']->last_calibration_date)->format('d/m/Y') : '-';
$next_calibration_date = $data['fix_assets']->next_calibration_date ? Carbon::parse($data['fix_assets']->next_calibration_date)->format('d/m/Y') : '-';
@endphp

<body class="vh-100">
    <div class="authincation h-100">
        <div class="p-5 h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-12">
                    <div class="card">
                        {{-- Asset & PIC Detail --}}
                        <div class="card-header">
                            <div class="col">
                                <h4 class="card-title">Asset & PIC Detail</h4>
                            </div>
                            <div class="col-auto">
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="table-responsive">
                                        <table class="table header-border table-responsive-sm">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Asset Number</th>
                                                    <td style="width: 70%;" id="asset_number">{{ $data['fix_assets']->fix_asset_number }}</td>
                                                    <input type="text" id="asset_id" hidden value="{{ $data['fix_assets']->id }}">
                                                    <input type="text" id="form_id" hidden value="{{ $data['asset_handover_pic']->form_id }}">
                                                    <input type="text" id="asset_handover_pic_id" hidden value="{{ $data['asset_handover_pic']->id }}">
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Asset Name</th>
                                                    <td style="width: 70%;" id="asset_name">{{ $data['fix_assets']->fix_asset_name }}</td>
                                                </tr>
                                                @if ($data['fix_assets']->asset_department_id != 16)
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Asset Category</th>
                                                    <td style="width: 70%;" id="asset_category_item">{{ $data['fix_assets']->category_item_name }}</td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Hostname</th>
                                                    <td style="width: 70%;" id="asset_hostname">{{ $data['fix_assets']->hostname }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="table-responsive">
                                        <table class="table header-border table-responsive-sm">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">PIC Name</th>
                                                    <td style="width: 70%;"  id="pic_name">{{ $data['pic_detail']->nama_karyawan }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">PIC NIK</th>
                                                    <td style="width: 70%;"  id="pic_nik">{{ $data['pic_detail']->nik_karyawan }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">PIC Department</th>
                                                    <td style="width: 70%;" id="pic_department">{{ MasterDepartment::where('hris_id', $data['pic_detail']->department_hris_id)->first()->nama_departemen }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">PIC Position</th>
                                                    <td style="width: 70%;" id="pic_position">{{ $data['pic_detail']->position }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Project</th>
                                                    <td style="width: 70%;" id="location">{{ $data['site_project'] }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Employee Detail --}}
                        <div class="card-header">
                            <div class="col">
                                <h4 class="card-title">Employee Information</h4>
                            </div>
                            <div class="col-auto">
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row" id="employee_detail">
                                @if ($data['pic_detail']->department_hris_id == 6)
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            <table class="table header-border table-responsive-sm">
                                                <tbody>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">Name</th>
                                                        <td style="width: 70%;" id="user_name">{{ $data['pic_detail']->nama_karyawan }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">NIK</th>
                                                        <td style="width: 70%;" id="user_nik">{{ $data['pic_detail']->nik_karyawan }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">Department</th>
                                                        <td style="width: 70%;" id="user_department">{{ MasterDepartment::where('hris_id', $data['pic_detail']->department_hris_id)->first()->nama_departemen }}</td>
                                                        <input type="text" id="user_department_id" value="{{ $data['pic_detail']->department_hris_id }}" hidden>
                                                    </tr>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">Position</th>
                                                        <td style="width: 70%;" id="user_psotion">{{ $data['pic_detail']->position }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">Contact</th>
                                                        <td style="width: 70%;" id="user_contact">{{ $data['pic_detail']->mobile_number }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @else
                                    @if ($data['asset_user_site'] && $data['asset_user_site']->status_asset == 'active')
                                        <div class="col-md-8">
                                            <div class="table-responsive">
                                                <table class="table header-border table-responsive-sm">
                                                    <tbody>
                                                        <tr>
                                                            <th style="width: 30%;" class="text-dark">Name</th>
                                                            <td style="width: 70%;" id="user_name">{{ $data['asset_user_site']->user_name }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th style="width: 30%;" class="text-dark">NIK</th>
                                                            <td style="width: 70%;" id="user_nik">{{ $data['asset_user_site']->user_nik }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th style="width: 30%;" class="text-dark">Department</th>
                                                            <td style="width: 70%;" id="user_department">{{ $data['asset_user_site']->user_department }}</td>
                                                            <input type="text" id="user_department_id" value="{{ $data['asset_user_site']->user_department_id }}" hidden>
                                                        </tr>
                                                        <tr>
                                                            <th style="width: 30%;" class="text-dark">Position</th>
                                                            <td style="width: 70%;" id="user_psotion">{{ $data['asset_user_site']->user_position }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th style="width: 30%;" class="text-dark">Contact</th>
                                                            <td style="width: 70%;" id="user_contact">{{ $data['asset_user_site']->user_contact }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-md-3 mb-2">
                                            <div class="input-group">
                                                <input type="text" name="nik" id="nik" class="form-control form-control-sm text-uppercase required" placeholder="Input your NIK">
                                                <button type="button" id="btn_search_employee" class="btn waves-effect waves-light btn-ft btn-success border-left-end btn-sm">Search NIK</button>
                                            </div>
                                        </div>
                                        <div class="col-md-2 justify-content-center d-flex mb-2">
                                            <button type="button" id="btn-save" class="btn waves-effect waves-light btn-ft btn-primary border-left-end btn-sm" hidden>Save</button>
                                        </div>
                                    @endif
                                @endif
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
    <script src="{!! url('assets/vendor/jquery/jquery.slim.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/global/global.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/moment/moment.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') !!}"></script>
    <script src="{!! url('assets/vendor/sweetalert2/dist/sweetalert2.min.js') !!}"></script>
    <script src="{!! url('assets/js/custom.min.js') !!}"></script>
    <script src="{!! url('assets/js/deznav-init.js') !!}"></script>
    <script src="{!! url('assets/js/demo.js') !!}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js"></script>


    <script>
        $(document).ready(function() {
            $('#btn_search_employee').click(function() {
                let nik = $('#nik').val();
                if (nik == '') {
                    $('#btn-save').prop('hidden', true);
                    $('#details').remove();
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "Please input your NIK!",
                        confirmButtonText: "Close",
                    });
                    return false;
                }

                $.ajax({
                    type: 'POST',
                    url: '{{ route('asset.pic.detail.find.employee') }}',
                    headers: {'x-csrf-token': "{{ csrf_token() }}" },
                    data: {
                        nik: nik
                    },
                    dataType: 'JSON',
                    beforeSend: function(){
                        $.LoadingOverlay("show");
                    },
                    success:function(data){
                        $.LoadingOverlay("hide");
                        swal.fire({
                            title: "Success!",
                            text: data.message,
                            icon: "success",
                        });
                        let emp = data.data;
                        $('#details').remove();
                        $('#employee_detail').append(`<div class="row-cols-md-8" id="details">
                                        <div class="table-responsive">
                                            <table class="table header-border table-responsive-sm">
                                                <tbody>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">Name</th>
                                                        <td style="width: 70%;" id="user_name">${emp.nama_karyawan}</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">NIK</th>
                                                        <td style="width: 70%;" id="user_nik">${emp.nik_karyawan}</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">Department</th>
                                                        <td style="width: 70%;" id="user_department">${emp.department}</td>
                                                        <input type="text" id="user_department_id" value="${emp.department_hris_id}" hidden>
                                                    </tr>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">Position</th>
                                                        <td style="width: 70%;" id="user_position">${emp.position}</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="width: 30%;" class="text-dark">Contact</th>
                                                        <td style="width: 70%;" id="user_contact">${emp.mobile_number}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>`);
                        $('#btn-save').prop('hidden', false);
                        if(!emp){
                            $('#btn-save').prop('hidden', true);
                            $('#details').empty();
                        }
                    },
                    error: function (data) {
                        $.LoadingOverlay("hide");
                        $('#details').remove();
                        $('#btn-save').prop('hidden', true);
                        swal.fire({
                            title: "Failed!",
                            text: data.responseJSON.message,
                            icon: "error",
                        });
                    }
                });
            });

            $('#btn-save').click(function() {

                if(!$('#user_nik').text()){
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "Please input your NIK!",
                        confirmButtonText: "Close",
                    });
                    return false;
                }

                Swal.fire({
                    title: "Apakah sudah benar?",
                    text: "Anda bisa mengecek kembali data anda",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Simpan"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: '{{ route('asset.pic.detail.save') }}',
                            headers: {'x-csrf-token': "{{ csrf_token() }}" },
                            data: {
                                asset_handover_pic_id: $('#asset_handover_pic_id').val(),
                                asset_id: $('#asset_id').val(),
                                asset_name: $('#asset_name').text(),
                                asset_number: $('#asset_number').text(),
                                user_nik: $('#user_nik').text(),
                                user_name: $('#user_name').text(),
                                user_department_id: $('#user_department_id').val(),
                                user_department: $('#user_department').text(),
                                user_position: $('#user_position').text(),
                                user_contact: $('#user_contact').text(),
                                location: $('#location').text(),
                                pic_nik: $('#pic_nik').text(),
                                pic_name: $('#pic_name').text(),
                            },
                            dataType: 'JSON',
                            beforeSend: function(){
                                $.LoadingOverlay("show");
                            },
                            success:function(data){
                                $.LoadingOverlay("hide");
                                Swal.fire({
                                    title: "Tersimpan!",
                                    text: "Data anda sudah tersimpan ke dalam database.",
                                    icon: "success"
                                });
                                window.location.reload();
                            }

                        })
                    }
                });
            });
        })
    </script>
</body>
</html>
