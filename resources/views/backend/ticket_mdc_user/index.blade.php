@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Ticket User</h4>
                </div>
                <div class="col-auto">
                    @can('mdc_tickets_user_create')
                    <a href="{{ route('mdc.ticket.employee.create') }}" class="btn btn-info btn-xs mdi mdi-plus mdi-18px"> Create Ticket</a>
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
                    <table id="datatable" class="display table table-auto table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Status</th>
                                <th>Ticket No.</th>
                                <th>Category</th>
                                <th>Tools Name</th>
                                <th>Case</th>
                                <th>Subject</th>
                                <th>To</th>
                                <th>Created Date</th>
                                <th>Progress</th>
                                <!-- <th>Progress</th> -->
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
            ajax: '{{ route('ticket.mdc.datatables') }}',
            columns: [
                { data: 'action', orderable: false, searchable: false },
                { data: 'status_ticket' },
                { data: 'ticket_number' },
                { data: 'category_id' },
                { data: 'alat' },
                { data: 'case_id'},
                { data: 'subject'},
                { data: 'to'},
                { data: 'created_at'},
                { data: 'progress' },
                // Add more columns if needed
            ]
        });

        $('#deleteForm')
    });
</script>
@endsection