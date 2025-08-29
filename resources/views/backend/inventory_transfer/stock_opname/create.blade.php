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
                    <h4 class="card-title">Create Stock Opname</h4>
                </div>
                <div class="col-auto">
                    @can('access_inventory_stock_opname')
                    <a href="{{ route('inventory.stock.opname.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('inventory.stock.opname.store') }}" id="form_transfer" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Stock Opname Number<span class="text-danger">*</span></strong>
                                        <input type="text" name="so_number" class="form-control required" placeholder="Stock Opname Number" value="Automatically by system" readonly>
                                        <input type="hidden" name="relation_from" class="form-control required" value="ICT">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Stock Opname Date<span class="text-danger">*</span></strong>
                                        <input type="text" name="tanggal" id="tanggal" class="form-control required" placeholder="Stock Opname Date">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Stock Opname Type<span class="text-danger">*</span></strong>
                                        <select class="multi-select form-control form-control-sm select2 required" id="so_type" name="so_type">
                                            <option value="">-</option>
                                            <option value="assets">ASSET (in This System)</option>
                                            <option value="item">ITEM (in This System)</option>
                                            <option value="obat/atk">SAP OPNAME</option>
                                        </select>
                                    </div>
                                    <div class="form-group" id="field_sap_wh" style="display: none;">
                                        <strong>Warehouse SAP Name<span class="text-danger">*</span></strong>
                                        <select class="multi-select form-control form-control-sm select2 required" id="whs_code" data-live-search="true" data-size="10" name="whs_code">
                                            <option value="">-</option>
                                            @foreach ($data['wh_sap'] as $row)
                                            <option value="{{ $row->WhsCode }}">{{ $row->WhsName }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Form Number<span class="text-danger">*</span></strong>
                                        <input type="text" name="nama_formulir" id="nama_formulir" class="form-control required" placeholder="Nama Formulir">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Penanggung Jawab<span class="text-danger">*</span></strong>
                                        <input type="text" name="penanggung_jawab" id="penanggung_jawab" class="form-control required" placeholder="Penanggung Jawab" value="{{ auth()->user()->name }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Remarks</strong>
                                        <textarea class="form-control required" rows="4" id="remarks" name="remarks" spellcheck="false"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 mb-3 text-center">
                            <button type="button" id="button_save" class="btn btn-primary">Start Opname</button>
                        </div>
                    </div>
                </form>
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
        $('#tanggal').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        $('#so_type').change(function() {
            let so_type = $('#so_type').val();

            $('#field_sap_wh').hide();
            $('#whs_code').val('');
            $('#whs_code').selectpicker('refresh');

            if (so_type == 'obat/atk') {
                $('#field_sap_wh').show();
                $('#whs_code').val('');
                $('#whs_code').selectpicker('refresh');
            }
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

            $('#form_transfer').submit();
        });
    });
</script>
@endsection