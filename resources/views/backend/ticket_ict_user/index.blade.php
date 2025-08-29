@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">List Ticket ICT</h4>
                </div>
                <div class="col-auto">
                    @can('ticket_ict_user_create')
                    <a href="{{ route('ticket.ict.user.create') }}" class="btn btn-info btn-xs mdi mdi-plus mdi-18px"> Create Ticket</a>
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
                                <th>Ticket No.</th>
                                <th>Status</th>
                                <th>Severity</th>
                                <th>Assigned To</th>
                                <th>Subject</th>
                                <th>Created Date</th>
                                <th>Progress</th>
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
            ajax: '{{ route('ticket.ict.user.data') }}',
            columns: [
                { data: 'action', orderable: false, searchable: false },
                { data: 'ticket_number' },
                { data: 'status_id' },
                { data: 'ict_severity_id'},
                { data: 'assign_to' },
                { data: 'subject'},
                { data: 'created_at'},
                { data: 'progress' },
                // Add more columns if needed
            ]
        });

        $('#viewForm')
    });
</script>
@endsection
