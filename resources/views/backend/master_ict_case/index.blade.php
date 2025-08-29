@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Case List</h4>
                </div>
                <div class="col-auto">
                    @can('access_ict_case_master_create')
                    <a href="{{ route('ict.case.master.create') }}" class="btn btn-info btn-xs mdi mdi-plus mdi-18px"> Add Data</a>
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
                                <th>Category</th>
                                <th>Subcategory</th>
                                <th>Case</th>
                                <th>Active</th>
                                <th>Created By</th>
                                <th>Action</th>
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
        $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('ict.case.master.data') }}',
            columns: [
                { data: 'no' },
                { data: 'category_id' },
                { data: 'subcategory_id' },
                { data: 'name' },
                { data: 'active' },
                { data: 'created_by' },
                { data: 'action', orderable: false, searchable: false }
            ]
        });

        $('#deleteForm')
    });
    $(document).on('click', '.toggle-status', function () {
    let itemId = $(this).data('id');
        let button = $(this);

        $.ajax({
            url: '/ict_case_master/toggle_active/' + itemId, // This should match your route
            type: 'POST',
            data: { _token: "{{ csrf_token() }}" },
            success: function (response) {
                if (response.success) {
                    let newStatus = response.new_status ? 'Disable' : 'Enable';
                    let newClass = response.new_status ? 'btn-success' : 'btn-danger';

                    button.text(newStatus);
                    button.removeClass('btn-success btn-danger').addClass(newClass);
                }
                location.reload();
            },
            error: function () {
                alert('Failed to update status');
            }
        });
    });
</script>
@endsection
