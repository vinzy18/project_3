@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Disposal Asset</h4>
                </div>
                <div class="col-auto">
                    @can('penerimaan_asset_mdc_create')
                    <a href="{{ route('pelepasan.asset.create') }}" class="btn btn-info btn-xs mdi mdi-plus mdi-18px"> Add Disposal Assets</a>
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
                                <th>Disposal Number</th>
                                <th>Disposal Asset</th>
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
            ajax: "{{ route('pelepasan.asset.datatables') }}",
            columns: [{
                    data: 'no'
                },
                {
                    data: 'action',
                    //     orderable: false,
                    //     searchable: false
                },
                {
                    data: 'disposal_no'
                },
                {
                    data: 'disposal_asset'
                },
                {
                    data: 'state',
                    render: function(data, type, row) {
                        return data === null ? '-' : data;
                    }
                }
            ]
        });
    });


    function saveBookValue(id) {
        Swal.fire({
            title: 'Are you sure to confirm?',
            showCancelButton: true,
            confirmButtonText: 'Save',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                // Perform AJAX request
                $.ajax({
                    url: '{{ route('pelepasan.asset.confirm') }}',
                    type: 'POST', // Use POST for updating data
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(data) {
                        Swal.fire({
                            title: "Success!",
                            icon: "success",
                            text: "Book value has been updated successfully.",
                            confirmButtonText: "Close",
                        }).then(() => {
                            // Redirect to the datatables route after success
                            window.location.href = '{{ route('pelepasan.asset.index') }}';
                        });
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: "Error!",
                            icon: "error",
                            text: "An error occurred while saving the book value. Please try again.",
                            confirmButtonText: "Close",
                        });
                    }
                });
            }
        });
    }
</script>
@endsection