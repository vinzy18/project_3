@extends('backend.layout.app-master')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6 justify-content-center">
        <div class="widget-stat card bg-primary card_group_filter_status cursor-pointer" data-status="all" role="button">
            <div class="card-body p-4">
                <div class="media">
                    <span class="me-3">
                        <i class="mdi mdi-desktop-tower-monitor fa-lg"></i>
                    </span>
                    <div class="media-body text-white text-end">
                        <p class="mb-1">Asset All</p>
                        <h3 class="text-white">{{ $data['count_all'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6 justify-content-center">
        <div class="widget-stat card bg-success card_group_filter_status cursor-pointer" data-status="available" role="button">
            <div class="card-body p-4">
                <div class="media">
                    <span class="me-3">
                        <i class="mdi mdi-check-circle-outline fa-lg"></i>
                    </span>
                    <div class="media-body text-white text-end">
                        <p class="mb-1">Asset Available</p>
                        <h3 class="text-white">{{ $data['count_available'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6 justify-content-center">
        <div class="widget-stat card bg-info card_group_filter_status cursor-pointer" data-status="used" role="button">
            <div class="card-body p-4">
                <div class="media">
                    <span class="me-3">
                        <i class="mdi mdi-minus-circle-outline fa-lg"></i>
                    </span>
                    <div class="media-body text-white text-end">
                        <p class="mb-1">Asset Used</p>
                        <h3 class="text-white">{{ $data['count_used'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6 justify-content-center">
        <div class="widget-stat card bg-danger card_group_filter_status cursor-pointer" data-status="disposal" role="button">
            <div class="card-body  p-4">
                <div class="media">
                    <span class="me-3">
                        <i class="mdi mdi-close-circle-outline fa-lg"></i>
                    </span>
                    <div class="media-body text-white text-end">
                        <p class="mb-1">Asset Inactive/Disposal</p>
                        <h3 class="text-white">{{ $data['count_disposal'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">
                        List Assets Master 
                        @if(!auth()->user()->hasRole('Financial Controller'))
                            - {{ $data['department']->nama_departemen }}
                        @endif
                    </h4>
                </div>
                <div class="col-auto">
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
                @can('can_export_excel')
                <div class="row">
                    <div class="form-group">
                        <a href="{{ route('export.asset.master') }}" class="btn btn-square btn-info mdi mdi-microsoft-excel mdi-20px"> Export</a>
                    </div>
                </div>
                @endcan
                <input type="hidden" id="filter_status" value="all">
                <div class="table-responsive">
                    <table id="datatable" class="display table table-auto table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Action</th>
                                <th>Fix Asset Number</th>
                                @if (auth()->user()->hasRole('Financial Controller')) 
                                <th>Asset Department</th>           <!-- kolom asset department untuk role Financial Controller -->
                                @endif
                                @if ($data['department']->hris_id == 3 || auth()->user()->hasRole('Financial Controller'))
                                <th>MR Number</th>
                                @endif
                                <th>Asset Name</th>
                                <th>Type</th>
                                <th>Merk</th>
                                <th>Serial Number</th>
                                @if ($data['department']->hris_id == 3 || auth()->user()->hasRole('Financial Controller'))
                                <th>Hostname</th>
                                @endif
                                <th>Location</th>
                                <th>Status</th>
                                @if ($data['department']->hris_id == 16 || auth()->user()->hasRole('Financial Controller'))
                                <th>Last Calibration Date</th>
                                @endif
                                @if ($data['department']->hris_id == 3 || auth()->user()->hasRole('Financial Controller'))
                                <th>Handover Status</th>
                                <th>Handover Form Number</th>
                                <th>Recipient User</th>
                                <th>Completeness Count</th>
                                @endif
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th></th> <!-- Skip Action column search -->
                                <th><input type="text" class="form-control shadow" placeholder="Search Fix Asset Number" /></th>
                                @if (auth()->user()->hasRole('Financial Controller'))
                                <th><input type="text" class="form-control shadow" placeholder="Search Asset Department" /></th>   <!-- searchbar asset department -->
                                @endif
                                @if ($data['department']->hris_id == 3 || auth()->user()->hasRole('Financial Controller'))
                                <th><input type="text" class="form-control shadow" placeholder="Search MR Number" /></th>
                                @endif
                                <th><input type="text" class="form-control shadow" placeholder="Search Fix Asset Name" /></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Category Item Name" /></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Merk" /></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Serial Number" /></th>
                                @if ($data['department']->hris_id == 3 || auth()->user()->hasRole('Financial Controller'))
                                <th><input type="text" class="form-control shadow" placeholder="Search Hostname" /></th>
                                @endif
                                <th><input type="text" class="form-control shadow" placeholder="Search Asset Location Name" /></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Asset Status" /></th>
                                @if ($data['department']->hris_id == 16 || auth()->user()->hasRole('Financial Controller'))
                                <th></th>
                                @endif
                                @if ($data['department']->hris_id == 3 || auth()->user()->hasRole('Financial Controller'))
                                <th></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search No Serah Terima" /></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search User" /></th>
                                <th><input type="text" class="form-control shadow" placeholder="Search Completeness Count" /></th>
                                @endif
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
        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            orderCellsTop: true,
            ajax:{
                url: '{{ route('master.assets.data') }}',
                type : 'GET',
                headers: {
                'x-csrf-token': '{{ csrf_token() }}',
                },
                data: {
                    status: function() { return $('#filter_status').val() },
                },
                datatype: 'json',
            },
            columns: [
                { data: 'no', name: 'id', searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
                { data: 'fix_asset_number', name: 'fix_asset_number' },
                @if (auth()->user()->hasRole('Financial Controller'))
                { data: 'asset_department', name: 'asset_department_name' },        // data asset department
                @endif
                @if ($data['department']->hris_id == 3 || auth()->user()->hasRole('Financial Controller'))
                { data: 'mr_number', name: 'mr_number' },
                @endif
                { data: 'fix_asset_name', name: 'fix_asset_name' },
                { data: 'type', name: 'type' },
                { data: 'merk', name: 'merk' },
                { data: 'serial_number', name: 'serial_number' },
                @if ($data['department']->hris_id == 3 || auth()->user()->hasRole('Financial Controller'))
                { data: 'hostname', name: 'hostname' },
                @endif
                { data: 'asset_location_name', name: 'asset_location_name' },
                { data: 'asset_status', name: 'asset_status' },
                @if ($data['department']->hris_id == 16 || auth()->user()->hasRole('Financial Controller'))
                { data: 'last_calibration', name: 'last_calibration_date' },
                @endif
                @if ($data['department']->hris_id == 3 || auth()->user()->hasRole('Financial Controller'))
                { data: 'status_serah_terima', name: 'status_serah_terima', searchable: false },
                { data: 'no_serah_terima', name: 'no_serah_terima' },
                { data: 'user_penerima', name: 'user_penerima' },
                { data: 'completeness_count', name: 'completeness_count' },
                @endif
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

        $('.card_group_filter_status').click(function() {
            let status = $(this).data('status');
            $('#filter_status').val(status);

            table.ajax.reload();
        });

        $('#datatable tfoot .th').each(function() {
            var title = $(this).text();
            $(this).html('<input type="text" class="form-control shadow" placeholder="search" />');
        });
    });

    $('#datatable').on('click', '.btn_remove', function () {
    let master_id = $(this).data('id');

    console.log(master_id)
    Swal.fire({
        title: 'Are you sure want to remove Master Assets ? ',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ok',
        showLoaderOnConfirm: true,
    }).then((result) => {
        if (result.isConfirmed) {
            // Manually build the DELETE URL with the ID
            $.ajax({
                url: '{{ route('master.assets.delete') }}',
                type: 'DELETE',
                 data: {
                    id: master_id // send the ID in the body
                },
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (data) {
                    window.location.href = '{{ route('master.assets.index') }}';
                    Swal.fire('Deleted!', data.message, 'success');
                },
                error: function (xhr) {
                    Swal.fire('Failed!', xhr.responseJSON?.message || 'Something went wrong', 'error');
                }
            });
        }
    });
});
</script>
@endsection
