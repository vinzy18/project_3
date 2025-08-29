@extends('backend.layout.app-master')
@section('css')
<link href="{!! url('assets/vendor/fileinput/fileinput.min.css') !!}" rel="stylesheet">
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Create Ticket</h4>
                </div>
                <div class="col-auto">
                    @can('access_ticket_ict_user')
                    <a href="{{ route('ticket.ict.user.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left">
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

                <form id="formTicketICT" action="{{ route('ticket.ict.user.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 col-xs-12">
                            <div class="form-group">
                                <strong>Ticket Number <span class="text-danger">*</span></strong>
                                <input type="text" id="ticket_number" name="ticket_number" class="form-control required"
                                    placeholder="Ticket Number" value="Automatically by system" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-xs-12">
                            <div class="form-group">
                                <strong>Requestor <span class="text-danger">*</span></strong>
                                <input type="hidden" id="creator_id" name="creator_id" class="form-control required"
                                    placeholder="NIK" value="<?= $data['employee'][0]->nik_karyawan; ?>" readonly>
                                <input type="text" id="creator_name" name="creator_name" class="form-control required"
                                    placeholder="Requestor" value="<?= $data['employee'][0]->nama_karyawan; ?>"
                                    readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-xs-12">
                            <div class="form-group">
                                <strong>Department <span class="text-danger">*</span></strong>
                                <input type="hidden" id="creator_dept" name="creator_dept" class="form-control required"
                                    placeholder="Department" value="<?= $data['employee'][0]->department_hris_id; ?>"
                                    readonly>
                                <input type="text" id="department_name" name="department_name"
                                    class="form-control required" placeholder="Department"
                                    value="<?= $data['employee'][0]->department_name; ?>" readonly>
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
                                <p class="mb-1"><b>Normal </b> - tenggat waktu 3 hari. kondisi dimana kerusakan
                                    tidak
                                    menyebabkan berhentinya proses bisnis secara total hanya kerusakan yang terjadi
                                    pada user individu</p>
                                <p class="mb-1"><b>Rendah </b> - tenggat waktu 5 hari. kondisi dimana tidak
                                    menyebabkan
                                    berhentinya proses bisnis dan hanya kerusakan pada user individu</p>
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
                                    <div class="form-group">
                                        <strong>Subcategory <span class="text-danger">*</span></strong>
                                        <select id="subcategory" name="subcategory"
                                            class="select2 form-control mb-3 ms-4 custom-select required"
                                            placeholder="Please Select">
                                            <option value="" selected></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <strong>Subject <span class="text-danger">*</span></strong>
                                <input type="text" class="form-control required" maxlength="100" id="subject"
                                    name="subject" placeholder="Subject">
                            </div>
                            <div class="form-group">
                                <strong>Description <span class="text-danger">*</span></strong>
                                <textarea class="form-control required" rows="8" id="description" name="description"
                                    spellcheck="false"></textarea>
                            </div>
                            <div class="form-group">
                                <strong>Attachment</strong>
                                <div class="verify-sub-box">
                                    <div class="file-loading">
                                        <input id="multiplefileupload" type="file" accept=".jpg,.jpeg,.png"
                                            name="attachment[]" multiple>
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
@endsection

@section('script')
@parent
<script src="{!! url('assets/vendor/fileinput/fileinput.min.js') !!}"></script>
<script src="{!! url('assets/vendor/fileinput/sortable.min.js') !!}"></script>
<script>
$(document).ready(function() {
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
        fileActionSettings: {
            showUpload: false,
            showZoom: false,
            removeIcon: "<i class='fa fa-times'></i>",
        },
        dropZoneEnabled: false
    });

    $('#category').change(function() {
        let category = $('#category').val();
        $.ajax({
            url: "{{ route('ticket.ict.user.get.subcategory') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            cache: false,
            data: {
                category_id: category
            },
            beforeSend: function() {
                LoadingOverlay.show();
            },
            success: function(data) {
                LoadingOverlay.hide();
                $('#subcategory').html('').selectpicker('refresh');
                if (data.length > 0) {
                    let options = '';
                    for (let i = 0; i < data.length; i++) {
                        options += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                    }
                    $('#subcategory').html(options).selectpicker('refresh');
                    $('#subcategory').addClass('required');
                    $('#case_select').show();
                } else {
                    $('#subcategory').val('').removeClass('required').selectpicker('refresh');
                }
                $('#subcategory').html(options).selectpicker('refresh');
                $('#subcategory').addClass('required');
                $('#case_select').show();
            }
        });
    });

    $('#createTicket').on('click', function(event) {
        event.preventDefault();
        var error = false;
        $('#formTicketICT').find('input.required, textarea.required').each(function() {
            if ($(this).val() === '') {
                error = true;
                return false;
            }
        });
        if (error == true) {
            $('#formTicketICT').find('input.required, textarea.required').each(function() {
                $(this).css("border-color", "red");
                $('#formTicketICT').find('.form-group .required .dropdown-toggle').css(
                    "border-color", "red");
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

        if ($('#subcategory').val() == '') {
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please select subcategory!",
                confirmButtonText: "Close",
            });

            return false;
        }

        $('#formTicketICT').submit();
    });
});
</script>
@endsection
