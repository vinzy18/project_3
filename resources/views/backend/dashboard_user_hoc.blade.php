@extends('backend.layout.app-master')

@section('content')

@section('css')

<link href="{!! url('assets/vendor/lightgallery/css/lightgallery.min.css') !!}" rel="stylesheet">

@endsection

<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
        </div>
        <div class="col-md-6 mb-2 text-end">
            <button type="button" class="btn btn-primary btn-sm mdi mdi-filter" data-bs-toggle="modal" data-bs-target="#modalFilter"> Filter</button>
            @can('access_hoc_department')
                <button id="openModalBtn" type="button" class="btn btn-warning btn-sm mdi mdi-export" data-bs-toggle="modal" data-bs-target="#modalExportHocDept"> Export HOC</button>
            @endcan
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-6 col-xxl-6 justify-content-center ">
        <div class="card" id="hoc_department">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div>
                    <h4 class="mb-0 fs-20">HOC Category Chart <span class="text-month">(<?= date('M'); ?>)</h4>
                </div>
            </div>
            <div class="card-body">
                <div id="hocDepartmentChart"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-xxl-6 justify-content-center ">
        <div class="card" id="hoc_department">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div>
                    <h4 class="mb-0 fs-20">HOC Progress Chart <span class="text-month">(<?= date('M'); ?>)</h4>
                </div>
            </div>
            <div class="card-body">
                <div id="hocProgressChart"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header flex-wrap">
                  <h4 class="card-title">Dashboard Manager Department</h4>
             </div>
             <div class="card-body">
                 <div class="table-responsive ticket-table ">
                    <table id="datatable" class="display table table-auto table-hover dataTablesCard table-responsive-xl" style="min-width: 845px">
                        <thead>
                            <tr>

                                <th>No</th>
                                <th>Name</th>
                                <th>Report Type</th>
                                <th>Created Date</th>
                                <th>Submitted</th>
                                <th>HOC Detail</th>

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

{{-- Modal Filter --}}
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
                    <select name="year" id="year1" class="form-control year"></select>
                </div>
                <div class="form-group">
                    <label class="control-label">Month</label>
                    <select name="month" id="month" class="form-control month"></select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary light" id="btn_filter">Filter</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Export --}}
@can('can_export_excel')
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
                                <option value="hoc_dept_2" selected>HOC Department {{ $data['department']->name }}</option>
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

