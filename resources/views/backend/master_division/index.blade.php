@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Division Lists</h4>
                </div>
                <div class="col-auto">
                    @can('sync_division')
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
                    <table id="datatable" class="display table table-auto table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Division Name</th>
                                <th>Description</th>
                                <th>Location</th>
                                <th>Head of Division</th>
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
        ajax: '{{ route('master.division.data') }}',
        columns: [
            { data: 'no' },
            { data: 'nama_divisi' },
            { data: 'description' },
            { data: 'lokasi' },
            { data: 'nama_kepala_divisi' },
        ]
    });

    $('#syncData').click(function() {
        let reservation_id = $(this).data("id");
        Swal.fire({
            title: 'Sync data from division HRIS?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('master.division.sync_data') }}",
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
                                text: "Sync data division successfull",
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
                            text: data.message,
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