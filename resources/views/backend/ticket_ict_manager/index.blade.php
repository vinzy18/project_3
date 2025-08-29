@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">List Ticket ICT</h4>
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
                                <th>From</th>
                                <th>Assigned To</th>
                                <th>Severity</th>
                                <th>Subject</th>
                                <th>Created Date</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Ticket Number" /></th>
                                <th></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Ticket Creator" /></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Ticket Employee" /></th>
                                <th></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Subject" /></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Date" /></th>
                                <th></th>
                            </tr>
                        </tfoot>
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
            ajax: '{{ route('ticket.ict.manager.data') }}',
            columns: [
                { data: 'action', orderable: false, searchable: false },
                { data: 'ticket_number' },
                { data: 'status_id' },
                { data: 'creator_name' },
                { data: 'assign_to' },
                { data: 'ict_severity_id'},
                { data: 'subject'},
                { data: 'created_at'},
                { data: 'progress' },
                // Add more columns if needed
            ],
            initComplete: function() {
                this.api()
                    .columns()
                    .every(function() {
                        var that = this;
                        $('input', this.footer()).on('keyup change clear', function() {
                            if (that.search() !== this.value) {
                                that.search(this.value).draw();
                            }
                        });
                    });
            }
        });

        $('#viewForm')
    });
</script>
@endsection