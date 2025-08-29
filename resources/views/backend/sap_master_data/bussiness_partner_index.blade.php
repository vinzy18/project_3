@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Bussiness Partner Lists</h4>
                </div>
                <div class="col-auto">
                    @can('sync_sap_bussiness_partner')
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
                                <th>No</th>
                                <th style="width: 100px;">Card Code</th>
                                <th style="width: 300px;">Card Name</th>
                                <th style="width: 100px;">Card Type</th>
                                <th style="width: 300px;">Address</th>
                                <th style="width: 100px;">City</th>
                                <th style="width: 100px;">Country</th>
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
        ajax: '{{ route('sap.bussiness.partner.data') }}',
        scrollX: true,
        scrollY: false,
        pageLength: 25,
        columns: [
            { data: 'no' },
            { data: 'CardCode', width: '100px' },
            { data: 'CardName', width: '300px' },
            { data: 'CardType', width: '100px' },
            { data: 'Address', width: '300px' },
            { data: 'City', width: '100px' },
            { data: 'Country', width: '100px' },
        ]
    });

    $('#syncData').click(function() {
        let reservation_id = $(this).data("id");
        Swal.fire({
            title: 'Sync data from Bussiness Partner from SAP?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('sap.bussiness.partner.sync_data') }}",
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