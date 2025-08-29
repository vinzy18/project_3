@extends('backend.layout.app-master')

@section('content')

<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
        </div>
        <div class="col-md-6 text-end">
            <button type="button" class="btn btn-primary btn-sm mb-2 mdi mdi-filter" data-bs-toggle="modal" data-bs-target="#modalFilter"> Filter</button>
            <button type="button" class="btn btn-success btn-sm mb-2" data-bs-toggle="modal" data-bs-target="#modalExportTicket"> Export Ticket ICT</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-12 col-xxl-12 col-lg-12 col-sm-12">
        <div class="row">
            <div class="col-xl-4 col-xxl-4 col-lg-12 col-sm-12">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-primary text-primary">
                                <i class="mdi mdi-ticket-confirmation-outline"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Total Ticket Created</p>
                                <h4 class="mb-0">{{ $data['ticket_all'] }}</h4>
                                <!-- @if ($data['percentage'] > 0)
                                <span class="badge badge-success">{{ $data['percentage'] }}%</span>
                                @else
                                <span class="badge badge-danger">{{ $data['percentage'] }}%</span>
                                @endif -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-xxl-4 col-lg-6 col-sm-12">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-success text-success">
                                <i class="mdi mdi-ticket-confirmation-outline"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Ticket Close</p>
                                <h4 class="mb-0">{{ $data['ticket_close'] }}</h4>
                                @if ($data['percentage_close'] > 80)
                                <span class="badge badge-success">{{ $data['percentage_close'] }}%</span>
                                @elseif ($data['percentage_close'] > 40 && $data['percentage_close'] <= 80)
                                <span class="badge badge-warning">{{ $data['percentage_close'] }}%</span>
                                @else
                                <span class="badge badge-danger">{{ $data['percentage_close'] }}%</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-xxl-4 col-lg-6 col-sm-12">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-dark text-dark">
                                <i class="mdi mdi-ticket-confirmation-outline"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Total Ticket Pending</p>
                                <h4 class="mb-0">{{ $data['ticket_pending'] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md">
                <div class="card">
                    <div class="card-header border-0 pb-0 d-sm-flex d-block">
                        <div>
                            <h4 class="mb-0 fs-20">
                                Total Ticket All Monthly <span class="text-year">(<?= date('Y'); ?>)</span>
                            </h4>
                        </div>
                    </div>
                    <div class="card-body custome-tooltip" style="position: relative;">
                        <div id="chart1"></div>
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
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary light" id="btn_filter">Filter</button>
            </div>
        </div>
    </div>
</div>

@can('can_export_excel')
    <div id="modalExportTicket" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formExportTicket" action="{{ route('export.data') }}" method="POST" enctype="multipart/form-data">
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
                            <label class="control-label">Report Type</label>
                            <select name="report_type" id="report_type" class="form-control required">
                                <option value="ticket_ict" selected>Ticket ICT</option>
                            </select>
                        </div>
                        <div class="form-group" id="export-type">
                            <label class="control-label">Export Type</label>
                            <select name="export_type" id="export_type" class="form-control required">
                                <option value="all_ticket" selected>All Ticket</option>
                                <option value="by_status">By Status</option>
                            </select>
                        </div>
                        <div class="form-group" id="status-id">
                            <label for="status_id">Ticket Status</label>
                            <select name="status_id" id="status_id" class="form-control required">
                                <option value="open">Open Ticket</option>
                                <option value="closed">Closed Ticket</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary light" id="btn_export_ticket">Export</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan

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

    function chart_all_month(category, data1, data2) {
        var options = {
            series: [{
                name: 'Ticket Created',
                type: 'column',
                data: data1
            }, {
                name: 'Ticket Closed',
                type: 'line',
                data: data2
            }],
            chart: {
                height: 350,
                type: 'line',
            },
            stroke: {
                width: [0, 4]
            },
            dataLabels: {
                enabled: true,
                enabledOnSeries: [1]
            },
            labels: category,
            yaxis: [{
                title: {
                    text: 'Total Ticket',
                },

            }],
        };

        var chart = new ApexCharts(document.querySelector("#chart1"), options);
        chart.render();

        chart.updateOptions({
            series: [{
                name: 'Ticket Created',
                type: 'column',
                data: data1
            }, {
                name: 'Ticket Closed',
                type: 'line',
                data: data2
            }],
            labels: category,
        });
    }

    function chart_category(category, data) {
        let series = [];
        let label = [];
        var options = {
            series: data,
            noData: {
                text: 'Loading...'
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

        var chart = new ApexCharts(document.querySelector("#chart2"), options);
        chart.render();


        chart.updateOptions({
            series: data,
            labels: category
        });
    }

    function fiter_dashboard(year) {
        $.ajax({
            url: "{{ route('ticket.ict.dashboard.filter') }}",
            method: "POST",
            data: {
                tahun: year,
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
                let arr_label = [];
                let arr_data = [];
                let arr_data2 = [];

                // Monthly
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                for (let i = 0; i < data.monthly.data.length; i++) {
                    arr_label.push(data.monthly.data[i].bulan);
                    arr_data.push(data.monthly.data[i].ticket_all);
                    arr_data2.push(data.monthly.data[i].ticket_closed);
                }
                chart_all_month(arr_label, arr_data, arr_data2);

                // Categories
                arr_label = [];
                arr_data = [];
                arr_data2 = [];
                for (let i = 0; i < data.category.data.length; i++) {
                    arr_label.push(data.category.data[i].category_name);
                    arr_data.push(data.category.data[i].count_ticket);
                }
                chart_category(arr_label, arr_data);

                $('.text-year').html('(' + year + ')');
                $('.btn-close').trigger('click');
            },
            error: function(data) {
                LoadingOverlay.hide();
                alert("Error getting data or data not found");
            }
        });
    }

    $(document).ready(function() {
        var year = "<?= date('Y'); ?>";
        listYear(year, 'year1');

        $('#year1').selectpicker('refresh');

        fiter_dashboard(year);

        $('#btn_filter').click(function() {
            var tahun = $('#year1').val();
            fiter_dashboard(tahun);
        });

        @can('can_export_excel')
        $('.input-limit-datepicker').daterangepicker({
            format: 'MM/DD/YYYY',
            minDate: '06/01/2015',
            maxDate: "<?= date('m/d/Y') ?>",
            buttonClasses: ['btn', 'btn-sm'],
            applyClass: 'btn-danger',
            cancelClass: 'btn-inverse',
        });

        $('#status-id').hide();
            
        $('#export_type').on('change', function () {
            if ($(this).val() === 'by_status') {
                $('#status-id').show();
            } else {
                $('#status-id').hide();
            }
        });

        $('#btn_export_ticket').on('click', function(event) {
            event.preventDefault();

            var error = false;
            var ticket_status = $('#status_id').val();
            var export_type = $('#export_type').val();

            if (export_type === 'by_status' && ticket_status === '') {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "Please select ticket status!",
                    confirmButtonText: "Close",
                });

                return false;
            }

            $('#modalExportTicket').modal('hide');
            $('#formExportTicket').submit();
        });
        @endcan
    });
</script>

@endsection