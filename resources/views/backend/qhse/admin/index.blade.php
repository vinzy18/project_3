@extends('backend.layout.app-master')

@section('css')
@parent

<style>
    .custom-select {
        background-color: #fff;
        width: 75%;
    }
</style>

@endsection

@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                  <h4 class="card-title">HOC Manager</h4>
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
                            <th>Action</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Area Kerja</th>
                            <th>Waktu Observasi</th>
                            <th>Tipe Pelaporan</th>
                            <th>HOC/Reguler</th>
                            <th>From</th>
                            <th>Assign To</th>
                            <th>Created Date</th>
                            <th>End Date</th>

                            </tr>
                        </thead>
                        <tbody>
                        </tbody>

                    </table>
                </div>
            </div>
             @include('backend.qhse.admin.assignment')
        </div>
    </div>
</div>

{{-- Modal Filter --}}
<form action="{{ route('hoc.admin.export_excel') }}">
    <div id="modalFilter" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Dashboard</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="control-label">Year</label>
                        <select name="year" id="year" class="form-control year">
                            @for ($i = date('Y'); $i >= 2019; $i--)
                                @if ($i == date('Y'))
                                <option value="{{ $i }}" selected>{{ $i }}</option>
                                @else
                                <option value="{{ $i }}">{{ $i }}</option>
                                @endif
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Month</label>
                        <select name="month" id="month" class="form-control month">
                            @for ($i = 1; $i <= 12; $i++)
                            @if ($i == date('n'))
                            <option value="{{ $i }}" selected>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                            @else
                            <option value="{{ $i }}">{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                            @endif
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary light mdi mdi-export" id="btn_filter"> Export</button>
                </div>
            </div>
        </div>
    </div>
</form>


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
            ajax: '{{ route('hoc.admin.data') }}',
            columns: [
                { data: 'no' },
                { data: 'action', orderable: false, searchable: false },
                { data: 'status_id'},
                { data: 'progress'},
                { data: 'area_kerja' },
                { data: 'tanggal_dan_waktu_observasi' },
                { data: 'jenis_pelaporan'},
                { data: 'quality_type'},
                { data: 'name' },
                { data: 'assign_to'},
                { data: 'created_date'},
                { data: 'end_date'},
                // Add more columns if needed
            ]
        });

        $('#datatable').on('click', '.assignHoc', function(){
            console.log("Modal Opened")
            var id = $(this).data('id');

            console.log(id)
            function resetFields() {
                $('#full_name, #working_location, #department, #email, #phone, #working_area, #obs_date, #obs_time, #quality_specific, #quality_end_date, #hse_end_date').val('');
                $('#breadcrumbs, #quality_category, #quality_detail, #quality_respond, #quality_impact, #impact, #quality_probability, #probability, #quality_risk_level, #risk_level, #quality_escalation, #escalaion, #safe_detail, #unsafe_detail, #unsafe_response, #tindakan_kondisi, #nearmiss_detail, #nearmiss_response').empty();
                $('#safe, #unsafe, #nearmiss').hide();
            }

            $.ajax({
                url: `edit/${id}`,
                type: 'GET',
                data: {
                },
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                dataType: 'json',
                beforeSend :function() {
                    Swal.fire({
                        title: 'Fetch Data',
                        text: 'Please Wait....',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    })
                    Swal.showLoading()
                },
                success: function(res){
                    swal.close();
                    $('#assignModal').modal('show');
                    resetFields();
                    // console.log(res);

                    // Profile Details
                    $('#full_name').val(res.employee.nama_karyawan);
                    $('#working_location').val(res.employee.lokasi_kerja);
                    $('#department').val(res.employee.department_name);
                    $('#email').val(res.employee.corporate_mail);
                    $('#phone').val(res.employee.mobile_number);
                    $('#site').hide();
                    if(res.hoc.site_location){
                        $('#site').show();
                        $('#site_location').val(res.hoc.site_location);
                    }

                    // HOC Details
                    $('#working_area').val(res.hoc.working_area);
                    $('#obs_date').val(res.hoc.obs_date);
                    $('#obs_time').val(res.hoc.obs_time);

                    // Quality
                    if(res.hoc.type == 1){
                        $('#quality').show();
                        $('#hse').hide();
                        $('#breadcrumbs').append(`<b>Jenis Laporan -> Quality -> ${res.hoc.quality_report_type} -> ${res.quality_category.name}</b>`)

                        $('#quality_category').append(res.quality_category.name);
                        $('#quality_specific').val(res.quality_specific.name);
                        $('#quality_detail').append(res.hoc.quality_detail);
                        $('#quality_respond').append(res.hoc.quality_respond);

                        $.each(res.impact_list, function(index, impact){
                            if(impact.id == res.impact.id){
                                $('#quality_impact').append(`<option value="${impact.value}" selected>${impact.name}</option>`);
                            } else {
                                $('#quality_impact').append(`<option value="${impact.value}">${impact.name}</option>`);
                            }
                        })

                        $.each(res.probability_list, function(index, probability){
                            if(probability.id == res.probability.id){
                                $('#quality_probability').append(`<option value="${probability.value}" selected>${probability.name}</option>`);
                            } else {
                                $('#quality_probability').append(`<option value="${probability.value}">${probability.name}</option>`);
                            }
                        })

                        $.each(res.department_list, function(index, department){
                            if(department.id == res.department.id){
                                $('#quality_escalation').append(`<option value="${department.id}" selected>${department.nama_departemen}</option>`);
                            } else {
                                $('#quality_escalation').append(`<option value="${department.id}">${department.nama_departemen}</option>`);
                            }
                        })

                        console.log(res.risk_level)
                        $('#quality_risk_level').append(`<option value="${res.risk_level.id}" selected>${res.risk_level.name}</option>`)
                        // $('#quality_end_date').val(res.hoc.end_date)

                    // HSE
                    } else if(res.hoc.type == 2){
                        $('#hse').show();
                        $('#quality').hide();
                        $('#breadcrumbs').append(`<b>Jenis Laporan -> Health, Safety, and Environment -> ${res.hse_category.name}</b>`)

                        if(res.hoc.obs_action == 1){
                            // Safe Condition
                            $('#safe').show();
                            $('#unsafe').hide();
                            $('#nearmiss').hide();
                            $('#safe_detail').append(res.hoc.safe_detail);
                        } else if(res.hoc.obs_action == 2){
                            // Unsafe Condition
                            $('#safe').hide();
                            $('#unsafe').show();
                            $('#nearmiss').hide();

                            if(res.hoc.tindakan_kondisi == "tindakan"){
                                $('#tindakan_kondisi').append(`
                                    <h5 class="my-2" style="font-weight: bold;">Tindakan Tidak Aman</h5>
                                    <div class="col-sm-12 mb-3">
                                        <div class="form-group">
                                            <h6 class="text-label">Tindakan Tidak Aman yang diamati
                                            <input class="form-control mt-2 disabled" type="text" id="tindakan_risk" name="tindakan_risk" value="${res.tindakan}" disabled>
                                        </div>
                                    </div>
                                `)
                            } else {
                                $('#tindakan_kondisi').append(`
                                    <h5 class="my-2" style="font-weight: bold;">Kondisi Tidak Aman</h5>
                                    <div class="col-sm-12 mb-3">
                                        <div class="form-group">
                                            <h6 class="text-label">Kondisi Tidak Aman yang diamati
                                            <input class="form-control mt-2 disabled" type="text" id="kondisi_risk" name="kondisi_risk" value="${res.kondisi}" disabled>
                                        </div>
                                    </div>
                                `)
                            }

                            $.each(res.impact_list, function(index, impact){
                                if(impact.id == res.impact.id){
                                    $('#impact').append(`<option value="${impact.value}" selected>${impact.name}</option>`);
                                } else {
                                    $('#impact').append(`<option value="${impact.value}">${impact.name}</option>`);
                                }
                            })

                            $.each(res.probability_list, function(index, probability){
                                if(probability.id == res.probability.id){
                                    $('#probability').append(`<option value="${probability.value}" selected>${probability.name}</option>`);
                                } else {
                                    $('#probability').append(`<option value="${probability.value}">${probability.name}</option>`);
                                }
                            })

                            $.each(res.department_list, function(index, department){
                                if(department.id == res.department.id){
                                    $('#escalation').append(`<option value="${department.id}" selected>${department.nama_departemen}</option>`);
                                } else {
                                    $('#escalation').append(`<option value="${department.id}">${department.nama_departemen}</option>`);
                                }
                            });

                            $('#unsafe_detail').append(res.hoc.unsafe_detail);
                            $('#unsafe_response').append(res.hoc.unsafe_response);
                            $('#risk_level').append(`<option value="${res.risk_level.id}" selected>${res.risk_level.name}</option>`)
                            // $('#hse_end_date').val(res.hoc.end_date)

                        } else if(res.hoc.obs_action == 3){
                            //Nearmiss
                            $('#safe').hide();
                            $('#unsafe').hide();
                            $('#nearmiss').show();

                            $('#nearmiss_detail').append(res.hoc.nearmiss_detail);
                            $('#nearmiss_response').append(res.hoc.nearmiss_response);
                            if(res.hoc.accident_report == "Sudah"){
                                $('#accident_report1').prop('checked', true)
                            } else {
                                $('#accident_report2').prop('checked', true)
                            }
                        }

                    };

                    function changeDate(resolveDay) {
                        // Mendapatkan tanggal hari ini
                        var startDate = new Date();
                        var endDate = new Date(startDate);
                        var daysAdded = 0;
                        var holidays = res.holidays;
                        // Fungsi untuk memeriksa apakah hari adalah Sabtu atau Minggu
                        function isWeekend(date) {
                            var day = date.getDay();
                            return day === 0 || day === 6; // 0 = Minggu, 6 = Sabtu
                        }

                        // Fungsi untuk memeriksa apakah hari adalah hari libur berdasarkan rentang tanggal
                        function isHoliday(date) {
                            var formattedDate = date.toISOString().split('T')[0];
                            for (var i = 0; i < holidays.length; i++) {
                                var holidayStart = new Date(holidays[i].date_from);
                                var holidayEnd = new Date(holidays[i].date_end);
                                if (date >= holidayStart && date <= holidayEnd) {
                                    return true;
                                }
                            }
                            return false;
                        }

                        // Iterasi menambahkan hari kerja
                        while (daysAdded < resolveDay) {
                            endDate.setDate(endDate.getDate() + 1);
                            if (!isWeekend(endDate) && !isHoliday(endDate)) {
                                daysAdded++;
                            }
                        }

                        // Format tanggal ke yyyy-mm-dd
                        var dd = String(endDate.getDate()).padStart(2, '0');
                        var mm = String(endDate.getMonth() + 1).padStart(2, '0'); // Januari adalah 0
                        var yyyy = endDate.getFullYear();

                        var resultEndDate = yyyy + '-' + mm + '-' + dd;

                        console.log(resultEndDate);

                        // Mengatur nilai input tanggal
                        $('#quality_end_date, #hse_end_date').val(resultEndDate);
                    }

                    var result = res.hoc.probability * res.hoc.impact;

                    if(result < 7){
                        $('#quality_risk_level, #risk_level').empty();
                        $('#quality_risk_level, #risk_level').append(`<option value="1" selected>Rendah</option>`);
                        $('.quality_risk_level, .risk_level').css('background-color', '#2bc155');
                        $('#quality_risk_level, #risk_level').val(1);
                        changeDate(14);
                    } else if (result > 7 && result <= 15){
                        $('#quality_risk_level, #risk_level').empty();
                        $('#quality_risk_level, #risk_level').append(`<option value="2" selected>Sedang</option>`);
                        $('.quality_risk_level, .risk_level').css('background-color', '#ffab2d');
                        $('#quality_risk_level, #risk_level').val(2);
                        changeDate(7);
                    } else {
                        $('#quality_risk_level, #risk_level').empty();
                        $('#quality_risk_level, #risk_level').append(`<option value="3" selected>Tinggi</option>`);
                        $('.quality_risk_level, .risk_level').css('background-color', '#ff4646');
                        $('#quality_risk_level, #risk_level').val(3);
                        changeDate(3);
                    }

                    $('#quality_impact, #quality_probability').on('change', function(){
                        var dampak = $('#quality_impact').val();
                        var kemungkinan = $('#quality_probability').val();

                        var result = dampak * kemungkinan;

                        console.log(result)

                        if(result < 7){
                            $('#quality_risk_level').empty();
                            $('#quality_risk_level').append(`<option value="1" selected>Rendah</option>`);
                            $('.quality_risk_level').css('background-color', '#2bc155');
                            $('#quality_risk_level').val(1);
                            changeDate(14);
                        } else if (result > 7 && result <= 15){
                            $('#quality_risk_level').empty();
                            $('#quality_risk_level').append(`<option value="2" selected>Sedang</option>`);
                            $('.quality_risk_level').css('background-color', '#ffab2d');
                            $('#quality_risk_level').val(2);
                            changeDate(7);
                        } else {
                            $('#quality_risk_level').empty();
                            $('#quality_risk_level').append(`<option value="3" selected>Tinggi</option>`);
                            $('.quality_risk_level').css('background-color', '#ff4646');
                            $('#quality_risk_level').val(3);
                            changeDate(3);
                        }

                        $('#quality_risk_level').selectpicker('refresh')

                    })

                    $('#impact, #probability').on('change', function(){
                        var dampak = $('#impact').val()
                        var kemungkinan = $('#probability').val()

                        var result = dampak * kemungkinan;

                        console.log(result)

                        if(result < 7){
                            $('#risk_level').empty();
                            $('#risk_level').append(`<option value="1" selected>Rendah</option>`);
                            $('.risk_level').css('background-color', '#2bc155');
                            $('#risk_level').val(1);
                            changeDate(14);
                        } else if (result > 7 && result <= 15){
                            $('#risk_level').empty();
                            $('#risk_level').append(`<option value="2" selected>Sedang</option>`);
                            $('.risk_level').css('background-color', '#ffab2d');
                            $('#risk_level').val(2);
                            changeDate(7);
                        } else {
                            $('#risk_level').empty();
                            $('#risk_level').append(`<option value="3" selected>Tinggi</option>`);
                            $('.risk_level').css('background-color', '#ff4646');
                            $('#risk_level').val(3);
                            changeDate(3);
                        }

                        $('#quality_risk_level').selectpicker('refresh')
                        $('#risk_level').selectpicker('refresh')

                    })

                    $('#assign-btn').on('click', function(event){
                        event.preventDefault();

                        Swal.fire({
                            title: "Your response will be save. Are you sure?",
                            text: "You still have chance to check your response",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            confirmButtonText: "Pretty sure!"
                            }).then((result) => {

                                var assingRoute = "update/" + id;
                                $('#assignForm').attr('action', assingRoute);

                                if(res.hoc.type == 1){
                                    $('#hse').remove();
                                } else if(res.hoc.type == 2){
                                    $('#quality').remove();
                                };

                                if(res.hoc.obs_action == 1){
                                    $('#unsafe').remove();
                                    $('#nearmiss').remove();
                                } else if(res.hoc.obs_action == 2){
                                    $('#safe').remove();
                                    $('#nearmiss').remove();
                                } else if(res.hoc.obs_action == 3){
                                    $('#safe').remove();
                                    $('#unsafe').remove();
                                }

                                var error = false;
                                $('#assignForm').find('select').each(function(){
                                    if(!$(this).val()){
                                        error = true
                                        $(this).css("border-color", "red");
                                    } else {
                                        $(this).css("border-color", "green");
                                    }
                                })

                                if(!$('#pic_detail').val()){
                                    error = true
                                    $(this).css("border-color", "red");
                                } else {
                                    $(this).css("border-color", "green");
                                }

                                if(error){
                                    Swal.fire({
                                        title: "Fill all form!",
                                        icon: "error",
                                        text: "Please complete this form!",
                                        confirmButtonText: "Close",
                                    });
                                    return false;
                                } else {
                                    if (result.isConfirmed) {
                                        Swal.fire({
                                        title: "Data inserted!",
                                        text: "Your data has been recorded.",
                                        type: "success"
                                        });
                                        $('#assignForm').submit();
                                    }
                                    console.log('submitted')
                                }
                        });
                    })

                    $('#reject-btn').on('click', function(event){
                        event.preventDefault();

                        var error = false;
                        if(!$('#pic_detail').val()){
                            error = true
                            $(this).css("border-color", "red");
                        } else {
                            $(this).css("border-color", "green");
                        }

                        if(error){
                            Swal.fire({
                                title: "Fill all form!",
                                icon: "error",
                                text: "Mohon mengisi Keterangan Manager!",
                                confirmButtonText: "Close",
                            });
                            return false;
                        } else {

                            Swal.fire({
                                title: "Are you sure?",
                                text: "You won't be able to revert this!",
                                icon: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#3085d6",
                                cancelButtonColor: "#d33",
                                confirmButtonText: "Reject it"
                            }).then((result) => {

                                var assingRoute = "reject/" + id;
                                $('#assignForm').attr('action', assingRoute);

                                if(res.hoc.type == 1){
                                    $('#hse').remove();
                                } else if(res.hoc.type == 2){
                                    $('#quality').remove();
                                };

                                if(res.hoc.obs_action == 1){
                                    $('#unsafe').remove();
                                    $('#nearmiss').remove();
                                } else if(res.hoc.obs_action == 2){
                                    $('#safe').remove();
                                    $('#nearmiss').remove();
                                } else if(res.hoc.obs_action == 3){
                                    $('#safe').remove();
                                    $('#unsafe').remove();
                                }

                                if (result.isConfirmed) {
                                    Swal.fire({
                                    title: "Rejected!",
                                    text: "HOC has been rejected.",
                                    icon: "success"
                                    });
                                    $('#assignForm').submit();
                                }
                            });

                        }

                    })

                    $('#resolved-btn').on('click', function(event){
                        event.preventDefault();

                        var error = false;
                        if(!$('#pic_detail').val()){
                            error = true
                            $(this).css("border-color", "red");
                        } else {
                            $(this).css("border-color", "green");
                        }

                        if(error){
                            Swal.fire({
                                title: "Fill all form!",
                                icon: "error",
                                text: "Mohon mengisi Keterangan Manager!",
                                confirmButtonText: "Close",
                            });
                            return false;
                        } else {

                            Swal.fire({
                                title: "Are you sure?",
                                text: "You won't be able to revert this!",
                                icon: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#3085d6",
                                cancelButtonColor: "#d33",
                                confirmButtonText: "Resolved"
                            }).then((result) => {

                                var assingRoute = "resolved/" + id;
                                $('#assignForm').attr('action', assingRoute);

                                if(res.hoc.type == 1){
                                    $('#hse').remove();
                                } else if(res.hoc.type == 2){
                                    $('#quality').remove();
                                };

                                if(res.hoc.obs_action == 1){
                                    $('#unsafe').remove();
                                    $('#nearmiss').remove();
                                } else if(res.hoc.obs_action == 2){
                                    $('#safe').remove();
                                    $('#nearmiss').remove();
                                } else if(res.hoc.obs_action == 3){
                                    $('#safe').remove();
                                    $('#unsafe').remove();
                                }

                                if (result.isConfirmed) {
                                    Swal.fire({
                                    title: "Resolved!",
                                    text: "HOC has been resolved.",
                                    icon: "success"
                                    });
                                    $('#assignForm').submit();
                                }
                            });

                        }

                    })

                    $('#probability').selectpicker('refresh')
                    $('#impact').selectpicker('refresh')
                    $('#escalation').selectpicker('refresh')
                    $('#risk_level').selectpicker('refresh')

                    $('#quality_probability').selectpicker('refresh')
                    $('#quality_impact').selectpicker('refresh')
                    $('#quality_escalation').selectpicker('refresh')
                    $('#quality_risk_level').selectpicker('refresh')

                    $('#assign-btn').on('click', function(){

                        Swal.fire({
                            title: "Your response will be save. Are you sure?",
                            text: "You still have chance to check your response",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            confirmButtonText: "Pretty sure!"
                            }).then((result) => {
                                if(res.hoc.type == 1){
                                    $('#hse').remove();
                                } else if(res.hoc.type == 2){
                                    $('#quality').remove();
                                };

                                if(res.hoc.obs_action == 1){
                                    $('#unsafe').remove();
                                    $('#nearmiss').remove();
                                } else if(res.hoc.obs_action == 2){
                                    $('#safe').remove();
                                    $('#nearmiss').remove();
                                } else if(res.hoc.obs_action == 3){
                                    $('#safe').remove();
                                    $('#unsafe').remove();
                                }

                                if (result.isConfirmed) {
                                    $('#quality_risk_level, #risk_level').prop('disabled', false);
                                    Swal.fire({
                                    title: "Data inserted!",
                                    text: "Your data has been recorded.",
                                    type: "success"
                                    });
                                    $('#assignForm').submit();
                                }
                                console.log('submitted')
                        });
                    })

                    console.log(res);
                    return res;
                },
                error: function(err){
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "Data didn't fetch!",
                        confirmButtonText: "Close",
                    }).then((result) => {
                        if (result.isConfirmed){
                            $('#assignModal').hide()
                            $('#assignModal').modal('backdrop', false)
                        }
                    })
                    console.error(xhr.responseText);
                }

            });

        })


    });
</script>
{{-- <script>

    $(document).ready(function() {

        // $('#assignModal').hide()

        // const assingHoc = (id) => {
        // }

    });

</script> --}}

@endsection
