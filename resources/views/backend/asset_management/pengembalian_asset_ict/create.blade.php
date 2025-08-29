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
                    <h4 class="card-title">Create Returning Asset Form</h4>
                </div>
                <div class="col-auto">
                    @can('access_pengembalian_asset_ict')
                    <a href="{{ route('pengembalian.asset.ict.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('pengembalian.asset.ict.store')  }}" id="returning_form" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <strong>Form Number</strong>
                                        <input type="text" name="form_number" class="form-control required" placeholder="Form Number" value="Automatically by system" readonly>
                                        <input type="hidden" name="relation_to" class="form-control required" value="ICT">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <strong>Asset Request</strong>
                                        <div class="input-group">
                                            <select id="asset_request" name="asset_request" class="form-control required" required placeholder="Choose one">
                                                <option value="personal">Personal</option>
                                                <option value="pic">PIC</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Search Employee</strong>
                                        <div class="input-group">
                                            <input class="form-control" id="search_employee" value="" placeholder="Employee">
                                            <button type="button" id="btn_search_employee" class="btn waves-effect waves-light btn-ft btn-success border-left-end">Search</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <strong>Return By</strong>
                                        <div class="input-group">
                                            <select id="return_by" name="return_by" class="form-control required" required placeholder="Choose one" disabled>
                                            </select>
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
                                                <div class="row pt-3 mt-1 accordion__body--text emp_form">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Full Name</strong>
                                                            <input type="text" name="fullname" id="fullname" class="form-control required" readonly placeholder="Full Name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>NIK</strong>
                                                            <input type="text" name="nik" id="nik" class="form-control required" readonly placeholder="NIK">
                                                            <input type="hidden" name="employee_id" id="employee_id" class="form-control"/>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Position</strong>
                                                            <input type="text" name="position" id="position" class="form-control required" readonly placeholder="Position">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Department</strong>
                                                            <input type="text" name="department_employee" id="department_employee" class="form-control required" readonly placeholder="Department">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Work Location</strong>
                                                            <input type="text" name="location" id="location" class="form-control required" readonly placeholder="Location">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title text-primary">Asset List</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table id="table-asset" class="table-asset table table-responsive-md">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:50px;">

                                                            </th>
                                                            <th><strong>Asset Number</strong></th>
                                                            <th><strong>Asset Name</strong></th>
                                                            <th><strong>Location</strong></th>
                                                            <th><strong>Hostname</strong></th>
                                                            <th><strong>Serial Number</strong></th>
                                                            <th><strong>Received Date</strong></th>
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
                            <hr>
                            <fieldset class="form-group border p-3">
                                <div class="row">
                                    <div class="col-md-9">
                                        <h4 class="text-primary mb-2">Data Item:</h4>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="datatable-temp" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Action</th>
                                                <th style="width: 200px;">Asset Code</th>
                                                <th style="width: 200px;">Item Code</th>
                                                <th style="width: 300px;">Item Name</th>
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
        $('#return_by').change(function(){
            console.log($(this).val());
        })

        $('#tanggal').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        var table_temp = $('#datatable-temp').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('penyerahan.asset.ict.temp.data') }}",
                data: function (d) {
                    d.emp_nik = $('#nik').val();
                    d.operation = 'returning'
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

        var table_asset = $('#table-asset').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('pengembalian.asset.ict.asset.index') }}",
                data: function (d) {
                    d.emp_nik = $('#nik').val();
                    d.asset_request = $('#asset_request').val();
                }
            },
            columns: [
                { data: 'checklist' },
                { data: 'asset_code' },
                { data: 'asset_name' },
                { data: 'location' },
                { data: 'hostname' },
                { data: 'serial_number' },
                { data: 'received_date' },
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

        $('.dtEmp').on('click', '.btn_add', function() {
            let emp_nik = $(this).data('nik');
            let emp_name = $(this).data('nama_karyawan');
            let asset_request = $('#asset_request').val();

            // $('#nik').val(emp_nik)
            console.log(emp_nik);
            console.log(asset_request);
            $.ajax({
                type: 'POST',
                url: '{{ route('penyerahan.asset.ict.temp.store') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    emp_nik: emp_nik,
                    asset_request: asset_request,
                    operation: 'returning',
                },
                dataType: 'JSON',
                success:function(data){
                    console.log(data)
                    if(data.data.length == 0 || !asset_request){
                        if(!asset_request){
                            swal.fire({
                                title: "Asset Request is empty!",
                                text: "Choose Asset Request First",
                                icon: "error",
                            });
                        } else {
                            swal.fire({
                                title: "Asset not found!",
                                text: "There is no asset on this user",
                                icon: "error",
                            });
                        }
                        $('.emp_form').find('input').each(function() {
                            $(this).val('');
                        });
                        $('#return_by').prop('disabled', true);
                        $('#return_by').empty();
                        $('#return_by').selectpicker('refresh');
                        table_temp.ajax.reload();
                    } else {
                        var newOptions = `
                            <option value="${data.employee[0].nik}">User</option>
                            <option value="${data.manager.nik_karyawan}">Supervisor/Manager</option>
                        `
                        $('#modal_employee').modal('toggle');
                        $('#table_emp input').val('');
                        $('#fullname').val(data.employee[0].nama_karyawan)
                        $('#nik').val(data.employee[0].nik)
                        $('#employee_id').val(data.employee[0].id)
                        $('#position').val(data.employee[0].position)
                        $('#department_employee').val(data.employee[0].department)
                        $('#location').val(data.employee[0].lokasi_kerja)
                        table_temp.ajax.reload();
                        table_asset.ajax.reload();
                        $('#return_by').prop('disabled', false);
                        $('#return_by').html(newOptions)
                        $('#return_by').selectpicker('refresh');
                        // $('#asset_name').val(data.asset_name);
                    }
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

        $('#table-asset').on('click', '.btn_add', function() {
            let emp_nik = $('#nik').val();
            let asset_id = $(this).data('asset_id');
            let asset_request = $('#asset_request').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('penyerahan.asset.ict.temp.store') }}',
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                data: {
                    emp_nik: emp_nik,
                    operation: 'returning',
                    asset_request: asset_request,
                    asset_id: asset_id
                },
                dataType: 'JSON',
                success:function(data){
                    console.log(data)
                    table_asset.ajax.reload();
                    table_temp.ajax.reload();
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
                    table_asset.ajax.reload();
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
			$('#returning_form').find('input.required, textarea.required, select.required').each(function(){
				if ($(this).val() === '') {
					error = true;
					return false;
				}
			});
			if (error == true) {
				$('#returning_form').find('input.required, textarea.required, select.required').each(function() {
					$(this).css("border-color", "red");
					// $('#returning_form').find('.form-group .form-control .required .dropdown-toggle').css("border-color", "red");
                    // $('#return_by').selectpicker('refresh');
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
                $('#returning_form').submit();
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
