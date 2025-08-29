@extends('backend.layout.app-master')
@section('css')
    <link href="{!! url('assets/vendor/fileinput/fileinput.min.css') !!}" rel="stylesheet">
@endsection
<meta name="csrf-token" content="{{ csrf_token() }}">
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Create Ticket</h4>
                </div>
                <div class="col-auto">
                    @can('access_mdc_tickets_user')
                    <a href="{{ route('mdc.ticket.employee.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left">
                        Back</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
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

                <form id="formTicketMDC" action="{{ route('mdc.ticket.employee.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 col-xs-12">
                            <div class="form-group">
                                <strong>Tiket Number <span class="text-danger">*</span></strong>
                                <input type="text" id="ticket_number" name="ticket_number" class="form-control required"
                                    placeholder="Tiket Number" value="Automatically by system" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-xs-12">
                            <div class="form-group">
                                <strong>Requestor <span class="text-danger">*</span></strong>
                                <input type="hidden" id="requestor_nik" name="requestor_nik" class="form-control required"
                                    placeholder="NIK" value="<?= $data['employee'][0]->nik_karyawan; ?>"
                                    readonly>
                                <input type="text" id="requestor_name" name="requestor_name" class="form-control required"
                                    placeholder="Requestor" value="<?= $data['employee'][0]->nama_karyawan; ?>"
                                    readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-xs-12">
                            <div class="form-group">
                                <strong>Department <span class="text-danger">*</span></strong>
                                <input type="hidden" id="department_id" name="department_id" class="form-control required"
                                    placeholder="Tiket Number" value="<?= $data['employee'][0]->department_hris_id; ?>"
                                    readonly>
                                <input type="text" id="department_name" name="department_name" class="form-control required"
                                    placeholder="Tiket Number" value="<?= $data['employee'][0]->department_name; ?>"
                                    readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <fieldset class="form-group border p-3">
                                <h4 class="text-primary">Severity:</h4>
                                <p class="mb-1"><b>Kritikal</b> - tenggat waktu 4 jam. kondisi dimana prosess bisnis
                                    berhenti
                                    secara total.</p>
                                <p class="mb-1"><b>Tinggi </b> - tenggat waktu 1 hari. kondisi dimana proses bisnis
                                    berhenti
                                    secara total tetapi masih bisa menggunakan backup prosess</p>
                                <p class="mb-1"><b>Normal </b> - tenggat waktu 2 hari. kondisi dimana kerusakan
                                    tidak
                                    menyebabkan berhentinya proses bisniss secara total hanya kerusakan yang terjadi
                                    pada user individu</p>
                                <p class="mb-1"><b>Rendah </b> - tenggat waktu 3 hari. kondisi dimana tidak
                                    menyebabkan
                                    berhentinya proses bisniss dan hanya kerusakan pada user individu</p>
                            </fieldset>
                            <div class="row">
                                <div class="col-md-4 col-xs-12">
                                    <div class="form-group">
                                        <strong>Severity <span class="text-danger">*</span></strong>
                                        <select id="severity" name="severity" class="form-control required"
                                            placeholder="Please Select">
                                            <option value="" selected>Select Severity</option>
                                            @foreach($data['severity'] as $row)
                                                <option value="{{$row->id}}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xs-12">
                                    <div class="form-group">
                                        <strong>Category <span class="text-danger">*</span></strong>
                                        <select id="category" name="category" class="form-control required"
                                            placeholder="Please Select">
                                            <option value="" selected>Select Category</option>
                                            @foreach($data['category'] as $row)
                                                <option value="{{$row->id}}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xs-12">
                                    <div class="form-group" id="case_select" style="display: none;">
                                        <strong>Case <span class="text-danger">*</span></strong>
                                        <select id="case_id" name="case_id" class="form-control"
                                            placeholder="Please Select">
                                            <option value="" selected>Select Case</option>
                                            @foreach($data['case'] as $row)
                                                <option value="{{$row->id}}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group" id="case-text" style="display: block;">
                                        <strong>Case <span class="text-danger">*</span></strong>
                                        <input type="text" id="case_text" name="case_text" class="form-control required" placeholder="Case">
                                    </div>
                                </div>
                            </div>
                            <div class="row" id="list_item_category">
                                <div class="col-md-12">
                                    <fieldset class="form-group border p-3">
                                        <h4 class="text-primary mb-2">Data Alat:</h4>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <input class="form-control" id="search_alat" value="" placeholder="Search Alat">
                                                        <button type="button" id="btn_search_alat" class="btn waves-effect waves-light btn-ft btn-success border-left-end">Search</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row" id="col-alat">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <strong>Nama Alat <span class="text-danger">*</span></strong>
                                                    <input type="hidden" class="form-control required" id="id_alat" name="id_alat" placeholder="Nama Alat" readonly>
                                                    <input type="text" class="form-control required" id="nama_alat" name="nama_alat" placeholder="Nama Alat" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <strong>Merk Alat <span class="text-danger">*</span></strong>
                                                    <input type="text" name="merk" id="merk" class="form-control"
                                                        placeholder="Merk Alat" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <strong>Serial Number <span class="text-danger">*</span></strong>
                                                    <input type="text" name="serial_number" id="serial_number"
                                                        class="form-control" placeholder="Serial Number" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <strong>Lokasi <span class="text-danger">*</span></strong>
                                                    <select id="lokasi_id" name="lokasi_id" class="form-control required" placeholder="Pilih Lokasi">
                                                        @foreach($data['lokasi'] as $row)
                                                            <option value="{{$row->id}}">{{ $row->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="row" id="table_item_category">
                                <div class="col-md-12">
                                    <fieldset class="form-group border p-3">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <h4 class="text-primary mb-2">Data Item:</h4>
                                        </div>
                                        <div class="col-md-3 justify-content-end d-flex">
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <button type="button" id="btn_search_item" class="btn waves-effect waves-light btn-ft btn-success border-left-end btn-sm mdi mdi-plus"> Add On</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="datatable-temp" class="display table table-auto table-hover" style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;">Action</th>
                                                    <th style="width: 200px;">Nama Alat</th>
                                                    <th style="width: 200px;">Merk Alat</th>
                                                    <th style="width: 400px;">Serial Number</th>
                                                    <th style="width: 100px;">Lokasi</th>
                                                    <th style="width: 100px;">Last Calibration Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </fieldset>
                                </div>
                            </div>
                            <div class="form-group" id="liability_view">
                                <strong>Tanggunan Kalibrasi<span class="text-danger">*</span></strong>
                                <textarea class="form-control required" rows="8" id="liability" name="liability" spellcheck="false"></textarea>
                            </div>
                            <div class="form-group">
                                <strong>Subject <span class="text-danger">*</span></strong>
                                <input type="text" class="form-control required" maxlength="100" id="subject" name="subject" placeholder="Subject">
                            </div>
                            <div class="form-group">
                                <strong>Description <span class="text-danger">*</span></strong>
                                <textarea class="form-control required" rows="8" id="description" name="description" spellcheck="false"></textarea>
                            </div>
                            <div class="form-group">
                                <strong>Attachment</strong>
                                <div class="verify-sub-box">
                                    <div class="file-loading">
                                        <input id="multiplefileupload" type="file" accept=".jpg,.gif,.png" name="attachment[]" multiple>
                                    </div>
                               </div>
                            </div>
                        </div>
                        <div class="col-xs-12 mb-3 text-center">
                            <button type="button" id="createTicket" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modal_alat" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Alat</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="datatable" class="display table table-auto table-hover dtAlat">
                        <thead>
                        <tr>
                            <th>Action</th>
                            <th>Nama Alat</th>
                            <th>Merk</th>
                            <th>Tipe</th>
                            <th>Serial Number</th>
                            <th>Lokasi</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_item" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Alat</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat_item" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="datatable_item" class="display table table-auto table-hover dtItem">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Nama Alat</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>Serial Number</th>
                                <th>Lokasi</th>
                                <th>Last Calibration Date</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
@parent
<script src="{!! url('assets/vendor/fileinput/fileinput.min.js') !!}"></script>
<script src="{!! url('assets/vendor/fileinput/sortable.min.js') !!}"></script>
<script>
    function list_alat(params, category) {
        $.ajax({
            url: "{{ route('mdc.ticket.employee.search.alat') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            cache: false,
            data: {
                params: params,
                category:category
            },
            beforeSend: function(){
                LoadingOverlay.show();
            },
            success:function(data){
                LoadingOverlay.hide();
                table_alat(data);
            },
            error: function (data) {
                LoadingOverlay.hide();
                alert("error get data tools or data not found");
            }
        });
    }

    function table_alat(myData = {alat_id: '', nama_alat: '', merk:'', tipe:'', serial_number:'', lokasi:'', company_name:''}) {
        $(".dtAlat").DataTable().clear().destroy();
        $('.dtAlat').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [     
                {
                    data: 'alat_id',
                    render: function(data, type, row, dt){
                        return `<button type='button' class='btn btn-primary btn-sm selectAlat mdi mdi-plus' data-alat_id='${row.alat_id}' data-merk='${row.merk}' data-nama_alat='${row.nama_alat}' data-tipe='${row.tipe}' data-serial_number='${row.serial_number}' data-lokasi='${row.lokasi}'> Select</button>`;
                    }
                },
                { data: 'nama_alat' },
                { data: 'merk' },
                { data: 'tipe' },
                { data: 'serial_number' },
                { data: 'lokasi' },
            ],
            orderCellsTop: true,
            order: [[ 1, 'desc' ]],
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            columnDefs: [
                {
                    targets: 0, // First column index
                    orderable: false, // Disable sorting
                    checkboxes: false, // Remove checkbox column
                    width: 20
                }
            ],
        });
    }

    function list_alat_item(category) {
        $.ajax({
            url: "{{ route('mdc.ticket.employee.search.alat') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            cache: false,
            data: {
                category:category
            },
            beforeSend: function(){
                LoadingOverlay.show();
            },
            success:function(data){
                LoadingOverlay.hide();
                table_alat_item(data);
            },
            error: function (data) {
                LoadingOverlay.hide();
                alert("error get data tools or data not found");
            }
        });
    }

    function table_alat_item(myData = {alat_id: '', nama_alat: '', merk:'', tipe:'', serial_number:'', lokasi:'', last_calibration_date:'', company_name:''}) {
        $(".dtItem").DataTable().clear().destroy();
        $('.dtItem').DataTable({
            data: myData,
            dom: 'lrftip',
            columns: [     
                {
                    data: 'alat_id',
                    render: function(data, type, row, dt){
                        return `<button type='button' class='btn btn-primary btn-sm selectAlatItem mdi mdi-plus' data-alat_id='${row.alat_id}' data-merk='${row.merk}' data-nama_alat='${row.nama_alat}' data-tipe='${row.tipe}' data-serial_number='${row.serial_number}' data-lokasi='${row.lokasi}' data-last_calibration_date='${row.last_calibration_date}'> Select</button>`;
                    }
                },
                { data: 'nama_alat' },
                { data: 'merk' },
                { data: 'tipe' },
                { data: 'serial_number' },
                { data: 'lokasi' },
                { data: 'last_calibration_date' },
            ],
            orderCellsTop: true,
            order: [[ 1, 'desc' ]],
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            columnDefs: [
                {
                    targets: 0, // First column index
                    orderable: false, // Disable sorting
                    checkboxes: false, // Remove checkbox column
                    width: 20
                }
            ],
        });
    }

    function loadSessionAlat() {
        $.get("{{ route('mdc.ticket.employee.get.session.alat') }}", function(data) {
            let tbody = $('#datatable-temp tbody');
            tbody.empty();

            data.forEach(function(item, index) {
                tbody.append(`
                    <tr>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm deleteItem" data-index="${index}">Hapus</button>
                        </td>
                        <td>${item.nama_alat}</td>
                        <td>${item.merk}</td>
                        <td>${item.serial_number}</td>
                        <td>${item.lokasi}</td>
                        <td>${item.last_calibration_date}</td>
                    </tr>
                `);
            });

            tbody.find('.deleteItem').on('click', function (e) {
                e.preventDefault();
                const index = $(this).data('index');
                const row = $(this).closest('tr');

                $.ajax({
                    url: "{{ route('mdc.ticket.employee.delete.selected') }}",
                    method: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        index: index
                    },
                    success: function(response) {
                        row.remove();
                    },
                    error: function(err) {
                        alert('Gagal menghapus item.');
                    }
                });
            });
        });
    }
