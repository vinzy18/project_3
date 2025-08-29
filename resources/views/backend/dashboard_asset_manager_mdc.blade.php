@extends('backend.layout.app-master')

<meta name="csrf-token" content="{{ csrf_token() }}">
@section('content')
<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
        </div>
        <!-- <div class="col-md-6 text-end">
            <button type="button" class="btn btn-primary btn-sm mb-2 mdi mdi-filter" data-bs-toggle="modal"
                data-bs-target="#modalFilter"> Filter</button>
        </div> -->
    </div>
</div>
<div class="row">
        <div class="col-xl-12 col-xxl-5">
            <div class="card ticket-bx">
                <div class="card-body">
                    <div class="d-sm-flex d-block pb-sm-3 align-items-end">
                        <div class="me-auto pe-xl-3 mb-2 mb-sm-0">
                            <span class="text-white fs-20 font-w200 d-block mb-sm-3 mb-2">Total Asset Today</span>
                            <h2 class="fs-40 text-white mb-0">{{ $data['total_asset'] }}<span class="fs-18 ms-2"></span></h2>
                        </div>
                        <div class="d-flex flex-wrap">
                            <svg width="87" height="58" viewBox="0 0 87 58" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18.4571 37.6458C11.9375 44.6715 4.81049 52.3964 2 55.7162H68.8125C77.6491 55.7162 84.8125 48.5528 84.8125 39.7162V2L61.531 31.9333C56.8486 37.9536 48.5677 39.832 41.746 36.4211L37.3481 34.2222C30.9901 31.0432 23.2924 32.4352 18.4571 37.6458Z" fill="url(#paint0_linear)"/>
                                <path d="M2 55.7162C4.81049 52.3964 11.9375 44.6715 18.4571 37.6458C23.2924 32.4352 30.9901 31.0432 37.3481 34.2222L41.746 36.4211C48.5677 39.832 56.8486 37.9536 61.531 31.9333L84.8125 2" stroke="white" stroke-width="4" stroke-linecap="round"/>
                                <defs>
                                <linearGradient id="paint0_linear" x1="43.4062" y1="8.71453" x2="46.7635" y2="55.7162" gradientUnits="userSpaceOnUse">
                                <stop stop-color="white" offset="0"/>
                                <stop offset="1" stop-color="white" stop-opacity="0"/>
                                </linearGradient>
                                </defs>
                            </svg>
                            <div class="ms-3">
                                <!-- <p class="text-warning fs-20 mb-0">+4%</p> -->
                                <span class="fs-12">than last day</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="col-xl-6 col-xxl-7">
            <div class="row">
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-header align-items-start pb-0 border-0">
                            <div>
                                <h4 class="fs-16 mb-0">{{ $data['total_asset_ho'] }}</h4>
                                <span class="fs-12">Total Asset HO</span>
                            </div>
                        </div>
                        <div class="card-body p-0 overflow-hidden rounded">
                            <canvas id="widgetChart1" height="60" class=""></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-header align-items-start pb-0 border-0">
                            <div>
                                <h4 class="fs-16 mb-0">{{ $data['total_asset_site'] }}</h4>
                                <span class="fs-12">Total Asset Site</span>
                            </div>
                        </div>
                        <div class="card-body p-0 overflow-hidden rounded">
                            <canvas id="widgetChart2" height="60"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
		<div class="col-xl-3 col-xxl-6 col-md-6">
			<div class="card">
				<div class="card-header border-0 pb-0">
					<h4 class="fs-20">Group Expired</h4>
					<div>
						<span class="mdi mdi-calendar-month-outline"  data-bs-toggle="modal"
							data-bs-target="#modalFilter" ></span>
					</div>
				</div>
				<div class="card-body">
					<div class="media pb-3 border-bottom mb-3 align-items-center">
                        <a href="#" class="filter-link" data-filter="less_than_one_month">
                            <span class="ticket-icon mdi mdi-calendar-month-outline fa-2xl text-white me-3 bg-danger mb-3" style="font-size: 32px;"></span>
                        </a>
						<div class="media-body">
							<h6 class="fs-16 mb-0"> < 1 Month </h6>
							<div class="d-flex">
								<span class="fs-14 me-auto">Total</span>
								<span class="fs-14">{{ $data['calibration_less_than_one_month'] }}</span>
							</div>
						</div>
					</div>
					<div class="media pb-3 border-bottom mb-3 align-items-center">
                        <a href="#" class="filter-link" data-filter="one_to_three_months">
                            <span class="ticket-icon mdi mdi-calendar-month-outline fa-2xl text-white me-3 bg-warning mb-3" style="font-size: 32px;"></span>
                        </a>
						<div class="media-body">
							<h6 class="fs-16 mb-0"> 1 Month <> 3 Month </h6>
							<div class="d-flex">
								<span class="fs-14 me-auto">Total</span>
								<span class="fs-14">{{ $data['calibration_less_than_three_months'] }}</span>
							</div>
						</div>
					</div>
					<div class="media pb-3 border-bottom mb-3 align-items-center">
                        <a href="#" class="filter-link" data-filter="more_than_three_months">
                            <span class="ticket-icon mdi mdi-calendar-month-outline fa-2xl text-white me-3 bg-primary mb-3" style="font-size: 32px;"></span>
                        </a>
						<div class="media-body">
							<h6 class="fs-16 mb-0"> > 3 Month </h6>
							<div class="d-flex">
								<span class="fs-14 me-auto">Total</span>
								<span class="fs-14">{{ $data['calibration_more_than_three_months'] }}</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
        <div class="col-xl-9 col-xxl-12">
            <div class="card event-bx">
                <div class="card-header border-0 pb-0">
                    <h4 class="fs-20">List Expired Calibration</h4>
                    <div class="dropdown custom-dropdown mb-0">
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="javascript:void(0);">Details</a>
                            <a class="dropdown-item text-danger" href="javascript:void(0);">Cancel</a>
                        </div>
                    </div>
                </div>
                <div class="card-body dz-scroll" id="event-bx">

                    @foreach ($data['data_asset'] as $asset)
                    <div class="media d-md-flex d-block pb-3 border-bottom mb-3">
                        <div class="media-body">
                            <h4 class="fs-18 mb-sm-0 mb-2"><a href="page-error-404.html">{{ $asset['fix_asset_name'] }} </a></h4>
                            <span class="fs-14 d-block mb-sm-3 mb-2 text-primary">{{ $asset['asset_location_name'] }}</span>
                            <p class="fs-12">The <b>{{ $asset['fix_asset_name'] }}</b> serial number <b>{{ $asset['serial_number'] }}</b>, mrek <b>{{ $asset['merk'] }}</b>, <b>type {{ $asset['type'] }}</b>, and asset are currently stored in the <b>{{ $asset['asset_location_name'] }}</b>. The calibration expiration date is <b>{{ $asset['next_calibration_date'] }}</b>. Calibration asset status is <b>{{ $asset['calibration'] }}</b>. Please notify the relevant team immediately.</p>
                        </div>
                        <div class="media-footer">
                            <div class="text-center">
							<span class="ticket-icon mdi mdi-ticket-confirmation-outline fa-2xl text-white {{ $asset['status_tiket'] }}" style="font-size: 32px;">
							</span>
								<div class="fs-12">{{ $asset['no_tiket'] }}</div>
                            </div>
                            <div class="text-center">
								<span class="ticket-icon mdi mdi-calendar-month-outline fa-2xl text-white {{ $asset['status_calibration'] }}" style="font-size: 32px;">
								</span>
                                <div class="fs-12">{{ $asset['date_calibration'] }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="table-responsive table-hover fs-14">
            <table class="table mb-4 dataTablesCard " id="list_expierd">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Code Asset</th>
                        <th>Nama Alat</th>
                        <th>Serial Number</th>
                        <th>Lokasi</th>
                        <th>Habis Masa Kalibrasi</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Filter --}}
