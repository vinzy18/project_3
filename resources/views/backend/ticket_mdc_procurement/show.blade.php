@extends('backend.layout.app-master')
@section('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/css/ion.rangeSlider.min.css" rel="stylesheet">
<link href="{!! url('assets/vendor/lightgallery/css/lightgallery.min.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/owl-carousel/owl.carousel.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/select2/css/select2.min.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/select2/css/select2-bootstrap-5-theme.min.css') !!}" rel="stylesheet">
<style>
.irs--custom .irs-bar {
    background-color: #007bff;
}

.irs--custom .irs-handle {
    background-color: #007bff;
    border-color: #007bff;
}

.modal-body-scroll {
    max-height: 700px;
    /* Set your desired height */
    overflow-y: auto;
}

.input-group-text {
    display: flex;
    align-items: center;
    padding: 0.375rem 0.75rem;
}

.input-group-text .form-check-input {
    margin-right: 0.5rem;
}
</style>
@endsection
@section('content')
@php
use Carbon\Carbon;
use App\Models\User;
use App\Models\Status;
use App\Models\MasterAsset;
use App\Models\HistoryTicket;
use App\Models\HRIS\MasterEmployee;
use App\Models\ServiceReportMDC;

$startTime = '';
$endTime = '';
if (!empty($data['ticket']->start_time)) {
$startTime = Carbon::parse($data['ticket']->start_time)
->setTimezone(env('APP_TIMEZONE'))
->format('d/m/Y H:i') ?? '';
}
if (!empty($data['ticket']->start_time)) {
$endTime = Carbon::parse($data['ticket']->end_time)
->setTimezone(env('APP_TIMEZONE'))
->format('d/m/Y H:i') ?? '';
}

$status_ticket = Status::where('id', $data['ticket']->status_id)->first()->name;

// Ensure ticket object and 'to' property are set
$ticketTo = $data['ticket']->to ?? null;

// Retrieve the employee information if 'to' property is set
$employee = $ticketTo ? MasterEmployee::where('nik_karyawan', $ticketTo)->first() : null;
@endphp
<div class="page-titles d-flex justify-content-between align-items-center">
    <ol class="breadcrumb m-0 p-0">
        @can('access_procurement_mdc_menu')
        <a href="{{ route('mdc.ticket.technician.view.index') }}" class="btn btn-secondary btn-xs mdi mdi-arrow-left">
            Back</a>
        @endcan
    </ol>
    @can('access_procurement_mdc_menu')
    @if ($status_ticket == 'Check Procurement')
    <div class="d-flex">
        <button type="button" id="btn_proses_technician" class="btn btn-primary btn-xs me-2"
            data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('mdc.ticket.technician.show.modal', $data['ticket']->id) }}">Proses</button>
    </div>
    @endif
    @endcan
    @if ($data['ticket']->status_id == 7 && $data['category']->id == '3')
    <div class="d-flex"> 
          <button type="button" class="btn btn-success btn-square btn-sm mb-2 mdi mdi-file-pdf" data-bs-toggle="modal"
                data-bs-target="#modalViewBeritaAcara">Lihat Berita Acara</button>
    </div>
    @endif
