@extends('backend.layout.app-master')
@section('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/css/ion.rangeSlider.min.css" rel="stylesheet">
<link href="{!! url('assets/vendor/lightgallery/css/lightgallery.min.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/owl-carousel/owl.carousel.css') !!}" rel="stylesheet">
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
$found_service_report = ServiceReportMDC::where('ticket_id', $data['ticket']->id)->get();
$status_service_report = ServiceReportMDC::where('ticket_id', $data['ticket']->id)->first()->status ?? null;
$vendor_service_report = ServiceReportMDC::where('ticket_id', $data['ticket']->id)->first()->vendor_name ?? null;

// Ensure ticket object and 'to' property are set
$ticketTo = $data['ticket']->to ?? null;

// Retrieve the employee information if 'to' property is set
$employee = $ticketTo ? MasterEmployee::where('nik_karyawan', $ticketTo)->first() : null;
@endphp
<div class="page-titles d-flex justify-content-between align-items-center">
    <ol class="breadcrumb m-0 p-0">
        @can('access_mdc_tickets_technician')
        <a href="{{ route('mdc.ticket.technician.index') }}" class="btn btn-secondary btn-xs mdi mdi-arrow-left">
            Back</a>
        @endcan
    </ol>
    @can('access_mdc_tickets_technician')
    @if ($data['ticket']->status_id == 2 || $data['ticket']->status_id == 3 || $data['ticket']->status_id == 5 ||
    $data['ticket']->status_id == 8)
    @if ($data['ticket']->to == auth()->user()->nik)
    <div class="d-flex">
        <button type="button" id="btn_proses_technician" class="btn btn-primary btn-xs me-2"
            data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('mdc.ticket.technician.show.modal', $data['ticket']->id) }}">Proses</button>
        @if ($data['ticket']->status_id == 3)
        <button type="button" id="btn_hold_technician" class="btn btn-danger btn-xs" data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('mdc.ticket.technician.show.modal', $data['ticket']->id) }}">Hold</button>
        @endif
    </div>
    @endif
    @endif
    @if ($data['ticket']->status_id == 6)
    @if ($data['ticket']->to == auth()->user()->nik)
    <div class="d-flex">
        <button type="button" id="btn_service_technician"
            class="btn btn-info btn-square btn-xs mb-2 mdi mdi-pencil me-2" data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('mdc.ticket.technician.show.modal', $data['ticket']->id) }}"> Service Report</button>
        @if(count($found_service_report) > 0)
        @if(empty($vendor_service_report))
        <button type="button" id="btn_vendor_action"
            class="btn btn-dark btn-square btn-xs mb-2 mdi mdi-account-group me-2"> Vendor Action</button>
        @endif
        <button type="button" class="btn btn-success btn-square btn-xs mb-2 mdi mdi-printer me-2" data-bs-toggle="modal"
            data-bs-target="#modalServiceReport" onclick="loadServiceReport()"> Print Service Report</button>
        @endif
    </div>
    @endif
    @endif
    @if ($data['ticket']->status_id == 7)
    <div class="d-flex">
        <button type="button" class="btn btn-info btn-square btn-sm mb-2 mdi mdi-printer" data-bs-toggle="modal"
            data-bs-target="#modalServiceReport" onclick="loadServiceReport()"> Print Service Report</button>
    </div>
    @endif
    @if ($data['ticket']->status_id == 9)
    @if ($data['ticket']->to == auth()->user()->nik)
    <div class="d-flex">
        <button type="button" id="btn_hold_resume_technician" class="btn btn-info btn-xs me-2"
            data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('mdc.ticket.technician.show.modal', $data['ticket']->id) }}">Resume</button>
    </div>
    @endif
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

