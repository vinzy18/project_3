@extends('backend.layout.app-master')
@section('css')
    <link href="{!! url('assets/vendor/fileinput/fileinput.min.css') !!}" rel="stylesheet">
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col-auto">
                    @can('access_ict_requestform_user')
                    <a href="{{ route('ict.requestform.user.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left">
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

                <form id="formRequest" action="{{ route('ict.requestform.user.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                        <div class="row">
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label><strong>Request Form Number <span class="text-danger">*</span></strong></label>
                                    <input type="text" id="requestform_number" name="requestform_number" class="form-control required"
                                        placeholder="Request Form Number" value="Automatically by system" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label>Department</label>
                                    <input type="text" id="dept_name" name="dept_name" value="<?= $data['employee'][0]->department_name; ?>" class="form-control required" readonly>
                                    <input type="hidden" id="creator_dept" name="creator_dept" value="<?= $data['employee'][0]->department_hris_id; ?>" class="form-control required" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" id="creator_name" name="creator_name" value="<?= $data['employee'][0]->nama_karyawan; ?>" class="form-control required" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label>Location</label>
                                    <input type="text" id="work_location" name="work_location" value="<?= $data['location'][0]->nama_lokasi; ?>" class="form-control required" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label>Employee #</label>
                                    <input type="text" id="creator_id" name="creator_id" value="<?= $data['employee'][0]->nik_karyawan; ?>"class="form-control required" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label><strong>Required Date <span class="text-danger">*</span></strong></label>
                                    <input type="date" id="require_date" name="require_date" class="form-control required">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label>Position</label>
                                    <input type="text" id="job_position" name="job_position" value="<?= $data['employee'][0]->position; ?>" class="form-control required" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label>No WhatsApp</label>
                                    <input type="text" id="mobile_number" name="mobile_number" value="<?= $data['employee'][0]->mobile_number; ?>" class="form-control required" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label><strong>Severity <span class="text-danger">*</span></strong></label>
                                    <select id="severity" name="severity" class="form-control required"
                                            placeholder="Please Select">
                                            <option value="" selected>Select Severity</option>
                                            @foreach($data['severity'] as $row)
                                                <option value="{{$row->id}}">{{ $row->name }}</option>
                                            @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label><strong>Request For <span class="text-danger">*</span></strong></label>
                                    <select class="form-control required" id="request_for" name="request_for" required>
                                    <option value="personal" selected>Personal</option>
                                    <option value="new employee">New Employee</option>
                                    <option value="other">Other</option>
                                </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12" id="request-other">
                                <div class="form-group">
                                    <label><strong>Employee Name <span class="text-danger">*</span></strong></label>
                                    <select class="form-control required" id="request_other" name="request_other">
                                        <option value="" selected>Choose</option>
                                        @foreach($data['employee_request'] as $row)
                                            <option value="{{$row->nik_karyawan}}" data-name="{{ $row->nama_karyawan }}">{{ $row->nama_karyawan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" id="request_other_name" name="request_other_name">
                        </div>
                        <fieldset class="border p-4 my-4">
                            <div class="form-group">
                                <label><strong>Hardware Requirement</strong></label>
                                <div class="row">
                                    @foreach ($data['hardware'] as $hardware)
                                        <div class="col-md-3">
                                            <input type="checkbox" name="hardware_request[]" id="hardware_request_{{ $hardware->id }}" value="{{ $hardware->id }}">
                                            {{ $hardware->name }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="form-group">
                                <label><strong>Hardware Details</strong></label>
                                <input type="text" id="hardware_detail" name="hardware_detail" class="form-control" disabled>
                            </div>
                        </fieldset>
                        <fieldset class="border p-4 my-4">
                            <div class="form-group">
                                <label><strong>License Requirement</strong></label>
                                <div class="row">
                                    @foreach ($data['license'] as $license)
                                        <div class="col-md-5">
                                            <input type="checkbox" name="license_request[]" id="license_request_{{ $license->id }}" value="{{ $license->id }}">
                                            {{ $license->name }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="form-group">
                                <label><strong>License Details</strong></label>
                                <input type="text" id="license_detail" name="license_detail" class="form-control" disabled>
                            </div>
                        </fieldset>
                        <fieldset class="border p-4 my-4">
                            <div class="form-group">
                                <label><strong>Access Requirement</strong></label>
                                <div class="row">
                                    @foreach ($data['access'] as $access)
                                        <div class="col-md-4">
                                            <input type="checkbox" name="access_request[]" id="access_request_{{ $access->id }}" value="{{ $access->id }}">
                                            {{ $access->name }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="form-group">
                                <label><strong>Access Details</strong></label>
                                <input type="text" id="access_detail" name="access_detail" class="form-control" disabled>
                            </div>
                        </fieldset>
                        <fieldset class="border p-4 my-4">
                            <div class="form-group">
                                <label><strong>Other Information</strong></label>
                                <input type="text" id="other_information" name="other_information" style="width: 100%;" class="form-control" required>
                            </div>
                        </fieldset>
                        <div class="col-xs-12 mb-3 text-center">
                            <button type="button" id="createRequest" class="btn btn-primary">Submit</button>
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
    document.getElementById('request_other').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    var employeeName = selectedOption.getAttribute('data-name') || '';
    document.getElementById('request_other_name').value = employeeName;
});
</script>
<script>    
    $(document).ready(function() {
    $('#request-other').hide();
    
    $('#request_for').on('change', function() {
        if ($(this).val() == 'other') { 
            $('#request-other').show();
        } else {
            $('#request-other').hide();
        }
    });

    function handleCheckboxGroup(checkboxSelector, detailFieldId) {
        const checkboxes = $(checkboxSelector);
        const detailField = $(`#${detailFieldId}`);

        const updateDetailFieldState = () => {
            if (checkboxes.is(':checked')) {
                detailField.prop('disabled', false).attr('required', true);
            } else {
                detailField.prop('disabled', true).removeAttr('required').val('');
            }
        };

        checkboxes.on('change', updateDetailFieldState);
        updateDetailFieldState(); // Initialize on page load
    }

    // Apply checkbox handling for each category
    handleCheckboxGroup("input[name='hardware_request[]']", 'hardware_detail');
    handleCheckboxGroup("input[name='license_request[]']", 'license_detail');
    handleCheckboxGroup("input[name='access_request[]']", 'access_detail');

    $('#createRequest').on('click', function(event) {
        event.preventDefault();
        let error = false;

        $('#formRequest').find('input, select, textarea').each(function() {
            if ($(this).is(':enabled') && $(this).prop('required') && !$(this).val().trim()) {
                $(this).css("border", "1px solid red"); // Apply red border
                error = true;
            } else {
                $(this).css("border", ""); // Reset border on valid fields
            }
        });

        if (error) {
            $('#formRequest').find('input.required, textarea.required').each(function() {
                    $(this).css("border-color", "red");
                    $('#formRequest').find('.form-group .required .dropdown-toggle').css("border-color", "red");
                });
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please complete this form!",
                confirmButtonText: "Close",
            });
            return false;
        }

        $('#formRequest').submit();
    });
});
</script>
@endsection