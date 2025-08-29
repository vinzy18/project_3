@extends('backend.layout.app-master')
@section('css')
<link href="{!! url('assets/vendor/lightgallery/css/lightgallery.min.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/owl-carousel/owl.carousel.css') !!}" rel="stylesheet">
@endsection
@section('content')
@php 
use Carbon\Carbon;
use App\Models\User;
use App\Models\Status;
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
$found_service_report = ServiceReportMDC::where('ticket_id', $data['ticket']->id)->get();
$status_service_report = ServiceReportMDC::where('ticket_id', $data['ticket']->id)->first()->status ?? null;

// Ensure ticket object and 'to' property are set
$ticketTo = $data['ticket']->to ?? null;

// Retrieve the employee information if 'to' property is set
$employee = $ticketTo ? MasterEmployee::where('nik_karyawan', $ticketTo)->first() : null;
@endphp
<div class="page-titles d-flex justify-content-between align-items-center">
    <ol class="breadcrumb m-0 p-0">
        @can('access_mdc_tickets_manager')
        <a href="{{ route('mdc.ticket.manager.index') }}" class="btn btn-secondary btn-xs mdi mdi-arrow-left"> Back</a>
        @endcan
    </ol>
    @can('access_mdc_tickets_manager')
        @if ($status_ticket == 'Waiting')
            <div class="d-flex">
                <button type="button" id="btn_assign_manager" class="btn btn-primary btn-xs me-2" data-id="{{ $data['ticket']->id }}" data-url="{{ route('mdc.ticket.manager.show.modal', $data['ticket']->id) }}" >Assign</button>
                <button type="button" id="btn_reject_manager" class="btn btn-danger btn-xs" data-id="{{ $data['ticket']->id }}" data-url="{{ route('mdc.ticket.manager.reject.modal', $data['ticket']->id) }}" >Reject</button>
            </div>
        @elseif ($status_ticket == 'Transfer')
            <div class="d-flex">
                <button type="button" id="btn_transfer_approve" class="btn btn-info btn-xs me-2" data-id="{{ $data['ticket']->id }}" data-url="{{ route('mdc.ticket.manager.show.modal', $data['ticket']->id) }}" >Transfer</button>
                <button type="button" id="btn_reject_manager" class="btn btn-danger btn-xs" data-id="{{ $data['ticket']->id }}" data-url="{{ route('mdc.ticket.manager.reject.modal', $data['ticket']->id) }}" >Reject</button>
            </div>
        @elseif ($status_ticket == 'Closed' || ($status_ticket == 'Resolve' && count($found_service_report) > 0))
            <button type="button" class="btn btn-info btn-square btn-sm mb-2 mdi mdi-printer" data-bs-toggle="modal" data-bs-target="#modalServiceReport" onclick="loadServiceReport()"> Print Service Report</button>
        @endif    
        @if ($data['ticket']->status_id == 7 && $data['category']->id == '3')
        <div class="d-flex"> 
            <button type="button" class="btn btn-success btn-square btn-sm mb-2 mdi mdi-file-pdf" data-bs-toggle="modal"
                    data-bs-target="#modalViewBeritaAcara">Lihat Berita Acara</button>
        </div>
        @endif
    @endcan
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
                                    <div class="media-body">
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
                                      <td>@if($kalibrasi->status && $kalibrasi->status->name == 'Resolve')
                                    <button type="button"
                                        class="btn btn-success btn-xs btn-show-pdf"
                                        data-bs-toggle="modal"
                                        data-bs-target="#pdfModal"
                                        data-pdf-base64="{{ $kalibrasi->attecment_alat }}">
                                        Lihat PDF
                                    </button> @endif</td>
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
                                        <h6 class="mb-0">{{ $item->subject_ticket ?? '-' }}, by <strong class="text-info">{{ User::where('id', $item->user_id)->first()->name ?? $item->user_name }}</strong></h6>
                                        <p class="mb-0">{{ $item->description ?? '-' }}</p>
                                        @if (!empty($item->last_progress))
                                            @if ($item->last_progress < 50)
                                                <h6>
                                                    <span class="text-end">{{ $item->last_progress }}%</span>
                                                </h6>
                                                <div class="progress-bar bg-danger progress-animated" style="width: {{ $item->last_progress }}%; height:10px;" role="progressbar">
                                                    <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                                </div>
                                            @elseif ($item->last_progress >= 50 && $item->last_progress < 80)
                                                <h6>
                                                    <span class="text-end">{{ $item->last_progress }}%</span>
                                                </h6>
                                                <div class="progress-bar bg-warning progress-animated" style="width: {{ $item->last_progress }}%; height:10px;" role="progressbar">
                                                    <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                                </div>
                                            @elseif ($item->last_progress >= 80)
                                                <h6>
                                                    <span class="text-end">{{ $item->last_progress }}%</span>
                                                </h6>
                                                <div class="progress-bar bg-success progress-animated" style="width: {{ $item->last_progress }}%; height:10px;" role="progressbar">
                                                    <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                                </div>
                                            @endif
                                        @endif
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        <div class="ps__rail-x" style="left: 0px; bottom: 0px;"><div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div></div><div class="ps__rail-y" style="top: 0px; height: 370px; right: 0px;"><div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 295px;"></div></div></div>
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
                                            <div class="progress-bar progress-animated bg-light" style="width: {{$data['ticket']->progress}}%"></div>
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
                                            <div class="progress-bar progress-animated bg-light" style="width: {{$data['ticket']->progress}}%"></div>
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
                <div class="card overflow-hidden bg-image-2" >
                    <div class="card-header  border-0">
                        <div>
                            <p class="mb-2 font-w100">Requestor Name </p>
                            <h6 class="mb-0 fs-18 font-w600">{{ MasterEmployee::where('nik_karyawan', $data['ticket']->from)->first()->nama_karyawan . '('.MasterEmployee::where('nik_karyawan', $data['ticket']->from)->first()->nik_karyawan.') / ' . MasterEmployee::where('nik_karyawan', $data['ticket']->from)->first()->department_name ?? '-' }} <br/ > {{ 'Mobile: ' . MasterEmployee::where('nik_karyawan', $data['ticket']->from)->first()->mobile_number ?? '-' }}</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12">
                <div class="card overflow-hidden bg-image-2" >
                    <div class="card-header  border-0">
                        <div>
                            <p class="mb-2 font-w100">Ticket Assign To</p>
                            <h3 class="mb-0 fs-18 font-w600">
                                @if($employee)
                                    {{ $employee->nama_karyawan }} ({{ $employee->nik_karyawan }}) <br/>
                                    Mobile: {{ $employee->mobile_number }}
                                @else
                                    - 
                                @endif
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            @if ($data['category']->id == '3')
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
            @endif
            <div class="col-xl-12 col-md-6">
                <h4 class="fs-20 mb-4">Tools Detail</h4>
                
                <ul class="list-group mb-3 bg-white">
                    <li class="list-group-item d-flex justify-content-between lh-condensed">
                        <div>
                            <h6 class="my-0">Tool Name</h6>
                            <small class="text-muted">{{ $data['ticket']->alat ?? '-' }}</small>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between lh-condensed">
                        <div>
                            <h6 class="my-0">Merk</h6>
                            <small class="text-muted">{{ $data['ticket']->merk ?? '-' }}</small>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between lh-condensed">
                        <div>
                            <h6 class="my-0">Serial Number</h6>
                            <small class="text-muted">{{ $data['ticket']->serial_number ?? '-' }}</small>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="col-xl-12 col-md-6 mb-4">
                <h4 class="fs-20 mb-4">Attachment Ticket</h4>
                <div class="testimonial-one owl-carousel  p-0 rounded overflow-hidden">
                    @foreach ($data['attachment'] as $item)
                    <div class="items">
                        <div class="position-relative image">
                            <div id="lightgallery" class="row" style="margin-bottom: -45px;">
                                <a href="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" data-exthumbimage="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" data-src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" class="col-sm-12 col-md-12 mb-4">
                                    <img src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" class="w-100 rounded" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @if ($data['ticket']->category_id == 1)
            <div class="col-xl-12 col-md-6 mb-4">
            <h4 class="fs-20 mb-4">Gambar Perbaikan</h4>
                <div class="p-0 rounded overflow-hidden">
                    <div class="position-relative image">
                        <div id="lightgallery" class="row" style="margin-bottom: -45px;">
                            <a href="data:image/jpeg;base64,{{ $data['ticket']->pdf_attachment ?? '' }}"
                                data-exthumbimage="data:image/jpeg;base64,{{ $data['ticket']->pdf_attachment ?? '' }}"
                                data-src="data:image/jpeg;base64,{{ $data['ticket']->pdf_attachment ?? '' }}"
                                class="col-sm-12 col-md-12 mb-4">
                                <img src="data:image/jpeg;base64,{{ $data['ticket']->pdf_attachment ?? '' }}"
                                    class="w-100 rounded" alt="Gambar Perbaikan">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>


