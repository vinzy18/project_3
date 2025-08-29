@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Asset Requirement List</h4>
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
                    <table id="datatable" class="display" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Reference Code</th>
                                <th>RRF Status</th>
                                <th>Requestor</th>
                                <th>NIK Requestor</th>
                                <th>Departemen</th>
                                <th>Require Date</th>
                                <th>Recruitment Reason</th>
                                <th>Status</th>
                                <th>Asset Status</th>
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
            ajax: "{{ route('rrf.asset.requirement.data') }}",
            columns: [
                { data: 'action', orderable: false, searchable: false },
                { data: 'reference_code' },
                { data: 'rrf_status'},
                { data: 'requestor_name' },
                { data: 'requestor_nik' },
                { data: 'dept_id' },
                { data: 'require_date' },
                { data: 'recruitment_reason' },
                { data: 'status' },
                { data: 'deliver_type' },
                // Add more columns if needed
            ]
        });
    });
</script>
@endsection