</script>
<script>
    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#table_item_category').hide();
        $('#liability_view').hide();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#table_item_category').hide();
        $('#liability_view').hide();

        $("#multiplefileupload").fileinput({
            'theme': 'fa',
            'uploadUrl': '#',
            showRemove: false,
            showUpload: false,
            showZoom: false,
            showCaption: false,
            browseClass: "btn btn-danger",
            browseLabel: "",
            browseIcon: "<i class='fa fa-plus'></i>",
            overwriteInitial: false,
            initialPreviewAsData: true,
            fileActionSettings :{
                showUpload: false,
                showZoom: false,
                removeIcon: "<i class='fa fa-times'></i>",
            },
            dropZoneEnabled: false
        });

        $('#category').change(function() {
            let category = $('#category').val();
            $.ajax({
                url: "{{ route('mdc.ticket.employee.search.case') }}",
                type: 'POST',
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                dataType: "json",
                cache: false,
                data: {
                    category_id: category
                },
                beforeSend: function(){
                    LoadingOverlay.show();
                },
                success:function(data){
                    LoadingOverlay.hide();
                    if (data.length > 0) {
                        $('#case_id').html('');
                        $('#case_id').selectpicker('refresh');
                        let stream = '';
                        for (let i = 0; i < data.length; i++) {
                            stream += '<option value="'+ data[i].id +'">'+ data[i].name +'</option>';
                        }
                        $('#case_id').html(stream);
                        $('#case_id').selectpicker('refresh');

                        $('#case_text').val('');
                        $('#case_text').removeClass('required');
                        $('#case_id').addClass('required');
                        $('#case-text').hide();
                        $('#case_select').show();
                        if(category == '3') {
                            $('#table_item_category').show();
                            $('#list_item_category').hide();
                            $('#id_alat').removeClass('required');
                            $('#nama_alat').removeClass('required');
                            $('#merk').removeClass('required');
                            $('#serial_number').removeClass('required');
                            $('#lokasi_id').removeClass('required');
                            $('#liability_view').show();
                            loadSessionAlat();
                            $('#description').attr('placeholder', 'Jika kalibrasi, tuliskan nama ruangan alat disimpan');
                        } else {
                            $('#liability').removeClass('required');
                            $('#table_item_category').hide();
                            $('#list_item_category').show();
                            
                            $('#liability_view').hide();
                            $('#description').attr('placeholder', '');
                        }
                    } else {
                        $('#case_id').val('');
                        $('#case_id').removeClass('required');
                        $('#case_text').addClass('required');
                        $('#case_id').selectpicker('refresh');
                        $('#case_select').hide();
                        $('#case-text').show(); 
                        if(category == '3') {
                            $('#table_item_category').show();
                            $('#list_item_category').hide();
                            $('#id_alat').removeClass('required');
                            $('#nama_alat').removeClass('required');
                            $('#merk').removeClass('required');
                            $('#serial_number').removeClass('required');
                            $('#lokasi_id').removeClass('required');
                            $('#liability_view').show();
                            loadSessionAlat();
                            $('#description').attr('placeholder', 'Jika kalibrasi, tuliskan nama ruangan alat disimpan');
                        } else {
                            $('#liability').removeClass('required');
                            $('#table_item_category').hide();
                            $('#list_item_category').show();
                            $('#liability_view').hide();
                            $('#description').attr('placeholder', '');
                        }
                    }
                },
                error: function (data) {
                    LoadingOverlay.hide();
                    alert("error get data pasien or data not found");
                }
            });
            // if (category == '1') {
            //     $('#case_text').val('');
            //     $('#case_text').removeClass('required');
            //     $('#case_id').addClass('required');
            //     $('#case-text').hide();
            //     $('#case_select').show();
            // } else {
            //     $('#case_id').val('');
            //     $('#case_id').removeClass('required');
            //     $('#case_text').addClass('required');
            //     $('#case_id').selectpicker('refresh');
            //     $('#case_select').hide();
            //     $('#case-text').show();
            // }
        });

        $('#btn_search_alat').click(function(){
            params_search = $('#search_alat').val();
            category = $('#category').val();

            $('#col-alat').find('input, select, textarea').each(function() {
                $('#col-alat').find('input').val('');
            });
            list_alat(params_search,category);
            $('#modal_alat').modal('toggle');
        });

        $('.dtAlat').on('click', '.selectAlat', function() {
            let alat_id = $(this).data('alat_id');
            let nama_alat = $(this).data('nama_alat');
            let merk = $(this).data('merk');
            let tipe = $(this).data('tipe');
            let serial_number = $(this).data('serial_number');
            let lokasi = $(this).data('lokasi');

            $('[name="id_alat"]').val(alat_id);
            $('[name="nama_alat"]').val(nama_alat);
            $('[name="merk"]').val(merk);
            $('[name="serial_number"]').val(serial_number);

            $('#col-alat').find('input, select, textarea').each(function() {
                $('#col-alat').find('input, textarea').prop('readonly', true);
            });

            $('#btn-close_modal_alat').trigger('click');
        });

        $('#createTicket').on('click', function(event) {
            event.preventDefault();
            var error = false;
			$('#formTicketMDC').find('input.required, textarea.required').each(function(){
				if ($(this).val() === '') {
					error = true;
					return false;
				}
			});
			if (error == true) {
				$('#formTicketMDC').find('input.required, textarea.required').each(function() {
					$(this).css("border-color", "red");
					$('#formTicketMDC').find('.form-group .required .dropdown-toggle').css("border-color", "red");
				});
				Swal.fire({
					title: "Error!",
					icon: "error",
					text: "Please complete this form!",
					confirmButtonText: "Close",
				});

                return false;
            }

            if ($('#severity').val() == '') {
                Swal.fire({
					title: "Error!",
					icon: "error",
					text: "Please select severity!",
					confirmButtonText: "Close",
				});

                return false;
            }

            if ($('#category').val() == '') {
                Swal.fire({
					title: "Error!",
					icon: "error",
					text: "Please select category!",
					confirmButtonText: "Close",
				});

                return false;
            }
            if ($('#lokasi_id').val() == '' && $('#category').val() != '3') {
                Swal.fire({
					title: "Error!",
					icon: "error",
					text: "Please select lokasi!",
					confirmButtonText: "Close",
				});

                return false;
            }
            $('#formTicketMDC').submit();
        });

        $('#btn_search_item').click(function(){
            category = $('#category').val();
            list_alat_item(category);
            $('#modal_item').modal('toggle');
        });

         
        $('.dtItem').on('click', '.selectAlatItem', function() {
            let alatData = {
                alat_id: $(this).data('alat_id'),
                nama_alat: $(this).data('nama_alat'),
                merk: $(this).data('merk'),
                tipe: $(this).data('tipe'),
                serial_number: $(this).data('serial_number'),
                lokasi: $(this).data('lokasi'),
                last_calibration_date: $(this).data('last_calibration_date'),
                _token: $('meta[name="csrf-token"]').attr('content')
            };

            $.ajax({
                url: "{{ route('mdc.ticket.employee.add.session') }}",
                type: 'POST',
                data: alatData,
                success: function(response) {
                    console.log(response.message);
                    $('#btn-close_modal_alat_item').trigger('click');
                    loadSessionAlat(); // Refresh tabel setelah tambah data
                }
            });

            // $('#btn-close_modal_alat_item').trigger('click');
        });
    });
</script>
@endsection