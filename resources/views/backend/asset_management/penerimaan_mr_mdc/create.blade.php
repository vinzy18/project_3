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
                    <h4 class="card-title">Create Receiving Asset Material Request</h4>
                </div>
                <div class="col-auto">
                    @can('access_penerimaan_mr_mdc')
                    <a href="{{ route('penerimaan.asset.mdc.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('penerimaan.asset.mdc.store') }}" id="form_transfer" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <fieldset class="form-group border p-3">
                                <h4 class="text-primary mb-2">Search Material Request:</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Material Request Number</strong>
                                            <input type="text" id="mr_number_search" class="form-control form-control-sm mt-1" placeholder="Material Request Number">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Department Request</strong>
                                            <select class="multi-select form-control form-control-sm select2 mt-1" id="dept_request">
                                                <option value="">Select Department</option>
                                                @foreach($data['dept_request'] as $row)
                                                    <option value="{{$row['department_id']}}">{{ $row['department'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Requestor</strong>
                                            <select class="multi-select form-control form-control-sm select2 mt-1" id="requestor">
                                                <option value="">Select Requestor</option>
                                                @foreach($data['requestor'] as $row)
                                                    <option value="{{$row['requested_by']}}">{{ $row['requestor'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <strong>Fix Asset Number</strong>
                                            <input type="text" id="fix_asset_number_search" class="form-control form-control-sm mt-1" placeholder="Fix Asset Number">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 mb-3 text-end">
                                    <button type="button" id="button_search" class="btn btn-info btn-xs mdi mdi-magnify"> Search</button>
                                </div>
                            </fieldset>
                            <fieldset class="form-group border p-3">
                                <h4 class="text-primary mb-2">Material Request Detail:</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Material Request Number <span class="text-danger">*</span></strong>
                                            <input type="hidden" name="mr_id" id="mr_id" class="form-control required" value="" readonly>
                                            <input type="hidden" name="mr_type" id="mr_type" class="form-control required" value="" readonly>
                                            <input type="text" name="mr_number" id="mr_number" class="form-control form-control-sm required" placeholder="Material Request Number" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Requester</strong>
                                            <input type="text" name="requester" id="requester" class="form-control form-control-sm" placeholder="Requester" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Item/Service Type</strong>
                                            <input type="text" name="item_service_type" id="item_service_type" class="form-control form-control-sm" placeholder="Item/Service Type" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Purchase Type</strong>
                                            <input type="text" name="purchase_type" id="purchase_type" class="form-control form-control-sm" placeholder="Purchase Type" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Requester Name</strong>
                                            <input type="hidden" name="requester_id" id="requester_id" class="form-control form-control-sm" placeholder="Requester Name" value="" readonly>
                                            <input type="text" name="requester_name" id="requester_name" class="form-control form-control-sm" placeholder="Requester Name" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Department Request</strong>
                                            <input type="hidden" name="department_request_id" id="department_request_id" class="form-control form-control-sm" placeholder="Department Request" value="" readonly>
                                            <input type="text" name="department_request" id="department_request" class="form-control form-control-sm" placeholder="Department Request" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Branch</strong>
                                            <input type="text" name="branch" id="branch" class="form-control form-control-sm" placeholder="Branch" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Creation Date</strong>
                                            <input type="text" name="creation_date" id="creation_date" class="form-control form-control-sm" placeholder="Creation Date" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Fix Asset</strong>
                                            <input type="text" name="fix_asset" id="fix_asset" class="form-control form-control-sm" placeholder="Fix Asset" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Fix Asset ID</strong>
                                            <input type="text" name="fix_asset_id" id="fix_asset_id" class="form-control form-control-sm" placeholder="Fix Asset ID" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Description</strong>
                                            <textarea class="form-control" rows="4" id="description" name="description" spellcheck="false" readonly></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Item Class</strong>
                                            <input type="hidden" name="item_class_id" id="item_class_id" class="form-control form-control-sm" placeholder="Item Class" value="" readonly>
                                            <input type="text" name="item_class" id="item_class" class="form-control form-control-sm" placeholder="Item Class" value="" readonly>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Receiving Date <span class="text-danger">*</span></strong>
                                            <input type="text" name="receive_date" id="receive_date" class="form-control form-control-sm required" placeholder="Receiving Date">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Asset Department <span class="text-danger">*</span></strong>
                                            <select class="multi-select form-control form-control-sm select2 required" id="asset_department" name="asset_department">
                                                <option value="">Select Department</option>
                                                @foreach($data['department'] as $row)
                                                    <option value="{{$row->department_hris_id}}">{{ $row->department_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset class="form-group border p-3">
                                <h4 class="text-primary mb-2">Material Request Item:</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <button type="button" id="btn_search_asset" class="btn waves-effect waves-light btn-ft btn-success border-left-end btn-sm">Search Asset in Material Request</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="datatable-temp" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Action</th>
                                                <th style="width: 200px;">Fix Asset Number</th>
                                                <th style="width: 400px;">Fix Asset Name</th>
                                                <th style="width: 130px;" class="text-center">Item Category</th>
                                                <th style="width: 200px;" class="text-center">Manufacture Name</th>
                                                <th style="width: 100px;" class="text-center">UOM</th>
                                                <th style="width: 230px;" class="text-center">Project Name</th>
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

<div id="modal_item" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Material Request</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <fieldset class="form-group border p-3">
                    <h4 class="text-primary mb-2">List Material Request</h4>
                    <div class="table-responsive">
                        <table id="datatable1" class="display table table-auto table-hover dtAlat">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>MR Number</th>
                                    <th>Fix Asset ID</th>
                                    <th>Department Request</th>
                                    <th>Requestor</th>
                                    <th>Fix Asset</th>
                                    <th>Item Class Name</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </fieldset>
                <fieldset class="form-group border p-3">
                    <h4 class="text-primary mb-2">Material Request Detail</h4>
                    <div class="table-responsive">
                        <table id="datatable2" class="display table table-auto table-hover dtMRDetail">
                            <thead>
                                <tr>
                                    <th>Fix Asset Number</th>
                                    <th>Item Name</th>
                                    <th>Item Category</th>
                                    <th>Manufacture Name</th>
                                    <th>UOM</th>
                                    <th>Project Name</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </fieldset>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_assets" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Assets</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <fieldset class="form-group border p-3">
                    <h4 class="text-primary mb-2">List Assets Material Request - <span id="mr_number_assets"></span></h4>
                    <div class="table-responsive">
                        <table id="datatable3" class="display table table-auto table-hover dtAssets">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Fix Asset Number</th>
                                    <th>Fix Asset Name</th>
                                    <th>Asset Category</th>
                                    <th>Manufacture Name</th>
                                    <th>UOM</th>
                                    <th>Project Name</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </fieldset>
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
    $(document).ready(function() {
        $('#receive_date').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        $('#datatable1').DataTable();
        $('#datatable2').DataTable();

        function destroyDataTable() {
            if ($.fn.dataTable.isDataTable('#datatable1')) {
                $("#datatable1").DataTable().clear().destroy();
                $('.datatable_length, .dataTables_filter').remove();
            }
            if ($.fn.dataTable.isDataTable('#datatable2')) {
                $("#datatable2").DataTable().clear().destroy();
                $('.datatable_length, .dataTables_filter').remove();
            }
            table_item();
            table_mr_detail();
        }
  
        var table_temp = $('#datatable-temp').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('penerimaan.asset.mdc.data.detail') }}",
                data: function (d) {
                    d.form_type = 'new';
                    d.mr_id = $('#mr_id').val();
                }
            },
            columns: [
                { data: 'action', orderable: false, searchable: false },
                { data: 'fix_asset_number' },
                { data: 'fix_asset_name' },
                { data: 'category_item_name' },
                { data: 'manufacture_name' },
                { data: 'uom' },
                { data: 'project_name' },
                // Add more columns if needed
            ],
            order: [[ 1, 'asc' ]],
        });

        function list_mr(mr_number, dept_request, requestor, fix_asset_number) {
            $.ajax({
                url: "{{ route('penerimaan.asset.mdc.search_mr') }}",
                type: 'POST',
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                dataType: "json",
                cache: false,
                data: {
                    mr_number: mr_number,
                    dept_request: dept_request,
                    requestor: requestor,
                    fix_asset_number: fix_asset_number
                },
                beforeSend: function(){
                    LoadingOverlay.show();
                },
                success:function(data){
                    LoadingOverlay.hide();
                    table_item(data);
                },
                error: function (data) {
                    LoadingOverlay.hide();
                    alert("error get data material request or data not found");
                }
            });
        }

        function list_mr_detail(mr_id, type = null) {
            $.ajax({
                url: "{{ route('penerimaan.asset.mdc.search_mr_detail') }}",
                type: 'POST',
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                dataType: "json",
                cache: false,
                data: {
                    mr_id: mr_id
                },
                beforeSend: function(){
                    LoadingOverlay.show();
                },
                success:function(data){
                    LoadingOverlay.hide();
                    if (type == 'list_assets') {
                        table_assets(data);
                    } else {
                        table_mr_detail(data);
                    }
                },
                error: function (data) {
                    LoadingOverlay.hide();
                    alert("error get data material request or data not found");
                }
            });
        }

        function table_item(myData = {action: '', mr_number: '', fix_asset_id:'', dept_request:'', requestor:'', fix_asset:'', item_class_name:''}) {
            if ($.fn.dataTable.isDataTable('#datatable1')) {
                $("#datatable1").DataTable().clear().destroy();
            }
            $('#datatable1').DataTable({
                data: myData,
                dom: 'lrftip',
                columns: [
                    { data: 'action' },
                    { data: 'mr_number' },
                    { data: 'fix_asset_id' },
                    { data: 'dept_request' },
                    { data: 'requestor' },
                    { data: 'fix_asset' },
                    { data: 'item_class_name' },
                ],
                orderCellsTop: true,
                order: [[ 1, 'asc' ]],
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            });
        }

        function table_assets(myData = {fix_asset_number: '', item_name:'', item_category:'', manufacture_name:'', uom:'', project_name:''}) {
            if ($.fn.dataTable.isDataTable('#datatable3')) {
                $("#datatable3").DataTable().clear().destroy();
            }
            $('#datatable3').DataTable({
                data: myData,
                dom: 'lrftip',
                columns: [
                    { data: 'action' },
                    { data: 'fix_asset_number' },
                    { data: 'item_name' },
                    { data: 'item_category' },
                    { data: 'manufacture_name' },
                    { data: 'uom' },
                    { data: 'project_name' },
                ],
                order: [[ 1, 'asc' ]],
            });
        }

        function table_mr_detail(myData = {fix_asset_number: '', item_name:'', item_category:'', manufacture_name:'', uom:'', project_name:''}) {
            if ($.fn.dataTable.isDataTable('#datatable2')) {
                $("#datatable2").DataTable().clear().destroy();
            }
            $('#datatable2').DataTable({
                data: myData,
                dom: 'lrftip',
                columns: [
                    { data: 'fix_asset_number' },
                    { data: 'item_name' },
                    { data: 'item_category' },
                    { data: 'manufacture_name' },
                    { data: 'uom' },
                    { data: 'project_name' },
                ],
                order: [[ 0, 'asc' ]],
            });
        }

        $('#mr_number_search').keypress(function(){
            if (event.keyCode == 13) {
                mr_number = $('#mr_number_search').val();
                dept_request = $('#dept_request').val();
                requestor = $('#requestor').val();

                list_mr(mr_number, dept_request, requestor);
                $('#modal_item').modal('toggle');
            }
        });

        $('#button_search').click(function(){
            mr_number = $('#mr_number_search').val();
            dept_request = $('#dept_request').val();
            requestor = $('#requestor').val();
            fix_asset_number = $('#fix_asset_number_search').val();

            list_mr(mr_number, dept_request, requestor, fix_asset_number);
            $('#modal_item').modal('toggle');
        });

        $('#modal_item').on('hidden.bs.modal', function () {
            destroyDataTable();
        });

        $('#datatable1').on('click', '.btn_add', function() {
            let mr_id = $(this).data('id');

            $.ajax({
                url: "{{ route('penerimaan.asset.mdc.search_mr') }}",
                type: 'POST',
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                dataType: "json",
                cache: false,
                data: {
                    mr_id: mr_id,
                    type_search: 'individual',
                },
                success:function(data){
                    $('#mr_id').val(data.id);
                    $('#mr_type').val(data.fix_asset);
                    $('#mr_number').val(data.name);
                    $('#requester').val(data.requester);
                    $('#item_service_type').val(data.item_service_type);
                    $('#purchase_type').val(data.purchase_type);
                    $('#requester_id').val(data.requester_id);
                    $('#requester_name').val(data.requester_name);
                    $('#department_request_id').val(data.department_id);
                    $('#department_request').val(data.department);
                    $('#branch').val(data.branch_id);
                    $('#creation_date').val(data.creation_date);
                    $('#fix_asset').val(data.fix_asset);
                    $('#fix_asset_id').val(data.fix_asset_id);
                    $('#description').val(data.description);
                    $('#item_class_id').val(data.item_class_id);
                    $('#item_class').val(data.item_class_name);
                    $('#modal_item').modal('hide');

                    table_temp.ajax.reload();
                },
                error: function (data) {
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.error,
                        icon: "error",
                    });
                }
            });
        });

        $('.dtAlat').on('click', '.btn_detail', function() {
            let mr_id = $(this).data('id');

            list_mr_detail(mr_id);
        });

        $('#btn_search_asset').click(function(){
            mr_id = $('#mr_id').val();

            list_mr_detail(mr_id, 'list_assets');
            $('#modal_assets').modal('toggle');
        });

        $('#modal_assets').on('hidden.bs.modal', function () {
            if ($.fn.dataTable.isDataTable('#datatable3')) {
                $("#datatable3").DataTable().clear().destroy();
            }
        });

        $('#datatable3').on('click', '.btn_add', function() {
            let detail_id = $(this).data('detail_id');
            let mr_id = $(this).data('mr_id');
            let mr_number = $(this).data('mr_number');
            let description = $(this).data('description');
            let fix_asset_number = $(this).data('fix_asset_number');
            let fix_asset_name = $(this).data('fix_asset_name');
            let category_item_id = $(this).data('category_item_id');
            let category_item_name = $(this).data('category_item_name');
            let item_manufacture_id = $(this).data('item_manufacture_id');
            let manufacture_name = $(this).data('manufacture_name');
            let qty_item = $(this).data('qty_item');
            let uom = $(this).data('uom');
            let project_id = $(this).data('project_id');
            let project_code = $(this).data('project_code');
            let project_name = $(this).data('project_name');
            let date_required = $(this).data('date_required');

            $.ajax({
                url: "{{ route('penerimaan.asset.mdc.add_asset') }}",
                type: 'POST',
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                dataType: "json",
                cache: false,
                data: {
                    header_id: null,
                    mr_id: mr_id,
                    detail_id: detail_id,
                    mr_number: mr_number,
                    description: description,
                    fix_asset_number: fix_asset_number,
                    fix_asset_name: fix_asset_name,
                    category_item_id: category_item_id,
                    category_item_name: category_item_name,
                    item_manufacture_id: item_manufacture_id,
                    manufacture_name: manufacture_name,
                    qty_item: qty_item,
                    uom: uom,
                    project_id: project_id,
                    project_code: project_code,
                    project_name: project_name,
                    date_required: date_required,
                    type: 'new',
                },
                success:function(data){
                    $('#modal_item').modal('hide');
                    table_temp.ajax.reload();
                },
                error: function (data) {
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.error,
                        icon: "error",
                    });
                }
            });
        });

        $('#datatable-temp').on('click', '.btn_remove', function() {
            let fix_asset_number = $(this).data('fix_asset_number');
            let detail_id = $(this).data('id');

            $.ajax({
                type: 'DELETE',
                url: '{{ route('penerimaan.asset.mdc.destroy') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: detail_id,
                    remove_type: 'detail',
                },
                dataType: 'JSON',             
                success:function(data){
                    table_temp.ajax.reload();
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
			$('#form_transfer').find('input.required, textarea.required').each(function(){
				if ($(this).val() === '') {
					error = true;
					return false;
				}
			});
			if (error == true) {
				$('#form_transfer').find('input.required, textarea.required').each(function() {
					$(this).css("border-color", "red");
					$('#form_transfer').find('.form-group .required .dropdown-toggle').css("border-color", "red");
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
                $('#form_transfer').submit();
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