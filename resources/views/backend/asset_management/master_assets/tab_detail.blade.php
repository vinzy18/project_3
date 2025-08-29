<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <!-- Nav tabs -->
                <div class="default-tab">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#maintenance" aria-selected="true" role="tab">Maintenance</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tracking" aria-selected="false" role="tab" tabindex="-1">Tracking</a>
                        </li>
                        @can('assets_master_mdc')
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#cal_tab" aria-selected="false" role="tab" tabindex="-1">Callibration</a>
                        </li>
                        @endcan
                        @can('assets_master_ict')
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#upgrade_tab" aria-selected="false" role="tab" tabindex="-1">Upgrades</a>
                        </li>
                        @endcan
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#accesories" aria-selected="false" role="tab" tabindex="-1">Completeness of Assets</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="maintenance" role="tabpanel">
                            @if ($data['fix_assets']->asset_department_id == 16)
                            <div class="pt-4">
                                <div class="table-responsive">
                                    <table id="datatable-maintenance" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Action</th>
                                                <th style="width: 50px;">Status</th>
                                                <th style="width: 100px;">Ticket Number</th>
                                                <th style="width: 100px;">Category</th>
                                                <th style="width: 300px;">Name</th>
                                                <th style="width: 130px;" class="text-center">Subject</th>
                                                <th style="width: 200px;" class="text-center">Description</th>
                                                <th style="width: 50px;" class="text-center">Maintenance Date</th>
                                                <th style="width: 20px;" class="text-center">Severitiy</th>
                                                <th style="width: 30px;" class="text-center">Request By</th>
                                                <th style="width: 20px;">Status</th>
                                                <th style="width: 30px;">Ticket Number</th>
                                                <th style="width: 200px;">Category</th>
                                                <th style="width: 30px;">Name</th>
                                                <th style="width: 30px;" class="text-center">Subject</th>
                                                <th style="width: 00px;" class="text-center">Description</th>
                                                <th style="width: 50px;" class="text-center">Maintenance Date</th>
                                                <th style="width: 50px;" class="text-center">Severitiy</th>
                                                <th style="width: 50px;" class="text-center">Request By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data['maintenace'] as $row)
                                                <tr>
                                                    <td>{!! $row['act'] !!}
                                                        @if ($row['pdf_url'])
                                                            <a class="btn btn-warning btn-xs btn-square mdi mdi-file-pdf"
                                                            onclick="openPDFModal('data:application/pdf;base64,{{ $row['pdf_url'] }}')">
                                                            View PDF
                                                            </a>
                                                        @endif
                                                    </td>
                                                    <td>{{ $row['status_ticket'] }}</td>
                                                    <td>{{ $row['ticket_number'] }}</td>
                                                    <td>{{ $row['category_name'] }}</td>
                                                    <td>{{ $row['alat'] }}</td>
                                                    <td>{{ $row['subject'] }}</td>
                                                    <td>{{ $row['description'] }}</td>
                                                    <td>{{ $row['created_at'] }}</td>
                                                    <td>{{ $row['severities'] }}</td>
                                                    <td>{{ $row['requestor_name'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <!-- Modal Bootstrap -->
                                    <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-fullscreen">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="pdfModalLabel">PDF Viewer</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <iframe id="pdf-viewer" width="100%" height="1200px"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Tempatkan iframe di luar tabel, bisa di atas atau di bawah tabel -->
                            <div id="pdf-viewer-container" style="display: none;">
                                <iframe id="pdf-viewer" width="50%" height="600px"></iframe>
                            </div>
                            @endif
                        </div>

                        <div class="tab-pane fade" id="tracking" role="tabpanel">
                            @if ($data['fix_assets']->asset_department_id == 16)
                            <div class="pt-4">
                                @if (Route::currentRouteName() === 'master.assets.edit')
                                <div class="row">
                                    <div class="col-xs-12 mb-3">
                                        <fieldset class="form-group border p-3">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <strong>Inventory Transfer Number</strong>
                                                        <div class="input-group mt-2">
                                                            <input type="text" name="itr_number" id="itr_number" class="form-control form-control-sm text-uppercase required" placeholder="Inventory Transfer Number">
                                                            <button type="button" id="btn_search_itr" class="btn waves-effect waves-light btn-ft btn-primary border-left-end btn-sm mdi mdi-magnify"> Search Data</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                                <hr>
                                @endif
                                <div class="table-responsive">
                                    <table id="datatable-tracking" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                @if (Route::currentRouteName() === 'master.assets.edit')
                                                <th style="width: 50px;">Action</th>
                                                @endif
                                                <th>Type</th>
                                                <th>ITR Number</th>
                                                <th>Document Date</th>
                                                <th>Bussiness Partner</th>
                                                <th>From Warehouse</th>
                                                <th>To Warehouse</th>
                                                <th style="width: 350px;">Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif
                        </div>
                        @if ($data['fix_assets']->asset_department_id == 16)
                        <div class="tab-pane fade" id="cal_tab" role="tabpanel">
                            <div class="pt-4">
                                <div class="table-responsive">
                                    <table id="datatable-calibration" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Action</th>
                                                <th style="width: 50px;">Status</th>
                                                <th style="width: 200px;">Ticket Number</th>
                                                <th style="width: 200px;">Category</th>
                                                <th style="width: 200px;">Certificate Number</th>
                                                <th style="width: 400px;">Name</th>
                                                <th style="width: 400px;">Name Vendor</th>
                                                <th style="width: 400px;">hasil Kalibrasi</th>
                                                <th style="width: 130px;" class="text-center">Subject</th>
                                                <th style="width: 200px;" class="text-center">Description</th>
                                                <th style="width: 100px;" class="text-center">Maintenance Date</th>
                                                <th style="width: 100px;" class="text-center">Severitiy</th>
                                                <th style="width: 230px;" class="text-center">Request By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data['callibration'] as $row)
                                                <tr>
                                                    <td>
                                                    @if ($row['pdf_url'])
                                                            <a class="btn btn-warning btn-xs btn-square mdi mdi-file-pdf"
                                                            onclick="openPDFModal_cal('data:application/pdf;base64,{{ $row['pdf_url'] }}')">
                                                            View PDF
                                                            </a>
                                                        @endif
                                                    @if ($row['pdf_url_ba'])
                                                            <a class="btn btn-info btn-xs btn-square mdi mdi-file-pdf"
                                                            onclick="openPDFModal_cal('data:application/pdf;base64,{{ $row['pdf_url_ba'] }}')">
                                                            View PDF BAP
                                                            </a>
                                                    @endif
                                                    </td>
                                                    <td>{{ $row['status_ticket'] }}</td>
                                                    <td>{{ $row['ticket_number'] }}</td>
                                                    <td>{{ $row['category_name'] }}</td>
                                                    <td>{{ $row['certificate_no'] }}</td>
                                                    <td>{{ $row['alat'] }}</td>
                                                    <td>{{ $row['nama_vendor'] }}</td>
                                                    <td>{{ $row['hasil_kalibrasi'] }}</td>
                                                    <td>{{ $row['subject'] }}</td>
                                                    <td>{{ $row['description'] }}</td>
                                                    <td>{{ $row['created_at'] }}</td>
                                                    <td>{{ $row['severities'] }}</td>
                                                    <td>{{ $row['requestor_name'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <!-- Modal Bootstrap -->
                                    <div class="modal fade" id="pdfModal_cal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-fullscreen">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="pdfModalLabel">PDF Viewer</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <iframe id="pdf-viewer-cal" width="100%" height="1200px"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @can('assets_master_ict')
                        <div class="tab-pane fade" id="upgrade_tab" role="tabpanel">
                            <div class="pt-4">
                                <div class="table-responsive">
                                    <table id="datatable-upgrade" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 80px;">Type</th>
                                                <th style="width: 200px;">Item Code</th>
                                                <th style="width: 400px;">Item Name</th>
                                                <th style="width: 50px;" class="text-center">Qty</th>
                                                <th style="width: 150px;" class="text-center">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data['upgrade'] as $row)
                                                <tr>
                                                    @if ($row['type'] == 'Upgrade')
                                                        <td><span class="badge bg-success">{{ $row['type'] }}</span></td>
                                                    @elseif ($row['type'] == 'Downgrade')
                                                        <td><span class="badge bg-danger">{{ $row['type'] }}</span></td>
                                                    @endif
                                                    <td>{{ $row['kode_item'] }}</td>
                                                    <td>{{ $row['item_name'] }}</td>
                                                    <td>{{ $row['qty'] }}</td>
                                                    <td>{{ $row['transaction_date'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @endcan
                        <div class="tab-pane fade" id="accesories" role="tabpanel">
                            <div class="pt-4">
                                @if (Route::currentRouteName() === 'master.assets.edit')
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <button type="button" id="btn_search_item" class="btn waves-effect waves-light btn-ft btn-success border-left-end btn-sm mdi mdi-plus"> Add Accesories</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <div class="table-responsive">
                                    <table id="datatable-acc" class="display table table-auto table-hover" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                @if (Route::currentRouteName() === 'master.assets.edit')
                                                <th style="width: 50px;">Action</th>
                                                @endif
                                                <th style="width: 200px;">Item Code</th>
                                                <th style="width: 400px;">Item Name</th>
                                                <th style="width: 130px;" class="text-center">Qty</th>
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
            </div>
        </div>
    </div>
</div>

@section('script')
@parent
<script>
    function openPDFModal(pdfUrl) {
        document.getElementById('pdf-viewer').src = pdfUrl;
        var pdfModal = new bootstrap.Modal(document.getElementById('pdfModal'));
        pdfModal.show();
    }

    function openPDFModal_cal(pdfUrl) {
        document.getElementById('pdf-viewer-cal').src = pdfUrl;
        var pdfModal = new bootstrap.Modal(document.getElementById('pdfModal_cal'));
        pdfModal.show();
    }

    $(document).ready(function() {
        var table_tracking = $('#datatable-tracking').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('master.assets.tracking_mdc_data') }}",
                data: function (d) {
                    d.asset_id = `{{ $data['fix_assets']->id }}`;
                }
            },
            columns: [
                @if (Route::currentRouteName() === 'master.assets.edit')
                { data: 'action', orderable: false, searchable: false, class:'text-center' },
                @endif
                { data: 'type' },
                { data: 'itr_number' },
                { data: 'doc_date' },
                { data: 'bp_name' },
                { data: 'from_warehouse' },
                { data: 'to_warehouse' },
                { data: 'remarks' },
            ]
        });

        @if (Route::currentRouteName() === 'master.assets.edit')
        $('#btn_search_itr').click(function(){
            let itr_number = $('#itr_number').val();

            $.ajax({
                url: "{{ route('master.assets.search_itr_sap') }}",
                type: 'POST',
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                data:{
                    itr_number: itr_number,
                    inventory_number: `{{ $data['fix_assets']->inventory_number }}`,
                    asset_id: `{{ $data['fix_assets']->id }}`,
                },
                dataType: "json",
                cache: false,
                beforeSend: function(){
                    LoadingOverlay.show();
                },
                success:function(data){
                    LoadingOverlay.hide();
                    swal.fire({
                        title: "Success!",
                        text: data.message,
                        icon: "success",
                    });
                    table_tracking.ajax.reload();
                    $('#itr_number').val('')
                    $('#asset_location_id').val(data.lokasi);
                    $('#asset_location_id').selectpicker('refresh');
                    $('#status_asset_label').val(data.label_status + data.label_condition);
                },
                error: function (data) {
                    LoadingOverlay.hide();
                    swal.fire({
                        title: "Failed!",
                        text: data.responseJSON.message,
                        icon: "error",
                    });
                }
            });
        });

        $('#datatable-tracking').on('click', '.btn_remove', function() {
            let tracking_id = $(this).data('id');
            var itr_number = $(this).data('itr_number');

            Swal.fire({
                title: 'Are you sure want to remove tracking asset with ITR number ' + itr_number + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ok',
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'DELETE',
                        url: '{{ route('master.assets.remove_tracking_mdc') }}',
                        headers: {'x-csrf-token': "{{ csrf_token() }}" },
                        data: {
                            id: tracking_id,
                        },
                        dataType: 'JSON',
                        success:function(data){
                            table_tracking.ajax.reload();
                        },
                        error: function (data) {
                            swal.fire({
                                title: "Failed!",
                                text: data.responseJSON.message,
                                icon: "error",
                            });
                        }
                    });
                }
            })
        });
        @endif
    });
</script>
@endsection