</div>
<div class="row">
    <div class="col-xl-9 col-xxl-8">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="media d-md-flex d-block border-bottom pb-sm-4 pb-2 mb-4 text-md-start text-center">
                            <div class="media-body">
                                <div class="d-md-flex d-block justify-content-between">
                                    <h4 class="fs-22">{{ $data['ticket']->ticket_number }}</h4>
                                </div>
                                <span class="text-primary d-block mb-3 text-start">{{ $data['ticket']->subject }}</span>
                                <p class="fs-13 font-w200 text-start">
                                    {{ $data['ticket']->description }}
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            @if ($data['severity']->name == 'KRITIKAL')
                            <div class="col-lg-3 col-md-6 col-xxl-6 mb-3">
                                <div class="media alert-danger p-3 rounded align-items-center">
                                    <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-danger"></span>
                                    <div class="media-body">
                                        <span class="fs-12 d-block mb-1 text-danger">Severity</span>
                                        <span class="fs-18 text-black">{{ $data['severity']->name }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-xxl-6 mb-3">
                                <div class="media alert-danger p-3 rounded align-items-center">
                                    <span class="mdi mdi-map-marker-outline mdi-36px me-4 text-danger"></span>
                                    <div class="media-body">
                                        <span class="fs-12 d-block mb-1 text-danger">Location</span>
                                        <span class="fs-18 text-black">{{ $data['lokasi']->name ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-12 col-xxl-12">
                                <div class="media alert-danger p-3 rounded align-items-center">
                                    <span class="mdi mdi-calendar-month-outline mdi-36px me-4 text-danger"></span>
                                    <div class="media-body">
                                        <span class="fs-12 d-block mb-1 text-danger">Date Set</span>
                                        <span class="fs-18 text-black">{{ $startTime }} - {{ $endTime }}</span>
                                    </div>
                                </div>
                            </div>
                            @elseif ($data['severity']->name == 'TINGGI')
                            <div class="col-lg-3 col-md-6 col-xxl-6 mb-3">
                                <div class="media alert-secondary p-3 rounded align-items-center">
                                    <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-warning""></span>
                                    <div class=" media-body">
                                        <span class="fs-12 d-block mb-1 text-warning">Severity</span>
                                        <span class="fs-18 text-black">{{ $data['severity']->name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-xxl-6 mb-3">
                            <div class="media alert-secondary p-3 rounded align-items-center">
                                <span class="mdi mdi-map-marker-outline mdi-36px me-4 text-secondary"></span>
                                <div class="media-body">
                                    <span class="fs-12 d-block mb-1 text-secondary">Location</span>
                                    <span class="fs-18 text-black">{{ $data['lokasi']->name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-12 col-xxl-12">
                            <div class="media alert-secondary p-3 rounded align-items-center">
                                <span class="mdi mdi-calendar-month-outline mdi-36px me-4 text-secondary"></span>
                                <div class="media-body">
                                    <span class="fs-12 d-block mb-1 text-secondary">Date Set</span>
                                    <span class="fs-18 text-black">{{ $startTime }} - {{ $endTime }}</span>
                                </div>
                            </div>
                        </div>
                        @elseif ($data['severity']->name == 'NORMAL')
                        <div class="col-lg-3 col-md-6 col-xxl-6 mb-3">
                            <div class="media alert-info p-3 rounded align-items-center">
                                <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-info"></span>
                                <div class="media-body">
                                    <span class="fs-12 d-block mb-1 text-info">Severity</span>
                                    <span class="fs-18 text-black">{{ $data['severity']->name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-xxl-6 mb-3">
                            <div class="media alert-info p-3 rounded align-items-center">
                                <span class="mdi mdi-map-marker-outline mdi-36px me-4 text-info"></span>
                                <div class="media-body">
                                    <span class="fs-12 d-block mb-1 text-info">Location</span>
                                    <span class="fs-18 text-black">{{ $data['lokasi']->name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-12 col-xxl-12">
                            <div class="media alert-info p-3 rounded align-items-center">
                                <span class="mdi mdi-calendar-month-outline mdi-36px me-4 text-info"></span>
                                <div class="media-body">
                                    <span class="fs-12 d-block mb-1 text-info">Date Set</span>
                                    <span class="fs-18 text-black">
                                        {{ $startTime }} - {{ $endTime }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @elseif ($data['severity']->name == 'RENDAH')
                        <div class="col-lg-3 col-md-6 col-xxl-6 mb-3">
                            <div class="media alert-primary p-3 rounded align-items-center">
                                <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-primary"></span>
                                <div class="media-body">
                                    <span class="fs-12 d-block mb-1 text-primary">Severity</span>
                                    <span class="fs-18 text-black">{{ $data['severity']->name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-xxl-6 mb-3">
                            <div class="media alert-primary p-3 rounded align-items-center">
                                <span class="mdi mdi-map-marker-outline mdi-36px me-4 text-primary"></span>
                                <div class="media-body">
                                    <span class="fs-12 d-block mb-1 text-primary">Location</span>
                                    <span class="fs-18 text-black">{{ $data['lokasi']->name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-12 col-xxl-12">
                            <div class="media alert-primary p-3 rounded align-items-center">
                                <span class="mdi mdi-calendar-month-outline mdi-36px me-4 text-primary"></span>
                                <div class="media-body">
                                    <span class="fs-12 d-block mb-1 text-primary">Date Set</span>
                                    <span class="fs-18 text-black">{{ $startTime }} - {{ $endTime }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-6">
            <div class="card overflow-hidden">
                <div class="card-header border-0 pb-0">
                    <div>
                        <p class="mb-2 font-w100">Category</p>
                        <h3 class="mb-0 fs-24 font-w600">{{ $data['category']->name ?? '-' }}</h3>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="col-7 px-0 offset-5 mt-widget">
                        <canvas id="chart_widget_2" height="85"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-6">
            <div class="card overflow-hidden">
                <div class="card-header border-0 pb-0">
                    <div>
                        <p class="mb-2 font-w100">Case</p>
                        <h3 class="mb-0 fs-24 font-w600">
                            @if (!empty($data['ticket']->case_id))
                            {{ $data['case']->name ?? '-' }}
                            @else
                            {{ $data['ticket']->case_text ?? '-' }}
                            @endif
                        </h3>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="col-7 px-0 offset-5 mt-widget">
                        <canvas id="chart_widget_3" height="85"></canvas>
                    </div>
                </div>
            </div>
        </div>
        @if ($data['category']->id == '3')
        <div class="col-xl-12">
            <h4 class="fs-20 mb-4">List Kalibrasi</h4>
        </div>
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive fs-14">
                    <table class="table table-responsive-md">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Nama Alat</th>
                                <th>Merk</th>
                                <th>Vendor</th>
                                <th>Sertifikat</th>
                                <th>Serial Number</th>
                                <th>hasil Kalibrasi</th>
                                <th>Lokasi</th>
                                <th>Ruangan Alat</th>
                                <th>Lokasi Pengerjaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['detail_kalibrasi'] as $index => $kalibrasi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($kalibrasi->status && $kalibrasi->status->name == 'Check Procurement')
                                    <button type="button"
                                        class="btn btn-danger btn-xs btn-show-detail-proses"
                                        data-bs-toggle="modal"
                                        data-bs-target="#prosesdetailModal"
                                        data-detail-id="{{ $kalibrasi->id }}"
                                        data-ticket-id="{{ $kalibrasi->ticket_id }}"
                                        data-nama-proses="{{ $kalibrasi->nama_alat }}"
                                        data-merk-proses="{{ $kalibrasi->merk_alat }}"
                                        data-sertifikat-proses="{{ $kalibrasi->sertifikat }}"
                                        data-serial-proses="{{ $kalibrasi->serial_number }}"
                                        data-lokasi-proses="{{ $kalibrasi->lokasi_alat }}"
                                        data-ruang-proses="{{ $kalibrasi->nama_ruang_alat }}"
                                        data-pengerjaan-proses="{{ $kalibrasi->lokasi_pengerjaan }}">
                                        Proses
                                    </button>
                                    @elseif($kalibrasi->status && $kalibrasi->status->name == 'Resolve')
                                    <button type="button"
                                        class="btn btn-success btn-xs btn-show-pdf"
                                        data-bs-toggle="modal"
                                        data-bs-target="#pdfModal"
                                        data-pdf-base64="{{ $kalibrasi->attecment_alat }}">
                                        Lihat PDF
                                    </button>
                                    @else
                                    <button type="button"
                                        class="btn btn-info btn-xs btn-show-detail"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-nama="{{ $kalibrasi->nama_alat }}"
                                        data-merk="{{ $kalibrasi->merk_alat }}"
                                        data-sertifikat="{{ $kalibrasi->sertifikat }}"
                                        data-serial="{{ $kalibrasi->serial_number }}"
                                        data-lokasi="{{ $kalibrasi->lokasi_alat }}"
                                        data-ruang="{{ $kalibrasi->nama_ruang_alat }}"
                                        data-pengerjaan="{{ $kalibrasi->lokasi_pengerjaan }}"
                                        data-tanggalkalibrasi="{{ $kalibrasi->calibration_date_schedule }}"
                                        data-namavendor="{{ $kalibrasi->nama_vendor }}">
                                        Detail
                                    </button>
                                    @endif
                                </td>
                                <td>{{ $kalibrasi->nama_alat }}</td>
                                <td>{{ $kalibrasi->merk_alat }}</td>
                                <td>{{ $kalibrasi->nama_vendor }}</td>
                                <td>{{ $kalibrasi->sertifikat }}</td>
                                <td>{{ $kalibrasi->serial_number }}</td>
                                <td>{{ $kalibrasi->hasil_kalibrasi }}</td>
                                <td>{{ $kalibrasi->lokasi_alat }}</td>
                                <td>{{ $kalibrasi->nama_ruang_alat }}</td>
                                <td>{{ $kalibrasi->lokasi_pengerjaan }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <h4 class="fs-20 mb-4">Tanggungan Kalibrasi</h4>
        </div>
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body px-0">
                    <div id="DZ_W_Gifts" class="widget-timeline dz-scroll style-1 height300">
                        <ul class="timeline">
                            <li>
                                <div class="timeline-badge info"></div>
                                <a class="timeline-panel text-muted" href="javascript:void(0);">
                                        <span>
                                        {{ Carbon::parse($data['ticket']->create_at)
                                        ->setTimezone(env('APP_TIMEZONE'))
                                        ->format('d/m/Y H:i') }}</span>
                                    <h6 class="mb-0">{{ $data['ticket']->liability }}</h6>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <div class="col-xl-12">
            <h4 class="fs-20 mb-4">History Ticket</h4>
        </div>
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body px-0">
                    <div id="DZ_W_TimeLine11" class="widget-timeline px-4 dz-scroll style-1 height370 ps ps--active-y">
                        <ul class="timeline">
                            @foreach ($data['history'] as $item)
                            <?php $status = Status::where('id', $item->status_id)->first()->name; ?>
                            <li>
                                @if ($status == 'Waiting')
                                <div class="timeline-badge dark"></div>
                                @elseif ($status == 'On Progress' || $status == 'Clarify' || $status == 'Clarified' || $status == 'Request Procurement' || $status == 'Check Procurement')
                                <div class="timeline-badge warning"></div>
                                @elseif ($status == 'Assign' || $status == 'Re-Open')
                                <div class="timeline-badge info"></div>
                                @elseif ($status == 'Closed' || $status == 'Resolve')
                                <div class="timeline-badge success"></div>
                                @elseif ($status == 'Hold' || $status == 'Cancel' || $status == 'Rejected')
                                <div class="timeline-badge danger"></div>
                                @elseif ($status == 'Transfer')
                                <div class="timeline-badge secondary"></div>
                                @endif
                                <a class="timeline-panel text-muted" href="javascript:void(0);">
                                    <span>
                                        {{ Carbon::parse($item->updated_at)
                                            ->setTimezone(env('APP_TIMEZONE'))
                                            ->format('d/m/Y H:i') }}</span>
                                    <h6 class="mb-0">{{ $item->subject_ticket ?? '-' }}, by <strong
                                            class="text-info">{{ User::where('id', $item->user_id)->first()->name ?? $item->user_name }}</strong>
                                    </h6>
                                    <p class="mb-0">{{ $item->description ?? '-' }}</p>
                                    @if (!empty($item->last_progress))
                                    @if ($item->last_progress < 50) <h6>
                                        <span class="text-end">{{ $item->last_progress }}%</span>
                                        </h6>
                                        <div class="progress-bar bg-danger progress-animated"
                                            style="width: {{ $item->last_progress }}%; height:10px;" role="progressbar">
                                            <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                        </div>
                                        @elseif ($item->last_progress >= 50 && $item->last_progress < 80) <h6>
                                            <span class="text-end">{{ $item->last_progress }}%</span>
                                            </h6>
                                            <div class="progress-bar bg-warning progress-animated"
                                                style="width: {{ $item->last_progress }}%; height:10px;"
                                                role="progressbar">
                                                <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                            </div>
                                            @elseif ($item->last_progress >= 80)
                                            <h6>
                                                <span class="text-end">{{ $item->last_progress }}%</span>
                                            </h6>
                                            <div class="progress-bar bg-success progress-animated"
                                                style="width: {{ $item->last_progress }}%; height:10px;"
                                                role="progressbar">
                                                <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                            </div>
                                            @endif
                                            @endif
                                </a>
                            </li>
                            @endforeach
                        </ul>
                        <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                            <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                        </div>
                        <div class="ps__rail-y" style="top: 0px; height: 370px; right: 0px;">
                            <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 295px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-xl-3 col-xxl-4">
    <div class="row">
        <div class="col-xl-12 col-xxl-12 col-lg-12 col-sm-12">
            @if ($status_ticket == 'Waiting')
            <div class="widget-stat card bg-dark ">
                <div class="card-body p-4">
                    <div class="media">
                        <span class="me-3">
                            <i class="mdi mdi-ticket-confirmation-outline"></i>
                        </span>
                        <div class="media-body text-white">
                            <p class="mb-1">Ticket Status</p>
                            <h3 class="text-white">{{ $status_ticket ?? '-' }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            @elseif ($status_ticket == 'On Progress' || $status_ticket == 'Clarify' || $status_ticket == 'Clarified')
            <div class="widget-stat card bg-warning ">
                <div class="card-body p-4">
                    <div class="media">
                        <span class="me-3">
                            <i class="mdi mdi-ticket-confirmation-outline"></i>
                        </span>
                        <div class="media-body text-white">
                            <p class="mb-1">Ticket Status</p>
                            <h3 class="text-white">{{ $status_ticket ?? '-' }}</h3>
                            @if (!empty($data['ticket']->progress))
                            <div class="progress mb-2 bg-warning">
                                <div class="progress-bar progress-animated bg-light"
                                    style="width: {{$data['ticket']->progress}}%"></div>
                            </div>
                            <small>{{$data['ticket']->progress}}%</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @elseif ($status_ticket == 'Assign')
            <div class="widget-stat card bg-primary ">
                <div class="card-body p-4">
                    <div class="media">
                        <span class="me-3">
                            <i class="mdi mdi-ticket-confirmation-outline"></i>
                        </span>
                        <div class="media-body text-white">
                            <p class="mb-1">Ticket Status</p>
                            <h3 class="text-white">{{ $status_ticket ?? '-' }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            @elseif ($status_ticket == 'Re-Open')
            <div class="widget-stat card bg-info ">
                <div class="card-body p-4">
                    <div class="media">
                        <span class="me-3">
                            <i class="mdi mdi-ticket-confirmation-outline"></i>
                        </span>
                        <div class="media-body text-white">
                            <p class="mb-1">Ticket Status</p>
                            <h3 class="text-white">{{ $status_ticket }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            @elseif ($status_ticket == 'Closed' || $status_ticket == 'Resolve')
            <div class="widget-stat card bg-success ">
                <div class="card-body p-4">
                    <div class="media">
                        <span class="me-3">
                            <i class="mdi mdi-ticket-confirmation-outline"></i>
                        </span>
                        <div class="media-body text-white">
                            <p class="mb-1">Ticket Status</p>
                            <h3 class="text-white">{{ $status_ticket ?? '-' }}</h3>
                            @if (!empty($data['ticket']->progress))
                            <div class="progress mb-2 bg-warning">
                                <div class="progress-bar progress-animated bg-light"
                                    style="width: {{$data['ticket']->progress}}%"></div>
                            </div>
                            <small>{{$data['ticket']->progress}}%</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @elseif ($status_ticket == 'Hold' || $status_ticket == 'Cancel' || $status_ticket == 'Rejected')
            <div class="widget-stat card bg-danger ">
                <div class="card-body p-4">
                    <div class="media">
                        <span class="me-3">
                            <i class="mdi mdi-ticket-confirmation-outline"></i>
                        </span>
                        <div class="media-body text-white">
                            <p class="mb-1">Ticket Status</p>
                            <h3 class="text-white">{{ $status_ticket ?? '-' }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            @elseif ($status_ticket == 'Transfer')
            <div class="widget-stat card bg-secondary ">
                <div class="card-body p-4">
                    <div class="media">
                        <span class="me-3">
                            <i class="mdi mdi-ticket-confirmation-outline"></i>
                        </span>
                        <div class="media-body text-white">
                            <p class="mb-1">Ticket Status</p>
                            <h3 class="text-white">{{ $status_ticket ?? '-' }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            @elseif ($status_ticket == 'Check Procurement')    
            <div class="widget-stat card bg-secondary ">
                <div class="card-body p-4">
                    <div class="media">
                        <span class="me-3">
                            <i class="mdi mdi-ticket-confirmation-outline"></i>
                        </span>
                        <div class="media-body text-white">
                            <p class="mb-1">Ticket Status</p>
                            <h3 class="text-white">{{ $status_ticket ?? '-' }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        <div class="col-xl-12">
            <div class="card overflow-hidden bg-image-2">
                <div class="card-header  border-0">
                    <div>
                        <p class="mb-2 font-w100">Requestor Name </p>
                        <h6 class="mb-0 fs-18 font-w600">
                            {{ MasterEmployee::where('nik_karyawan', $data['ticket']->from)->first()->nama_karyawan . '('.MasterEmployee::where('nik_karyawan', $data['ticket']->from)->first()->nik_karyawan.') / ' . MasterEmployee::where('nik_karyawan', $data['ticket']->from)->first()->department_name ?? '-' }}
                            <br />
                            {{ 'Mobile: ' . MasterEmployee::where('nik_karyawan', $data['ticket']->from)->first()->mobile_number ?? '-' }}
                        </h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="card overflow-hidden bg-image-2">
                <div class="card-header  border-0">
                    <div>
                        <p class="mb-2 font-w100">Ticket Assign To</p>
                        <h3 class="mb-0 fs-18 font-w600">
                            @if($employee)
                            {{ $employee->nama_karyawan }} ({{ $employee->nik_karyawan }}) <br />
                            Mobile: {{ $employee->mobile_number }}
                            @else
                            -
                            @endif
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="card overflow-hidden bg-image-2">
                <div class="card-header border-0">
                    <div>
                        <p class="mb-2 font-w100">Request Procurement To</p>
                        @php
                            $assigned = MasterEmployee::where('nik_karyawan', $data['ticket']->assign_proc)->first();
                        @endphp
                        <h6 class="mb-0 fs-18 font-w600">
                            @if($assigned)
                                {{ $assigned->nama_karyawan }} ({{ $assigned->nik_karyawan }})<br />
                                Mobile: {{ $assigned->mobile_number ?? '-' }}
                            @else
                                -
                            @endif
                        </h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-12 col-md-6 mb-4">
            <h4 class="fs-20 mb-4">Attachment Ticket</h4>
            <div class="testimonial-one owl-carousel  p-0 rounded overflow-hidden">
                @foreach ($data['attachment'] as $item)
                <div class="items">
                    <div class="position-relative image">
                        <div id="lightgallery" class="row" style="margin-bottom: -45px;">
                            <a href="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}"
                                data-exthumbimage="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}"
                                data-src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}"
                                class="col-sm-12 col-md-12 mb-4">
                                <img src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}"
                                    class="w-100 rounded" alt="">
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>

<div id="modal_proses_technician" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Proses MDC Procurement</h5>
                <button type="button" class="btn-close" id="btn-close_modal_proses_technician"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="assignTechnicianForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="status_id" name="status_id"
                        value="{{ $data['ticket']->status_id ?? '-' }}" />
                    <input type="hidden" id="id_alat" name="id_alat" value="{{ $data['ticket']->id_alat ?? '-' }}" />
                    <input type="hidden" id="from_transfer" name="from_transfer"
                        value="{{ MasterEmployee::where('nik_karyawan', $data['ticket']->to)->first()->nama_karyawan ?? '-' }}" />
                    <div class="col-md-6">
                        <label for="nomorTiket" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketproses" name="nomorTiketproses"
                            placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket_proses" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_proses" name="date_tiket_proses"
                            placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket_proses" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket_proses" name="time_tiket_proses"
                            placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="severity_req_proses" class="form-label">Severity Request</label>
                        <input type="text" class="form-control" id="severity_req_proses" name="severity_req_proses"
                            placeholder="Severity Request" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="requestByProses" class="form-label">Request By</label>
                        <input type="text" class="form-control" id="requestByProses" name="requestByProses"
                            placeholder="Request By" readonly>
                    </div>
                    <hr>
                    @if ($data['ticket']->status_id == 3 && $data['ticket']->category_id != 3)
                    <div class="container mt-5">
                        <h2>Progress</h2>
                        <input type="text" id="progress" name="progress"
                            value="{{ $data['ticket']->progress ?? '-' }}" />
                    </div>
                    @endif
                    @if ($data['ticket']->status_id == 2 || $data['ticket']->status_id == 5)
                    <div class="col-md-6">
                        <label for="checkbox_transfer">Transfer?</label>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input type="checkbox" name="checkbox_transfer" class="form-check-input mt-0"
                                    id="checkbox_transfer">
                            </div>
                            <select id="transfer_to" name="transfer_to" id="transfer_to" class="form-control required"
                                placeholder="Please Select" disabled>
                                <option value="" selected>Select Transfer</option>
                                @foreach($data['employee_mdc'] as $row)
                                <option value="{{$row->nik_karyawan}}">{{ $row->nama_karyawan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif                   
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Technician<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiTechnician"
                                name="deskripsiTechnician" spellcheck="false"></textarea>
                        </div>
                    </div>

                    <!-- @if ($data['ticket']->status_id == 3 && $data['ticket']->category_id == 3 )
                    <div class="col-md-6">
                        <label for="certificate_no" class="form-label">Certificate Number</label>
                        <input type="text" class="form-control" id="certificate_no" name="certificate_no"
                            placeholder="Certificate Number">
                    </div>
                    @endif -->
                    @if ($data['ticket']->status_id == 3 && ($data['ticket']->category_id == 1 || $data['ticket']->category_id == 6))
                    <div class="col-md-6">
                        <label for="upload_pdf" class="form-label">Upload PDF</label>
                        <input type="file" class="form-control" id="upload_pdf" name="upload_pdf"
                            accept="application/pdf">
                    </div>
                    @endif
                    <!-- @if ($data['ticket']->status_id == 3 && $data['ticket']->category_id == 3 )
                    <div class="col-md-6">
                        <label for="calibration_date" class="form-label">Calibration Date</label>
                        <input type="date" class="form-control" id="calibration_date" name="calibration_date"
                            placeholder="Calibration Date">
                    </div>
                    <div class="col-md-6">
                        <label for="next_calibration_date" class="form-label">Next Calibration Date</label>
                        <input type="date" class="form-control" id="next_calibration_date" name="next_calibration_date"
                            placeholder="Next Calibration Date">
                    </div>
                    @endif -->
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="prosesToSubmit" class="btn btn-primary">Proses</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Alat</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <form id="ProsesReqeustDetailForm" class="row g-3" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="col-md-6">
            <label for="input-nama" class="form-label">Nama Alat</label>
            <input type="text" class="form-control" id="input-nama" name="nama_alat" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-merk" class="form-label">Merk</label>
            <input type="text" class="form-control" id="input-merk" name="merk_alat" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-sertifikat" class="form-label">Sertifikat</label>
            <input type="text" class="form-control" id="input-sertifikat" name="sertifikat" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-serial" class="form-label">Serial Number</label>
            <input type="text" class="form-control" id="input-serial" name="serial_number" readonly>
          </div>
          <div class="col-md-12">
            <label for="input-lokasi" class="form-label">Lokasi</label>
            <input type="text" class="form-control" id="input-lokasi" name="lokasi_alat" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-ruang" class="form-label">Nama Ruang</label>
            <input type="text" class="form-control" id="input-ruang" name="nama_ruang_alat" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-pengerjaan" class="form-label">Lokasi Pengerjaan</label>
            <input type="text" class="form-control" id="input-pengerjaan" name="lokasi_pengerjaan" readonly>
          </div>
           <div class="col-md-6">
            <label for="input-tanggal-vendor" class="form-label">Tanggal Kalibrasi</label>
            <input type="text" class="form-control" id="input-tanggal-vendor" name="tanggal_vendor" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-nama-vendor" class="form-label">Nama Vendor</label>
            <input type="text" class="form-control" id="input-nama-vendor" name="nama_vendor" readonly>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="prosesdetailModal" tabindex="-1" aria-labelledby="prosesdetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Alat</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <form id="ProsesRequestDetailFormProses" class="row g-3" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" class="form-control" id="detail-id" name="detail_id">
          <input type="hidden" class="form-control" id="ticket-id" name="ticket_id">
          <div class="col-md-6">
            <label for="input-nama-proses" class="form-label">Nama Alat</label>
            <input type="text" class="form-control" id="input-nama-proses" name="nama_alat_proses" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-merk-proses" class="form-label">Merk</label>
            <input type="text" class="form-control" id="input-merk-proses" name="merk_alat_proses" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-sertifikat-proses" class="form-label">Sertifikat</label>
            <input type="text" class="form-control" id="input-sertifikat-proses" name="sertifikat_proses" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-serial-proses" class="form-label">Serial Number</label>
            <input type="text" class="form-control" id="input-serial-proses" name="serial_number_proses" readonly>
          </div>
          <div class="col-md-12">
            <label for="input-lokasi-proses" class="form-label">Lokasi</label>
            <input type="text" class="form-control" id="input-lokasi-proses" name="lokasi_alat_proses" readonly>
          </div>
          <div class="col-md-6">
            <label for="input-ruang-proses" class="form-label">Nama Ruang</label>
            <input type="text" class="form-control required" id="input-ruang-proses" name="nama_ruang_alat_proses">
          </div>
          <div class="col-md-6">
            <label for="input-pengerjaan-proses" class="form-label">Lokasi Pengerjaan</label>
            <input type="text" class="form-control required" id="input-pengerjaan-proses" name="lokasi_pengerjaan_proses">
          </div>
          <hr>
          <div class="col-md-6">
            <label for="calibration-date-schedule" class="form-label">jadwal tanggal kalibrasi</label>
            <input type="date" class="form-control required" id="calibration-date-schedule" name="calibration_date_schedule">
          </div>
          <div class="col-md-6">
                <label for="request_to_proc">Nama Vendor</label>
                 <div class="input-group  mb-3">
                    <select id="input_nama_vendor" name="input_nama_vendor" class="form-control required" required placeholder="Nama Vendor">
                        @if(!empty($data['sapbisnispartner']))
                            @foreach ($data['sapbisnispartner'] as $row)
                                <option value="{{ $row->CardCode }}-{{ $row->CardName }}">{{ $row->CardCode }}-{{ $row->CardName }}</option>
                            @endforeach
                        @else
                            <option value="">No vendor Available</option>
                        @endif
                    </select>
                </div>
          </div>
          <!-- <div class="col-md-6">
            <label for="input-nama-vendor-proses" class="form-label">Nama Vendor</label>
            <input type="text" class="form-control required" id="input-nama-vendor-proses" name="input_nama_vendor">
          </div> -->
          <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="requestProcSubmit" class="btn btn-danger">Submit</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="modalViewBeritaAcara" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Berita Acara</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body" style="height: 80vh;">
       <iframe src="data:application/pdf;base64,{{ $data['ticket']->attecment_bap }}"
        width="100%" height="100%" style="border: none;"
        allowfullscreen></iframe>
      </div>
    </div>
  </div>
</div>
@endsection

@section('script')
@parent
<script src="{!! url('assets/vendor/lightgallery/js/lightgallery-all.min.js') !!}"></script>
<script src="{!! url('assets/vendor/owl-carousel/owl.carousel.js') !!}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/js/ion.rangeSlider.min.js"></script>
<script src="{!! url('assets/vendor/select2/js/select2.min.js') !!}"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-show-detail-proses').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('detail-id').value = this.dataset.detailId || '';
            document.getElementById('ticket-id').value = this.dataset.ticketId || '';
            document.getElementById('input-nama-proses').value = this.dataset.namaProses || '';
            document.getElementById('input-merk-proses').value = this.dataset.merkProses || '';
            document.getElementById('input-sertifikat-proses').value = this.dataset.sertifikatProses || '';
            document.getElementById('input-serial-proses').value = this.dataset.serialProses || '';
            document.getElementById('input-lokasi-proses').value = this.dataset.lokasiProses || '';
            document.getElementById('input-ruang-proses').value = this.dataset.ruangProses || '';
            document.getElementById('input-pengerjaan-proses').value = this.dataset.pengerjaanProses || '';
        });
    });
});

    
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-show-detail').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('input-nama').value = this.dataset.nama || '';
            document.getElementById('input-merk').value = this.dataset.merk || '';
            document.getElementById('input-sertifikat').value = this.dataset.sertifikat || '';
            document.getElementById('input-serial').value = this.dataset.serial || '';
            document.getElementById('input-lokasi').value = this.dataset.lokasi || '';
            document.getElementById('input-ruang').value = this.dataset.ruang || '';
            document.getElementById('input-pengerjaan').value = this.dataset.pengerjaan || '';
            document.getElementById('input-tanggal-vendor').value = this.dataset.tanggalkalibrasi || '';
            document.getElementById('input-nama-vendor').value = this.dataset.namavendor || '';
        });
    });
});

$("#prosesToSubmit").show();

$(document).ready(function() {
    $("#progress").ionRangeSlider({
        min: 0,
        max: 100,
        grid: true
    });

    $('#input_nama_vendor').select2({
        theme: 'bootstrap-5',
        placeholder: $('#input_nama_vendor').data('placeholder'),
        allowClear: true,
        width: '100%',
        dropdownParent: $('#prosesdetailModal')
    });

    $(".radio_kerusakan").change(function() {
        let val_kerusakan = $('.radio_kerusakan:checked').val();
        if (val_kerusakan == 'dll') {
            $('#penyebab_kerusakan_lainnya').val('');
            $('#penyebab_kerusakan_lainnya').prop('readonly', false);
        } else {
            $('#penyebab_kerusakan_lainnya').val('');
            $('#penyebab_kerusakan_lainnya').prop('readonly', true);
        }
    });

    $(".radio_perbaikan").change(function() {
        let val_perbaikan = $('.radio_perbaikan:checked').val();
        if (val_perbaikan == 'tidak') {
            $('#hasil_perbaikan_text').val('');
            $('#hasil_perbaikan_text').prop('readonly', false);
        } else {
            $('#hasil_perbaikan_text').val('');
            $('#hasil_perbaikan_text').prop('readonly', true);
        }
    });
});

$('#progressModal').on('shown.bs.modal', function() {
    let progressBar = document.getElementById('progressBar');
    let width = 0;
    let interval = setInterval(function() {
        if (width >= 100) {
            clearInterval(interval);
        } else {
            width++;
            progressBar.style.width = width + '%';
            progressBar.setAttribute('aria-valuenow', width);
            progressBar.innerHTML = width + '%';
        }
    }, 100); // Adjust the interval for speed of progress
});

function carouselReview() {
    /*  testimonial one function by = owl.carousel.js */
    jQuery('.testimonial-one').owlCarousel({
        loop: true,
        autoplay: true,
        margin: 0,
        nav: true,
        dots: false,
        navText: ['<i class="fa fa-caret-left"></i>', '<i class="fa fa-caret-right"></i>'],
        responsive: {
            0: {
                items: 1
            },

            480: {
                items: 1
            },

            767: {
                items: 1
            },
            1000: {
                items: 1
            }
        }
    })
    /*Custom Navigation work*/
    jQuery('#next-slide').on('click', function() {
        $('.testimonial-one').trigger('next.owl.carousel');
    });

    jQuery('#prev-slide').on('click', function() {
        $('.testimonial-one').trigger('prev.owl.carousel');
    });
    /*Custom Navigation work*/
}

$('#btn_proses_technician').click(function() {
    // Fetch data and populate modal fields
    var url = $(this).data('url');
    $.ajax({
        url: url, // Change this to your actual endpoint
        method: 'GET',
        success: function(response) {
            /// Assuming response.ticket['created_at'] is in a standard ISO 8601 format
            var createdAt = response.ticket['created_at'];

            // Parse the date string into a Date object
            var date = new Date(createdAt);

            // Format the date into YYYY-MM-DD
            var year = date.getFullYear();
            var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero
            var day = ('0' + date.getDate()).slice(-2); // Add leading zero

            var formattedDate = year + '-' + month + '-' + day;

            // Format the time into HH:MM
            var hours = ('0' + date.getHours()).slice(-2); // Add leading zero
            var minutes = ('0' + date.getMinutes()).slice(-2); // Add leading zero

            var formattedTime = hours + ':' + minutes;

            // Set the formatted date and time into the input fields
            $('#date_tiket_proses').val(formattedDate);
            $('#time_tiket_proses').val(formattedTime);
            $('#nomorTiketproses').val(response.ticket['ticket_number']); //ticket
            $('#severity_req_proses').val(response.severity['name']); //ticket
            $('#requestByProses').val(response.employee[0]['nama_karyawan']);
            $('#modal_proses_technician').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#prosesToSubmit').click(function() {
    var error = false;
    $('#assignTechnicianForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#assignTechnicianForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#assignTechnicianForm').find('.form-group .required .dropdown-toggle').css(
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
    var form = $('#assignTechnicianForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('mdc.ticket.technician.proses', $data['ticket']->id) }}", // Generate the URL with the route helper
        method: 'POST',
        data: formData,
        dataType: 'json',
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                // Close the modal
                $('#modal_proses_technician').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "technician Proses successfully!",
                    confirmButtonText: "Close",
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            } else {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "There was an error Proses the technician.",
                    confirmButtonText: "Close",
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            }
        },
        error: function(xhr, status, error) {
            // console.error('Error:', error);
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: xhr.responseJSON.message,
                confirmButtonText: "Close",
            });
        }
    });
});

$('#requestProcSubmit').click(function() {
    var error = false;

    if ($('#calibration-date-schedule').val() === '') {
        error = true;
        $('#calibration-date-schedule').css("border-color", "red");
    } else {
        $('#calibration-date-schedule').css("border-color", "");
    }

    if ($('#input-nama-vendor-proses').val() === '') {
        error = true;
        $('#input-nama-vendor-proses').css("border-color", "red");
    } else {
        $('#input-nama-vendor-proses').css("border-color", "");
    }
    
    $('#ProsesRequestDetailFormProses').find('required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#ProsesRequestDetailFormProses').find('required').each(function() {
            $(this).css("border-color", "red");
            $('#ProsesRequestDetailFormProses').find('.required').css(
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
 
    var form = $('#ProsesRequestDetailFormProses')[0];    
    var formData = new FormData(form);
    $.ajax({
        url: "{{ route('mdc.ticket.technician.update.proc')}}", // Generate the URL with the route helper
        method: 'POST',
        data: formData,
        dataType: 'json',
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                // Close the modal
                $('#prosesdetailModal').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Ticket resume successfully!",
                    confirmButtonText: "Close",
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            } else {
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: "There was an error resume the ticket.",
                    confirmButtonText: "Close",
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "An unexpected error occurred.",
                confirmButtonText: "Close",
            });
        }
    });
});

jQuery(window).on('load', function() {
    setTimeout(function() {
        carouselReview();
    }, 1000);
});

$('#lightgallery').lightGallery({
    loop: true,
    thumbnail: true,
    exThumbImage: 'data-exthumbimage'
});
</script>
@endsection
