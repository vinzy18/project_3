@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">List Request Form</h4>
                </div>
                <div class="col-auto">
                    @can('ict_requestform_user_create')
                    <a href="{{ route('ict.requestform.user.create') }}" class="btn btn-info btn-xs mdi mdi-plus mdi-18px"> Create Request Form</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif
                @if ($message = Session::get('failed'))
                    <div class="alert alert-danger">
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
                    <table id="datatable" class="display" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Request Form No.</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Item Request</th>
                                <th>Created Date</th>
                                <th>Approver</th>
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
        $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('ict.requestform.user.data') }}',
            columns: [
                { data: 'action', orderable: false, searchable: false },
                { data: 'requestform_number' },
                { data: 'status_id' },
                { data: 'progress' },
                { data: 'item_request'},
                { data: 'created_at'},
                { data: 'waiting_for'},
                // Add more columns if needed
            ]
        });

        $('#viewForm')
    });
</script>
@endsection
