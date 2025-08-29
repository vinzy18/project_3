@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Delivered Asset List</h4>
                </div>
                <div class="col-auto">
                    @can('penyerahan_asset_ict_create')
                    <a href="{{ route('penyerahan.asset.ict.create') }}" class="btn btn-info btn-xs mdi mdi-plus mdi-18px"> Create Deliver Form</a>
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
                <div class="default-tab mb-3">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#personal" aria-selected="false" role="tab" tabindex="-1">Personal</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#pic" aria-selected="false" role="tab" tabindex="-1">PIC</a>
                        </li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="personal" role="tabpanel">
                        <div class="pt-4">
                            <div class="table-responsive">
                                <table id="datatable" class="display" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Action</th>
                                            <th>Form Number</th>
                                            <th>Asset Number</th>
                                            <th>Asset Name</th>
                                            <th>Hostname</th>
                                            <th>Service Tag</th>
                                            <th>Employee Receiver</th>
                                            <th>Location</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pic" role="tabpanel">
                        <div class="pt-4">
                            <div class="table-responsive">
                                <table id="datatable-2" class="display" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Action</th>
                                            <th>Form Number</th>
                                            <th>Asset Number</th>
                                            <th>Asset Name</th>
                                            <th>Hostname</th>
                                            <th>Service Tag</th>
                                            <th>Employee Receiver</th>
                                            <th>Location</th>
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
            ajax: "{{ route('penyerahan.asset.ict.data') }}",
            columns: [
                { data: 'no' },
                { data: 'action', orderable: false, searchable: false },
                { data: 'form_number' },
                { data: 'asset_code' },
                { data: 'asset_name' },
                { data: 'hostname' },
                { data: 'service_tag' },
                { data: 'employee' },
                { data: 'location' },
                { data: 'status' },
                // Add more columns if needed
            ]
        });

        var table2 = $('#datatable-2').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('penyerahan.asset.ict.pic.data') }}",
            columns: [
                { data: 'no' },
                { data: 'action', orderable: false, searchable: false },
                { data: 'form_number' },
                { data: 'asset_code' },
                { data: 'asset_name' },
                { data: 'hostname' },
                { data: 'service_tag' },
                { data: 'employee' },
                { data: 'location' },
                { data: 'status' },
                // Add more columns if needed
            ]
        });

        $('#datatable').on('click', '.btn_cancel', function() {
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
                        url: "{{ route('ict.transfer.penerimaan.cancel') }}",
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

        $('#datatable').on('click', '.btn_approve', function() {
            var id = $(this).data('id');
            var form_number = $(this).data('form');

            Swal.fire({
                title: 'Are you sure want to approve Handover Form Number ' + form_number + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ok',
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('penyerahan.asset.ict.approve') }}",
                        method: "POST",
                        headers: {'x-csrf-token': "{{ csrf_token() }}" },
                        data: {
                            id: id,
                            user_type: 'superior',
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

        $('#datatable-2').on('click', '.btn_approve', function() {
            var id = $(this).data('id');
            var form_number = $(this).data('form');

            Swal.fire({
                title: 'Are you sure want to approve Handover Form Number ' + form_number + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ok',
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('penyerahan.asset.ict.approve') }}",
                        method: "POST",
                        headers: {'x-csrf-token': "{{ csrf_token() }}" },
                        data: {
                            id: id,
                            user_type: 'superior',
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
                            table2.ajax.reload();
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
