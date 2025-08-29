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
            @can('access_inventory_transfer_pengeluaran_ict')
            <a href="{{ route('ict.transfer.pengeluaran.index') }}" class="btn btn-danger btn-sm mdi mdi-arrow-left"> Back</a>
            @endcan
        </div>
        <div class="col-md-6 text-end">
            @if ($data['header_transfer']->status == 'draft')
                @if ($data['header_transfer']->created_by == auth()->user()->samaccountname)
                    @can('inventory_transfer_pengeluaran_ict_cancel')
                    <button type="button" class="btn btn-danger btn-xs mb-2" id="btn_cancel" data-id="{{ $data['header_transfer']->id }}"
                        data-no_transfer="{{ $data['header_transfer']->no_transfer }}">Cancel Transfer</button>
                    @endcan
                @endif
                @can('inventory_transfer_pengeluaran_ict_approve')
                <button type="button" class="btn btn-success btn-xs mb-2" data-id="{{ $data['header_transfer']->id }}"
                    data-no_transfer="{{ $data['header_transfer']->no_transfer }}" id="btn_approve">Approve Transfer</button>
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
                    <h4 class="card-title">Expense Item Master - <?= $data['header_transfer']->no_transfer; ?></h4>
                </div>
                <div class="col-auto">
                    @if ($data['header_transfer']->status == 'draft')
                        <span class="badge bg-warning">Draft</span>
                    @elseif ($data['header_transfer']->status == 'approve')
                        <span class="badge bg-success">Approved</span>
                    @elseif ($data['header_transfer']->status == 'cancel')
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
                                    <strong>Expense Number</strong>
                                    <input type="text" name="no_transfer" class="form-control required" placeholder="Expense Number" value="<?= $data['header_transfer']->no_transfer; ?>" readonly>
                                    <input type="hidden" name="relation_to" class="form-control required" value="ICT">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Expense Date</strong>
                                    <input type="text" name="tanggal" id="tanggal" class="form-control required" placeholder="Expense Date" value="<?= Carbon::parse($data['header_transfer']->tanggal)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y'); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Expense To</strong>
                                    <select class="multi-select form-control form-control-sm select2 required" disabled id="relation_to" name="relation_to">
                                        @foreach($data['department'] as $row)
                                            <option value="{{$row->department_name}}" <?= $data['header_transfer']->relation_from == $row->department_name ? 'selected' : ''; ?>>{{ $row->department_name }}</option>
                                        @endforeach
                                        <option value="ASSET" <?= $data['header_transfer']->relation_to == 'ASSET' ? 'selected' : ''; ?>>ASSET</option>
                                        <option value="LAINNYA" <?= $data['header_transfer']->relation_to == 'LAINNYA' ? 'selected' : ''; ?>>LAINNYA</option>
                                    </select>
                                    <input type="text" name="relation_to_text" id="relation_to_text" class="form-control" style="display: none;" placeholder="Relation To" value="<?= $data['header_transfer']->relation_to_text; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Receiving From</strong>
                                    <input type="text" name="relation_from" id="relation_from" class="form-control" placeholder="Relation To" value="<?= $data['header_transfer']->relation_from; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong>Remarks</strong>
                                    <textarea class="form-control required" rows="4" id="catatan" name="catatan" spellcheck="false" readonly><?= $data['header_transfer']->catatan; ?></textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <fieldset class="form-group border p-3">
                            <h4 class="text-primary mb-3">Data Item:</h4>
                            @if ($data['header_transfer']->status == 'draft')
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
                            @endif
                            <div class="table-responsive">
                                <table id="datatable-detail" class="display table table-auto table-hover" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            @if ($data['header_transfer']->status == 'draft')
                                            <th style="width: 50px;">Action</th>
                                            @endif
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
@if ($data['header_transfer']->status == 'draft')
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
</script>
@endif
<script>
    $(document).ready(function() {
        var table_temp = $('#datatable-detail').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('ict.transfer.pengeluaran.detail_item') }}",
                data: function (d) {
                    d.id = '{{ $data['header_transfer']->id }}';
                }
            },
            columns: [
                @if ($data['header_transfer']->status == 'draft')
                { data: 'action' },
                @endif
                { data: 'kode_item' },
                { data: 'item_name' },
                { data: 'qty', className: 'text-center' },
                // Add more columns if needed
            ]
        });

        if ($('#relation_to').val() == 'ASSET' || $('#relation_to').val() == 'LAINNYA') {
            $('#relation_to_text').show();
        } else {
            $('#relation_to_text').hide();
        }

        @if ($data['header_transfer']->status == 'draft')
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
                    url: '{{ route('ict.transfer.pengeluaran.add_item') }}',
                    headers: {'x-csrf-token': "{{ csrf_token() }}" },
                    data: {
                        id: item_id,
                        header_id: "{{ $data['header_transfer']->id }}",
                        item_name: item_name,
                        gudang: "{{ $data['header_transfer']->gudang }}",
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

            $('#datatable-detail').on('change', '.input_qty', function() {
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
                    url: '{{ route('ict.transfer.pengeluaran.update_item') }}',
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

            $('#datatable-detail').on('click', '.btn_remove', function() {
                let item_name = $(this).data('item_name');
                let alat_id = $(this).data('id');

                $.ajax({
                    type: 'DELETE',
                    url: '{{ route('ict.transfer.pengeluaran.delete_item') }}',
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
            
            @if ($data['header_transfer']->created_by == auth()->user()->samaccountname)
                @can('inventory_transfer_pengeluaran_ict_cancel')
                $('#btn_cancel').click(function() {
                    var id = $(this).data('id');
                    var no_transfer = $(this).data('no_transfer');
                    
                    Swal.fire({
                        title: 'Are you sure want to cancel transfer number ' + no_transfer + '?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ok',
                        showLoaderOnConfirm: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route('ict.transfer.pengeluaran.cancel') }}",   
                                method: "POST",  
                                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                                data: {
                                    id: id,
                                    no_transfer: no_transfer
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
            @can('inventory_transfer_pengeluaran_ict_approve')

            $('#btn_approve').click(function() {
                var id = $(this).data('id');
                var no_transfer = $(this).data('no_transfer');
                
                Swal.fire({
                    title: 'Are you sure want to approve transfer number ' + no_transfer + '?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ok',
                    showLoaderOnConfirm: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('ict.transfer.pengeluaran.approve') }}",   
                            method: "POST",  
                            headers: {'x-csrf-token': "{{ csrf_token() }}" },
                            data: {
                                id: id,
                                no_transfer: no_transfer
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