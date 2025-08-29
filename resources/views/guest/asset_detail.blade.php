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
</head>

@php
use Carbon\Carbon;
use App\Models\HRIS\LokasiKerja;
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
                        <div class="card-header">
                            <div class="col">
                                <h4 class="card-title">Asset Master Detail</h4>
                            </div>
                            <div class="col-auto">
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="table-responsive">
                                        <table class="table header-border table-responsive-sm">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Fix Asset Number</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->fix_asset_number }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Fix Asset Name</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->fix_asset_name }}</td>
                                                </tr>
                                                @if ($data['fix_assets']->asset_department_id != 16)
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Asset Category</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->category_item_name }}</td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Manufacture Name</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->manufacture_name }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Merk</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->merk }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Type</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->type }}</td>
                                                </tr>
                                                @if ($data['fix_assets']->asset_department_id != 16)
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Model</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->model }}</td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Asset Department</th>
                                                    <td style="width: 70%;">{{ ConfigurationAssetDepartment::where('department_hris_id', $data['fix_assets']->asset_department_id)->first()->department_name ?? '-' }}</td>
                                                </tr>
                                                @if ($data['fix_assets']->asset_department_id == 3)
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Asset Location</th>
                                                    <td style="width: 70%;">{{ LokasiKerja::where('hris_id', $data['fix_assets']->asset_location_id)->first()->nama_lokasi ?? '-' }}</td>
                                                </tr>
                                                @if (!empty($data['fix_assets']->project_code))
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Site Name</th>
                                                    <td style="width: 70%;">{{ SAPProjectCode::where('PrjCode', $data['fix_assets']->project_code)->first()->PrjName ?? '-' }}</td>
                                                </tr>
                                                @endif
                                                @endif
                                                @if ($data['fix_assets']->asset_department_id == 16)
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Asset Location</th>
                                                    <td style="width: 70%;">{{ SAPWarehouse::where('WhsCode', $data['fix_assets']->warehouse_code)->first()->WhsName ?? '-' }}</td>
                                                </tr>
                                                @endif
                                                @if ($data['fix_assets']->asset_department_id != 16)
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Warranty Period</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->warranty_period }} <span class="badge bg-success">month</span></td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Warranty Start Date</th>
                                                    <td style="width: 70%;">{{ $warranty_start_date }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Warranty End Date</th>
                                                    <td style="width: 70%;">{{ $warranty_end_date }}</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="table-responsive">
                                        <table class="table header-border table-responsive-sm">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Inventory No</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->inventory_number }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Serial Number</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->serial_number }}</td>
                                                </tr>
                                                @if ($data['fix_assets']->asset_department_id == 3)
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Service Tag</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->service_tag }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Hostname</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->hostname }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Processor Name</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->processor_name }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">RAM</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->ram }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">OS Name</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->os_name }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">OS Version</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->os_version }}</td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Purchase Date</th>
                                                    <td style="width: 70%;">{{ $purchase_date }}</td>
                                                </tr>
                                                @if ($data['fix_assets']->asset_department_id == 16)
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Need Calibration?</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->calibration }}</td>
                                                </tr>
                                                @if ($data['fix_assets']->calibration == 'yes')
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Certificate Number</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->last_certificate_no }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Last Calibration Date</th>
                                                    <td style="width: 70%;">{{ $last_calibration_date }}</td>
                                                </tr>
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Next Calibration Date</th>
                                                    <td style="width: 70%;">{{ $next_calibration_date }}</td>
                                                </tr>
                                                @endif
                                                @endif
                                                <tr>
                                                    <th style="width: 30%;" class="text-dark">Supplier Name</th>
                                                    <td style="width: 70%;">{{ $data['fix_assets']->supplier_name }}</td>
                                                </tr>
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
</html>
