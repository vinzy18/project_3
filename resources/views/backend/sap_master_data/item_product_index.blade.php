@extends('backend.layout.app-master')
@section('css')
<!-- Material date picker -->
<link href="{!! url('assets/vendor/datatables/css/rowGroup.dataTables.css') !!}" rel="stylesheet">
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Item Product Lists</h4>
                </div>
                <div class="col-auto">
                    @can('sync_sap_item_product')
                    <button type="button" class="btn btn-primary btn-xs btn-square mdi mdi-table-sync syncData" id="syncData">
                        Sync Data</button>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <p>{{ $message }}</p>
                </div>
                @endif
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
                <div class="table-responsive">
                    <table id="datatable" class="display table table-auto table-hover">
                        <thead>
                            <tr>
                                <th style="width: 30px;">No</th>
                                <th style="width: 60px;">Action</th>
                                <th style="width: 100px;">Item Code</th>
                                <th style="width: 300px;">Item Name</th>
                                <th style="width: 100px;">Item Group</th>
                                <th style="width: 300px;">Purc UOM</th>
                                <th style="width: 100px;">Sell UOM</th>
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
@endsection

@section('script')
<script src="{!! url('assets/vendor/datatables/js/rowGroup.dataTables.js') !!}"></script>
{{-- <script src="{!! url('assets/vendor/datatables/js/dataTables.rowGroup.js') !!}"></script> --}}
@parent
<script>
$(document).ready(function() {
    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('sap.item.product.data') }}',
            data: function(d) {
            }
        },
        scrollX: true,
        columns: [
            { data: 'no', width: '30px' },
            { data: 'print_qrcode', width: '60px' },
            { data: 'ItemCode', width: '100px' },
            { data: 'ItemName', width: '300px' },
            { data: 'ItmsGrpCod', width: '100px' },
            { data: 'SUom', width: '100px' },
            { data: 'IUom', width: '100px' },
        ],
    });

    $('#item_group_search').change(function() {
        table.ajax.reload();
    });

    $('#syncData').click(function() {
        let reservation_id = $(this).data("id");
        Swal.fire({
            title: 'Sync data from Item Product from SAP?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('sap.item.product.sync_data') }}",
                    method: "GET",
                    headers: {
                        'x-csrf-token': '{{ csrf_token() }}',
                    },
                    dataType: "json",
                    beforeSend: function() {
                        Swal.fire('Please wait');
                        Swal.showLoading();
                    },
                    success: function(res) {
                        if (res.error == false) {
                            swal.fire({
                                title: "Success!",
                                text: res.message,
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });

                            table.ajax.reload();
                        } else if (res.error == true) {
                            swal.fire({
                                title: "Failed!",
                                text: res.message,
                                icon: "error",
                            });
                        }
                    },
                    error: function(data) {
                        swal.fire({
                            title: "Failed!",
                            text: data.responseJSON.error,
                            icon: "error",
                        });
                    }
                });
            }
        });
    });
});
</script>
@endsection