<div id="modal_assign_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_assign_manager" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="assignManagerForm" class="row g-3" action="{{ route('mdc.ticket.manager.assign', $data['ticket']->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiket" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiket" name="nomorTiket" placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket" name="date_tiket" placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket" name="time_tiket" placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="severity_req" class="form-label">Severity Request</label>
                        <input type="text" class="form-control" id="severity_req" name="severity_req" placeholder="Severity Request" readonly>
                    </div>
                    <div class="col-md-6 form-group">
                        <strong>Severity Approve <span class="text-danger">*</span></strong>
                        <select id="severity_approve" name="severity_approve" class="form-control required" placeholder="Please Select">
                            <option value="" selected>Select Severity</option>
                            @foreach($data['severity_approve'] as $row)
                                <option value="{{$row->id}}">{{ $row->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="assignTo" class="form-label">Request By</label>
                        <input type="text" class="form-control" id="requestBy" name="requestBy" placeholder="Request By" readonly>
                    </div>
                    <div class="col-md-6 form-group">
                        <strong>Assign To <span class="text-danger">*</span></strong>
                        <select id="assignTo" name="assignTo" class="form-control required" placeholder="Please Select">
                            <option value="" selected>Select AssignTo</option>
                            @foreach($data['employee_mdc'] as $row)
                                <option value="{{$row->nik_karyawan}}">{{ $row->nama_karyawan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Manager<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManager" name="deskripsiManager" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="assignToSubmit" class="btn btn-primary">Assign</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_reject_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_reject_manager" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rejectManagerForm" class="row g-3" action="{{ route('mdc.ticket.manager.reject', $data['ticket']->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiket" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketReject" name="nomorTiketReject" placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket_reject" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_reject" name="date_tiket_reject" placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket_reject" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket_reject" name="time_tiket_reject" placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="severity_req_reject" class="form-label">Severity Request</label>
                        <input type="text" class="form-control" id="severity_req_reject" name="severity_req_reject" placeholder="Severity Request" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="requestBy_reject" class="form-label">Request By</label>
                        <input type="text" class="form-control" id="requestBy_reject" name="requestBy_reject" placeholder="Request By" readonly>
                    </div>
                    
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Manager Reject<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManagerReject" name="deskripsiManagerReject" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="rejectToSubmit" class="btn btn-danger">Reject</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_tranfer_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve Trensfer Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_tranfer_manager" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="transferManagerForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiketTransfer" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketTransfer" name="nomorTiketTransfer" placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket_transfer" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_transfer" name="date_tiket_transfer" placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket_transfer" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket_transfer" name="time_tiket_transfer" placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="requestBy_transfer" class="form-label">Request Transfer By</label>
                        <input type="text" class="form-control" id="requestBy_transfer" name="requestBy_transfer" placeholder="Request By" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="requestTo_transfer" class="form-label">Request Transfer to</label>
                        <input type="text" class="form-control" id="requestTo_transfer" name="requestTo_transfer" placeholder="Request To" readonly>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Manager Approve<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManagerTransfer" name="deskripsiManagerTransfer" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="assignToTransfer" class="btn btn-info">Transfer</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Service Report --}}
<div id="modalServiceReport" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Service Report Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <iframe id="iframe" frameborder="0" style="width: 100%; height: 800px;"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfModalLabel">Pratinjau PDF</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <iframe id="pdfViewer" src="" width="100%" height="600px" style="border: none;" allow="fullscreen"></iframe>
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pdfButtons = document.querySelectorAll('.btn-show-pdf');
        const pdfViewer = document.getElementById('pdfViewer');

        pdfButtons.forEach(button => {
            button.addEventListener('click', function () {
                let base64Data = this.getAttribute('data-pdf-base64');

                // Pastikan base64 valid dan tambahkan prefix jika belum ada
                if (!base64Data.startsWith('data:application/pdf;base64,')) {
                    base64Data = 'data:application/pdf;base64,' + base64Data;
                }

                pdfViewer.src = base64Data;
            });
        });
    });
    function carouselReview(){
        /*  testimonial one function by = owl.carousel.js */
        jQuery('.testimonial-one').owlCarousel({
            loop:true,
            autoplay:true,
            margin:0,
            nav:true,
            dots: false,
            navText: ['<i class="fa fa-caret-left"></i>', '<i class="fa fa-caret-right"></i>'],
            responsive:{
                0:{
                    items:1
                },
                
                480:{
                    items:1
                },			
                
                767:{
                    items:1
                },
                1000:{
                    items:1
                }
            }
        })		
        /*Custom Navigation work*/
        jQuery('#next-slide').on('click', function(){
            $('.testimonial-one').trigger('next.owl.carousel');
        });

        jQuery('#prev-slide').on('click', function(){
            $('.testimonial-one').trigger('prev.owl.carousel');
        });
        /*Custom Navigation work*/
    }
        
    function loadServiceReport() {
        // Get the iframe element
        var iframe = document.getElementById('iframe');
        LoadingOverlay.show();

        // Set the src attribute of the iframe
        iframe.src = "{{ route('mdc.ticket.employee.print', $data['ticket']->id) }}"; // URL to load in the iframe

        // Optionally, add an onload event to the iframe to check when it has loaded
        iframe.onload = function() {
            LoadingOverlay.hide();
        };
    }

    $('#btn_assign_manager').click(function(){
        // Fetch data and populate modal fields
        var url = $(this).data('url');
        $.ajax({
            url: url, // Change this to your actual endpoint
            method: 'GET',
            success: function(response) {
                console.log(response);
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
                $('#date_tiket').val(formattedDate);
                $('#time_tiket').val(formattedTime);
                $('#nomorTiket').val(response.ticket['ticket_number']); //ticket
                $('#severity_req').val(response.severity['name']); //ticket
                $('#requestBy').val(response.employee[0]['nama_karyawan']);
                $('#modal_assign_manager').modal('show');
            },
            error: function(xhr, status, error) {
                // Handle error if any
                console.error(xhr.responseText);
            }
        });

    });
    
    $('#btn_transfer_approve').click(function(){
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
                $('#date_tiket_transfer').val(formattedDate);
                $('#time_tiket_transfer').val(formattedTime);
                $('#nomorTiketTransfer').val(response.ticket['ticket_number']); //ticket
                $('#requestBy_transfer').val(response.employee_transfer_from[0]['nama_karyawan']);
                $('#requestTo_transfer').val(response.employee_to[0]['nama_karyawan']);
                $('#modal_tranfer_manager').modal('show');
            },
            error: function(xhr, status, error) {
                // Handle error if any
                console.error(xhr.responseText);
            }
        });

    });
    
    $('#btn_reject_manager').click(function(){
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
                $('#date_tiket_reject').val(formattedDate);
                $('#time_tiket_reject').val(formattedTime);
                $('#nomorTiketReject').val(response.ticket['ticket_number']); //ticket
                $('#severity_req_reject').val(response.severity['name']); //ticket
                $('#requestBy_reject').val(response.employee[0]['nama_karyawan']);
                $('#modal_reject_manager').modal('show');
            },
            error: function(xhr, status, error) {
                // Handle error if any
                console.error(xhr.responseText);
            }
        });

    });
    
    $('#assignToSubmit').on('click', function(event) {
        event.preventDefault();

        var error = false;
        $('#assignManagerForm').find('input.required, textarea.required').each(function() {
            if ($(this).val() === '') {
                error = true;
                $(this).css("border-color", "red");
            } else {
                $(this).css("border-color", "");
            }
        });

        if ($('#severity_approve').val() === '') {
            error = true;
            $('#severity_approve').css("border-color", "red");
        } else {
            $('#severity_approve').css("border-color", "");
        }

        if ($('#assignTo').val() === '') {
            error = true;
            $('#assignTo').css("border-color", "red");
        } else {
            $('#assignTo').css("border-color", "");
        }

        $('#assignManagerForm').find('input.required, textarea.required').each(function(){
            if ($(this).val() === '') {
                error = true;
                return false;
            }
        });
        if (error == true) {
            $('#assignManagerForm').find('input.required, textarea.required').each(function() {
                $(this).css("border-color", "red");
                $('#assignManagerForm').find('.form-group .required .dropdown-toggle').css("border-color", "red");
            });
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please complete this form!",
                confirmButtonText: "Close",
            });

            return false;
        }

        // If no validation errors, proceed with AJAX submission
        var form = $('#assignManagerForm'); // Correctly reference the form using jQuery
        var formData = new FormData(form[0]); // Pass the form element to FormData
        $.ajax({
            url: form.attr('action'), // Use form.attr('action') to get the action attribute
            type: form.attr('method'), // Use form.attr('method') to get the method attribute
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {  
                if (response.success) {
                    // Close the modal
                    $('#modal_assign_manager').modal('hide');
                    // Optionally, update the UI or show a success message
                        Swal.fire({
                        title: "Success!",
                        icon: "success",
                        text: "Manager assigned successfully!",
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
                        text: "There was an error assigning the manager.",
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

    $('#rejectToSubmit').on('click', function(event) {
        event.preventDefault();

        var error = false;
        $('#rejectManagerForm').find('input.required, textarea.required').each(function() {
            if ($(this).val() === '') {
                error = true;
                $(this).css("border-color", "red");
            } else {
                $(this).css("border-color", "");
            }
        });

        $('#rejectManagerForm').find('input.required, textarea.required').each(function(){
            if ($(this).val() === '') {
                error = true;
                return false;
            }
        });
        if (error == true) {
            $('#rejectManagerForm').find('input.required, textarea.required').each(function() {
                $(this).css("border-color", "red");
                $('#holdResumeTechnicianForm').find('.form-group .required .dropdown-toggle').css("border-color", "red");
            });
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please complete this form!",
                confirmButtonText: "Close",
            });

            return false;
        }

        // If no validation errors, proceed with AJAX submission
        var form = $('#rejectManagerForm'); // Correctly reference the form using jQuery
        var formData = new FormData(form[0]); // Pass the form element to FormData

        $.ajax({
            url: form.attr('action'), // Use form.attr('action') to get the action attribute
            type: form.attr('method'), // Use form.attr('method') to get the method attribute
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
               
                if (response.success) {
                    // Close the modal
                    $('#modal_reject_manager').modal('hide');
                    // Optionally, update the UI or show a success message
                        Swal.fire({
                        title: "Success!",
                        icon: "success",
                        text: "Manager Reject successfully!",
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
                        text: "There was an error Reject the manager.",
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
    
    $('#assignToTransfer').on('click', function(event) {
        event.preventDefault();

        var error = false;
        $('#transferManagerForm').find('input.required, textarea.required').each(function() {
            if ($(this).val() === '') {
                error = true;
                $(this).css("border-color", "red");
            } else {
                $(this).css("border-color", "");
            }
        });

        $('#transferManagerForm').find('input.required, textarea.required').each(function(){
            if ($(this).val() === '') {
                error = true;
                return false;
            }
        });
        if (error == true) {
            $('#transferManagerForm').find('input.required, textarea.required').each(function() {
                $(this).css("border-color", "red");
                $('#holdResumeTechnicianForm').find('.form-group .required .dropdown-toggle').css("border-color", "red");
            });
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please complete this form!",
                confirmButtonText: "Close",
            });

            return false;
        }


        // If no validation errors, proceed with AJAX submission
        var form = $('#transferManagerForm'); // Correctly reference the form using jQuery
        var formData = new FormData(form[0]); // Pass the form element to FormData

        $.ajax({
            url: "{{ route('mdc.ticket.manager.transfer.approve', $data['ticket']->id) }}",  // Generate the URL with the route helper
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
               
                if (response.success) {
                    // Close the modal
                    $('#modal_tranfer_manager').modal('hide');
                    // Optionally, update the UI or show a success message
                        Swal.fire({
                        title: "Success!",
                        icon: "success",
                        text: "Manager Approve Transfer successfully!",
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
                        text: "There was an error Approve Transfer the manager.",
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

    jQuery(window).on('load',function(){
        setTimeout(function(){
            carouselReview();
        }, 1000); 
    });

    $('#lightgallery').lightGallery({
			loop:true,
			thumbnail:true,
			exThumbImage: 'data-exthumbimage'
		});
</script>
@endsection