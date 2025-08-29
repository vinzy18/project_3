@extends('backend.layout.app-master')
@section('css')
<!-- Material date picker -->
<link href="{!! url('assets/vendor/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') !!}" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Create Handover Asset Form</h4>
                </div>
                <div class="col-auto">
                    @can('access_penyerahan_asset_ict')
                    <a href="{{ route('penyerahan.asset.ict.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
                    @endcan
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

                <form action="{{ route('penyerahan.asset.ict.store') }}" id="handover_form" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <strong>Form Number<span class="text-danger">*</span></strong>
                                        <input type="text" name="form_number" class="form-control required" placeholder="Form Number" value="Automatically by system" readonly>
                                        <input type="hidden" name="relation_to" class="form-control required" value="ICT">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <strong>Employee Receiver<span class="text-danger">*</span></strong>
                                        <div class="input-group">
                                            <input class="form-control" id="search_employee" value="" placeholder="Employee">
                                            <button type="button" id="btn_search_employee" class="btn waves-effect waves-light btn-ft btn-success border-left-end">Search</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <strong>Search Asset<span class="text-danger">*</span></strong>
                                        <div class="input-group">
                                            <input class="form-control" id="search_item" value="" placeholder="Search Asset">
                                            <button type="button" id="btn_search_asset" class="btn waves-effect waves-light btn-ft btn-success border-left-end">Search</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <strong>Request For<span class="text-danger">*</span></strong><small class="fw-bold text-red fs-12">(Personal/PIC)</small>
                                            <div class="input-group">
                                                <select id="request_for" name="request_for" class="form-control required" required placeholder="Choose one">
                                                    <option value=""></option>
                                                    <option value="personal">Personal</option>
                                                </select>
                                            </div>
                                            <input type="hidden" name="loc_type" id="loc_type" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8" id="select-site" hidden disabled>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <strong>Site Project<span class="text-danger">*</span></strong>
                                            <div class="input-group">
                                                <select id="site_project" name="site_project" class="form-control required" required placeholder="PIC/Personal">
                                                    @if(!empty($data['site_project']))
                                                        @foreach ($data['site_project'] as $site)
                                                            <option value="{{ $site->id }}">{{ $site->PrjName }}</option>
                                                        @endforeach
                                                    @else
                                                        <option value="">No Site Projects Available</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5" id="select-clinic" hidden disabled>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <strong>Clinic<span class="text-danger">*</span></strong>
                                            <div class="input-group">
                                                <select id="clinic_loc" name="clinic_loc" class="form-control required" required placeholder="Clinic">
                                                    @if(!empty($data['clinic_location']))
                                                        @foreach ($data['clinic_location'] as $clinic)
                                                            <option value="{{ $clinic->id }}">{{ $clinic->nama_lokasi }}</option>
                                                        @endforeach
                                                    @else
                                                        <option value="">No Clinics Available</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div id="accordion-nine" class="accordion accordion-active-header">
                                        <div class="accordion__item" id="table_emp">
                                            <div class="accordion__header" data-bs-toggle="collapse" data-bs-target="#active-header_collapseOne">
                                                <span class="accordion__header--icon"></span>
                                                <span class="accordion__header--text">Employee Details </span>
                                                <span class="accordion__header--indicator"></span>
                                            </div>
                                            <div id="active-header_collapseOne" class="collapse accordion__body show"  style="background-color: #ffffff; border-radius: 10px">
                                                <div class="row pt-3 mt-1 accordion__body--text">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Full Name</strong>
                                                            <input type="text" name="fullname" id="fullname" class="form-control required" placeholder="Full Name" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>NIK</strong>
                                                            <input type="text" name="nik" id="nik" class="form-control required" placeholder="NIK"  readonly>
                                                            <input type="hidden" name="employee_id" id="employee_id" class="form-control"/>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Position</strong>
                                                            <input type="text" name="position" id="position" class="form-control required" placeholder="Position" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Department</strong>
                                                            <input type="text" name="department_employee" id="department_employee" class="form-control required" placeholder="Department" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Work Location</strong>
                                                            <input type="text" name="location" id="location" class="form-control required" placeholder="Location" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="asset_list">
                                            @if ($data['lastest_asset']->isEmpty())
                                                <div class="accordion__item">
                                                    <div class="accordion__header" data-bs-toggle="collapse" data-bs-target="#active-header_collapseTwo">
                                                        <span class="accordion__header--icon"></span>
                                                        <span class="accordion__header--text">Asset Details </span>
                                                        <span class="accordion__header--indicator"></span>
                                                    </div>
                                                    <div id="active-header_collapseTwo" class="collapse accordion__body show"  style="background-color: #ffffff; border-radius: 10px">
                                                        <div class="row pt-3 mt-1 accordion__body--text">
                                                            <div class="col-md-9">
                                                                <div class="form-group">
                                                                    <strong>Asset Name</strong>
                                                                    <input type="text" name="asset_name[]" id="asset_name" class="form-control required" placeholder="Asset Name" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <strong>Asset Number</strong>
                                                                    <input type="text" name="asset_number[]" id="asset_number" class="form-control required" placeholder="Asset Number" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <strong>Hostname</strong>
                                                                    <input type="text" name="attribute[]" id="attribute" class="form-control required" placeholder="Attribute" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <strong>Serial Number</strong>
                                                                    <input type="text" name="serial_number[]" id="serial_number" class="form-control required" placeholder="Serial Number" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <strong>Location</strong>
                                                                    <input type="text" name="location[]" id="location" class="form-control required" placeholder="Location" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <strong>Asset Status</strong>
                                                                    <input type="text" name="asset_status[]" id="asset_status" class="form-control required" placeholder="Asset Status" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                @foreach ($data['lastest_asset'] as $index => $data)
                                                    <div class="accordion__item asset_{{ $data->id }}">
                                                        <div class="accordion__header" data-bs-toggle="collapse" data-bs-target="#active-header_collapseTwo">
                                                            <span class="accordion__header--icon"></span>
                                                            <span class="accordion__header--text">Asset Details {{ $index + 1 }}</span>
                                                            <span class="accordion__header--indicator"></span>
                                                        </div>
                                                        <div id="active-header_collapseTwo" class="collapse accordion__body show"  style="background-color: #ffffff; border-radius: 10px">
                                                            <div class="row pt-3 mt-1 accordion__body--text">
                                                                <div class="col-md-9">
                                                                    <div class="form-group">
                                                                        <strong>Asset Name</strong>
                                                                        <input type="text" name="asset_name[]" id="asset_name" class="form-control required" placeholder="Asset Name" value="{{ $data['asset_name'] }}" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <strong>Asset Number</strong>
                                                                        <input type="text" name="asset_number[]" id="asset_number" class="form-control required" placeholder="Asset Number" value="{{ $data['asset_number'] }}" readonly>
                                                                        <input type="hidden" name="asset_id[]" id="asset_id" class="form-control" value="{{ $data['asset_id'] }}"/>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <strong>Hostname</strong>
                                                                        <input type="text" name="attribute[]" id="attribute" class="form-control required" placeholder="Attribute" value="{{ $data['attribute'] }}" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <strong>Serial Number</strong>
                                                                        <input type="text" name="serial_number[]" id="serial_number" class="form-control required" placeholder="Serial Number" value="{{ $data['serial_number'] }}" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <strong>Location</strong>
                                                                        <input type="text" name="location[]" id="location" class="form-control required" placeholder="Location" value="{{ $data['asset_location_name'] }}" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <strong>Asset Status</strong>
                                                                        <input type="text" name="asset_status[]" id="asset_status" class="form-control required" placeholder="Asset Status" value="{{ $data['asset_status'] }}" readonly>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="employee_nik" id="employee_nik" class="form-control" value="{{ $data['employee_nik'] }}" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <fieldset class="form-group border p-3">
                                <div class="row">
                                    <div class="col-md-9">
                                        <h4 class="text-primary mb-2">Data Item:</h4>
                                    </div>
                                    <div class="col-md-3 justify-content-end d-flex">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <button type="button" id="btn_search_item" class="btn waves-effect waves-light btn-ft btn-success border-left-end btn-sm mdi mdi-plus"> Add On</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="datatable-temp" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Action</th>
                                                <th style="width: 200px;">Asset Code</th>
                                                <th style="width: 200px;">Item Code</th>
                                                <th style="width: 400px;">Item Name</th>
                                                <th style="width: 100px;">Item Type</th>
                                                <th style="width: 130px;" class="text-center">Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </fieldset>
                        </div>
                        <div class="col-xs-12 mb-3 text-center">
                            <button type="button" id="button_save" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modal_asset" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Asset Master</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="datatable" class="display table table-auto table-hover dtAlat">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Asset Number</th>
                                <th style="width: 350px;">Asset Name</th>
                                <th>Category Asset</th>
                                <th>Hostname</th>
                                <th>Asset Status</th>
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

