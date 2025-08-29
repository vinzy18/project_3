@extends('backend.layout.app-master')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="col">
                        <h4 class="card-title">Menu List</h4>
                    </div>
                    <div class="col-auto">
                        @can('menu_management_create')
                            <a href="{{ route('menu.manager.create') }}" class="btn btn-info btn-xs mdi mdi-plus mdi-18px"> Add
                                Menu</a>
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
                                    <th>Menu ID</th>
                                    <th>Menu Name</th>
                                    <th>Link</th>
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
                ajax: '{{ route('menu.manager.data') }}',
                columns: [{
                        data: 'no'
                    },
                    {
                        data: 'menu_id'
                    },
                    {
                        data: 'nama_menu'
                    },
                    {
                        data: 'link_menu'
                    },
                    // Add more columns if needed
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('#deleteForm')
        });
    </script>
@endsection
