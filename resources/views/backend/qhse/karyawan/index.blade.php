@extends('backend.layout.app-master')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                  <h4 class="card-title">HOC Employee</h4>
                  {{-- <button id="openModalBtn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal1">+ Create HOC</button> --}}
             </div>
             <div class="card-body">
                 <div class="table-responsive ticket-table">
                    <table id="datatable" class="display table table-auto table-hover dataTablesCard table-responsive-xl" style="min-width: 845px">
                        <thead>
                            <tr>
                            {{-- <th>
                                <div class="form-check custom-checkbox ms-2">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox2" required="">
                                    <label class="form-check-label" for="customCheckBox2"></label>
                                </div>
                            </th> --}}

                            <th>No</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Area Kerja</th>
                            <th>Waktu Observasi</th>
                            <th>Tipe Pelaporan</th>
                            <th>From</th>
                            <th>Assign To</th>
                            <th>End Date</th>
                            <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                        </tbody>

                    </table>
                </div>
            </div>
             {{-- @include('backend.qhse.admin.assignment') --}}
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
            ajax: '{{ route('hoc.karyawan.data') }}',
            columns: [
                { data: 'no' },
                { data: 'status_id'},
                { data: 'progress'},
                { data: 'area_kerja' },
                { data: 'tanggal_dan_waktu_observasi' },
                // { data: 'waktu_observasi'},
                { data: 'jenis_pelaporan'},
                { data: 'name' },
                { data: 'assign_to'},
                { data: 'end_date'},
                // Add more columns if needed
                { data: 'action', orderable: false, searchable: false }
            ]
        });


    });
</script>

@endsection
