@extends('backend.layout.app-master')

@section('content')

<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
        </div>
        <div class="col-md-6 text-end">
            <button type="button" class="btn btn-warning btn-sm mb-2 mdi mdi-download" data-bs-toggle="modal" data-bs-target="#modalExportRrf"> Export</button>
            <button type="button" class="btn btn-primary btn-sm mb-2 mdi mdi-filter" data-bs-toggle="modal" data-bs-target="#modalFilter"> Filter</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-15 col-xxl-15">
        <div class="card p-">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div class="d-flex justify-content-center">
                    <h4 class="mb-0 fs-20">
                        RRF Status <span class="text-date">(<?= date('M'); ?>)</span>
                    </h4>
                </div>
            </div>
            <div class="row mt-4">
                <!-- Head Office Card -->
                <div class="col-xl-3 col-xxl-3 col-lg-3 col-sm-12">
                    <div class="widget-stat card">
                        <div class="card-body p-4">
                            <div class="media ai-icon">
                                <span class="me-2 bgl-secondary text-secondary">
                                    <i class="mdi mdi-clock mdi-36px"></i>
                                </span>
                                <div class="media-body">
                                    <p class="mb-1">Waiting</p>
                                    <h4 class="mb-0" id="waiting"></h4>
                                    <!-- <span class="text-primary" id="percentageHo"></span> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Site Card -->
                <div class="col-xl-3 col-xxl-3 col-lg-3 col-sm-12">
                    <div class="widget-stat card">
                        <div class="card-body p-4">
                            <div class="media ai-icon">
                                <span class="me-2 bgl-primary text-info">
                                    <i class="mdi mdi-settings"></i>
                                </span>
                                <div class="media-body">
                                    <p class="mb-1">On Progress</p>
                                    <h4 class="mb-0" id="progress"></h4>
                                    <!-- <span class="text-secondary" id="percentageSite"></span> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Clinic Card -->
                <div class="col-xl-3 col-xxl-3 col-lg-3 col-sm-12">
                    <div class="widget-stat card">
                        <div class="card-body p-4">
                            <div class="media ai-icon">
                                <span class="me-2 bgl-danger text-danger">
                                    <i class="mdi mdi-handshake-outline"></i>
                                </span>
                                <div class="media-body">
                                    <p class="mb-1">Ready to Deliver</p>
                                    <h4 class="mb-0" id="ready_to_deliver"></h4>
                                    <!-- <span class="text-success" id="percentageClinic"></span> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Card -->
                <div class="col-xl-3 col-xxl-3 col-lg-3 col-sm-12">
                    <div class="widget-stat card">
                        <div class="card-body p-4">
                            <div class="media ai-icon">
                                <span class="me-2 bgl-success text-success">
                                    <i class="mdi mdi-star-check-outline"></i>
                                </span>
                                <div class="media-body">
                                    <p class="mb-1">Done</p>
                                    <h4 class="mb-0" id="closed"></h4>
                                    <!-- <span class="text-success" id="percentageClinic"></span> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-15 col-xxl-15">
        <div class="card" id="hoc_history">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div>
                    <h4 class="mb-0 fs-20">RRF Bar Chart <span class="text-year">(<?= date('Y'); ?>)</h4>
                </div>
            </div>
            <div class="card-body">
                <div id="hocHistoryChart"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5 col-xxl-6">
        <div class="card">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div class="d-flex justify-content-center">
                    <h4 class="mb-0 fs-20">
                        Deliver Assets Status <span class="text-date">(<?= date('M, Y'); ?>)</span>
                    </h4>
                </div>
            </div>
            <div class="card-body custome-tooltip" style="position: relative;">
                <div class="row mb-5">
                    <div class="col-6 text-center">
                        <h5 class="text-primary fw-20">Use Existing</h5>
                        <p class="text-primary fs-40 fw-bold" id="user_existing"></p>
                        <span class="badge badge-pill badge-success fs-15" id="use_existing_percentage"></span>
                    </div>
                    <div class="col-6 text-center">
                        <h5 class="text-secondary fw-20">Purchase Request</h5>
                        <p class="text-secondary fs-40 fw-bold" id="purchase_request"></p>
                        <span class="badge badge-pill badge-success fs-15" id="purchase_request_percentage"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-xxl-6">
        <div class="card">
            <div class="card-header border-0 pb-0 d-sm-flex d-block">
                <div class="d-flex justify-content-center">
                    <h4 class="mb-0 fs-20">
                        RRF Required <span class="text-date">(<?= date('M'); ?>)</span>
                    </h4>
                </div>
            </div>
            <div class="card-body custome-tooltip" style="position: relative;">
                <div class="row mb-5">
                    <div class="col-6 text-center">
                        <h5 class="text-success fw-20">Required</h5>
                        <p class="text-success fs-40 fw-bold" id="required_date_count"></p>
                        <span class="badge badge-pill badge-success fs-15" id="require_date_percentage"></span>
                    </div>
                    <div class="col-6 text-center">
                        <h5 class="text-danger fw-20">Cancel</h5>
                        <p class="text-danger fs-40 fw-bold" id="cancel"></p>
                        <span class="badge badge-pill badge-success fs-15" id="cancel_rrf_percentage"></span>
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