{{-- Modal Show Detail --}}
<div id="modalShowDetail" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="employee-name">HOC Employee Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body" id="detailShow">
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
<script src="{!! url('assets/vendor/lightgallery/js/lightgallery-all.min.js') !!}"></script>
<script src="{!! url('assets/vendor/apexchart/apexchart.js') !!}"></script>
<script>

    function hoc_department(category, data) {
        let series = [];
        let label = [];
        var options = {
            series: data,
            noData: {
                text: 'There is no data.'
            },
            chart: {
                type: 'donut',
                height: '300px' // Set the chart height to 350px
            },
            labels: category,
            legend: {
                position: 'bottom' // Set the legend position to the bottom
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        height: 300
                    },
                    legend: {
                        position: 'right'
                    }
                }
            }]
        };

        var chart = new ApexCharts(document.querySelector("#hocDepartmentChart"), options);
        chart.render();


        chart.updateOptions({
            series: data,
            labels: category
        });
    }

    function hoc_department_percentage(category, data) {
        let series = [];
        let label = [];
        var options = {
            chart: {
                height: 310,
                type: "radialBar",
            },
            series: data,
            colors: ["#20E647"],
            plotOptions: {
                radialBar: {
                hollow: {
                    margin: 0,
                    size: "70%",
                    background: "#293450"
                },
                track: {
                    dropShadow: {
                    enabled: true,
                    top: 2,
                    left: 0,
                    blur: 4,
                    opacity: 0.15
                    }
                },
                dataLabels: {
                    name: {
                    offsetY: -10,
                    color: "#fff",
                    fontSize: "13px"
                    },
                    value: {
                    color: "#fff",
                    fontSize: "30px",
                    show: true
                    }
                }
                }
            },
            fill: {
                type: "gradient",
                gradient: {
                shade: "dark",
                type: "vertical",
                gradientToColors: ["#87D4F9"],
                stops: [0, 100]
                }
            },
            stroke: {
                lineCap: "round"
            },
            labels: category
        };

        var chart = new ApexCharts(document.querySelector("#hocProgressChart"), options);
        chart.render();

        chart.updateOptions({
            series: data,
            labels: category
        });
    }

    function filter_data(year, month){
        $.ajax({
            url: "{{ route('hoc.dashboard.user.filter') }}",
            method: "GET",
            data: {
                tahun: year,
                bulan: month,
            },
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: 'json',
            beforeSend: function() {
                LoadingOverlay.show();
            },
            success: function(data) {
                console.log(data);
                LoadingOverlay.hide();
                let arr_label = [];
                let arr_data = [];
                let arr_data2 = [];

                // Hoc Quality
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                for (let i = 0; i < data.hocDept.length; i++) {
                    arr_label.push(data.hocDept[i].name);
                    arr_data.push(data.hocDept[i].total);
                    }
                hoc_department(arr_label, arr_data);

                // Hoc Hse
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                for (let i = 0; i < data.percentageDept.length; i++) {
                    arr_label.push('Progress');
                    arr_data.push(data.percentageDept[i].percentage_dept);
                }
                console.log(data.percentageDept[0].percentage_dept);
                hoc_department_percentage(arr_label, arr_data);

                var bulan = [
                    "Jan", "Feb", "Mar", "Apr", "May", "Jun",
                    "Jul", "Aug", "Sep", "Okt", "Nov", "Des"
                ];

                function stringKeBulan(strAngka) {
                    // Mengkonversi string menjadi integer
                    let angka = parseInt(strAngka, 10);

                    // Memeriksa apakah angka valid
                    if (isNaN(angka) || angka < 1 || angka > 12) {
                        return "Angka tidak valid. Masukkan angka antara 01 dan 12.";
                    }
                    return bulan[angka - 1];
                }

                $('.text-year').html('(' + year + ')');
                $('.text-month').html('(' + stringKeBulan(month) + ')');
                $('.btn-close').trigger('click');
            },
            error: function(data) {
                LoadingOverlay.hide();
                alert("Error getting data or data not found");
            }
        });

        $('#datatable').DataTable().destroy();
        $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                    url: '{{ route('hoc.dashboard.user.data') }}',
                    data: function (d) {
                        d.year = year,
                        d.month = month;
                    }
                },
            columns: [
                { data: 'no' },
                { data: 'name'},
                { data: 'type'},
                { data: 'created_date' },
                { data: 'submitted' },
                { data: 'detail' },
            ]
        });
    }

    function listYear(tahun, target) {
        var year = "<?= date('Y'); ?>";

        let stream = '';
        for (i = year; i > year - 5; i--) {
            if (i == year) {
                stream += '<option value="' + i + '" selected>' + i + '</option>';
            } else {
                stream += '<option value="' + i + '">' + i + '</option>'
            }
        }
        $('#' + target).html(stream);
    }

    function listMonth(target) {
        const months = [
            "January", "February", "March", "April", "May", "June",
            "July", "August", "September", "October", "November", "December"
        ];

        let stream = '';
        for (let i = 0; i < months.length; i++) {
            const monthNumber = i + 1;
            const monthString = monthNumber < 10 ? '0' + monthNumber : monthNumber;
            if (monthNumber === new Date().getMonth() + 1) {
                stream += '<option value="' + monthString + '" selected>' + months[i] + '</option>';
            } else {
                stream += '<option value="' + monthString + '">' + months[i] + '</option>';
            }
        }

        $('#' + target).html(stream);
    }

    $(document).ready(function() {
        var year = new Date().getFullYear();
        var month = ("0" + (new Date().getMonth() + 1)).slice(-2); // Get numerical month with leading zero if needed
        listYear(year, 'year1');
        listMonth('month');

        $('#year1').selectpicker('refresh');
        $('#month').selectpicker('refresh');

        console.log(year, month);
        filter_data(year, month);

        $('#btn_filter').click(function() {
            var tahun = $('#year1').val();
            var bulan = $('#month').val();
            filter_data(tahun, bulan);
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

        $('#datatable').on('click', '.openModalDetail', function() {
            let hocId = $(this).data('id')
            let baseurl = "{{ url('hoc/get_data_hoc') }}/" + hocId;

            $.ajax({
                url: baseurl,
                method: "GET",
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                dataType: 'json',
                beforeSend: function() {
                    LoadingOverlay.show();
                },
                success: function(data) {
                    LoadingOverlay.hide();
                    console.log(data);
                    $('#modalShowDetail').modal('show');
                    let bodyModal = `<div class="col-xl-12 col-xxl-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="media d-md-flex d-block border-bottom pb-sm-4 pb-2 mb-4 text-md-start text-center">
                                                    <div class="media-body mb-2">
                                                        <div class="d-md-flex d-block justify-content-between">
                                                            <h4 class="fs-22">HOC ${data.hoc.type == 1 ? 'Quality' : 'HSE'}</h4>
                                                        </div>
                                                        ${data.hoc.type == 1 ? '<span class="text-primary d-block mb-3 text-start">Room Of Improvment: ' + data.quality_category.name + '</span><p class="fs-13 font-w200 text-start">' + data.quality_specific.name + '</p>': '<span class="text-primary d-block mb-3 text-start">' + data.hse_category.name + '</span>'}
                                                        ${data.hoc.obs_action == 1 ? '<p class="fs-13 font-w200 text-start">' + data.hoc.safe_detail + '</p>' : data.hoc.obs_action == 2 ? '<p class="fs-13 font-w200 text-start">' + data.hoc.unsafe_detail + '</p>' : data.hoc.obs_action == 3 ? '<p class="fs-13 font-w200 text-start">' + data.hoc.nearmiss_detail + '</p>' : ''}
                                                    </div>
                                                </div>
                                                <div class="row border-bottom mb-3">
                                                    <div class="col-lg-4 col-md-4 col-xxl-4 mb-3">
                                                        <div class="media alert-secondary p-3 rounded align-items-center">
                                                            <span class="mdi mdi-vector-polyline mdi-36px me-4 text-secondary"></span>
                                                            <div class="media-body">
                                                                <span class="fs-12 d-block mb-1 text-secondary">Impact</span>
                                                                <span class="fs-17 text-black">${data.impact ? data.impact.name : '-'}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-xxl-4 mb-3">
                                                        <div class="media alert-secondary p-3 rounded align-items-center">
                                                            <span class="mdi mdi-speedometer mdi-36px me-4 text-secondary"></span>
                                                            <div class="media-body">
                                                                <span class="fs-12 d-block mb-1 text-secondary">Probability</span>
                                                                <span class="fs-17 text-black">${data.probability ? data.probability.name : '-'}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-xxl-4 mb-3">
                                                        <div class="media alert-secondary p-3 rounded align-items-center">
                                                            <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-secondary"></span>
                                                            <div class="media-body">
                                                                <span class="fs-12 d-block mb-1 text-secondary">Risk Level</span>
                                                                <span class="fs-17 text-black">${data.risk_level ? data.risk_level.name : '-'}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-4">
                                                    <h3>HOC Details</h3>
                                                    ${data.hoc.type == 1 ? '<h4 class="mb-3" style="font-weight: bold">Quality Report: ' + data.hoc.quality_report_type + '</h4>' : data.hoc.type == 2 ? '<h4 class="mb-3" style="font-weight: bold">Health, Safety, and Environment Report: ' + data.hse_category.name + '</h4>' : ''}
                                                </div>
                                                <div class="row" id="detail_report">
                                                    <div class="col-sm-4">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Area kerja yang diamati</h6>
                                                            <p>${data.hoc.working_area}</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Tanggal Observasi</h6>
                                                            <p>${data.hoc.obs_date}</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Waktu Observasi</h6>
                                                            <p>${data.hoc.obs_time}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-4">
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Deskripsi pengamatan</h6>
                                                            <p>${data.hoc.quality_detail ? data.hoc.quality_detail : data.hoc.safe_detail ? data.hoc.safe_detail : data.hoc.unsafe_detail ? data.hoc.unsafe_detail : data.hoc.nearmiss_detail ? data.hoc.nearmiss_detail : '-'}</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Perbaikan langsung</h6>
                                                            <p>${data.hoc.quality_respond ? data.hoc.quality_respond : data.hoc.unsafe_response ? data.hoc.unsafe_response : data.hoc.nearmiss_response ? data.hoc.nearmiss_response : '-'}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xl-12">
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <div class="profile-interest">
                                                                    <h5 class="text-label mb-5">Evidences</h5>
                                                                    ${data.evidence.map(evi => `
                                                                        <a href="data:image/${evi.attachment_ext};base64,${evi.attachment_img}" data-exthumbimage="data:image/${evi.attachment_ext};base64,${evi.attachment_img}" data-src="data:image/${evi.attachment_ext};base64,${evi.attachment_img}" class="mb-1 col-lg-4 col-xl-4 col-sm-4 col-6">
                                                                            <img src="data:image/${evi.attachment_ext};base64,${evi.attachment_img}" alt="" class="img-fluid rounded" width="200" height="200">
                                                                        </a>
                                                                        `).join('')
                                                                    }
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>`
                    $('#employee-name').empty()
                    $('#detailShow').empty()
                    $('#employee-name').append(data.employee.nama_karyawan + `'s HOC Detail`)
                    $('#detailShow').append(bodyModal);

                }
            })
        })
    });

</script>

@endsection
