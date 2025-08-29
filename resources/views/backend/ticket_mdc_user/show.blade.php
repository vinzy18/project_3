@extends('backend.layout.app-master')
@section('css')
<link href="{!! url('assets/vendor/lightgallery/css/lightgallery.min.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/owl-carousel/owl.carousel.css') !!}" rel="stylesheet">
<style>
    .sig-canvas {
        border: 2px dotted #CCCCCC;
        border-radius: 15px;
        cursor: crosshair;
    }
</style>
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
$status_service_report = ServiceReportMDC::where('ticket_id', $data['ticket']->id)->first()->status ?? null;

// Ensure ticket object and 'to' property are set
$ticketTo = $data['ticket']->to ?? null;

// Retrieve the employee information if 'to' property is set
$employee = $ticketTo ? MasterEmployee::where('nik_karyawan', $ticketTo)->first() : null;
@endphp
<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
            @can('access_mdc_tickets_user')
            <a href="{{ route('mdc.ticket.employee.index') }}" class="btn btn-danger btn-sm mdi mdi-arrow-left"> Back</a>
            @endcan
        </div>
        <div class="col-md-6 text-end">
            @if ($status_ticket == 'Waiting')
                @if ($data['ticket']->from == auth()->user()->nik)
                    @can('mdc_tickets_user_destroy')
                    <button type="button" class="btn btn-danger btn-sm mb-2" id="btn_cancel">Cancel Ticket</button>
                    @endcan
                @endif
            @elseif ($status_ticket == 'Clarify')
                @if ($data['ticket']->from == auth()->user()->nik)
                    @can('mdc_tickets_user_edit')
                    <button type="button" class="btn btn-secondary btn-sm mb-2" data-bs-toggle="modal" data-bs-target="#modalClarify">Clarify Ticket</button>
                    @endcan
                @endif
            @elseif ($status_ticket == 'Resolve')
                @if ($data['ticket']->from == auth()->user()->nik)
                    @can('mdc_tickets_user_edit')
                    <button type="button" class="btn btn-primary btn-sm mb-2" data-bs-toggle="modal" data-bs-target="#modalServiceReport" onclick="loadServiceReport()"> Close Ticket @if($status_service_report == 'need_response_user') <span>(Need Response)</span> @endif</button>
                    @endcan
                    @can('mdc_tickets_user_reopen')
                    <button type="button" class="btn btn-info btn-sm mb-2" id="btn_reopen">Re-Open Ticket</button>
                    @endcan
                @endif
            @elseif ($status_ticket == 'Closed')
                @if ($data['ticket']->from == auth()->user()->nik)
                    <button type="button" class="btn btn-info btn-square btn-sm mb-2 mdi mdi-printer" data-bs-toggle="modal" data-bs-target="#modalServiceReport" onclick="loadServiceReport()"> Print Service Report @if($status_service_report == 'need_response_user') <span>(Need Response)</span> @endif</button>
                @endif
            @endif
        </div>
    </div>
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

{{-- Modal Clarify --}}
<div id="modalClarify" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Clarify Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="update_type" id="update_type" value="clarify">
                <div class="form-group">
                    <strong>Message from Technician</strong>
                    @php
                    $clarify_status = Status::where('name', 'Clarify')->first()->id;
                    $latestHistoryTicket = HistoryTicket::where([
                        ['ticket_id', '=', $data['ticket']->id],
                        ['status_id', '=', $clarify_status], // Add more conditions as needed
                    ])->orderBy('id', 'desc')->first()->description ?? '';
                    @endphp
                    <textarea class="form-control" rows="8" id="message" name="message" spellcheck="false" readonly>{{ $latestHistoryTicket }}</textarea>
                </div>
                <div class="form-group">
                    <strong>Clarify Description <span class="text-danger">*</span></strong>
                    <textarea class="form-control required" rows="8" id="reason" name="reason" spellcheck="false"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-secondary light" id="btn_clarify_ticket">Clarify</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Service Report --}}