{{-- Modal Export --}}
<div id="modalExportRrf" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('rrf.dashboard.export') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Export RRF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="control-label" for="date_from">Date From</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" />
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="date_to">Date To</label>
                        <input type="date" name="date_to" id="date_to" class="form-control" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary light" id="btn_export">Export</button>
                </div>
            </form>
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

    // JavaScript function to create the stacked bar chart
    function rrf_history_chart(category, data1, data2, data3, data4) {
        var options = {
            series: [{
                    name: 'Laptop Requested',
                    data: data1 // Data for Bills
                },
                {
                    name: 'Purchase Request',
                    data: data2 // Data for Vacation
                },
                {
                    name: 'Use Existing',
                    data: data3 // Data for EatOuts
                },
                {
                    name: 'Cancel',
                    data: data4 // Data for EatOuts
                },

            ],
            chart: {
                height: 350, // Set the height of the chart
                type: 'bar', // Use bar chart
                stacked: false, // Stack the bars
            },
            plotOptions: {
                bar: {
                    horizontal: false, // Use vertical bars
                    columnWidth: '80%' // Set the width of the bars
                }
            },
            dataLabels: {
                enabled: true, // Enable data labels
            },
            xaxis: {
                categories: category, // The X-axis categories (e.g., Week1, Week2, etc.)
            },
            yaxis: {
                title: {
                    text: 'Total Laptop Requests', // Y-axis title
                },
            },
            legend: {
                position: 'top', // Position the legend on top
                horizontalAlign: 'center', // Align the legend horizontally in the center
            },
            colors: ['#00B5E2', '#FF9F00', '#00E676', '#FF0000'], // Custom colors for each series
        };

        var chart = new ApexCharts(document.querySelector("#hocHistoryChart"), options);
        chart.render();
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
                                formatter: function(val) {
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
                                formatter: function(val) {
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
                                formatter: function(w) {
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
                                formatter: function(val) {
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
                                formatter: function(val) {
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
                                formatter: function(w) {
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
            goals: [{
                name: 'Expected',
                value: 70,
                strokeColor: '#775DD0'
            }],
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
                formatter: function(val) {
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
            url: "{{ route('rrf.dashboard.filter') }}",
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
                console.log(data.rrf_yearly);
                LoadingOverlay.hide();
                let arr_label = [];
                let arr_data = [];
                let arr_data2 = [];

                // Hoc History
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                arr_data3 = [];
                arr_data4 = [];
                for (let i = 0; i < data.rrf_yearly.length; i++) {
                    arr_label.push(data.rrf_yearly[i].bulan);
                    arr_data.push(data.rrf_yearly[i].rrf_yearly.total_deliver_type_count);
                    arr_data2.push(data.rrf_yearly[i].rrf_yearly.purchase_request_count);
                    arr_data3.push(data.rrf_yearly[i].rrf_yearly.use_existing_count);
                    arr_data4.push(data.rrf_yearly[i].rrf_yearly.status_11_count); // if applicable
                }
                rrf_history_chart(arr_label, arr_data, arr_data2, arr_data3, arr_data4);

                // // Hoc Quality
                // arr_label = [];
                // arr_data = [];
                // arr_data2 = [];
                // for (let i = 0; i < data.quality.data.length; i++) {
                //     arr_label.push(data.quality.data[i].name);
                //     arr_data.push(data.quality.data[i].total);
                // }
                // hoc_quality_chart(arr_label, arr_data);

                // // Hoc Hse
                // arr_label = [];
                // arr_data = [];
                // arr_data2 = [];
                // for (let i = 0; i < data.hse.data.length; i++) {
                //     arr_label.push(data.hse.data[i].name);
                //     arr_data.push(data.hse.data[i].total);
                // }
                // hoc_hse_chart(arr_label, arr_data);

                // // Hoc Status
                // arr_label = [];
                // arr_data = [];
                // arr_data2 = [];
                // var arr_colors = ['#FABB0F', '#6C757D', '#13B497', '#2BC155', '#FF1717'];
                // for (let i = 0; i < data.status.data.length; i++) {
                //     arr_label.push(data.status.data[i].name);
                //     arr_data.push(data.status.data[i].total);
                // }
                // hoc_status_chart(arr_label, arr_data, arr_colors);

                // // Hoc Risk Level
                // arr_label = [];
                // arr_data = [];
                // arr_data2 = [];
                // var arr_colors = ['#19F705', '#F5E50A', '#FF1717'];
                // for (let i = 0; i < data.risk_level.data.length; i++) {
                //     arr_label.push(data.risk_level.data[i].name);
                //     arr_data.push(data.risk_level.data[i].total);
                // }
                // // console.log(data.risk_level);
                // hoc_risk_level_chart(arr_label, arr_data, arr_colors);

                // // Department
                // arr_label = [];
                // arr_data = [];
                // arr_data2 = [];
                // for (let i = 0; i < data.all_dept.result.length; i++) {
                //     arr_label.push(data.all_dept.data[i].name);
                //     arr_data.push(data.all_dept.data[i].percentage_quality);
                //     arr_data2.push(data.all_dept.data[i].percentage_hse);
                // }
                // console.log(arr_data);
                // hoc_all_dept_chart(arr_label, arr_data, arr_data2);
                // console.log(data.all_dept.result)
                // console.log(data.all_dept.data)

                // console.log(data.filtered_month.data[0])
                // $('#hoc_all, #submitted_employee, #submitted_ho, #submitted_clinic, #submitted_site').empty();
                console.log(data.filtered_month.data[0]);
                // $('#hoc_all').html(`${data.filtered_month.data[0].hoc_all_monthly} item(s)`);
                $('#waiting').html(data.filtered_month.data[0].rrf_monthly_use_existing.status_1_count ?? 0);
                $('#progress').html(data.filtered_month.data[0].rrf_monthly_use_existing.status_3_count ?? 0);
                $('#ready_to_deliver').html(data.filtered_month.data[0].rrf_monthly_use_existing.status_13_count ?? 0);
                $('#closed').html(data.filtered_month.data[0].rrf_monthly_use_existing.status_7_count ?? 0);
                // $('#submitted_clinic').html(data.filtered_month.data[0].hoc_clinic);
                // $('#submitted_site').html(data.filtered_month.data[0].hoc_site);
                $('#user_existing').html(data.filtered_month.data[0].rrf_monthly_use_existing.use_existing_count ?? 0);
                $('#purchase_request').html(data.filtered_month.data[0].rrf_monthly_purchase_request.purchase_request_count);
                $('#cancel').html(data.filtered_month.data[0].rrf_monthly_purchase_request.status_11_count ?? 0);
                $('#required_date_count').html(data.filtered_month.data[0].rrf_require_date.required_date_count ?? 0);

                var percentageEmployee = ((data.filtered_month.data[0].hoc_employee / data.filtered_month.data[0].count_emp) * 100).toFixed(2);

                // $('#percentageEmployee').html(`${percentageEmployee}%`)
                // if (data.filtered_month.data[0].hoc_employee > 0) {
                //     var percentageHo = ((data.filtered_month.data[0].hoc_ho / data.filtered_month.data[0].hoc_employee) * 100).toFixed(2);
                //     var percentageClinic = ((data.filtered_month.data[0].hoc_clinic / data.filtered_month.data[0].hoc_employee) * 100).toFixed(2);
                //     var percentageSite = ((data.filtered_month.data[0].hoc_site / data.filtered_month.data[0].hoc_employee) * 100).toFixed(2);

                //     $('#percentageHo').html(`${percentageHo}%`)
                //     $('#percentageClinic').html(`${percentageClinic}%`)
                //     $('#percentageSite').html(`${percentageSite}%`)
                // } else {
                //     $('#percentageHo').html(`0%`)
                //     $('#percentageClinic').html(`0%`)
                //     $('#percentageSite').html(`0%`)
                // }

                if (data.filtered_month.data[0].rrf_monthly_use_existing.total_deliver_type_count > 0) {
                    var use_existing_percentage = ((data.filtered_month.data[0].rrf_monthly_use_existing.use_existing_count / data.filtered_month.data[0].rrf_monthly_use_existing.total_deliver_type_count) * 100).toFixed();
                    var purchase_request_percentage = ((data.filtered_month.data[0].rrf_monthly_purchase_request.purchase_request_count / data.filtered_month.data[0].rrf_monthly_purchase_request.total_deliver_type_count) * 100).toFixed();
                    var require_date_percentage = ((data.filtered_month.data[0].rrf_require_date.required_date_count / data.filtered_month.data[0].rrf_monthly_purchase_request.total_count) * 100).toFixed();
                    var cancel_rrf_percentage = ((data.filtered_month.data[0].rrf_monthly_purchase_request.status_11_count / data.filtered_month.data[0].rrf_monthly_purchase_request.total_count) * 100).toFixed();
                    $('#use_existing_percentage').html(`${use_existing_percentage}%`)
                    $('#purchase_request_percentage').html(`${purchase_request_percentage}%`)
                    $('#require_date_percentage').html(`${require_date_percentage}%`)
                    $('#cancel_rrf_percentage').html(`${cancel_rrf_percentage}%`)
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
                $('.text-date').html('(' + stringKeBulan(month) + ' ' + year + ')');
                $('.btn-close').trigger('click');
            },
            error: function(data) {
                LoadingOverlay.hide();
                alert("Error getting data or data not found");
            }
        });
    }

    function export_dashboard() {
        let date_from = $('#date_from').val(); // Get selected start date
        let date_to = $('#date_to').val(); // Get selected end date
        console.log(date_from);

        $.ajax({
            url: "{{ route('rrf.dashboard.export') }}",
            method: "POST",
            data: {
                date_from: date_from,
                date_to: date_to
            },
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
                // Handle success logic here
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

        $('#btn_export').on('click', function(event) {
            event.preventDefault();
            console.log($('#date_from').val());
            console.log($('#date_to').val());
            var error = false;

            $('#modalExportRrf').find('input.required, textarea.required').each(function() {
                if ($(this).val() === '') {
                    error = true;
                    return false;
                }
            });
            if (error == true) {
                $('#modalExportRrf').find('input.required, textarea.required').each(function() {
                    $(this).css("border-color", "red");
                    $('#modalExportRrf').find('.form-group .required .dropdown-toggle').css("border-color", "red");
                });
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Please complete this form!",
                    confirmButtonText: "Close",
                });

                return false;
            }

            // if ($('#report_type_hoc_dept').val() == '') {
            //     Swal.fire({
            //         title: "Error!",
            //         icon: "error",
            //         text: "Please select export type!",
            //         confirmButtonText: "Close",
            //     });

            //     return false;
            // }
            $('#modalExportRrf').submit();
        });
    });
</script>

@endsection