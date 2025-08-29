@extends('backend.layout.app-master')
@section('css')
<!-- Material date picker -->
<link href="{!! url('assets/vendor/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') !!}" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
@endsection
@section('content')
@php
use Carbon\Carbon;
@endphp
<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
            @can('access_penerimaan_mr_mdc')
            <a href="{{ route('penerimaan.asset.mdc.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
            @endcan
        </div>
        <div class="col-md-6 text-end">
            @if ($data['header']->status == 'draft')
                @if ($data['header']->created_by == auth()->user()->samaccountname)
                    @can('penerimaan_asset_mdc_cancel')
                    <button type="button" class="btn btn-danger btn-xs mb-2" id="btn_cancel" data-id="{{ $data['header']->id }}"
                        data-receive_number="{{ $data['header']->receive_number }}">Cancel</button>
                    @endcan
                @endif
                @can('penerimaan_asset_mdc_confirm')
                <button type="button" class="btn btn-success btn-xs mb-2" data-id="{{ $data['header']->id }}"
                    data-receive_number="{{ $data['header']->receive_number }}" id="btn_confirm">Confirm</button>
                @endcan
            @endif
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Receiving Asset Material Request [{{ $data['header']->receive_number ?? null }}]</h4>
                </div>
                <div class="col-auto">
                    @if ($data['header']->status == 'draft')
                        <span class="badge bg-warning">Draft</span>
                    @elseif ($data['header']->status == 'confirmed')
                        <span class="badge bg-success">Confirmed</span>
                    @elseif ($data['header']->status == 'cancel')
                        <span class="badge bg-danger">Canceled</span>
                    @endif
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
                @if ($data['header']->status == 'draft')
                <form action="{{ route('penerimaan.asset.mdc.update', $data['header']->id) }}" id="form_transfer" method="POST">
                    @csrf
                @endif
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <fieldset class="form-group border p-3">
                                <h4 class="text-primary mb-2">Material Request Detail:</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Material Request Number <span class="text-danger">*</span></strong>
                                            <input type="hidden" name="mr_id" id="mr_id" class="form-control required" value="{{ $data['header']->mr_id ?? null }}" readonly>
                                            <input type="hidden" name="mr_type" id="mr_type" class="form-control required" value="{{ $data['header']->mr_type ?? null }}" readonly>
                                            <input type="text" name="mr_number" id="mr_number" class="form-control form-control-sm required" placeholder="Material Request Number" value="{{ $data['header']->mr_number ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Requester</strong>
                                            <input type="text" name="requester" id="requester" class="form-control form-control-sm" placeholder="Requester" value="{{ $data['header']->requester ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Item/Service Type</strong>
                                            <input type="text" name="item_service_type" id="item_service_type" class="form-control form-control-sm" placeholder="Item/Service Type" value="{{ $data['header']->item_service_type ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Purchase Type</strong>
                                            <input type="text" name="purchase_type" id="purchase_type" class="form-control form-control-sm" placeholder="Purchase Type" value="{{ $data['header']->purchase_type ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Requester Name</strong>
                                            <input type="hidden" name="requester_id" id="requester_id" class="form-control form-control-sm" placeholder="Requester Name" value="{{ $data['header']->requester_id ?? null }}" readonly>
                                            <input type="text" name="requester_name" id="requester_name" class="form-control form-control-sm" placeholder="Requester Name" value="{{ $data['header']->requester_name ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Department Request</strong>
                                            <input type="hidden" name="department_request_id" id="department_request_id" class="form-control form-control-sm" placeholder="Department Request" value="{{ $data['header']->department_request_id ?? null }}" readonly>
                                            <input type="text" name="department_request" id="department_request" class="form-control form-control-sm" placeholder="Department Request" value="{{ $data['header']->department_request ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Branch</strong>
                                            <input type="text" name="branch" id="branch" class="form-control form-control-sm" placeholder="Branch" value="{{ $data['header']->branch ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Creation Date</strong>
                                            <input type="text" name="creation_date" id="creation_date" class="form-control form-control-sm" placeholder="Creation Date" value="{{ Carbon::parse($data['header']->creation_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y') ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Fix Asset</strong>
                                            <input type="text" name="fix_asset" id="fix_asset" class="form-control form-control-sm" placeholder="Fix Asset" value="{{ $data['header']->fix_asset ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Fix Asset ID</strong>
                                            <input type="text" name="fix_asset_id" id="fix_asset_id" class="form-control form-control-sm" placeholder="Fix Asset ID" value="{{ $data['header']->fix_asset_id ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Description</strong>
                                            <textarea class="form-control" rows="4" id="description" name="description" spellcheck="false" readonly>{{ $data['header']->description ?? null }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Item Class</strong>
                                            <input type="hidden" name="item_class_id" id="item_class_id" class="form-control form-control-sm" placeholder="Item Class" value="{{ $data['header']->item_class_id ?? null }}" readonly>
                                            <input type="text" name="item_class" id="item_class" class="form-control form-control-sm" placeholder="Item Class" value="{{ $data['header']->item_class ?? null }}" readonly>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Receiving Date <span class="text-danger">*</span></strong>
                                            <input type="text" name="receive_date" id="receive_date" class="form-control form-control-sm required" placeholder="Receiving Date" value="{{ Carbon::parse($data['header']->receive_date)->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d') ?? null }}"  {{ $data['header']->status != 'draft' ? 'disabled' : '' }}>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Asset Department <span class="text-danger">*</span></strong>
                                            <select class="multi-select form-control form-control-sm select2 required" id="asset_department" name="asset_department" {{ $data['header']->status != 'draft' ? 'disabled' : '' }}>
                                                <option value="">Select Department</option>
                                                @foreach($data['department'] as $row)
                                                    <option value="{{$row->department_hris_id}}" {{ $data['header']->asset_department_id == $row->department_hris_id ? 'selected' : '' }}>{{ $row->department_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset class="form-group border p-3">
                                <h4 class="text-primary mb-2">Material Request Item:</h4>
                                @if ($data['header']->status == 'draft')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <button type="button" id="btn_search_item" class="btn waves-effect waves-light btn-ft btn-success border-left-end btn-sm">Find Assets From MR {{ $data['header']->mr_number }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <div class="table-responsive">
                                    <table id="datatable-temp" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                @if ($data['header']->status == 'draft')
                                                <th style="width: 50px;">Action</th>
                                                @endif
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
                        @if ($data['header']->status == 'draft')
                        <div class="col-xs-12 mb-3 text-center">
                            <button type="button" id="button_save" class="btn btn-primary">Save</button>
                        </div>
                        @endif
                    </div>
                @if ($data['header']->status == 'draft')
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($data['header']->status == 'draft')
<div id="modal_item" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Assets</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <fieldset class="form-group border p-3">
                    <h4 class="text-primary mb-2">List Assets Material Request - {{ $data['header']->mr_number }}</h4>
                    <div class="table-responsive">
                        <table id="datatable2" class="display table table-auto table-hover dtMRDetail">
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
@endif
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

        $('#datatable2').DataTable();

        function destroyDataTable() {
            if ($.fn.dataTable.isDataTable('#datatable2')) {
                $("#datatable2").DataTable().clear().destroy();
                $('.datatable_length, .dataTables_filter').remove();
            }
            table_mr_detail();
        }
  
        var table_temp = $('#datatable-temp').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('penerimaan.asset.mdc.data.detail') }}",
                data: function (d) {
                    d.form_type = 'show';
                    d.header_id = `{{ $data['header']->id }}`;
                }
            },
            columns: [
                @if ($data['header']->status == 'draft')
                { data: 'action', orderable: false, searchable: false },
                @endif
                { data: 'fix_asset_number' },
                { data: 'fix_asset_name' },
                { data: 'category_item_name' },
                { data: 'manufacture_name' },
                { data: 'uom' },
                { data: 'project_name' },
                // Add more columns if needed
            ],
            order: [[ 2, 'asc' ]],
        });

        function list_mr_detail(mr_id) {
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
                    table_mr_detail(data);
                },
                error: function (data) {
                    LoadingOverlay.hide();
                    alert("error get data material request or data not found");
                }
            });
        }

        function table_mr_detail(myData = {action: '', fix_asset_number: '', item_name:'', item_category:'', manufacture_name:'', uom:'', project_name:''}) {
            if ($.fn.dataTable.isDataTable('#datatable2')) {
                $("#datatable2").DataTable().clear().destroy();
            }
            $('#datatable2').DataTable({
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
            });
        }

        @if ($data['header']->status == 'draft')
        $('#btn_search_item').click(function(){
            mr_id = $('#mr_id').val();

            list_mr_detail(mr_id);
            $('#modal_item').modal('toggle');
        });

        $('#modal_item').on('hidden.bs.modal', function () {
            destroyDataTable();
        });

        $('#datatable2').on('click', '.btn_add', function() {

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
                    header_id: "{{ $data['header']->id }}",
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
        @endif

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
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
        });

        @if ($data['header']->created_by == auth()->user()->samaccountname)
            @can('penerimaan_asset_mdc_cancel')
            $('#btn_cancel').click(function() {
                var id = $(this).data('id');
                var mr_number = $(this).data('mr_number');
                
                Swal.fire({
                    title: 'Are you sure want to cancel receiving asset number with material request number ' + mr_number + '?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ok',
                    showLoaderOnConfirm: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('penerimaan.asset.mdc.cancel') }}",   
                            method: "POST",  
                            headers: {'x-csrf-token': "{{ csrf_token() }}" },
                            data: {
                                id: id,
                                mr_number: mr_number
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
                                window.location.reload()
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
            @endcan

            @can('penerimaan_asset_mdc_confirm')
            $('#btn_confirm').click(function() {
                var id = $(this).data('id');
                var receive_number = $(this).data('receive_number');
                
                Swal.fire({
                    title: 'Are you sure want to confirm receiving asset number ' + receive_number + '?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ok',
                    showLoaderOnConfirm: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('penerimaan.asset.mdc.confirm') }}",   
                            method: "POST",  
                            headers: {'x-csrf-token': "{{ csrf_token() }}" },
                            data: {
                                id: id,
                                receive_number: receive_number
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
                                window.location.reload();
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
            @endcan
        @endif

        @if ($data['header']->status == 'draft')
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
        @endif
    });
</script>
@endsection