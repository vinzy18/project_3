@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Receiving List</h4>
                </div>
                <div class="col-auto">
                    @can('penerimaan_asset_mdc_create')
                    <a href="{{ route('penerimaan.asset.mdc.create') }}" class="btn btn-info btn-xs mdi mdi-plus mdi-18px"> Add Receiving Assets</a>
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
                @if ($message = Session::get('error'))
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                        <ul>
                            <li>{{ $message }}</li>
                        </ul>
                    </div>
                @endif
                <div class="table-responsive">
                    <table id="datatable" class="display table table-auto table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Action</th>
                                <th>Receive Number</th>
                                <th>Receive Date</th>
                                <th>MR Number</th>
                                <th>Fix Asset ID</th>
                                <th>Requestor</th>
                                <th>Assets Count</th>
                                <th>Asset Department</th>
                                <th>Status</th>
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
@parent
<script>
    $(document).ready(function() {
        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('penerimaan.asset.mdc.data') }}",
            columns: [
                { data: 'no' },
                { data: 'action', orderable: false, searchable: false },
                { data: 'receive_number' },
                { data: 'receive_date' },
                { data: 'mr_number' },
                { data: 'fix_asset_id' },
                { data: 'requester_name' },
                { data: 'assets_count' },
                { data: 'asset_department_name' },
                { data: 'status' },
            ]
        });

        $('#datatable').on('click', '.btn_cancel', function() {
            var id = $(this).data('id');
            var receive_number = $(this).data('receive_number');
            
            Swal.fire({
                title: 'Are you sure want to cancel receiving asset number with receive number ' + receive_number + '?',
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
                            table.ajax.reload();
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

        $('#datatable').on('click', '.btn_confirm', function() {
            var id = $(this).data('id');
            var receive_number = $(this).data('receive_number');
            
            Swal.fire({
                title: 'Are you sure want to confirm receiving asset number with receive number ' + receive_number + '?',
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
                            table.ajax.reload();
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
    });
</script>
@endsection