@extends('backend.layout.app-master')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                  <h4 class="card-title">HOC Department {{ $data['department']->name }}</h4>
                  @can('access_hoc_department')
                    <button id="openModalBtn" class="btn btn-primary btn-sm mdi mdi-export fw-bold" data-bs-toggle="modal" data-bs-target="#modalExportHocDept"> Export HOC</button>
                  @endcan
             </div>
             <div class="card-body">
                 <div class="table-responsive ticket-table">
                    <table id="datatable" class="display table table-auto table-hover dataTablesCard table-responsive-xl" style="min-width: 845px">
                        <thead>
                            <tr>

                            <th>No</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Area Kerja</th>
                            <th>Waktu Observasi</th>
                            <th>Tipe Pelaporan</th>
                            <th>From</th>
                            <th>Assign To</th>
                            <th>Department</th>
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

@can('can_export_excel')
    {{-- Modal Export --}}
    <div id="modalExportHocDept" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formExportHocDept" action="{{ route('export.data') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Export Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="control-label">Period</label>
                            <input class="form-control input-limit-datepicker required" type="text" name="period"
                                id="period" value="<?= date('m/d/Y') ?> - <?= date('m/d/Y') ?>">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Export Type</label>
                            <select name="report_type" id="report_type_hoc_dept" class="form-control required">
                                @can('export_hoc_department')
                                    <option value="hoc_dept" selected>HOC Department</option>
                                @endcan
                            </select>
                        </div>
                        <input type="hidden" name="dept_id" id="dept_id" value="{{ $data['department']->id }}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary light" id="btn_export_hoc">Export</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan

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
            ajax: '{{ route('hoc.department.data') }}',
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
                { data: 'department'},
                // Add more columns if needed
                { data: 'action', orderable: false, searchable: false }
            ]
        });

        @can('can_export_excel')
        $('.input-limit-datepicker').daterangepicker({
            format: 'MM/DD/YYYY',
            minDate: '06/01/2015',
            maxDate: "<?= date('m/d/Y') ?>",
            buttonClasses: ['btn', 'btn-sm'],
            applyClass: 'btn-danger',
            cancelClass: 'btn-inverse',
            dateLimit: {
                days: 31
            }
        });

        $('#btn_export_hoc').on('click', function(event) {
            event.preventDefault();
            console.log($('#report_type_hoc_dept').val());
            console.log($('#dept_id').val());
            var error = false;

            $('#formExportHocDept').find('input.required, textarea.required').each(function(){
                if ($(this).val() === '') {
                    error = true;
                    return false;
                }
            });
            if (error == true) {
                $('#formExportHocDept').find('input.required, textarea.required').each(function() {
                    $(this).css("border-color", "red");
                    $('#formExportHocDept').find('.form-group .required .dropdown-toggle').css("border-color", "red");
                });
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Please complete this form!",
                    confirmButtonText: "Close",
                });

                return false;
            }

            if ($('#report_type_hoc_dept').val() == '') {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Please select export type!",
                    confirmButtonText: "Close",
                });

                return false;
            }
            $('#formExportHocDept').submit();
        });
        @endcan

    });
</script>

@endsection
