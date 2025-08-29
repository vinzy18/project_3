@extends('backend.layout.app-master')

@section('content')

<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
        </div>
        <div class="col-md-6 text-end">
            <button type="button" class="btn btn-primary btn-sm mb-2 mdi mdi-filter" data-bs-toggle="modal" data-bs-target="#modalFilter"> Filter</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-6 col-xxl-6">
        <div class="card ticket-bx">
            <div class="card-body">
                <div class="d-sm-flex d-block pb-sm-3 align-items-end">
                    <div class="me-auto pe-xl-3 mb-4 mb-sm-0">
                        <span class="text-white fs-18 font-w400 d-block mb-sm-3 mb-2">HOC Employee Submitted <span class="text-month">(<?= date('M'); ?>)</span></span>
                        <h2 class="fs-40 text-white mb-0" id="submitted_employee"></h2>
                    </div>
                    <div class="d-block">
                        <div class="ms-3">
                            <p class="text-warning fs-24 mb-0" id="percentageEmployee"></p>
                        </div>
                    </div>
                </div>
                <div class="progress mt-3 mb-5" style="height:15px;">
                    <div class="progress-bar-striped progress-bar-animated" style="width: {{ $data['percentageEmployee'] }}%; height:15px;" role="progressbar">
                    </div>
                </div>
                {{-- <div class="row mb-2">
                    <div class="col-md-4 hoc-resolve">
                        <div class="col-12 d-flex justify-content-center">
                            <h4 class="badge badge-pill badge-success fs-12">Resolved</h4>
                        </div>
                        <div class="col-12 d-flex justify-content-center">
                            <h2 class="fs-35 text-success">{{ $data['hoc_resolve'] }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4 hoc-assign">
                        <div class="col-12 d-flex justify-content-center">
                            <h4 class="badge badge-pill fs-12" style="background: #6c757d; color: #fff;">Assign</h4>
                        </div>
                        <div class="col-12 d-flex justify-content-center">
                            <h2 class="fs-35 text-white">{{ $data['hoc_assign'] }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4 hoc-reject">
                        <div class="col-12 d-flex justify-content-center">
                            <h4 class="badge badge-pill badge-danger fs-12">Reject</h4>
                        </div>
                        <div class="col-12 d-flex justify-content-center">
                            <h2 class="fs-35 text-danger">{{ $data['hoc_reject'] }}</h4>
                        </div>
                    </div>
                </div> --}}
                <a href="{{ route('hoc.admin.index') }}" class="text-white">View detail<i class="las la-long-arrow-alt-right scale5 ms-3"></i></a>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-xxl-6">
        <div class="row">
            <div class="col-xl-6 col-xxl-6 col-lg-6 col-sm-6">
                <div class="card overflow-hidden bg-image-2" >
                    <div class="card-header  border-0">
                        <div>
                            <p class="mb-2 font-w100">HOC Total</p>
                            <h3 class="mb-0 fs-24 font-w600" id="hoc_all"></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-xxl-6 col-lg-6 col-sm-6">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-2 bgl-primary text-primary">
                                <i class="mdi mdi-account-tie"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Head Office</p>
                                <h4 class="mb-0" id="submitted_ho"></h4>
                                <span class="text-primary" id="percentageHo"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-xxl-6 col-lg-6 col-sm-6">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-2 bgl-success text-success">
                                <i class="mdi mdi-doctor"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Clinic</p>
                                <h4 class="mb-0" id="submitted_clinic"></h4>
                                <span class="text-success" id="percentageClinic"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-xxl-6 col-lg-6 col-sm-6">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-2 bgl-secondary text-secondary">
                                <i class="mdi mdi-account-hard-hat"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Site</p>
                                <h4 class="mb-0" id="submitted_site"></h4>
                                <span class="text-secondary" id="percentageSite"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-7 col-xxl-7">
        <div class="card" id="hoc_history">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div>
                    <h4 class="mb-0 fs-20">HOC History Monthly <span class="text-year">(<?= date('Y'); ?>)</h4>
                </div>
            </div>
            <div class="card-body">
                <div id="hocHistoryChart"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5 col-xxl-5">
        <div class="card">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div>
                    <h4 class="mb-0 fs-20">
                        HOC Recap Quality and HSE <span class="text-month">(<?= date('M'); ?>)</span>
                    </h4>
                </div>
            </div>
            <div class="card-body custome-tooltip" style="position: relative;">
                <div class="row mb-5">
                    <div class="col-6 text-center">
                        <h3 class="text-primary fw-20">Quality</h3>
                        <p class="text-primary fs-40 fw-bold" id="quality_report"></p>
                        <span class="badge badge-pill badge-success fs-15" id="quality_percentage"></span>
                    </div>
                    <div class="col-6 text-center">
                        <h3 class="text-secondary fw-20">HSE</h3>
                        <p class="text-secondary fs-40 fw-bold" id="hse_report"></p>
                        <span class="badge badge-pill badge-success fs-15" id="hse_percentage"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <h4 class="fs-15 text-center">
                            HOC Quality Chart
                        </h4>
                        <div id="hocQuality"></div>
                    </div>
                    <div class="col-6">
                        <h4 class="fs-15 text-center">
                            HOC HSE Chart
                        </h4>
                        <div id="hocHse"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-12 col-xxl-12">
        <div class="card">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div>
                    <h4 class="mb-0 fs-20">
                        HOC Percentage All Dept <span class="text-year">(<?= date('Y'); ?>)</span>
                    </h4>
                </div>
            </div>
            <div class="card-body custome-tooltip" style="position: relative;">
                <div id="hocAllDept"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5 col-xxl-5">
        <div class="card">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div>
                    <h4 class="mb-0 fs-20">
                        HOC Status and Risk Level <span class="text-month">(<?= date('M'); ?>)</span>
                    </h4>
                </div>
            </div>
            <div class="card-body custome-tooltip" style="position: relative;">
                <div class="row mb-2">
                    <div class="col-6 text-center">
                        <h3 class="text-warning fw-20">Status</h3>
                        <p class="text-warning fs-40 fw-bold" id="status_report"></p>
                        <span class="badge badge-pill badge-success fs-15" id="status_percentage"></span>
                    </div>
                    <div class="col-6 text-center">
                        <h3 class="text-warning fw-20">Risk Level</h3>
                        <p class="text-warning fs-40 fw-bold" id="risk_level_report"></p>
                        <span class="badge badge-pill badge-success fs-15" id="risk_level_percentage"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div id="hocStatus"></div>
                    </div>
                    <div class="col-6">
                        <div id="hocRiskLevel"></div>
                    </div>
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

@endsection

@section('script')
@parent
<script src="{!! url('assets/vendor/apexchart/apexchart.js') !!}"></script>
<script>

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

    function hoc_history_chart(category, data1, data2, data3) {
        var options = {
            series: [
                {
                    name: 'HOC Created',
                    type: 'area',
                    data: data1
                },
                {
                    name: 'HOC Quality',
                    type: 'line',
                    data: data2
                },
                {
                    name: 'HOC HSE',
                    type: 'line',
                    data: data3
                },
            ],
            chart: {
                height: 350,
                stacked: true
            },
            stroke: {
                curve: 'smooth',
                width: [0, 4]
            },
            dataLabels: {
                enabled: true,
                enabledOnSeries: [1]
            },
            labels: category,
            yaxis: [{
                title: {
                    text: 'Total HOC Created',
                },

            }],
        };

        var chart = new ApexCharts(document.querySelector("#hocHistoryChart"), options);
        chart.render();

        chart.updateOptions({
            series: [
                {
                    name: 'HOC Created',
                    type: 'area',
                    data: data1
                },
                {
                    name: 'HOC Quality',
                    type: 'line',
                    data: data2
                },
                {
                    name: 'HOC HSE',
                    type: 'line',
                    data: data3
                },
            ],
            labels: category,
        });
    }

    function hoc_quality_chart(category, data) {
        let series = [];
        let label = [];
        var options = {
            series: data,
            noData: {
                text: 'There is no data.'
            },
            chart: {
                type: 'donut',
                height: '350px' // Set the chart height to 350px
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
                        position: 'bottom'
                    }
                }
            }]
        };

        var chart = new ApexCharts(document.querySelector("#hocQuality"), options);
        chart.render();


        chart.updateOptions({
            series: data,
            labels: category
        });
    }

    function hoc_hse_chart(category, data) {
        let series = [];
        let label = [];
        var options = {
            series: data,
            noData: {
                text: 'There is no data.'
            },
            chart: {
                type: 'donut',
                height: '350px' // Set the chart height to 350px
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
                        position: 'bottom'
                    }
                }
            }]
        };

        var chart = new ApexCharts(document.querySelector("#hocHse"), options);
        chart.render();


        chart.updateOptions({
            series: data,
            labels: category
        });
    }

    function hoc_status_chart(category, data, colors) {
        let series = [];
        let label = [];
        var options = {
            series: data,
            noData: {
                text: 'There is no data.'
            },
            colors: colors,
            chart: {
                type: 'donut',
                height: '350px' // Set the chart height to 350px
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
                        position: 'bottom'
                    }
                }
            }],
            plotOptions: {
                pie: {
                    donut: {
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '22px',
                                fontFamily: 'Helvetica, Arial, sans-serif',
                                fontWeight: 600,
                                color: '#373d3f',
                                offsetY: -10,
                                formatter: function (val) {
                                    return val;
                                }
                            },
                            value: {
                                show: true,
                                fontSize: '16px',
                                fontFamily: 'Helvetica, Arial, sans-serif',
                                fontWeight: 400,
                                color: '#373d3f',
                                offsetY: 16,
                                formatter: function (val) {
                                    return val;
                                }
                            },
                            total: {
                                show: true,
                                showAlways: true,
                                label: 'Total',
                                fontSize: '22px',
                                fontFamily: 'Helvetica, Arial, sans-serif',
                                fontWeight: 600,
                                color: '#373d3f',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => {
                                        return a + b;
                                    }, 0);
                                }
                            }
                        }
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#hocStatus"), options);
        chart.render();


        chart.updateOptions({
            series: data,
            labels: category
        });
    }

    function hoc_risk_level_chart(category, data, colors) {
        let series = [];
        let label = [];
        var options = {
            series: data,
            noData: {
                text: 'There is no data.'
            },
            colors: colors,
            chart: {
                type: 'donut',
                height: '350px' // Set the chart height to 350px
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
                        position: 'bottom'
                    }
                }
            }],
            plotOptions: {
                pie: {
                    donut: {
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '22px',
                                fontFamily: 'Helvetica, Arial, sans-serif',
                                fontWeight: 600,
                                color: '#373d3f',
                                offsetY: -10,
                                formatter: function (val) {
                                    return val;
                                }
                            },
                            value: {
                                show: true,
                                fontSize: '16px',
                                fontFamily: 'Helvetica, Arial, sans-serif',
                                fontWeight: 400,
                                color: '#373d3f',
                                offsetY: 16,
                                formatter: function (val) {
                                    return val;
                                }
                            },
                            total: {
                                show: true,
                                showAlways: true,
                                label: 'Total',
                                fontSize: '22px',
                                fontFamily: 'Helvetica, Arial, sans-serif',
                                fontWeight: 600,
                                color: '#373d3f',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => {
                                        return a + b;
                                    }, 0);
                                }
                            }
                        }
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#hocRiskLevel"), options);
        chart.render();


        chart.updateOptions({
            series: data,
            labels: category
        });
    }

    function hoc_all_dept_chart(category, data1, data2) {
        let series = [];
        var options = {
            series: [{
                name: 'HOC Quality',
                data: data1
            }, {
                name: 'HOC HSE',
                data: data2
            }],
            noData: {
                text: 'There is no data.'
            },
            chart: {
                type: 'bar',
                height: 1000
            },
            goals: [
                {
                name: 'Expected',
                value: 70,
                strokeColor: '#775DD0'
                }
            ],
            plotOptions: {
                bar: {
                    horizontal: true,
                    dataLabels: {
                        position: 'top',
                    },
                }
            },
            dataLabels: {
                enabled: true,
                offsetX: -6,
                style: {
                    fontSize: '12px',
                    colors: ['#fff']
                },
                formatter: function (val) {
                    return val + "%"
                }
            },
            stroke: {
                show: true,
                width: 1,
                colors: ['#fff']
            },
            tooltip: {
                shared: true,
                intersect: false,
                custom: function({
                    series,
                    seriesIndex,
                    dataPointIndex,
                    w
                }) {
                    var category = w.globals.labels[dataPointIndex];
                    var totalQuality = series[0][dataPointIndex];
                    var totalHse = series[1][dataPointIndex];
                    var totalPercentage = totalQuality + totalHse;
                    return '<div class="arrow_box" style="padding: 5px; color: white; font-size: 12px;">' +
                        '<span><b>' + category + '</b></span><br>' +
                        '<span>Total HOC Quality: ' + totalQuality + '%</span><br>' +
                        '<span>Total HOC HSE: ' + totalHse + '%</b></span><br>' +
                        '<span>Total Percentge: ' + totalPercentage + '%</span>' +
                        '</div>';
                }
            },
            xaxis: {
                categories: category,
            },
            yAxis: [{
                ymax: 100,
            }],
        };

        var chart = new ApexCharts(document.querySelector("#hocAllDept"), options);
        chart.render();

        chart.updateOptions({
            series: [{
                name: 'HOC Quality',
                data: data1
            }, {
                name: 'HOC HSE',
                data: data2
            }],
            xaxis: {
                categories: category,
            },
            yaxis: [{
                max: 100,
            }],
        });
    }

    function fiter_dashboard(year, month) {
        $.ajax({
            url: "{{ route('hoc.dashboard.manager.filter') }}",
            method: "POST",
            data: {
                tahun: year,
                bulan: month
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

                // Hoc History
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                arr_data3 = [];
                for (let i = 0; i < data.monthly.data.length; i++) {
                    arr_label.push(data.monthly.data[i].bulan);
                    arr_data.push(data.monthly.data[i].hoc_all_yearly);
                    arr_data2.push(data.monthly.data[i].hoc_quality_yearly);
                    arr_data3.push(data.monthly.data[i].hoc_hse_yearly);
                }
                hoc_history_chart(arr_label, arr_data, arr_data2, arr_data3);

                // Hoc Quality
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                for (let i = 0; i < data.quality.data.length; i++) {
                    arr_label.push(data.quality.data[i].name);
                    arr_data.push(data.quality.data[i].total);
                }
                hoc_quality_chart(arr_label, arr_data);

                // Hoc Hse
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                for (let i = 0; i < data.hse.data.length; i++) {
                    arr_label.push(data.hse.data[i].name);
                    arr_data.push(data.hse.data[i].total);
                }
                hoc_hse_chart(arr_label, arr_data);

                // Hoc Status
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                var arr_colors = ['#FABB0F', '#6C757D', '#13B497', '#2BC155', '#FF1717'];
                for (let i = 0; i < data.status.data.length; i++) {
                    arr_label.push(data.status.data[i].name);
                    arr_data.push(data.status.data[i].total);
                }
                hoc_status_chart(arr_label, arr_data, arr_colors);

                // Hoc Risk Level
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                var arr_colors = ['#19F705', '#F5E50A', '#FF1717'];
                for (let i = 0; i < data.risk_level.data.length; i++) {
                    arr_label.push(data.risk_level.data[i].name);
                    arr_data.push(data.risk_level.data[i].total);
                }
                // console.log(data.risk_level);
                hoc_risk_level_chart(arr_label, arr_data, arr_colors);

                // Department
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                for (let i = 0; i < data.all_dept.result.length; i++) {
                    arr_label.push(data.all_dept.data[i].name);
                    arr_data.push(data.all_dept.data[i].percentage_quality);
                    arr_data2.push(data.all_dept.data[i].percentage_hse);
                }
                console.log(arr_data);
                hoc_all_dept_chart(arr_label, arr_data, arr_data2);
                // console.log(data.all_dept.result)
                // console.log(data.all_dept.data)

                // console.log(data.filtered_month.data[0])
                // $('#hoc_all, #submitted_employee, #submitted_ho, #submitted_clinic, #submitted_site').empty();

                $('#hoc_all').html(`${data.filtered_month.data[0].hoc_all_monthly} item(s)`);
                $('#submitted_employee').html(`${data.filtered_month.data[0].hoc_employee}<span class="fs-22 ms-2">person(s) </span><span class="fs-12"> of {{ $data['count_emp'] }}</span>`);
                $('#submitted_ho').html(data.filtered_month.data[0].hoc_ho);
                $('#submitted_clinic').html(data.filtered_month.data[0].hoc_clinic);
                $('#submitted_site').html(data.filtered_month.data[0].hoc_site);
                $('#quality_report').html(data.filtered_month.data[0].hoc_quality_monthly);
                $('#hse_report').html(data.filtered_month.data[0].hoc_hse_monthly);

                var percentageEmployee = ((data.filtered_month.data[0].hoc_employee/data.filtered_month.data[0].count_emp) * 100).toFixed(2);

                $('#percentageEmployee').html(`${percentageEmployee}%`)
                if(data.filtered_month.data[0].hoc_employee > 0){
                    var percentageHo = ((data.filtered_month.data[0].hoc_ho/data.filtered_month.data[0].hoc_employee) * 100).toFixed(2);
                    var percentageClinic = ((data.filtered_month.data[0].hoc_clinic/data.filtered_month.data[0].hoc_employee) * 100).toFixed(2);
                    var percentageSite = ((data.filtered_month.data[0].hoc_site/data.filtered_month.data[0].hoc_employee) * 100).toFixed(2);

                    $('#percentageHo').html(`${percentageHo}%`)
                    $('#percentageClinic').html(`${percentageClinic}%`)
                    $('#percentageSite').html(`${percentageSite}%`)
                } else {
                    $('#percentageHo').html(`0%`)
                    $('#percentageClinic').html(`0%`)
                    $('#percentageSite').html(`0%`)
                }

                if(data.filtered_month.data[0].hoc_all_monthly > 0){
                    var quality_percentage = ((data.filtered_month.data[0].hoc_quality_monthly/data.filtered_month.data[0].hoc_employee) * 100).toFixed();
                    var hse_percentage = ((data.filtered_month.data[0].hoc_hse_monthly/data.filtered_month.data[0].hoc_employee) * 100).toFixed();
                    $('#quality_percentage').html(`${quality_percentage}%`)
                    $('#hse_percentage').html(`${hse_percentage}%`)
                } else {
                    $('#quality_percentage').html('0%')
                    $('#hse_percentage').html('0%')
                }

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
    }

    $(document).ready(function() {
        var year = new Date().getFullYear();
        var month = ("0" + (new Date().getMonth() + 1)).slice(-2); // Get numerical month with leading zero if needed
        listYear(year, 'year1');
        listMonth('month');

        $('#year1').selectpicker('refresh');
        $('#month').selectpicker('refresh');

        console.log(year, month);
        fiter_dashboard(year, month);

        $('#btn_filter').click(function() {
            var tahun = $('#year1').val();
            var bulan = $('#month').val();
            fiter_dashboard(tahun, bulan);
        });
    });



</script>

@endsection