<div id="modal_employee" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Employee</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="datatable_emp" class="display table table-auto table-hover dtEmp">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>NIK</th>
                                <th style="width: 350px;">Fullname</th>
                                <th>Department</th>
                                <th>Work Location</th>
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
                    <table id="datatable_item" class="display table table-auto table-hover dtItem">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Item Code</th>
                                <th style="width: 350px;">Item Name</th>
                                <th>Min/Max Stock</th>
                                <th>Stock</th>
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
@endsection

@section('script')
@parent
<!-- Material color picker -->
<script src="{!! url('assets/vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') !!}"></script>
<script>
    function confirmDelete(id) {
        const isConfirmed = confirm('Are you sure?');

        if (isConfirmed) {
            // Submit the form
            document.getElementById('deleteForm' + id).submit();
        }
        return false;
    }
</script>
<script>
    function list_item(item_type) {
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
                table_item(data);
            },
            error: function (data) {
                LoadingOverlay.hide();
                alert("error get data tools or data not found");
            }
        });
    }

    function list_asset(params) {
        $.ajax({
            url: "{{ route('penyerahan.asset.ict.search.asset') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            cache: false,
            data: {
                params: params
            },
            beforeSend: function(){
                LoadingOverlay.show();
            },
            success:function(data){
                LoadingOverlay.hide();
                table_asset(data);
            },
            error: function (data) {
                LoadingOverlay.hide();
                alert("error get data tools or data not found");
            }
        });
    }

    function list_employee(params) {
        $.ajax({
            url: "{{ route('penyerahan.asset.ict.search.employee') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            cache: false,
            data: {
                params: params
            },
            beforeSend: function(){
                LoadingOverlay.show();
            },
            success:function(data){
                LoadingOverlay.hide();
                table_emp(data);
            },
            error: function (data) {
                LoadingOverlay.hide();
                alert("error get data tools or data not found");
            }
        });
    }

    function table_item(myData = {action: '', kode_item: '', item_name:'', min_max_stock:'', stock:''}) {
        $(".dtItem").DataTable().clear().destroy();
        $('.dtItem').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [
                { data: 'action' },
                { data: 'kode_item' },
                { data: 'item_name' },
                { data: 'min_max_stock', class:'text-center' },
                { data: 'stock' },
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

    function table_asset(myData = {action: '', asset_number: '', asset_name:'', asset_status:'', category_item:''}) {
        $(".dtAlat").DataTable().clear().destroy();
        $('.dtAlat').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [
                { data: 'action' },
                { data: 'asset_number' },
                { data: 'asset_name' },
                { data: 'category_item' },
                { data: 'hostname' },
                { data: 'asset_status' },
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

    function table_emp(myData = {action: '', nik: '', nama_karyawan:'', department:'', lokasi_kerja:''}) {
        $(".dtEmp").DataTable().clear().destroy();
        $('.dtEmp').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [
                { data: 'action' },
                { data: 'nik' },
                { data: 'nama_karyawan' },
                { data: 'department' },
                { data: 'lokasi_kerja' },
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
        $('#tanggal').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        // var emp_id = $('#employee_id').val();
        var table_temp = $('#datatable-temp').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('penyerahan.asset.ict.temp.data') }}",
                data: function (d) {
                    d.operation = 'deliver'
                }
            },
            columns: [
                { data: 'action', orderable: false, searchable: false },
                { data: 'kode_asset' },
                { data: 'kode_item' },
                { data: 'nama_item' },
                { data: 'item_type' },
                { data: 'qty' },
                // Add more columns if needed
            ]
        });

        $('#relation_from').change(function() {
            $('#relation_from_text').val('');
            if ($(this).val() == 'ASSET' || $(this).val() == 'LAINNYA') {
                $('#relation_from_text').addClass('required');
                $('#relation_from_text').show();
            } else {
                $('#relation_from_text').removeClass('required');
                $('#relation_from_text').hide();
            }
        });

        $('#search_item').keypress(function(){
            if (event.keyCode == 13) {
                params_search = $('#search_item').val();

                list_asset(params_search);
                $('#modal_asset').modal('toggle');
            }
        });

        $('#search_employee').keypress(function(){
            if (event.keyCode == 13) {
                params_search = $('#search_employee').val();

                list_employee(params_search);
                $('#modal_employee').modal('toggle');
            }
        });

        $('#btn_search_asset').click(function(){
            params_search = $('#search_item').val();

            list_asset(params_search);
            $('#modal_asset').modal('toggle');
        });

        $('#btn_search_employee').click(function(){
            params_search = $('#search_employee').val();

            list_employee(params_search);
            $('#modal_employee').modal('toggle');
        });

        $('#btn_search_item').click(function(){
            list_item('item');
            $('#modal_item').modal('toggle');
        });

        $('.dtAlat').on('click', '.btn_add', function() {
            let asset_id = $(this).data('id');
            let asset_name = $(this).data('asset_name');
            let nik = $('#nik').val();
            let employee_id = $('#employee_id').val();

            if(!nik){
                Swal.fire({
					title: "Input Employee First!",
					icon: "error",
					text: "Please input employee first.",
					confirmButtonText: "Close",
				});
            } else {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('penyerahan.asset.ict.temp.store') }}',
                    headers: {'x-csrf-token': "{{ csrf_token() }}" },
                    data: {
                        id: asset_id,
                        asset_name: asset_name,
                        employee_id: employee_id,
                        employee_nik: nik,
                        type: 'asset',
                        operation: 'deliver'
                    },
                    dataType: 'JSON',
                    success:function(data){
                        console.log(data);
                        if(!data.data){
                            Swal.fire({
                                title: "Items not found!",
                                icon: "error",
                                text: "Please input items to the asset first.",
                                confirmButtonText: "Close",
                            });
                        } else {
                            list_asset();
                            let asset_number = $('#asset_number').val();
                            if(asset_number = ''|| !asset_number){
                                $('.asset_list').empty();
                                let accordionItem = `
                                    <div class="accordion__item asset_${data.data.id}">
                                        <div class="accordion__header" data-bs-toggle="collapse" data-bs-target="#active-header_collapseTwo">
                                            <span class="accordion__header--icon"></span>
                                            <span class="accordion__header--text">Asset Details</span>
                                            <span class="accordion__header--indicator"></span>
                                        </div>
                                        <div id="active-header_collapseTwo" class="collapse accordion__body show" style="background-color: #ffffff; border-radius: 10px">
                                            <div class="row pt-3 mt-1 accordion__body--text">
                                                <div class="col-md-9">
                                                    <div class="form-group">
                                                        <strong>Asset Name</strong>
                                                        <input type="text" name="asset_name[]" id="asset_name" class="form-control required" placeholder="Asset Name" value="${data.data.asset_name}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <strong>Asset Number</strong>
                                                        <input type="text" name="asset_number[]" id="asset_number" class="form-control required" placeholder="Asset Number" value="${data.data.asset_number}" readonly>
                                                        <input type="hidden" name="asset_id[]" id="asset_id" class="form-control" value="${data.data.asset_id}"/>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong>Hostname</strong>
                                                        <input type="text" name="attribute[]" id="attribute" class="form-control required" placeholder="Attribute" value="${data.data.attribute}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong>Serial Number</strong>
                                                        <input type="text" name="serial_number[]" id="serial_number" class="form-control required" placeholder="Serial Number" value="${data.data.serial_number}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong>Asset Status</strong>
                                                        <input type="text" name="asset_status[]" id="asset_status" class="form-control required" placeholder="Asset Status" value="${data.data.asset_status}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong>Location</strong>
                                                        <input type="text" name="location[]" id="location_id" class="form-control required" placeholder="Location" value="${data.data.asset_location_name}" readonly>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="employee_nik" id="employee_nik" class="form-control" value="${data.data.employee_nik}" readonly>
                                            </div>
                                        </div>
                                    </div>`;
                                $('.asset_list').append(accordionItem);
                            } else {
                                let accordionItem = `
                                    <div class="accordion__item asset_${data.data.id}">
                                        <div class="accordion__header" data-bs-toggle="collapse" data-bs-target="#active-header_collapseTwo">
                                            <span class="accordion__header--icon"></span>
                                            <span class="accordion__header--text">Asset Details</span>
                                            <span class="accordion__header--indicator"></span>
                                        </div>
                                        <div id="active-header_collapseTwo" class="collapse accordion__body show" style="background-color: #ffffff; border-radius: 10px">
                                            <div class="row pt-3 mt-1 accordion__body--text">
                                                <div class="col-md-9">
                                                    <div class="form-group">
                                                        <strong>Asset Name</strong>
                                                        <input type="text" name="asset_name[]" id="asset_name" class="form-control required" placeholder="Asset Name" value="${data.data.asset_name}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <strong>Asset Number</strong>
                                                        <input type="text" name="asset_number[]" id="asset_number" class="form-control required" placeholder="Asset Number" value="${data.data.asset_number}" readonly>
                                                        <input type="hidden" name="asset_id[]" id="asset_id" class="form-control" value="${data.data.asset_id}"/>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong>Hostname</strong>
                                                        <input type="text" name="attribute[]" id="attribute" class="form-control required" placeholder="Attribute" value="${data.data.attribute}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong>Serial Number</strong>
                                                        <input type="text" name="serial_number[]" id="serial_number" class="form-control required" placeholder="Serial Number" value="${data.data.serial_number}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong>Asset Status</strong>
                                                        <input type="text" name="asset_status[]" id="asset_status" class="form-control required" placeholder="Asset Status" value="${data.data.asset_status}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong>Location</strong>
                                                        <input type="text" name="location[]" id="location_id" class="form-control required" placeholder="Location" value="${data.data.asset_location_name}" readonly>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="employee_nik" id="employee_nik" class="form-control" value="${data.data.employee_nik}" readonly>
                                            </div>
                                        </div>
                                    </div>`;
                                $('.asset_list').append(accordionItem);
                            }
                            table_temp.ajax.reload();
                        }
                        // $('#asset_number').val(data.asset_number);
                        // $('#attribute').val(data.attribute);
                        // $('#version_product').val(data.version_product);
                        // $('#serial_number').val(data.serial_number);
                        // $('#manufacturer').val(data.manufacturer);
                        // $('#asset_status').val(data.asset_status);
                        // $('#project').val(data.project);
                        // $('#location').val(data.location);
                        // $('#updated_at').val(data.date_asset);
                        // $('#asset_name').val(data.asset_name);
                    },
                    error: function (data) {
                        swal.fire({
                            title: "Failed!",
                            text: data.responseJSON.message,
                            icon: "error",
                        });
                    }
                });
            }


        });

        let dataEmp = [];

        $('.dtEmp').on('click', '.btn_add', function() {
            let emp_id = $(this).data('id');
            let emp_name = $(this).data('nama_karyawan');

            $.ajax({
                type: 'POST',
                url: '{{ route('penyerahan.asset.ict.search.employee') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    emp_id: emp_id,
                },
                dataType: 'JSON',
                success:function(data){
                    dataEmp = data[0];
                    $('#modal_employee').modal('toggle');
                    console.log(data[0])
                    $('#table_emp input').val('');
                    $('#fullname').val(data[0].nama_karyawan)
                    $('#nik').val(data[0].nik)
                    $('#employee_id').val(data[0].id)
                    $('#position').val(data[0].position)
                    $('#department_employee').val(data[0].department)
                    $('#location').val(data[0].lokasi_kerja)
                    $('#request_for').val('');

                    if(data[0].department_hris_id && ((data[0].department_hris_id == 9 && data[0].work_location_id == 1) || data[0].department_hris_id == 6)){
                        $('#request_for option[value="pic"]').remove();
                        $('#request_for').append('<option value="pic">PIC</option>');
                        $('#request_for').selectpicker('refresh');
                        // console.log(data[0].department_hris_id, data[0].work_location_id);
                    } else {
                        $('#request_for option[value="pic"]').remove();
                        $('#request_for').selectpicker('refresh');
                    }
                    // $('#asset_name').val(data.asset_name);
                },

                error: function (data) {
                    swal.fire({
                        title: "Failed!",
                        text: data.message,
                        icon: "error",
                    });
                }
            });
        });

        $('#request_for').on('change', function(){
            console.log(dataEmp.department_hris_id, dataEmp.work_location_id);
            if($(this).val() == 'pic' && (dataEmp.department_hris_id == 9 && dataEmp.work_location_id == 1)){
                console.log('test')
                $('#select-site').prop('disabled', false)
                $('#select-site').prop('hidden', false)
                $('#select-clinic').prop('disabled', true)
                $('#select-clinic').prop('hidden', true)
                $('#site_project').addClass('required')
                $('#clinic_loc').removeClass('required')
                $('#loc_type').val('site');
            } else if($(this).val() == 'pic' && dataEmp.department_hris_id == 6) {
                $('#select-clinic').prop('disabled', false)
                $('#select-clinic').prop('hidden', false)
                $('#select-site').prop('disabled', true)
                $('#select-site').prop('hidden', true)
                $('#clinic_loc').addClass('required')
                $('#site_project').removeClass('required')
                $('#loc_type').val('clinic');
            } else {
                $('#select-site, #select-clinic').prop('disabled', true)
                $('#select-site, #select-clinic').prop('hidden', true)
                $('#site_project').removeClass('required')
                $('#clinic_loc').removeClass('required')
            }
            $('#select-site').removeClass('required')
            $('#select-clinic').removeClass('required')
        })

        // $('#site_project').selectpicker('refresh');
        // $('#clinic_loc').selectpicker('refresh');
        $('#site_project').select2();
        $('#clinic_loc').select2();
        $('#rrf_reference').select2();
        // if(dataEmp.department_hris_id == 9 && dataEmp.work_location_id == 1){

        // } else if(dataEmp.work_location_id !== 1 && dataEmp.work_location_id !== 4){

        // }

        $('.dtItem').on('click', '.btn_add', function() {
            let item_id = $(this).data('id');
            let item_name = $(this).data('item_name');
            let nik = $('#nik').val();
            let employee_id = $('#employee_id').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('penyerahan.asset.ict.temp.store') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    item_id: item_id,
                    employee_id: employee_id,
                    employee_nik: nik,
                    type: 'item',
                    operation: 'deliver'
                },
                dataType: 'JSON',
                success:function(data){
                    table_temp.ajax.reload();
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

        $('#datatable-temp').on('change', '.input_qty', function() {
            let alat_id = $(this).data('id');

            if ($(this).val() < 1) {
                Swal.fire({
					title: "Error!",
					icon: "error",
					text: "Qty cannot be less than 1!",
					confirmButtonText: "Close",
				});
                $(this).val(1);
                return false;
            }

            console.log($(this).val());

            $.ajax({
                type: 'POST',
                url: '{{ route('penyerahan.asset.ict.temp.update') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: alat_id,
                    qty: $(this).val()
                },
                dataType: 'JSON',
                success:function(data){
                    table_temp.ajax.reload();
                },
                error: function (data) {
                    console.log(data);
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
        });

        $('#datatable-temp').on('click', '.btn_remove', function() {
            let item_name = $(this).data('item_name');
            let alat_id = $(this).data('id');

            $.ajax({
                type: 'DELETE',
                url: '{{ route('penyerahan.asset.ict.temp.destroy') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: alat_id,
                },
                dataType: 'JSON',
                success:function(data){
                    table_temp.ajax.reload();
                    $(`.asset_${alat_id}`).remove();
                },
                error: function (data) {
                    swal.fire({
                        title: "Failed!",
                        text: data.message,
                        icon: "error",
                    });
                }
            });
        });

        $('#button_save').click(function() {
            event.preventDefault();
            var error = false;
            console.log($('#asset_number').val());

            if($('#site_project').val()){
                $('select-clinic').remove();
            } else {
                $('select-site').remove();
            }

			$('#handover_form').find('input.required, textarea.required, select.required').each(function(){
				if ($(this).val() === '') {
					error = true;
					return false;
				}
			});
			if (error == true) {
				$('#handover_form').find('input.required, textarea.required, select.required').each(function() {
                    if(!$(this).val()){
                        $(this).css("border-color", "red");
                        // $('#handover_form').find('.form-group .required .dropdown-toggle').css("border-color", "red");
                    }
				});
				Swal.fire({
					title: "Error!",
					icon: "error",
					text: "Please complete this form!",
					confirmButtonText: "Close",
				});

                return false;
            }

            if (table_temp.rows().count() > 0) {
                $('#handover_form').submit();
            } else {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "No items in the table!",
                    confirmButtonText: "Close",
                });
            }
        });
    });
</script>
@endsection