<div id="modalFilter" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Filter Export Expired</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <button type="button" class="btn btn-rounded btn-danger col-xl-12 mb-2">
                        <span class="btn-icon-start text-danger"><i class="fa fa-download color-danger"></i>
                    </span>< 1 Month</button>
                    <button type="button" class="btn btn-rounded btn-warning col-xl-12 mb-2">
                        <span class="btn-icon-start text-warning"><i class="fa fa-download color-warning"></i>
                    </span>1 Month <> 3 Month</button>
                    <button type="button" class="btn btn-rounded btn-primary col-xl-12 mb-2">
                        <span class="btn-icon-start text-primary"><i class="fa fa-download color-warning"></i>
                    </span>> 3 Month</button>
                    <button type="button" class="btn btn-rounded btn-info col-xl-12 mb-2">
                        <span class="btn-icon-start text-info"><i class="fa fa-download color-warning"></i>
                    </span>ALL</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
@parent
<script src="{!! url('assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') !!}"></script>
<script src="{!! url('assets/vendor/chart.js/Chart.bundle.min.js') !!}"></script>
<script src="{!! url('assets/vendor/owl-carousel/owl.carousel.js') !!}"></script>
<script src="{!! url('assets/vendor/apexchart/apexchart.js') !!}"></script>

