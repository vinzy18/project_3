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
            @can('access_inventory_stock_opname')
            <a href="{{ route('inventory.stock.opname.index') }}" class="btn btn-danger btn-sm mdi mdi-arrow-left"> Back</a>
            @endcan
        </div>
        <div class="col-md-6 text-end">
            @if ($data['header_so']->status_so == 'draft')
                @if ($data['header_so']->created_by == auth()->user()->samaccountname)
                    @can('inventory_stock_opname_cancel')
                    <button type="button" class="btn btn-danger btn-xs mb-2" id="btn_cancel" data-id="{{ $data['header_so']->id }}"
                        data-stock_opname_number="{{ $data['header_so']->stock_opname_number }}">Cancel Stock Opname</button>
                    @endcan
                @endif
                @can('inventory_stock_opname_approve')
                <button type="button" class="btn btn-success btn-xs mb-2" data-id="{{ $data['header_so']->id }}"
                    data-stock_opname_number="{{ $data['header_so']->stock_opname_number }}" id="btn_approve">Posting Stock Opname</button>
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
                    <h4 class="card-title">Stock Opname Item Master - <?= $data['header_so']->stock_opname_number; ?></h4>
                </div>
                <div class="col-auto">
                    @if ($data['header_so']->status_so == 'draft')
                        <span class="badge bg-warning">Draft</span>
                    @elseif ($data['header_so']->status_so == 'approve')
                        <span class="badge bg-success">Approved</span>
                    @elseif ($data['header_so']->status_so == 'cancel')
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

                <div class="row">
                    <div class="col-xs-12 mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Stock Opname Number</strong>
                                    <input type="text" name="stock_opname_number" class="form-control required" placeholder="Stock Opname Number" value="<?= $data['header_so']->stock_opname_number; ?>" readonly>
                                    <input type="hidden" name="relation_to" class="form-control required" value="ICT">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Stock Opname Date</strong>
                                    <input type="text" name="tanggal" id="tanggal" class="form-control required" placeholder="Stock Opname Date" value="<?= Carbon::parse($data['header_so']->tgl_stockopname)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y'); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Relation</strong>
                                    <input type="text" name="relation_from" id="relation_from" class="form-control" placeholder="Relation To" value="<?= $data['header_so']->gudang; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Stock Opname Type<span class="text-danger">*</span></strong>
                                    <select class="multi-select form-control form-control-sm select2 required" id="so_type" name="so_type" disabled>
                                        <option value="">-</option>
                                        <option value="assets" <?= $data['header_so']->so_type == 'assets' ? 'selected' : ''; ?>>ASSET (in This System)</option>
                                        <option value="item" <?= $data['header_so']->so_type == 'item' ? 'selected' : ''; ?>>ITEM (in This System)</option>
                                        <option value="obat/atk" <?= $data['header_so']->so_type == 'obat/atk' ? 'selected' : ''; ?>>SAP OPNAME</option>
                                    </select>
                                </div>
                                @if ($data['header_so']->so_type == 'obat/atk')
                                <div class="form-group" id="field_sap_wh">
                                    <strong>Warehouse SAP Name<span class="text-danger">*</span></strong>
                                    <select class="multi-select form-control form-control-sm select2 required" id="whs_code" data-live-search="true" data-size="10" name="whs_code" disabled>
                                        <option value="">-</option>
                                        @foreach ($data['wh_sap'] as $row)
                                        <option value="{{ $row->WhsCode }}" {{ $data['header_so']->whs_code == $row->WhsCode ? 'selected' : '' }}>{{ $row->WhsName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Form Number<span class="text-danger">*</span></strong>
                                    <input type="text" name="nama_formulir" id="nama_formulir" class="form-control required" placeholder="Nama Formulir" value="<?= $data['header_so']->nama_formulir; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Penanggung Jawab<span class="text-danger">*</span></strong>
                                    <input type="text" name="penanggung_jawab" id="penanggung_jawab" class="form-control required" placeholder="Penanggung Jawab" value="{{ $data['header_so']->penanggung_jawab }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Remarks</strong>
                                    <textarea class="form-control required" rows="4" id="remarks" name="remarks" spellcheck="false">{{ $data['header_so']->remarks }}</textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <fieldset class="form-group border p-3">
                            <h4 class="text-primary mb-3">Data Item:</h4>
                            @if ($data['header_so']->status_so == 'draft')
                                @if ($data['header_so']->so_type == 'assets' || $data['header_so']->so_type == 'item')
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
                                @elseif ($data['header_so']->so_type == 'obat/atk')
                                <div class="row justify-items-center justify-content-center mb-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="row mb-2 justify-items-center justify-content-center">
                                                <div id="reader" style="width: 300px;"></div>
                                            </div>
                                            <div class="input-group">
                                                <input class="form-control" id="search_sap_item" value="" placeholder="Item Code (Press Enter After Input)">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <form id="form_item_sap" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>Item Code<span class="text-danger">*</span></strong>
                                                <input type="text" name="item_code_sap" id="item_code_sap" class="form-control required" placeholder="Item Code"readonly>
                                                <input type="hidden" name="so_type" class="form-control required" value="<?= $data['header_so']->so_type; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <strong>Item Name<span class="text-danger">*</span></strong>
                                                <input type="text" name="item_name_sap" id="item_name_sap" class="form-control required" placeholder="Item Name"readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>Satuan</strong>
                                                <input type="text" name="satuan_sap" id="satuan_sap" class="form-control required" placeholder="Satuan"readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>Stock in SAP</strong>
                                                <input type="text" name="stock_sap" id="stock_sap" class="form-control required" placeholder="Stock in SAP"readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>Stock Real<span class="text-danger">*</span></strong>
                                                <input type="number" name="stock_real_sap" id="stock_real_sap" class="form-control required" placeholder="Stock Real">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>Selisih</strong>
                                                <input type="text" name="selisih_sap" id="selisih_sap" class="form-control required" placeholder="Selisih"readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>Expire Date</strong>
                                                <input type="text" name="exp_date_sap" id="exp_date_sap" class="form-control input_exp_date" placeholder="Expire Date">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>No Registrasi AKL/Batch/Lot</strong>
                                                <input type="text" name="no_registrasi_sap" id="no_registrasi_sap" class="form-control required" placeholder="No Registrasi AKL/Batch/Lot">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>Kondisi</strong>
                                                <select class="multi-select form-control form-control-sm select2 required" id="kondisi_sap" name="kondisi_sap">
                                                    <option value="good">Good</option>
                                                    <option value="not">Not Good</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>Rak Number</strong>
                                                <input type="text" name="rak_number" id="rak_number" class="form-control required" placeholder="Rak Number">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <strong>Rental</strong>
                                                <select class="multi-select form-control form-control-sm select2" id="rental" name="rental">
                                                    <option value="-"></option>
                                                    <option value="yes">Yes</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 mb-3 text-center">
                                        <button type="submit" id="button_submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                                <hr>
                                @endif
                            @endif
                            <div class="table-responsive">
                                <div class="row">
                                    <div class="col text-right">
                                        @can('export_excel_so')
                                        <form action="{{ route('inventory.stock.opname.export_opname') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="so_id" value="{{ $data['header_so']->id }}">
                                            <input type="hidden" name="report_type" value="list_all">
                                            <button type="submit" class="btn btn-info btn-sm mb-2 mdi mdi-microsoft-excel" id="btn_export_so" style="float: right!important; margin-right: 1.2rem!important;">
                                                Download
                                            </button>
                                        </form>
                                        @endcan
                                    </div>
                                </div>
                                <table id="datatable-detail" class="display table table-auto table-hover" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            @if ($data['header_so']->status_so == 'draft')
                                            <th style="width: 50px;">Action</th>
                                            @endif
                                            <th style="width: 100px;">Item Code</th>
                                            <th style="width: 100px;">Item Name</th>
                                            <th style="width: 80px;">Satuan</th>
                                            @if ($data['header_so']->so_type == 'obat/atk')
                                            <th style="width: 80px;" class="text-center">SAP</th>
                                            @else
                                            <th style="width: 80px;" class="text-center">Sistem</th>
                                            @endif
                                            <th style="width: 60px!important;" class="text-center">Fisik</th>
                                            <th style="width: 80px;" class="text-center">Rusak</th>
                                            <th style="width: 80px;" class="text-center">Stock</th>
                                            <th style="width: 80px;" class="text-center">Selisih</th>
                                            @if ($data['header_so']->so_type == 'obat/atk')
                                            <th style="width: 150px;" class="text-center">Expired Date</th>
                                            <th style="width: 150px;" class="text-center">Rak Number</th>
                                            <th style="width: 150px;" class="text-center">Rental</th>
                                            @else
                                            <th style="width: 150px;" class="text-center">Catatan</th>
                                            @endif
                                            <th style="width: 150px;" class="text-center">Created By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                    </div>
                </div>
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
                                <th>Satuan</th>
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
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
@if ($data['header_so']->status_so == 'draft')
<script>
    @if ($data['header_so']->so_type == 'obat/atk')
    function search_item_sap(params, whs_code) {
        $('#item_code_sap').val('');
        $('#item_name_sap').val('');
        $('#satuan_sap').val('');
        $('#stock_sap').val('');
        $.ajax({
            url: "{{ route('inventory.stock.opname.search_item_sap') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            cache: false,
            data: {
                params: params,
                whs_code: whs_code,
            },
            beforeSend: function(){
                LoadingOverlay.show();
            },
            success:function(data){
                LoadingOverlay.hide();
                $('#item_code_sap').val(data.ItemCode);
                $('#item_name_sap').val(data.ItemName);
                $('#satuan_sap').val(data.InvntryUom);
                $('#stock_sap').val(data.OnHand);
            },
            error: function (data) {
                LoadingOverlay.hide();
                swal.fire({
                    title: "Failed!",
                    text: data.responseJSON.error,
                    icon: "error",
                });
            }
        });
    }

    function onScanSuccess(decodedText, decodedResult) {
        $('#search_sap_item').val(decodedText);
        search_item_sap(decodedText, '{{ $data['header_so']->whs_code }}');
    }

    const html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", {
            fps: 10,
            qrbox: 250
        },
        /* verbose= */ false
    );
    html5QrcodeScanner.render(onScanSuccess);
    @endif

    @if ($data['header_so']->so_type == 'assets' || $data['header_so']->so_type == 'item')
    function list_item(params, type) {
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
                item_type: type,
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
                swal.fire({
                    title: "Failed!",
                    text: data.responseJSON.error,
                    icon: "error",
                });
            }
        });
    }

    function table_item(myData = {action: '', kode_item: '', item_name:'', sell_uom:'', stock:''}) {
        $(".dtAlat").DataTable().clear().destroy();
        $('.dtAlat').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [
                { data: 'action' },
                { data: 'kode_item' },
                { data: 'item_name' },
                { data: 'sell_uom' },
                { data: 'stock' },
            ],
            orderCellsTop: true,
            order: [[ 1, 'desc' ]],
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
    @endif
</script>
@endif
<script>
    $(document).ready(function() {
        $('.input_exp_date').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        var table_temp = $('#datatable-detail').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('inventory.stock.opname.detail_item') }}",
                data: function (d) {
                    d.id = '{{ $data['header_so']->id }}';
                }
            },
            order: [[2, 'asc']],
            lengthMenu: [[10, 20, 50, 100, -1], [10, 20, 50, 100, "All"]],
            lengthMenu: [20],
            columns: [
                @if ($data['header_so']->status_so == 'draft')
                { data: 'action', width: '50px' },
                @endif
                { data: 'kode_item', width: '100px' },
                { data: 'item_name', width: '150px' },
                { data: 'satuan', width: '80px' },
                @if ($data['header_so']->so_type == 'obat/atk')
                { data: 'qty_sap', className: 'text-center', width: '80px' },
                @else
                { data: 'qty_sistem', className: 'text-center', width: '80px' },
                @endif
                { data: 'qty_fisik', className: 'text-center', width: '80px' },
                { data: 'qty_rusak', className: 'text-center', width: '80px' },
                { data: 'qty_stock', className: 'text-center', width: '80px' },
                { data: 'qty_selisih', className: 'text-center', width: '80px' },
                @if ($data['header_so']->so_type == 'obat/atk')
                { data: 'expired_date', width: '150px' },
                { data: 'rak_number', width: '150px' },
                { data: 'rental', width: '150px' },
                @else
                { data: 'catatan', width: '150px' },
                @endif
                { data: 'created_by', width: '150px' },
                // Add more columns if needed
            ],
        });

        @if ($data['header_so']->status_so == 'draft')
            @if ($data['header_so']->so_type == 'assets' || $data['header_so']->so_type == 'item')
                $('#search_item').keypress(function(){
                    if (event.keyCode == 13) {
                        params_search = $('#search_item').val();

                        list_item(params_search, '{{ $data['header_so']->so_type }}');
                        $('#modal_item').modal('toggle');
                    }
                });

                $('#btn_search_item').click(function(){
                    params_search = $('#search_item').val();

                    list_item(params_search, '{{ $data['header_so']->so_type }}');
                    $('#modal_item').modal('toggle');
                });

                $('.dtAlat').on('click', '.btn_add', function() {
                    let item_id = $(this).data('id');
                    let kode_item = $(this).data('kode_item');
                    let item_name = $(this).data('item_name');
                    let sell_uom = $(this).data('sell_uom');

                    $.ajax({
                        type: 'POST',
                        url: '{{ route('inventory.stock.opname.add_item') }}',
                        headers: {'x-csrf-token': "{{ csrf_token() }}" },
                        data: {
                            id: item_id,
                            header_id: "{{ $data['header_so']->id }}",
                            so_type: "{{ $data['header_so']->so_type }}",
                            kode_item: kode_item,
                            item_name: item_name,
                            sell_uom: sell_uom,
                            gudang: "{{ $data['header_so']->gudang }}",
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
            @endif

            @if ($data['header_so']->so_type == 'obat/atk')
            $('#search_sap_item').keypress(function(){
                if (event.keyCode == 13) {
                    params_search = $('#search_sap_item').val();

                    search_item_sap(params_search, '{{ $data['header_so']->whs_code }}');
                }
            });

            $('#stock_real_sap').keyup(function(){
                var sap = $('#stock_sap').val();
                var real = $('#stock_real_sap').val();

                if ($(this).val() < 0) {
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "Qty cannot be less than 0!",
                        confirmButtonText: "Close",
                    });
                    $(this).val('');
                    return false;
                }

                jumlah = sap - real;
                $('#selisih_sap').val(jumlah);

            });

            @can('inventory_stock_opname_add_item')
            $('#form_item_sap').on('submit', function(event) {
                event.preventDefault();
                var error = false;
                $('#form_item_sap').find('input.required, textarea.required').each(function(){
                    if ($(this).val() === '') {
                        error = true;
                        return false;
                    }
                });
                if (error == true) {
                    $('#form_item_sap').find('input.required, textarea.required').each(function() {
                        $(this).css("border-color", "red");
                        $('#form_item_sap').find('.form-group .required .dropdown-toggle').css("border-color", "red");
                    });
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "Please complete this form!",
                        confirmButtonText: "Close",
                    });

                    return false;
                }

                var formData = new FormData($("#form_item_sap")[0]);
                formData.append('header_id', '{{ $data['header_so']->id }}');
                formData.append('gudang', '{{ $data['header_so']->gudang }}');
                $.ajax({
                    url: "{{ route('inventory.stock.opname.add_item') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData:false,
                    dataType: "json",
                    beforeSend :function() {
                        Swal.fire('Please wait')
                        Swal.showLoading()
                    },
                    success:function(res)
                    {
                        swal.close();
                        table_temp.ajax.reload();
                        $('#search_sap_item').val('');
                        $('#form_item_sap')[0].reset();
                        $('#kondisi_sap').val('good');
                        $('#kondisi_sap').selectpicker('refresh');
                        $('#rental').val('-');
                        $('#rental').selectpicker('refresh');
                    },
                    error:function(res)
                    {
                        swal.fire({
                            title: "Failed!",
                            text: res.responseJSON.message,
                            icon: "error",
                        });
                    }
                });
            });
            @endcan
            @endif

            @can('inventory_stock_opname_remove_item')
            $('#datatable-detail').on('change', '.input_qty_fisik, .input_qty_rusak', function() {
                let alat_id = $(this).data('id');
                let type = $(this).data('type');

                if ($(this).val() < 0) {
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "Qty cannot be less than 0!",
                        confirmButtonText: "Close",
                    });
                    $(this).val(0);
                    return false;
                }

                $.ajax({
                    type: 'POST',
                    url: '{{ route('inventory.stock.opname.update_item') }}',
                    headers: {'x-csrf-token': "{{ csrf_token() }}" },
                    data: {
                        id: alat_id,
                        input_value: $(this).val(),
                        type: type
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

            $('#datatable-detail').on('change', '.input_exp_date, .input_catatan, .input_rak_number, .input_rental', function() {
                let alat_id = $(this).data('id');
                let type = $(this).data('type');

                $.ajax({
                    type: 'POST',
                    url: '{{ route('inventory.stock.opname.update_item') }}',
                    headers: {'x-csrf-token': "{{ csrf_token() }}" },
                    data: {
                        id: alat_id,
                        input_value: $(this).val(),
                        type: type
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
            @endcan

            @can('inventory_stock_opname_remove_item')
            $('#datatable-detail').on('click', '.btn_remove', function() {
                let item_name = $(this).data('item_name');
                let alat_id = $(this).data('id');

                $.ajax({
                    type: 'DELETE',
                    url: '{{ route('inventory.stock.opname.delete_item') }}',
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
            @endcan

            @if ($data['header_so']->created_by == auth()->user()->samaccountname)
                @can('inventory_stock_opname_cancel')
                $('#btn_cancel').click(function() {
                    var id = $(this).data('id');
                    var stock_opname_number = $(this).data('stock_opname_number');

                    Swal.fire({
                        title: 'Are you sure want to cancel Stock Opname ' + stock_opname_number + '?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ok',
                        showLoaderOnConfirm: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route('inventory.stock.opname.cancel') }}",
                                method: "POST",
                                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                                data: {
                                    id: id,
                                    stock_opname_number: stock_opname_number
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
            @endif

            @can('inventory_stock_opname_approve')
            $('#btn_approve').click(function() {
                var id = $(this).data('id');
                var stock_opname_number = $(this).data('stock_opname_number');

                Swal.fire({
                    title: 'Are you sure want to posting Stock Opname ' + stock_opname_number + '?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ok',
                    showLoaderOnConfirm: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('inventory.stock.opname.approve') }}",
                            method: "POST",
                            headers: {'x-csrf-token': "{{ csrf_token() }}" },
                            data: {
                                id: id,
                                stock_opname_number: stock_opname_number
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
    });
</script>
@endsection
