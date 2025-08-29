@extends('backend.layout.app-master')
@php
    use App\Models\HRIS\MasterEmployee;
    $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
@endphp
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Stock Opname List</h4>
                </div>
                <div class="col-auto">
                    @can('inventory_stock_opname_create')
                    <button type="button" id="btn_create" class="btn btn-info btn-xs mdi mdi-plus mdi-18px"> Create a New SO</button>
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
                                <th>Stock Opname Number</th>
                                <th>Stock Opname Type</th>
                                <th>Form Number</th>
                                <th>Stock Opname Date</th>
                                <th>Posting Date</th>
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
    function confirmDelete(id) {
        console.log('Confirm delete function called with id:', id);

        const isConfirmed = confirm('Are you sure?');

        if (isConfirmed) {
            console.log('Confirmation is confirmed. Proceeding with form submission...');
            // Submit the form
            document.getElementById('deleteForm' + id).submit();
        } else {
            console.log('User canceled the confirmation.');
        }

        // Prevent default form submission
        console.log('Preventing default form submission.');
        return false;
    }
</script>
<script>
    $(document).ready(function() {
        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('inventory.stock.opname.data') }}",
            columns: [
                { data: 'no' },
                { data: 'action', orderable: false, searchable: false },
                { data: 'stock_opname_number' },
                { data: 'so_type' },
                { data: 'nama_formulir' },
                { data: 'tgl_stockopname' },
                { data: 'tgl_posting' },
                { data: 'status_so' },
                // Add more columns if needed
            ]
        });

        @can('inventory_stock_opname_cancel')
        $('#datatable').on('click', '.btn_cancel', function() {
            var id = $(this).data('id');
            var stock_opname_number = $(this).data('stock_opname_number');

            Swal.fire({
                title: 'Are you sure want to cancel SO ' + stock_opname_number + '?',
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
        @endcan

        @can('inventory_stock_opname_approve')
        $('#datatable').on('click', '.btn_approve', function() {
            var id = $(this).data('id');
            var stock_opname_number = $(this).data('stock_opname_number');

            Swal.fire({
                title: 'Are you sure want to posting SO ' + stock_opname_number + '?',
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
        @endcan

        @can('inventory_stock_opname_create')
        $('#btn_create').click(function() {
            var status = $('#datatable').find('span.span_status').text();
            if (status === 'Draft') {
                swal.fire({
                    title: "Error!",
                    text: "The last Status SO is still draft. Please complete the process before creating a new one.",
                    icon: "error",
                });
                return false;
            }
            window.location.href = "{{ route('inventory.stock.opname.create') }}";
        });
        @endcan
    });
</script>
@endsection