<script>
(function($) {
    var dataSet = @json($data['data_asset']); // Parsing data dari controller
    var table = $('#list_expierd').DataTable({
        searching: true,
        paging: true,
        select: false,
        lengthChange: false,
        data: dataSet, // Ambil data dari controller
        columns: [
            { data: null, render: (data, type, row, meta) => meta.row + 1 }, // No (Auto Increment)
            { data: 'fix_asset_number' }, // Code Asset
            { data: 'fix_asset_name' },   // Nama Alat
            { data: 'serial_number' },    // Serial Number
            { data: 'asset_location_name' }, // Lokasi
            { data: 'next_calibration_date' } // Habis Masa Kalibrasi
        ]
    });
})(jQuery);

$(document).ready(function () {
    var dataSet = @json($data['data_asset']); // Data Asset dari Controller

    // Function untuk menampilkan data di list expired calibration
    function renderData(filteredData) {
        var container = $("#event-bx");
        container.html(""); // Kosongkan container
        $.each(filteredData, function (index, asset) {
            var assetHTML = `
            <div class="media d-md-flex d-block pb-3 border-bottom mb-3">
                <div class="media-body">
                    <h4 class="fs-18 mb-sm-0 mb-2">
                        <a href="page-error-404.html">${asset.fix_asset_name}</a>
                    </h4>
                    <span class="fs-14 d-block mb-sm-3 mb-2 text-primary">${asset.asset_location_name}</span>
                    <p class="fs-12">
                        The <b>${asset.fix_asset_name}</b> serial number <b>${asset.serial_number}</b>, 
                        merk <b>${asset.merk}</b>, <b>type ${asset.type}</b>, and asset are currently stored 
                        in the <b>${asset.asset_location_name}</b>. The calibration expiration date is 
                        <b>${asset.next_calibration_date}</b>. Calibration asset status is <b>${asset.calibration}</b>. 
                        Please notify the relevant team immediately.
                    </p>
                </div>
                <div class="media-footer">
                    <div class="text-center">
                        <span class="ticket-icon mdi mdi-ticket-confirmation-outline fa-2xl text-white ${asset.status_tiket}" style="font-size: 32px;"></span>
                        <div class="fs-12">${asset.no_tiket}</div>
                    </div>
                    <div class="text-center">
                        <span class="ticket-icon mdi mdi-calendar-month-outline fa-2xl text-white ${asset.status_calibration}" style="font-size: 32px;"></span>
                        <div class="fs-12">${asset.date_calibration}</div>
                    </div>
                </div>
            </div>`;
            container.append(assetHTML);
        });
    }

    // Event listener ketika link di klik
    $(".filter-link").on("click", function (e) {
        e.preventDefault(); // Menghentikan default action
        var filterType = $(this).data("filter");
        var filteredData = [];

        if (filterType === "less_than_one_month") {
            filteredData = dataSet.filter(item => new Date(item.next_calibration_date) < new Date(item.oneMonthFromNow));
        } else if (filterType === "one_to_three_months") {
            filteredData = dataSet.filter(item => {
                let date = new Date(item.next_calibration_date);
                let now = new Date();
                let oneMonth = new Date();
                oneMonth.setMonth(now.getMonth() + 1);
                let threeMonths = new Date();
                threeMonths.setMonth(now.getMonth() + 3);
                return date >= oneMonth && date <= threeMonths;
            });
        } else if (filterType === "more_than_three_months") {
            filteredData = dataSet.filter(item => {
                let date = new Date(item.next_calibration_date);
                let threeMonths = new Date();
                threeMonths.setMonth(threeMonths.getMonth() + 3);
                return date > threeMonths;
            });
        }

        // Tampilkan data yang difilter
        renderData(filteredData);
    });

    $('.btn-rounded').on('click', function() {
        const filterText = $(this).text().trim();

        let filter = 'all'; // Default
        if (filterText.includes('< 1 Month')) {
            filter = '<1';
        } else if (filterText.includes('1 Month <> 3 Month')) {
            filter = '1-3';
        } else if (filterText.includes('> 3 Month')) {
            filter = '>3';
        }

        // Kirim request ke backend
        $.ajax({
            url: '/mdc_asset_dashboard_manager/exportExpiredAssets',
            type: 'POST',
            data: { filter: filter },
            xhrFields: { responseType: 'blob' },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(blob) {
                // Buat link untuk download file
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `expired_assets_${filter}.xlsx`;
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);
            },
            error: function(xhr) {
                alert('Error downloading file');
            }
        });
    });
});
</script>
@endsection