<div id="modalServiceReport" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Service Report Ticket @if($status_service_report == 'need_response_user') <span>(Need User Response)</span> @endif</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                @if ($status_service_report == 'need_response_user')
                <div class="form-group">
                    @if (empty(auth()->user()->user_ttd))
                    <strong>Sign Here <span class="text-danger">*</span></strong><br>
                    @endif
                    <div class="row justify-content-center">
                        @if (empty(auth()->user()->user_ttd))
                        <div class="col-md-7">
                            <canvas id="sig-canvas" class="sig-canvas" width="600" height="350">
                                Get a better browser, bro.
                            </canvas>
                        </div>
                        @endif
                        <div class="col-md-5 text-center">
                            <img id="sig-image" src="{{ auth()->user()->user_ttd ?? ''}}" alt="Your signature will go here!" style="width: 350px;" class="sig-canvas"/>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-6">
                            @if (empty(auth()->user()->user_ttd))
                            <button class="btn btn-primary btn-sm btn-square" id="sig-submitBtn">Capture</button>
                            <button class="btn btn-dark btn-sm btn-square" id="sig-clearBtn">Clear Signature</button>
                            @endif
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-success btn-sm btn-square" id="btn_close">Close Ticket</button>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <input type="hidden" id="sig-dataUrl" class="form-control" value="{{ auth()->user()->user_ttd ?? ''}}" placeholder="Data URL for your signature will go here!">
                </div>
                <hr>
                @endif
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

    $('#btn_cancel').click(function() {
        Swal.fire({
            title: 'Are you sure to cancel this ticket?',
            icon: 'question',
            input: "textarea",
            inputPlaceholder: "Type your reason to cancel here...",
            inputAttributes: {
                "aria-label": "Type your reason to cancel here"
            },
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: "{{ route('mdc.ticket.employee.destroy', $data['ticket']->id) }}",
                    method: "POST",
                    headers: {
                        'x-csrf-token': '{{ csrf_token() }}',
                    },
                    data: {
                        reason: result.value,
                    },
                    dataType: "json",
                    beforeSend: function() {
                        Swal.fire('Please wait');
                        Swal.showLoading();
                    },
                    success: function(res) {
                        if (res.error == false) {
                            swal.fire({
                                title: "Success!",
                                text: res.message,
                                icon: "success",
                                timer: 1000,
                                showConfirmButton: false,
                            }).then(() => {
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                            });
                        } else if (res.error == true) {
                            swal.fire({
                                title: "Failed!",
                                text: res.message,
                                icon: "error",
                            });
                        }
                    },
                    error: function(data) {
                        swal.fire({
                            title: "Failed!",
                            text: data.message,
                            icon: "error",
                        });
                    }
                });
            }
        });
    });

    $('#btn_clarify_ticket').on('click', function(e) {
        e.preventDefault();

        var error = false;
        $('#formClarifyTicketMDC').find('input.required, textarea.required').each(function(){
            if ($(this).val() === '') {
                error = true;
                return false;
            }
        });
        if (error == true) {
            $('#formClarifyTicketMDC').find('input.required, textarea.required').each(function() {
                $(this).css("border-color", "red");
                $('#formClarifyTicketMDC').find('.form-group .required .dropdown-toggle').css("border-color", "red");
            });
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please complete this form!",
                confirmButtonText: "Close",
            });

            return false;
        }

        var reason = $('#reason').val();
        Swal.fire({
            title: 'Are you sure to clarify this ticket?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                Swal.fire('Please wait');
                Swal.showLoading();
            },
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('mdc.ticket.employee.update', $data['ticket']->id) }}",
                    method: "POST",
                    headers: {
                        'x-csrf-token': '{{ csrf_token() }}',
                    },
                    data: {
                        reason: reason,
                        update_type: 'clarify',
                    },
                    dataType: "json",
                    beforeSend: function() {
                        Swal.fire('Please wait');
                        Swal.showLoading();
                    },
                    success: function(res) {
                        if (res.error == false) {
                            swal.fire({
                                title: "Success!",
                                text: res.message,
                                icon: "success",
                                timer: 1000,
                                showConfirmButton: false,
                            }).then(() => {
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                            });
                        } else if (res.error == true) {
                            swal.fire({
                                title: "Failed!",
                                text: res.message,
                                icon: "error",
                            });
                        }
                    },
                    error: function(data) {
                        swal.fire({
                            title: "Failed!",
                            text: data.message,
                            icon: "error",
                        });
                    }
                });
            }
        });
    });

    $('#btn_reopen').click(function() {
        Swal.fire({
            title: 'Are you sure to re-open this ticket?',
            icon: 'question',
            input: "textarea",
            inputPlaceholder: "Type your reason to re-open here...",
            inputAttributes: {
                "aria-label": "Type your reason to re-open here"
            },
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: "{{ route('mdc.ticket.employee.update', $data['ticket']->id) }}",
                    method: "POST",
                    headers: {
                        'x-csrf-token': '{{ csrf_token() }}',
                    },
                    data: {
                        reason: result.value,
                        update_type: 're-open',
                    },
                    dataType: "json",
                    beforeSend: function() {
                        Swal.fire('Please wait');
                        Swal.showLoading();
                    },
                    success: function(res) {
                        if (res.error == false) {
                            swal.fire({
                                title: "Success!",
                                text: res.message,
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            }).then(() => {
                                setTimeout(() => {
                                    window.location.reload();
                                }, 2000);
                            });
                        } else if (res.error == true) {
                            swal.fire({
                                title: "Failed!",
                                text: res.message,
                                icon: "error",
                            });
                        }
                    },
                    error: function(data) {
                        swal.fire({
                            title: "Failed!",
                            text: data.message,
                            icon: "error",
                        });
                    }
                });
            }
        });
    });

    $('#btn_close').click(function() {
        let sign_url = $('#sig-dataUrl').val();
        if (sign_url == '' ) {
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please capture sign first!",
                confirmButtonText: "Close",
            });

            return false;
        }
        $('#modalServiceReport').modal('hide');
        Swal.fire({
            title: 'Are you sure to close this ticket?',
            icon: 'question',
            input: "textarea",
            inputPlaceholder: "Type your reason to close here...",
            inputAttributes: {
                "aria-label": "Type your reason to close here"
            },
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
            preConfirm: (reason) => {
                if (!reason) {
                    Swal.showValidationMessage('You need to write something!');
                }
                return reason;
            }
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: "{{ route('mdc.ticket.employee.update', $data['ticket']->id) }}",
                    method: "POST",
                    headers: {
                        'x-csrf-token': '{{ csrf_token() }}',
                    },
                    data: {
                        sign_url: sign_url,
                        reason: result.value,
                        update_type: 'close',
                    },
                    dataType: "json",
                    beforeSend: function() {
                        Swal.fire('Please wait');
                        Swal.showLoading();
                    },
                    success: function(res) {
                        if (res.error == false) {
                            swal.fire({
                                title: "Success!",
                                text: res.message,
                                icon: "success",
                                timer: 1000,
                                showConfirmButton: false,
                            }).then(() => {
                                setTimeout(() => {
                                    window.location.reload();
                                }, 500);
                            });
                        } else if (res.error == true) {
                            swal.fire({
                                title: "Failed!",
                                text: res.message,
                                icon: "error",
                            });
                        }
                    },
                    error: function(data) {
                        swal.fire({
                            title: "Failed!",
                            text: data.message,
                            icon: "error",
                        });
                    }
                });
            }
        });
    });
