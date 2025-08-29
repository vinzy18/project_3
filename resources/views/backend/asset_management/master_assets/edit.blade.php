@extends('backend.layout.app-master')
@section('css')
<!-- Material date picker -->
<link href="{!! url('assets/vendor/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') !!}" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link href="{!! url('assets/vendor/fileinput/fileinput.min.css') !!}" rel="stylesheet">
$attachments = $data['attachments'];
@endsection
@section('content')
<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
            @can('access_master_assets')
                <a href="{{ route('master.assets.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
            @endcan
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('master.assets.print_qrcode', $data['fix_assets']->id) }}" target="_blank" class="btn btn-primary btn-xs mdi mdi-printer"> Print QR Code</a>
            <button type="button" id="button_save" class="btn btn-info btn-xs mdi mdi-content-save"> Save</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Edit Assets - {{ $data['fix_assets']->fix_asset_number }}</h4>
                </div>
                <div class="col-auto">
                    <div id="status_asset_label">
                        @if ($data['fix_assets']->asset_status == 'used')
                            <span class="badge bg-warning">Used</span>
                        @elseif ($data['fix_assets']->asset_status == 'available')
                            <span class="badge bg-success">Available</span>
                        @elseif ($data['fix_assets']->asset_status == 'destroy')
                            <span class="badge bg-danger">Destroyed</span>
                        @endif

                        @if ($data['fix_assets']->asset_condition == 'new')
                            <span class="badge bg-success">New</span>
                        @elseif ($data['fix_assets']->asset_condition == 'destroy')
                            <span class="badge bg-danger">Destroyed</span>
                        @elseif ($data['fix_assets']->asset_condition == 'sold')
                            <span class="badge bg-danger">Sold</span>
                        @else
                            <span class="badge bg-warning">{{ $data['fix_assets']->asset_condition }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if (count($errors) > 0)
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($message = Session::get('error'))
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                        <ul>
                            <li>{{ $message }}</li>
                        </ul>
                    </div>
                @endif

                <form action="{{ route('master.assets.update') }}" id="form_assets" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 col-xs-12 mb-3">
                            <fieldset class="form-group border p-3">
                                <h4 class="text-primary mb-2">Asset Data:</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Fix Asset Number <span class="text-danger">*</span></strong>
                                            <input type="text" name="fix_asset_number" id="fix_asset_number" class="form-control form-control-sm required" placeholder="Fix Asset Number" value="{{ $data['fix_assets']->fix_asset_number }}" readonly>
                                            <input type="hidden" name="id" id="id" class="form-control required" value="{{ $data['fix_assets']->id }}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <strong>Fix Asset Name <span class="text-danger">*</span></strong>
                                            <input type="text" name="fix_asset_name" id="fix_asset_name" class="form-control form-control-sm required" placeholder="Fix Asset Name" value="{{ $data['fix_assets']->fix_asset_name }}" >
                                        </div>
                                        @if ($data['fix_assets']->asset_department_id != 16)
                                        <div class="form-group">
                                            <strong>Asset Category <span class="text-danger">*</span></strong>
                                            <input type="text" name="category_item_name" id="category_item_name" class="form-control form-control-sm required" placeholder="Catgory Item" value="{{ $data['fix_assets']->category_item_name }}">
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <strong>Manufacture Name <span class="text-danger">*</span></strong>
                                            <input type="text" name="manufacture_name" id="manufacture_name" class="form-control form-control-sm required" placeholder="Manufacture Name" value="{{ $data['fix_assets']->manufacture_name }}">
                                        </div>
                                        <div class="form-group">
                                            <strong>Merk <span class="text-danger">*</span></strong>
                                            <input type="text" name="merk" id="merk" class="form-control form-control-sm required" placeholder="Merk" value="{{ $data['fix_assets']->merk }}">
                                        </div>
                                        <div class="form-group">
                                            <strong>Type <span class="text-danger">*</span></strong>
                                            <input type="text" name="type" id="type" class="form-control form-control-sm required" placeholder="Type" value="{{ $data['fix_assets']->type }}">
                                        </div>
                                        @if ($data['fix_assets']->asset_department_id != 16)
                                        <div class="form-group">
                                            <strong>Model <span class="text-danger">*</span></strong>
                                            <input type="text" name="model" id="model" class="form-control form-control-sm required" placeholder="Model" value="{{ $data['fix_assets']->model }}">
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <strong>Asset Department <span class="text-danger">*</span></strong>
                                            <select name="asset_department_id" id="asset_department_id" class="form-control form-control-sm required">
                                                <option value="">Asset Department</option>
                                                @foreach($data['department'] as $row)
                                                    <option value="{{$row->department_hris_id}}" {{ $data['fix_assets']->asset_department_id == $row->department_hris_id ? 'selected' : '' }}>{{ $row->department_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @if ($data['fix_assets']->asset_department_id == 3)
                                        <div class="form-group">
                                            <strong>Asset Location <span class="text-danger">*</span></strong>
                                            <select name="asset_location_id" id="asset_location_id" class="form-control form-control-sm required">
                                                <option value="">Asset Location</option>
                                                @foreach($data['location'] as $row)
                                                    <option value="{{$row->hris_id}}" {{ $data['fix_assets']->asset_location_id == $row->hris_id ? 'selected' : '' }}>{{ $row->nama_lokasi }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group" id="site_select" style="display: none;">
                                            <strong>Site Name <span class="text-danger">*</span></strong>
                                            <select name="project_code" id="project_code" style="display: none;" class="form-control form-control-sm required"  data-live-search="true" data-size="10">
                                                <option value="">Site Name</option>
                                                @foreach($data['project'] as $row)
                                                    <option value="{{$row->PrjCode}}" {{ $data['fix_assets']->project_code == $row->PrjCode ? 'selected' : '' }}>{{ $row->PrjName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @endif
                                        @if ($data['fix_assets']->asset_department_id == 16)
                                        <div class="form-group">
                                            <strong>Asset Location <span class="text-danger">*</span></strong>
                                            <select name="asset_location_id" id="asset_location_id" class="form-control form-control-sm required" data-live-search="true" data-size="10">
                                                <option value="">Asset Location</option>
                                                @foreach($data['warehouse'] as $row)
                                                    <option value="{{$row->WhsCode}}" {{ $data['fix_assets']->warehouse_code == $row->WhsCode ? 'selected' : '' }}>{{ $row->WhsName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <strong>Warranty Period</strong>
                                            <select name="warranty_period" id="warranty_period" class="form-control form-control-sm">
                                                <option value="">Warranty Period</option>
                                                <option value="3" {{ $data['fix_assets']->warranty_period == '3' ? 'selected' : '' }}>3 Month</option>
                                                <option value="6" {{ $data['fix_assets']->warranty_period == '6' ? 'selected' : '' }}>6 Month</option>
                                                <option value="12" {{ $data['fix_assets']->warranty_period == '12' ? 'selected' : '' }}>1 Year</option>
                                                <option value="24" {{ $data['fix_assets']->warranty_period == '24' ? 'selected' : '' }}>2 Year</option>
                                                <option value="36" {{ $data['fix_assets']->warranty_period == '36' ? 'selected' : '' }}>3 Year</option>
                                                <option value="60" {{ $data['fix_assets']->warranty_period == '60' ? 'selected' : '' }}>5 Year</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <strong>Warranty Start Date</strong>
                                            <input type="text" name="warranty_start_date" id="warranty_start_date" class="form-control form-control-sm tanggal" placeholder="Warranty Start Date" value="{{ $data['fix_assets']->warranty_start_date }}">
                                        </div>
                                        <div class="form-group">
                                            <strong>Warranty End Date</strong>
                                            <input type="text" name="warranty_end_date" id="warranty_end_date" class="form-control form-control-sm tanggal" placeholder="Warranty End Date" value="{{ $data['fix_assets']->warranty_end_date }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Inventory No <span class="text-danger">*</span></strong>
                                            <div class="input-group">
                                                <input type="text" name="inventory_number" id="inventory_number" class="form-control form-control-sm required" placeholder="Inventory No" value="{{ $data['fix_assets']->inventory_number }}">
                                                <button type="button" id="btn_inv_item" class="btn waves-effect waves-light btn-ft btn-success border-left-end btn-sm">Search Inventory Number</button>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <strong>Serial Number <span class="text-danger">*</span></strong>
                                            <div class="input-group">
                                                <input type="text" name="serial_number" id="serial_number" class="form-control form-control-sm required" placeholder="Serial Number" value="{{ $data['fix_assets']->serial_number }}">
                                                @if (!empty($data['fix_assets']->serial_number))
                                                <button type="button" id="btn_send_sap" class="btn waves-effect waves-light btn-ft btn-success border-left-end btn-sm">Send Data SN & Inventory No to SAP</button>
                                                @endif
                                            </div>
                                        </div>
                                        @if ($data['fix_assets']->asset_department_id == 3)
                                        <div class="form-group">
                                            <strong>Service Tag <span class="text-danger">*</span></strong>
                                            <div class="input-group">
                                                <input type="text" name="service_tag" id="service_tag" class="form-control form-control-sm required" placeholder="Service Tag" value="{{ $data['fix_assets']->service_tag }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <strong>Hostname <span class="text-danger">*</span></strong>
                                            <div class="input-group">
                                                <input type="text" name="hostname" id="hostname" class="form-control form-control-sm text-uppercase required" placeholder="Hostname" value="{{ $data['fix_assets']->hostname }}">
                                                <button type="button" id="btn_lansweeper" class="btn waves-effect waves-light btn-ft btn-success border-left-end btn-sm">Find LAN Sweeper Data</button>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <strong>Processor Name</strong>
                                            <input type="text" name="processor_name" id="processor_name" class="form-control form-control-sm" placeholder="Processor Name" value="{{ $data['fix_assets']->processor_name }}">
                                        </div>
                                        <div class="form-group">
                                            <strong>RAM</strong>
                                            <input type="text" name="ram" id="ram" class="form-control form-control-sm" placeholder="RAM" value="{{ $data['fix_assets']->ram }}">
                                        </div>
                                        <div class="form-group">
                                            <strong>OS Name</strong>
                                            <input type="text" name="os_name" id="os_name" class="form-control form-control-sm" placeholder="OS Name" value="{{ $data['fix_assets']->os_name }}">
                                        </div>
                                        <div class="form-group">
                                            <strong>OS Version</strong>
                                            <input type="text" name="os_version" id="os_version" class="form-control form-control-sm" placeholder="OS Version" value="{{ $data['fix_assets']->os_version }}">
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <strong>Purchase Date</strong>
                                            <input type="text" name="purchase_date" id="purchase_date" class="form-control form-control-sm tanggal" placeholder="Purchase Date" value="{{ $data['fix_assets']->purchase_date }}">
                                        </div>
                                        @if ($data['fix_assets']->asset_department_id == 16)
                                        <div class="form-group">
                                            <strong>Need Calibration?</strong>
                                            <select name="calibration" id="calibration" class="form-control form-control-sm">
                                                <option value="">Need Calibration</option>
                                                <option value="yes" {{ $data['fix_assets']->calibration == 'yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="no" {{ $data['fix_assets']->calibration == 'no' ? 'selected' : '' }}>No</option>
                                            </select>
                                        </div>
                                        @if ($data['fix_assets']->calibration == 'yes')
                                        <div class="form-group calibration_date">
                                            <strong>Last Calibration Date</strong>
                                            <input type="text" name="last_calibration_date" id="last_calibration_date" class="form-control form-control-sm tanggal" placeholder="Last Calibration Date" value="{{ $data['fix_assets']->last_calibration_date }}">
                                        </div>
                                        <div class="form-group calibration_date">
                                            <strong>Next Calibration Date</strong>
                                            <input type="text" name="next_calibration_date" id="next_calibration_date" class="form-control form-control-sm tanggal" placeholder="Next Calibration Date" value="{{ $data['fix_assets']->next_calibration_date }}">
                                        </div>
                                        <div class="form-group calibration_date">
                                            <strong>Certificate Number</strong>
                                            <input type="text" name="last_certificate_no" id="last_certificate_no" class="form-control form-control-sm" placeholder="Calibration Number" value="{{ $data['fix_assets']->last_certificate_no }}">
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <strong>Supplier Name</strong>
                                            <input type="text" name="supplier_name" id="supplier_name" class="form-control form-control-sm" placeholder="Supplier Name" value="{{ $data['fix_assets']->supplier_name }}">
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <strong>Attachment</strong>
                                            <div class="verify-sub-box">
                                                <!-- File input for new uploads -->
                                                <div class="file-loading">
                                                    <input id="multiplefileupload" type="file" accept=".jpg,.gif,.png" name="attachment[]" multiple>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@include('backend/asset_management/master_assets/tab_detail')
<div id="modal_item" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Item Master</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="datatable_item" class="display table table-auto table-hover dtAlat">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Item Code</th>
                                <th style="width: 350px;">Item Name</th>
                                {{-- <th>Min/Max Stock</th> --}}
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div id="modal_tracking_asset" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input data Tracking</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<!-- Material color picker -->
<script src="{!! url('assets/vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') !!}"></script>
<script src="{!! url('assets/vendor/fileinput/fileinput.min.js') !!}"></script>
@parent
<script>
    function list_item(params, item_type=null) {
        $.ajax({
            url: "{{ route('inventory.transfer.temp.search.item') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            data:{
                item_type: item_type
            },
            dataType: "json",
            cache: false,
            beforeSend: function(){
                LoadingOverlay.show();
            },
            success:function(data){
                LoadingOverlay.hide();
                if (params == 'acc') {
                    table_item2(data);
                } else {
                    table_item(data);
                }
            },
            error: function (data) {
                LoadingOverlay.hide();
                alert("error get data tools or data not found");
            }
        });
    }

    function table_item(myData = {action: '', kode_item: '', item_name:'', min_max_stock:'', stock:''}) {
        $(".dtAlat").DataTable().clear().destroy();
        $('.dtAlat').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [
                { data: 'action' },
                { data: 'kode_item' },
                { data: 'item_name' },
                // { data: 'min_max_stock', class:'text-center' },
            ],
            orderCellsTop: true,
            order: [[ 2, 'asc' ]],
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            columnDefs: [
                {
                    targets: 0, // First column index
                    orderable: false, // Disable sorting
                    checkboxes: false, // Remove checkbox column
                    width: 20
                }
            ],
        });
    }

    function table_item2(myData = {action: '', kode_item: '', item_name:'', min_max_stock:'', stock:''}) {
        $(".dtAlat").DataTable().clear().destroy();
        $('.dtAlat').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [
                { data: 'action2' },
                { data: 'kode_item' },
                { data: 'item_name' },
                // { data: 'min_max_stock', class:'text-center' },
            ],
            orderCellsTop: true,
            order: [[ 2, 'asc' ]],
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            columnDefs: [
                {
                    targets: 0, // First column index
                    orderable: false, // Disable sorting
                    checkboxes: false, // Remove checkbox column
                    width: 20
                }
            ],
        });
    }
</script>
<script>
    $(document).ready(function() {
        $('#calibration').trigger('change');
        $('.tanggal').bootstrapMaterialDatePicker({
            weekStart:0,
            time: false
        });

        $('#btn_inv_item').click(function(){
            list_item(null, 'assets');
            $('#modal_item').modal('toggle');
        });
        $('.dtAlat').on('click', '.btn_add', function() {
            let kode_item = $(this).data('kode_item');
            $('#inventory_number').val(kode_item);
            $('#inventory_number').prop('readonly', true);
            $('#modal_item').modal('hide');
        });

        $('#btn_send_sap').click(function() {
            let fix_asset_number = $('#fix_asset_number').val();
            let serial_number = $('#serial_number').val();
            let inventory_number = $('#inventory_number').val();

            if (serial_number == '' && inventory_number == '') {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Please input Inventory Number or Serial Number!",
                    confirmButtonText: "Close",
                });
                return false;
            }

            $.ajax({
                type: 'POST',
                url: '{{ route('master.assets.send_data_to_sap') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    fix_asset_number: fix_asset_number,
                    serial_number: serial_number,
                    inventory_number: inventory_number,
                },
                dataType: 'JSON',
                beforeSend: function(){
                    LoadingOverlay.show();
                },
                success:function(data){
                    LoadingOverlay.hide();
                    swal.fire({
                        title: "Success!",
                        text: data.message,
                        icon: "success",
                    });
                },
                error: function (data) {
                    LoadingOverlay.hide();
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
        });

        @can('assets_master_ict')
        $('#btn_lansweeper').click(function() {
            let service_tag = $('#service_tag').val();
            let hostname = $('#hostname').val();

            if (service_tag == '' && hostname == '') {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Please input Service Tag or Hostname!",
                    confirmButtonText: "Close",
                });
                return false;
            }

            $.ajax({
                type: 'POST',
                url: '{{ route('master.assets.find_lan_sweeper') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    service_tag: service_tag,
                    hostname: hostname,
                },
                dataType: 'JSON',
                beforeSend: function(){
                    LoadingOverlay.show();
                },
                success:function(data){
                    LoadingOverlay.hide();
                    swal.fire({
                        title: "Success!",
                        text: data.message,
                        icon: "success",
                    });
                    $('#manufacture_name').val(data.data.manufacture)
                    $('#merk').val(data.data.manufacture)
                    $('#type').val(data.data.model)
                    $('#model').val(data.data.model)
                    $('#service_tag').val(data.data.serial_number)
                    $('#hostname').val(data.data.hostname)
                    $('#processor_name').val(data.data.processor_name)
                    $('#ram').val(data.data.ram)
                    $('#os_name').val(data.data.os_name)
                    $('#os_version').val(data.data.os_version)
                    $('#purchase_date').val(data.data.purchase_date)
                    $('#warranty_end_date').val(data.data.warranty_date)
                },
                error: function (data) {
                    LoadingOverlay.hide();
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
        });
        @endcan

        $('#btn_search_item').click(function(){
            list_item('acc');
            $('#modal_item').modal('toggle');
        });
        $('.dtAlat').on('click', '.btn_add2', function() {
            let item_id = $(this).data('id');
            let item_name = $(this).data('item_name');

            $.ajax({
                type: 'POST',
                url: '{{ route('master.assets.add_acc') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    item_id: item_id,
                    asset_id: "{{ $data['fix_assets']->id }}",
                },
                dataType: 'JSON',
                success:function(data){
                    table_acc.ajax.reload();
                },
                error: function (data) {
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
        });

        @if($data['fix_assets']->asset_location_id == 4)
        $('#site_select').show();
        @else
        $('#site_select').hide();
        @endif

        $('#asset_location_id').change(function(){
            var asset_location_id = $('#asset_location_id').val();
            $('#site_select').hide();
            if (asset_location_id == 4) {
                $('#site_select').show();
            }
        });

        $('#calibration').change(function(){
            var calibration = $('#calibration').val();
            $('.calibration_date').hide();
            if (calibration == 'yes') {
                $('.calibration_date').show();
            }
        });

        var table_acc = $('#datatable-acc').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('master.assets.acc_data') }}",
                data: function (d) {
                    d.asset_id = `{{ $data['fix_assets']->id }}`;
                }
            },
            columns: [
                { data: 'action', orderable: false, searchable: false, class:'text-center' },
                { data: 'item_code' },
                { data: 'item_name' },
                { data: 'qty', class:'text-center' },
            ]
        });

        $('#datatable-acc').on('change', '.input_qty', function() {
            let acc_id = $(this).data('id');
            if ($(this).val() < 1) {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Qty cannot be less than 1!",
                    confirmButtonText: "Close",
                });
                table_acc.ajax.reload();
                return false;
            }

            $.ajax({
                type: 'POST',
                url: '{{ route('master.assets.update_acc') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: acc_id,
                    type_update: 'qty',
                    qty: $(this).val(),
                },
                dataType: 'JSON',
                success:function(data){
                    table_acc.ajax.reload();
                },
                error: function (data) {
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
        });

        $('#datatable-acc').on('click', '.btn_remove', function() {
            let acc_id = $(this).data('id');

            $.ajax({
                type: 'DELETE',
                url: '{{ route('master.assets.remove_acc') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: acc_id,
                },
                dataType: 'JSON',
                success:function(data){
                    table_acc.ajax.reload();
                },
                error: function (data) {
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
        });

        $('#button_save').click(function() {
            event.preventDefault();
            var error = false;
			$('#form_assets').find('input.required, textarea.required').each(function(){
				if ($(this).val() === '') {
					error = true;
					return false;
				}
			});
			if (error == true) {
				$('#form_assets').find('input.required, textarea.required').each(function() {
					$(this).css("border-color", "red");
					$('#form_assets').find('.form-group .required').css("border", "1px solid red");
				});
				Swal.fire({
					title: "Error!",
					icon: "error",
					text: "Please complete this form!",
					confirmButtonText: "Close",
				});

                return false;
            }

            if (table_acc.rows().count() > 0) {
                $('#form_assets').submit();
            } else {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "No items in the table!",
                    confirmButtonText: "Close",
                });
            }
        });

        $('#btn_tracking_asset').click(function(){
            $('#modal_tracking_asset').modal('toggle');
        });

        $("#multiplefileupload").fileinput({
            'theme': 'fa',
            'uploadUrl': '#',
            showRemove: false,
            showUpload: false,
            showZoom: true,
            showCaption: false,
            browseClass: "btn btn-danger",
            browseLabel: "",
            browseIcon: "<i class='fa fa-plus'></i>",
            overwriteInitial: false,
            initialPreviewAsData: true,
            fileActionSettings :{
                showUpload: false,
                showZoom: false,
                removeIcon: "<i class='fa fa-times'></i>",
            },
            dropZoneEnabled: false,

             // Menambahkan semua gambar sebagai preview
            initialPreview: [
                @foreach($data['attachments'] as $attachment)
                    "data:image/{{ $attachment->attachment_ext }};base64,{{ $attachment->attachment_img }}",
                @endforeach
            ],
            initialPreviewConfig: [
                @foreach($data['attachments'] as $attachment)
                {
                    caption: "{{ $attachment->attachment_ext }}",
                    size: {{ strlen(base64_decode($attachment->attachment_img)) }},
                    key: {{ $attachment->id }} // ID attachment untuk keperluan hapus
                },
                @endforeach
            ]
        });

        $(document).on('click', '.kv-file-remove', function() { 
            var attachmentId = $(this).data('key'); // Ambil ID attachment dari data-key
            
            if (confirm("Are you sure you want to delete this attachment?")) {
                $.ajax({
                    type: 'DELETE',
                    url: '{{ route('master.assets.remove_image_items') }}',
                    headers: {'x-csrf-token': "{{ csrf_token() }}" },
                    data: {
                        id: attachmentId,
                    },
                    dataType: 'JSON',
                    success: function(response) {
                        if (response.success) {
                            alert(response.success);
                            var previewFrame = $(`.kv-file-remove[data-key="${attachmentId}"]`).closest('.file-preview-frame');
                            previewFrame.fadeOut(300, function() {
                                previewFrame.remove();
                            });
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function() {
                        alert('Error deleting the attachment.');
                    }
                });
            }
        });

    });
</script>
@endsection