<div id="modal_service_technician" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Service Report</h5>
                <button type="button" class="btn-close" id="btn-close_modal_service_technician"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body modal-body-scroll">
                <form id="serviceTechnicianForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card bg-light">
                        <div class="card-header d-flex justify-content-center">
                            <h5 class="card-title">SERVICE REPORT</h5>
                        </div>
                        <input type="hidden" id="tiketid" name="tiketid" value="{{ $data['ticket']->id ?? '-' }}" />
                        <input type="hidden" id="status_id" name="status_id"
                            value="{{ $data['ticket']->status_id ?? '-' }}" />
                        <div class="card-body mb-0">
                            <div class="row">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-6">
                                    <label for="nomorTiket" class="form-label">Nomor Tiket</label>
                                    <input type="text" class="form-control" id="nomorTiket" name="nomorTiket"
                                        placeholder="Enter ticket number" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="namaItem" class="form-label">Nama Item</label>
                                    <span class="form-control">{{ $data['ticket']->alat ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="lokasi" class="form-label">Lokasi</label>
                                    <span class="form-control">{{ $data['ticket']->name ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="merk" class="form-label">Merk</label>
                                    <span class="form-control">{{ $data['ticket']->merk ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="pelaksanan" class="form-label">Pelaksana</label>
                                    <span
                                        class="form-control">{{ MasterEmployee::where('nik_karyawan', $data['ticket']->to)->first()->nama_karyawan ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="tipe" class="form-label">Tipe</label>
                                    <span
                                        class="form-control">{{ MasterAsset::where('mpcore_id', $data['ticket']->id_alat)->first()->tipe ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="date_tiket" class="form-label">Tanggal Request Perbaikan</label>
                                    <input type="date" class="form-control" id="date_tiket" name="date_tiket"
                                        placeholder="Date Tiket" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="serial_number" class="form-label">Serial Number</label>
                                    <span class="form-control">{{ $data['ticket']->serial_number ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="assignTo" class="form-label">Tanggal Pengecekan</label>
                                    <span class="form-control">{{ $startTime }} - {{ $endTime }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="card bg-primary">
                        <div class="card-body mb-0">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong class="text-white">Complain/Problem<span
                                            class="text-white">*</span></strong>
                                    <textarea class="form-control" rows="8" id="complain_problem"
                                        name="complain_problem" spellcheck="false"
                                        readonly>{{ $data['ticket']->description }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong class="text-white">Analysis<span class="text-white">*</span></strong>
                                    <textarea class="form-control required" rows="8" id="analysis" name="analysis"
                                        spellcheck="false">{{ $data['service_report']->analysis ?? '-' }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong class="text-white">Action Plan<span class="text-white">*</span></strong>
                                    <textarea class="form-control required" rows="8" id="action_plan" name="action_plan"
                                        spellcheck="false">{{ $data['service_report']->action_plan ?? '-' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card text-white bg-warning">
                                <div class="card-header">
                                    <h5 class="card-title text-white">Kategori Kerusakan</h5>
                                </div>
                                <div class="card-body mb-0">
                                    <div class="mb-3">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="kategori_kerusakan"
                                                id="serviceRingan" value="ringan"
                                                <?php echo (isset($data['service_report']) && $data['service_report']->kategori_kerusakan == 'ringan') ? 'checked' : ''; ?>>
                                            <label class="card-text" for="serviceRingan">Service Ringan</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="kategori_kerusakan"
                                                id="serviceSedang" value="sedang"
                                                <?php echo (isset($data['service_report']) && $data['service_report']->kategori_kerusakan == 'sedang') ? 'checked' : ''; ?>>
                                            <label class="card-text" for="serviceSedang">Service Sedang</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="kategori_kerusakan"
                                                id="serviceBerat" value="berat"
                                                <?php echo (isset($data['service_report']) && $data['service_report']->kategori_kerusakan == 'berat') ? 'checked' : ''; ?>>
                                            <label class="card-text" for="serviceBerat">Service Berat</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-warning text-white">
                                <div class="card-header">
                                    <h5 class="card-title text-white">Penyebab Kerusakan</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <?php
                                        // Default values
                                        $penyebab_kerusakan = '';
                                        $penyebab_kerusakan_lainnya = '';

                                        // Check if $data['service_report'] is set and not null
                                        if (isset($data['service_report'])) {
                                            $penyebab_kerusakan = $data['service_report']->penyebab_kerusakan ?? '';
                                            $penyebab_kerusakan_lainnya = $data['service_report']->penyebab_kerusakan_lainnya ?? '';
                                        }
                                        ?>

                                        <div class="form-check">
                                            <input class="form-check-input radio_kerusakan" type="radio"
                                                name="penyebab_kerusakan" id="software" value="software"
                                                <?php echo $penyebab_kerusakan == 'software' ? 'checked' : ''; ?>>
                                            <label class="card-text" for="software">Software</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input radio_kerusakan" type="radio"
                                                name="penyebab_kerusakan" id="hardware" value="hardware"
                                                <?php echo $penyebab_kerusakan == 'hardware' ? 'checked' : ''; ?>>
                                            <label class="card-text" for="hardware">Hardware</label>
                                        </div>
                                        <div class="input-group mt-3">
                                            <div class="input-group-text">
                                                <input class="form-check-input radio_kerusakan mt-0" type="radio"
                                                    name="penyebab_kerusakan" id="other" value="dll"
                                                    <?php echo $penyebab_kerusakan == 'dll' ? 'checked' : ''; ?>>
                                                <label class="card-text text-dark font-w500" for="dll">Dll:</label>
                                            </div>
                                            <input type="text" class="form-control" name="penyebab_kerusakan_lainnya"
                                                id="penyebab_kerusakan_lainnya"
                                                aria-label="Text input with radio button" placeholder="Other"
                                                value="<?php echo $penyebab_kerusakan == 'dll' ? $penyebab_kerusakan_lainnya : ''; ?>"
                                                <?php echo $penyebab_kerusakan != 'dll' ? 'readonly' : ''; ?>>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card bg-dark text-white">
                            <div class="card-header">
                                <h5 class="card-title text-white">Hasil Perbaikan</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <?php
                                    // Default values
                                    $hasil_perbaikan = '';
                                    $hasil_perbaikan_text = '';

                                    // Check if $data['service_report'] is set and not null
                                    if (isset($data['service_report'])) {
                                        $hasil_perbaikan = $data['service_report']->hasil_perbaikan ?? '';
                                        $hasil_perbaikan_text = $data['service_report']->hasil_perbaikan_text ?? '';
                                    }
                                    ?>

                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input radio_perbaikan" type="radio"
                                            name="hasil_perbaikan" id="berfungsiDenganBaik" value="berfungsi"
                                            <?php echo $hasil_perbaikan == 'berfungsi' ? 'checked' : ''; ?>>
                                        <label class="card-text" for="berfungsiDenganBaik">Berfungsi dengan baik</label>
                                    </div>
                                    <div class="input-group mt-3">
                                        <div class="input-group-text">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input radio_perbaikan" type="radio"
                                                    name="hasil_perbaikan" id="tidakBerfungsi" value="tidak"
                                                    <?php echo $hasil_perbaikan == 'tidak' ? 'checked' : ''; ?>>
                                                <label class="card-text text-dark font-w500" for="tidakBerfungsi">Tidak
                                                    Berfungsi</label>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" name="hasil_perbaikan_text"
                                            id="hasil_perbaikan_text" aria-label="Text input with radio button"
                                            placeholder="Other"
                                            value="<?php echo $hasil_perbaikan == 'tidak' ? $hasil_perbaikan_text : ''; ?>"
                                            <?php echo $hasil_perbaikan != 'tidak' ? 'readonly' : ''; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="reportServiceSubmit" class="btn btn-primary">Report Service</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_service_technician" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Service Report</h5>
                <button type="button" class="btn-close" id="btn-close_modal_service_technician"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body modal-body-scroll">
                <form id="serviceTechnicianForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card bg-light">
                        <div class="card-header d-flex justify-content-center">
                            <h5 class="card-title">SERVICE REPORT</h5>
                        </div>
                        <input type="hidden" id="tiketid" name="tiketid" value="{{ $data['ticket']->id ?? '-' }}" />
                        <input type="hidden" id="status_id" name="status_id"
                            value="{{ $data['ticket']->status_id ?? '-' }}" />
                        <div class="card-body mb-0">
                            <div class="row">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-6">
                                    <label for="nomorTiket" class="form-label">Nomor Tiket</label>
                                    <input type="text" class="form-control" id="nomorTiket" name="nomorTiket"
                                        placeholder="Enter ticket number" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="namaItem" class="form-label">Nama Item</label>
                                    <span class="form-control">{{ $data['ticket']->alat ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="lokasi" class="form-label">Lokasi</label>
                                    <span class="form-control">{{ $data['ticket']->name ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="merk" class="form-label">Merk</label>
                                    <span class="form-control">{{ $data['ticket']->merk ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="pelaksanan" class="form-label">Pelaksana</label>
                                    <span
                                        class="form-control">{{ MasterEmployee::where('nik_karyawan', $data['ticket']->to)->first()->nama_karyawan ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="tipe" class="form-label">Tipe</label>
                                    <span
                                        class="form-control">{{ MasterAsset::where('mpcore_id', $data['ticket']->id_alat)->first()->tipe ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="date_tiket" class="form-label">Tanggal Request Perbaikan</label>
                                    <input type="date" class="form-control" id="date_tiket" name="date_tiket"
                                        placeholder="Date Tiket" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="serial_number" class="form-label">Serial Number</label>
                                    <span class="form-control">{{ $data['ticket']->serial_number ?? '-' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="assignTo" class="form-label">Tanggal Pengecekan</label>
                                    <span class="form-control">{{ $startTime }} - {{ $endTime }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="card bg-primary">
                        <div class="card-body mb-0">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong class="text-white">Complain/Problem<span
                                            class="text-white">*</span></strong>
                                    <textarea class="form-control" rows="8" id="complain_problem"
                                        name="complain_problem" spellcheck="false"
                                        readonly>{{ $data['ticket']->description }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong class="text-white">Analysis<span class="text-white">*</span></strong>
                                    <textarea class="form-control required" rows="8" id="analysis" name="analysis"
                                        spellcheck="false">{{ $data['service_report']->analysis ?? '-' }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong class="text-white">Action Plan<span class="text-white">*</span></strong>
                                    <textarea class="form-control required" rows="8" id="action_plan" name="action_plan"
                                        spellcheck="false">{{ $data['service_report']->action_plan ?? '-' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card text-white bg-warning">
                                <div class="card-header">
                                    <h5 class="card-title text-white">Kategori Kerusakan</h5>
                                </div>
                                <div class="card-body mb-0">
                                    <div class="mb-3">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="kategori_kerusakan"
                                                id="serviceRingan" value="ringan"
                                                <?php echo (isset($data['service_report']) && $data['service_report']->kategori_kerusakan == 'ringan') ? 'checked' : ''; ?>>
                                            <label class="card-text" for="serviceRingan">Service Ringan</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="kategori_kerusakan"
                                                id="serviceSedang" value="sedang"
                                                <?php echo (isset($data['service_report']) && $data['service_report']->kategori_kerusakan == 'sedang') ? 'checked' : ''; ?>>
                                            <label class="card-text" for="serviceSedang">Service Sedang</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="kategori_kerusakan"
                                                id="serviceBerat" value="berat"
                                                <?php echo (isset($data['service_report']) && $data['service_report']->kategori_kerusakan == 'berat') ? 'checked' : ''; ?>>
                                            <label class="card-text" for="serviceBerat">Service Berat</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-warning text-white">
                                <div class="card-header">
                                    <h5 class="card-title text-white">Penyebab Kerusakan</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <?php
                                        // Default values
                                        $penyebab_kerusakan = '';
                                        $penyebab_kerusakan_lainnya = '';

                                        // Check if $data['service_report'] is set and not null
                                        if (isset($data['service_report'])) {
                                            $penyebab_kerusakan = $data['service_report']->penyebab_kerusakan ?? '';
                                            $penyebab_kerusakan_lainnya = $data['service_report']->penyebab_kerusakan_lainnya ?? '';
                                        }
                                        ?>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="penyebab_kerusakan"
                                                id="software" value="software"
                                                <?php echo $penyebab_kerusakan == 'software' ? 'checked' : ''; ?>>
                                            <label class="card-text" for="software">Software</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="penyebab_kerusakan"
                                                id="hardware" value="hardware"
                                                <?php echo $penyebab_kerusakan == 'hardware' ? 'checked' : ''; ?>>
                                            <label class="card-text" for="hardware">Hardware</label>
                                        </div>
                                        <div class="input-group mt-3">
                                            <div class="input-group-text">
                                                <input class="form-check-input mt-0" type="radio"
                                                    name="penyebab_kerusakan" id="other" value="dll"
                                                    <?php echo $penyebab_kerusakan == 'dll' ? 'checked' : ''; ?>>
                                            </div>
                                            <input type="text" class="form-control" name="penyebab_kerusakan_lainnya"
                                                id="penyebab_kerusakan_lainnya"
                                                aria-label="Text input with radio button" placeholder="Other"
                                                value="<?php echo $penyebab_kerusakan == 'dll' ? $penyebab_kerusakan_lainnya : ''; ?>">
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card bg-dark text-white">
                            <div class="card-header">
                                <h5 class="card-title text-white">Hasil Perbaikan</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <?php
                                    // Default values
                                    $hasil_perbaikan = '';

                                    // Check if $data['service_report'] is set and not null
                                    if (isset($data['service_report'])) {
                                        $hasil_perbaikan = $data['service_report']->hasil_perbaikan ?? '';
                                    }
                                    ?>

                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="hasil_perbaikan"
                                            id="berfungsiDenganBaik" value="berfungsi"
                                            <?php echo $hasil_perbaikan == 'berfungsi' ? 'checked' : ''; ?>>
                                        <label class="card-text" for="berfungsiDenganBaik">Berfungsi dengan baik</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="hasil_perbaikan"
                                            id="tidakBerfungsi" value="tidak"
                                            <?php echo $hasil_perbaikan == 'tidak' ? 'checked' : ''; ?>>
                                        <label class="card-text" for="tidakBerfungsi">Tidak Berfungsi</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="hasil_perbaikan"
                                            id="onProgress" value="progress"
                                            <?php echo $hasil_perbaikan == 'progress' ? 'checked' : ''; ?>>
                                        <label class="card-text" for="onProgress">On Progress</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="reportServiceSubmit" class="btn btn-primary">Report Service</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_proses_technician" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Proses Technician</h5>
                <button type="button" class="btn-close" id="btn-close_modal_proses_technician"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="assignTechnicianForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="status_id" name="status_id"
                        value="{{ $data['ticket']->status_id ?? '-' }}" />
                    <input type="hidden" id="category_id" name="category_id"
                        value="{{ $data['ticket']->category_id ?? '-' }}" />
                    <input type="hidden" id="proses_status_id" name="proses_status_id"
                        value="{{ $data['ticket']->state_proses ?? '-' }}" />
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
                    @if ($data['ticket']->state_proses != '88')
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

                    @if ($data['ticket']->status_id == 3 && $data['ticket']->category_id == 3 )
                    <div class="col-md-6">
                        <label for="certificate_no" class="form-label">Certificate Number</label>
                        <input type="text" class="form-control" id="certificate_no" name="certificate_no"
                            placeholder="Certificate Number">
                    </div>
                    @endif
                    @if ($data['ticket']->status_id == 3 && ($data['ticket']->category_id == 1 ||
                    $data['ticket']->category_id == 3 || $data['ticket']->category_id == 6))
                    <div class="col-md-6">
                        <label for="upload_pdf" class="form-label">Upload PDF</label>
                        <input type="file" class="form-control" id="upload_pdf" name="upload_pdf"
                            accept="application/pdf">
                    </div>
                    @endif
                    @if ($data['ticket']->status_id == 3 && $data['ticket']->category_id == 3 )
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
                    @endif
                </form>
            </div>
            <div class="modal-footer">
                @if ($data['ticket']->status_id == 2 || $data['ticket']->status_id == 5 || $data['ticket']->status_id ==
                8)
                <button type="button" id="ClarifyToSubmit" class="btn btn-secondary">Clarify</button>
                @endif
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="transferToSubmit" class="btn btn-danger">Transfer</button>
                <button type="button" id="prosesToSubmit" class="btn btn-primary">Proses</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_hold_technician" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hold Technician</h5>
                <button type="button" class="btn-close" id="btn-close_modal_hold_technician"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="holdTechnicianForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="hold" name="hold" value="hold" />
                    <input type="hidden" id="status_id_hold" name="status_id_hold"
                        value="{{ $data['ticket']->status_id ?? '-' }}" />
                    <div class="col-md-6">
                        <label for="nomorTiket" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTikethold" name="nomorTikethold"
                            placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_hold" name="date_tiket_hold"
                            placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket_hold" name="time_tiket_hold"
                            placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="severity_req" class="form-label">Severity Request</label>
                        <input type="text" class="form-control" id="severity_req_hold" name="severity_req_hold"
                            placeholder="Severity Request" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="assignTo" class="form-label">Request By</label>
                        <input type="text" class="form-control" id="requestBy_hold" name="requestBy_hold"
                            placeholder="Request By" readonly>
                    </div>
                    <hr>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Technician<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiTechnicianhold"
                                name="deskripsiTechnicianhold" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="holdToSubmit" class="btn btn-danger">Hold</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_hold_resume_technician" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Resume Technician</h5>
                <button type="button" class="btn-close" id="btn-close_modal_hold_resume_technician"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="holdResumeTechnicianForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="hold" name="hold" value="resume" />
                    <input type="hidden" id="status_id_hold" name="status_id_hold"
                        value="{{ $data['ticket']->status_id ?? '-' }}" />
                    <div class="col-md-6">
                        <label for="nomorTiket" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketholdresume" name="nomorTiketholdresume"
                            placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket_hold_resume" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_hold_resume"
                            name="date_tiket_hold_resume" placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket_hold_resume" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket_hold_resume"
                            name="time_tiket_hold_resume" placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="severity_req_hold_resume" class="form-label">Severity Request</label>
                        <input type="text" class="form-control" id="severity_req_hold_resume"
                            name="severity_req_hold_resume" placeholder="Severity Request" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="requestBy_hold_resume" class="form-label">Request By</label>
                        <input type="text" class="form-control" id="requestBy_hold_resume" name="requestBy_hold_resume"
                            placeholder="Request By" readonly>
                    </div>
                    <hr>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Technician<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiTechnicianholdresume"
                                name="deskripsiTechnicianholdresume" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="holdResumeToSubmit" class="btn btn-danger">Resume</button>
            </div>
        </div>
    </div>
</div>

@if ($data['ticket']->status_id == 7 || ($data['ticket']->status_id == 6 && count($found_service_report) > 0))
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
@endif
@endsection

@section('script')
@parent
<script src="{!! url('assets/vendor/lightgallery/js/lightgallery-all.min.js') !!}"></script>
<script src="{!! url('assets/vendor/owl-carousel/owl.carousel.js') !!}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/js/ion.rangeSlider.min.js"></script>

<script>
@if($data['ticket']-> status_id == 7 || ($data['ticket']-> status_id == 6 && count($found_service_report) > 0))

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
@endif

$("#transferToSubmit").hide();
$("#prosesToSubmit").show();
$("#ClarifyToSubmit").show();

document.addEventListener("DOMContentLoaded", function () {
    var checkbox_transfer = document.getElementById("checkbox_transfer");
    var transfer_to = document.getElementById("transfer_to");

    checkbox_transfer.addEventListener("change", function() {
        if (checkbox_transfer.checked) {
            $('#transfer_to').prop('disabled', false)
            $('#transfer_to').selectpicker('refresh');
            $("#transferToSubmit").show();
            $("#prosesToSubmit").hide();
            $("#ClarifyToSubmit").hide();
        } else {
            $('#transfer_to').prop('disabled', true)
            $('#transfer_to').selectpicker('refresh');
            $("#transferToSubmit").hide();
            $("#prosesToSubmit").show();
            $("#ClarifyToSubmit").show();
        }
    });
});

$(document).ready(function() {
    $("#progress").ionRangeSlider({
        min: 0,
        max: 100,
        grid: true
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

$('#btn_hold_technician').click(function() {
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
            $('#date_tiket_hold').val(formattedDate);
            $('#time_tiket_hold').val(formattedTime);
            $('#nomorTikethold').val(response.ticket['ticket_number']); //ticket
            $('#severity_req_hold').val(response.severity['name']); //ticket
            $('#requestBy_hold').val(response.employee[0]['nama_karyawan']);
            $('#modal_hold_technician').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#btn_hold_resume_technician').click(function() {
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
            $('#date_tiket_hold_resume').val(formattedDate);
            $('#time_tiket_hold_resume').val(formattedTime);
            $('#nomorTiketholdresume').val(response.ticket['ticket_number']); //ticket
            $('#severity_req_hold_resume').val(response.severity['name']); //ticket
            $('#requestBy_hold_resume').val(response.employee[0]['nama_karyawan']);
            $('#modal_hold_resume_technician').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#btn_service_technician').click(function() {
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
            // $('#penyebab_kerusakan_lainnya').val(response.service_report['penyebab_kerusakan_lainnya']);
            $('#modal_service_technician').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#prosesToSubmit').click(function() {
    var error = false;
    
    var categoryId = $('#category_id').val();
    var prosesStatusid = $('#proses_status_id').val();

    // Reset border
    $('#request_to_proc').css("border-color", "");

    // Validasi hanya jika category_id == 3
    if (categoryId == 3 && prosesStatusid != 18 && prosesStatusid != 2) {
        if ($('#request_to_proc').val().trim() === '') {
            error = true;
            $('#request_to_proc').css("border-color", "red");
        }
    }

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

$('#transferToSubmit').click(function() {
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
        url: "{{ route('mdc.ticket.technician.transfer', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                    text: "technician Transfer successfully!",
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
                    text: "There was an error Transfer the technician.",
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

$('#ClarifyToSubmit').click(function() {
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
        url: "{{ route('mdc.ticket.technician.clarify', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                    text: "technician Transfer successfully!",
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
                    text: "There was an error Transfer the technician.",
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

$('#reportServiceSubmit').click(function() {
    var error = false;
    $('#serviceTechnicianForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#serviceTechnicianForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#serviceTechnicianForm').find('.form-group .required .dropdown-toggle').css(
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
    $('#serviceTechnicianForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            $(this).css("border-color", "red");
            return false;
        } else {
            $(this).css("border-color", "");
        }
    });
    var form = $('#serviceTechnicianForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('mdc.ticket.technician.service', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                    text: "Service report successfully created!",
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
                    text: "There was an error to create service report.",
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

$('#holdToSubmit').click(function() {
    var error = false;
    $('#holdTechnicianForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#holdTechnicianForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdTechnicianForm').find('.form-group .required .dropdown-toggle').css("border-color",
                "red");
        });
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please complete this form!",
            confirmButtonText: "Close",
        });

        return false;
    }

    if (error == true) {
        $('#holdTechnicianForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdTechnicianForm').find('.form-group .required .dropdown-toggle').css("border-color",
                "red");
        });
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please complete this form!",
            confirmButtonText: "Close",
        });

        return false;
    }
    var form = $('#holdTechnicianForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('mdc.ticket.technician.hold', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_hold_technician').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "technician Hold successfully!",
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
                    text: "There was an error Hold the technician.",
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

$('#holdResumeToSubmit').click(function() {
    var error = false;
    $('#holdResumeTechnicianForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#holdResumeTechnicianForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdResumeTechnicianForm').find('.form-group .required .dropdown-toggle').css(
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

    var form = $('#holdResumeTechnicianForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('mdc.ticket.technician.hold', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_hold_resume_technician').modal('hide');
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

$('#btn_vendor_action').click(function() {
    Swal.fire({
        title: 'Send email verification service report to vendor?',
        icon: 'question',
        input: "text",
        inputPlaceholder: "vendor email...",
        inputAttributes: {
            "aria-label": "vendor email"
        },
        showCancelButton: true,
        confirmButtonText: 'Ok',
        showLoaderOnConfirm: true,
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: "{{ route('mdc.ticket.technician.vendor.action', $data['ticket']->id) }}",
                method: "POST",
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                data: {
                    email: result.value,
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

$('#requestProcSubmit').click(function() {
    var error = false;
    if ($('#input-ruang-proses').val() === '') {
        error = true;
        $('#input-ruang-proses').css("border-color", "red");
    } else {
        $('#input-ruang-proses').css("border-color", "");
    }

    if ($('#input-pengerjaan-proses').val() === '') {
        error = true;
        $('#input-pengerjaan-proses').css("border-color", "red");
    } else {
        $('#input-pengerjaan-proses').css("border-color", "");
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
        url: "{{ route('mdc.ticket.technician.create.lokasi')}}", // Generate the URL with the route helper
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
                    text: "Insert Detail successfully!",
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

$('#requestHasilProcKalSubmit').click(function() {
    var error = false;
    if ($('#input-hasilkalibrasi-proses').val() === '') {
        error = true;
        $('#input-hasilkalibrasi-proses').css("border-color", "red");
    } else {
        $('#input-hasilkalibrasi-proses').css("border-color", "");
    }

    if ($('#calibration_date').val() === '') {
        error = true;
        $('#calibration_date').css("border-color", "red");
    } else {
        $('#calibration_date').css("border-color", "");
    }

    if ($('#next_calibration_date').val() === '') {
        error = true;
        $('#next_calibration_date').css("border-color", "red");
    } else {
        $('#next_calibration_date').css("border-color", "");
    }

    $('#ProsesRequestDetailKalibrasiFormHasil').find('required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#ProsesRequestDetailKalibrasiFormHasil').find('required').each(function() {
            $(this).css("border-color", "red");
            $('#ProsesRequestDetailKalibrasiFormHasil').find('.required').css(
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

    var form = $('#ProsesRequestDetailKalibrasiFormHasil')[0];    
    var formData = new FormData(form);
    $.ajax({
        url: "{{ route('mdc.ticket.technician.update.sertifikat')}}", // Generate the URL with the route helper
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
                $('#hasildetailModal').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Insert Detail successfully!",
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

$('#requestHasilProcSubmit').click(function() {
    var error = false;
    if ($('#certificate_no').val() === '') {
        error = true;
        $('#certificate_no').css("border-color", "red");
    } else {
        $('#certificate_no').css("border-color", "");
    }
    
    $('#ProsesRequestDetailFormHasil').find('required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#ProsesRequestDetailFormHasil').find('required').each(function() {
            $(this).css("border-color", "red");
            $('#ProsesRequestDetailFormHasil').find('.required').css(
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
 
    var form = $('#ProsesRequestDetailFormHasil')[0];    
    var formData = new FormData(form);
    $.ajax({
        url: "{{ route('mdc.ticket.technician.upload.sertifikat')}}", // Generate the URL with the route helper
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
                $('#hasildetailModal').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Insert Detail successfully!",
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
