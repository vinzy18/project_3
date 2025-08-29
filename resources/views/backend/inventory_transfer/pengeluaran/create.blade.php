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
                    <h4 class="card-title">Create an Expense Item Master</h4>
                </div>
                <div class="col-auto">
                    @can('access_inventory_transfer_pengeluaran_ict')
                    <a href="{{ route('ict.transfer.pengeluaran.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('ict.transfer.pengeluaran.store') }}" id="form_transfer" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Expense Number</strong>
                                        <input type="text" name="no_transfer" class="form-control required" placeholder="Expense Number" value="Automatically by system" readonly>
                                        <input type="hidden" name="relation_from" class="form-control required" value="ICT">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Expense Date</strong>
                                        <input type="text" name="tanggal" id="tanggal" class="form-control required" placeholder="Expense Date">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Expense To</strong>
                                        <select class="multi-select form-control form-control-sm select2 required" id="relation_to" name="relation_to">
                                            @foreach($data['department'] as $row)
                                                <option value="{{$row->department_name}}">{{ $row->department_name }}</option>
                                            @endforeach
                                            <option value="ASSET">ASSET</option>
                                            <option value="LAINNYA">LAINNYA</option>
                                        </select>
                                        <input type="text" name="relation_to_text" id="relation_to_text" class="form-control" style="display: none;" placeholder="Relation From">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Remarks</strong>
                                        <textarea class="form-control required" rows="4" id="catatan" name="catatan" spellcheck="false"></textarea>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <fieldset class="form-group border p-3">
                                <h4 class="text-primary mb-2">Data Item:</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input class="form-control" id="search_item" value="" placeholder="Search Item">
                                                <button type="button" id="btn_search_item" class="btn waves-effect waves-light btn-ft btn-success border-left-end">Search</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="datatable-temp" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Action</th>
                                                <th style="width: 200px;">Item Code</th>
                                                <th style="width: 400px;">Item Name</th>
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
                    <table id="datatable" class="display table table-auto table-hover dtAlat">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Item Code</th>
                                <th style="width: 350px;">Item Name</th>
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

<div id="modal_asset" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Asset</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="datatable_asset" class="display table table-auto table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Action</th>
                                <th>Fix Asset Number</th>
                                <th>Asset Name</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Serial Number</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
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
    function list_item(params) {
        $.ajax({
            url: "{{ route('inventory.transfer.temp.search.item') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            cache: false,
            data: {
                params: params,
                item_type: 'item',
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
    
    function table_asset() {
        $("#datatable_asset").DataTable().clear().destroy();
        $('#datatable_asset').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('master.assets.data') }}",
            columns: [
                { data: 'no' },
                { data: 'action2', orderable: false, searchable: false },
                { data: 'fix_asset_number' },
                { data: 'fix_asset_name' },
                { data: 'category_item_name' },
                { data: 'asset_location_name' },
                { data: 'serial_number' },
                { data: 'asset_status' },
                // Add more columns if needed
            ]
        });
    }
</script>
<script>
    $(document).ready(function() {
        $('#tanggal').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
  
        var table_temp = $('#datatable-temp').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('inventory.transfer.temp.data') }}",
                data: function (d) {
                    d.gudang = 'ICT';
                    d.operation = 'out';
                }
            },
            columns: [
                { data: 'action', orderable: false, searchable: false },
                { data: 'kode_item' },
                { data: 'item_name' },
                { data: 'qty' },
                // Add more columns if needed
            ]
        });

        $('#relation_to').change(function() {
            $('#relation_to_text').prop('readonly', false);
            $('#relation_to_text').val('');
            if ($(this).val() == 'ASSET' || $(this).val() == 'LAINNYA') {
                $('#relation_to_text').addClass('required');
                $('#relation_to_text').show();
                if ($(this).val() == 'ASSET') {
                    $('#relation_to_text').prop('readonly', true);
                }
            } else {
                $('#relation_to_text').removeClass('required');
                $('#relation_to_text').hide();
            }
        });

        $('#relation_to_text').click(function () {
            var relation_to = $('#relation_to').val();
            if (relation_to == 'ASSET') {
                table_asset();
                $('#modal_asset').modal('toggle');
            }
        });

        $('#datatable_asset').on('click', '.btn_add', function() {
            let fix_asset_number = $(this).data('fix_asset_number');
            $('#relation_to_text').val(fix_asset_number);
            $('#modal_asset').modal('hide');
        });

        $('#search_item').keypress(function(){
            if (event.keyCode == 13) {
                params_search = $('#search_item').val();

                list_item(params_search);
                $('#modal_item').modal('toggle');
            }
        });

        $('#btn_search_item').click(function(){
            params_search = $('#search_item').val();

            list_item(params_search);
            $('#modal_item').modal('toggle');
        });

        $('.dtAlat').on('click', '.btn_add', function() {
            let item_id = $(this).data('id');
            let item_name = $(this).data('item_name');

            $.ajax({
                type: 'POST',
                url: '{{ route('inventory.transfer.temp.store') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: item_id,
                    item_name: item_name,
                    gudang: 'ICT',
                    operation: 'out'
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
                    table_temp.ajax.reload();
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

            $.ajax({
                type: 'POST',
                url: '{{ route('inventory.transfer.temp.update') }}',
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
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                    table_temp.ajax.reload();
                }
            });
        });

        $('#datatable-temp').on('click', '.btn_remove', function() {
            let item_name = $(this).data('item_name');
            let alat_id = $(this).data('id');

            $.ajax({
                type: 'DELETE',
                url: '{{ route('inventory.transfer.temp.destroy') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    id: alat_id,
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
                    table_temp.ajax.reload();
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