</script>
@if (empty(auth()->user()->user_ttd) && $status_service_report == 'need_response_user')
<script>
    (function() {
    window.requestAnimFrame = (function(callback) {
        return window.requestAnimationFrame ||
        window.webkitRequestAnimationFrame ||
        window.mozRequestAnimationFrame ||
        window.oRequestAnimationFrame ||
        window.msRequestAnimaitonFrame ||
        function(callback) {
            window.setTimeout(callback, 1000 / 60);
        };
    })();

    var canvas = document.getElementById("sig-canvas");
    var ctx = canvas.getContext("2d");
    ctx.strokeStyle = "#222222";
    ctx.lineWidth = 4;

    var drawing = false;
    var mousePos = {
        x: 0,
        y: 0
    };
    var lastPos = mousePos;

    canvas.addEventListener("mousedown", function(e) {
        drawing = true;
        lastPos = getMousePos(canvas, e);
    }, false);

    canvas.addEventListener("mouseup", function(e) {
        drawing = false;
    }, false);

    canvas.addEventListener("mousemove", function(e) {
        mousePos = getMousePos(canvas, e);
    }, false);

    // Add touch event support for mobile
    canvas.addEventListener("touchstart", function(e) {

    }, false);

    canvas.addEventListener("touchmove", function(e) {
        var touch = e.touches[0];
        var me = new MouseEvent("mousemove", {
        clientX: touch.clientX,
        clientY: touch.clientY
        });
        canvas.dispatchEvent(me);
    }, false);

    canvas.addEventListener("touchstart", function(e) {
        mousePos = getTouchPos(canvas, e);
        var touch = e.touches[0];
        var me = new MouseEvent("mousedown", {
        clientX: touch.clientX,
        clientY: touch.clientY
        });
        canvas.dispatchEvent(me);
    }, false);

    canvas.addEventListener("touchend", function(e) {
        var me = new MouseEvent("mouseup", {});
        canvas.dispatchEvent(me);
    }, false);

    function getMousePos(canvasDom, mouseEvent) {
        var rect = canvasDom.getBoundingClientRect();
        return {
        x: mouseEvent.clientX - rect.left,
        y: mouseEvent.clientY - rect.top
        }
    }

    function getTouchPos(canvasDom, touchEvent) {
        var rect = canvasDom.getBoundingClientRect();
        return {
        x: touchEvent.touches[0].clientX - rect.left,
        y: touchEvent.touches[0].clientY - rect.top
        }
    }

    function renderCanvas() {
        if (drawing) {
        ctx.moveTo(lastPos.x, lastPos.y);
        ctx.lineTo(mousePos.x, mousePos.y);
        ctx.stroke();
        lastPos = mousePos;
        }
    }

    // Prevent scrolling when touching the canvas
    document.body.addEventListener("touchstart", function(e) {
        if (e.target == canvas) {
        e.preventDefault();
        }
    }, false);
    document.body.addEventListener("touchend", function(e) {
        if (e.target == canvas) {
        e.preventDefault();
        }
    }, false);
    document.body.addEventListener("touchmove", function(e) {
        if (e.target == canvas) {
        e.preventDefault();
        }
    }, false);

    (function drawLoop() {
        requestAnimFrame(drawLoop);
        renderCanvas();
    })();

    function clearCanvas() {
        canvas.width = canvas.width;
    }

    // Set up the UI
    var sigText = document.getElementById("sig-dataUrl");
    var sigImage = document.getElementById("sig-image");
    var clearBtn = document.getElementById("sig-clearBtn");
    var submitBtn = document.getElementById("sig-submitBtn");
    clearBtn.addEventListener("click", function(e) {
        clearCanvas();
        sigText.value = "";
        sigImage.setAttribute("src", "");
    }, false);
    submitBtn.addEventListener("click", function(e) {
        var dataUrl = canvas.toDataURL();
        sigText.value = dataUrl;
        sigImage.setAttribute("src", dataUrl);
    }, false);

    })();
</script>
@endif
@endsection