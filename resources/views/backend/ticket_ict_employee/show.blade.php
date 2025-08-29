@extends('backend.layout.app-master')
@section('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/css/ion.rangeSlider.min.css" rel="stylesheet">
<link href="{!! url('assets/vendor/lightgallery/css/lightgallery.min.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/owl-carousel/owl.carousel.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/fileinput/fileinput.min.css') !!}" rel="stylesheet">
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
use App\Models\HistoryTicketICT;
use App\Models\HRIS\MasterEmployee;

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
$ticketTo = $data['ticket']->assign_to ?? null;

// Retrieve the employee information if 'to' property is set
$employee = $ticketTo ? MasterEmployee::where('nik_karyawan', $ticketTo)->first() : null;
@endphp
<div class="page-titles d-flex justify-content-between align-items-center">
    <ol class="breadcrumb m-0 p-0">
        @can('access_ticket_ict_employee')
        <a href="{{ route('ticket.ict.employee.index') }}" class="btn btn-secondary btn-xs mdi mdi-arrow-left"> Back</a>
        @endcan
    </ol>
    @can('access_ticket_ict_employee')
    @if ($data['ticket']->status_id == 2 || $data['ticket']->status_id == 3 || $data['ticket']->status_id == 5 ||
    $data['ticket']->status_id == 8)
    @if ($data['ticket']->assign_to == auth()->user()->nik)
    <div class="d-flex">
        <button type="button" id="btn_proses_employee" class="btn btn-primary btn-xs me-2"
            data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('ticket.ict.employee.show.modal', $data['ticket']->id) }}">Proses</button>
        @if ($data['ticket']->status_id == 3)
        <button type="button" id="btn_hold_employee" class="btn btn-danger btn-xs me-2" data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('ticket.ict.employee.show.modal', $data['ticket']->id) }}">Hold</button>
        @endif
    </div>
    @endif
    @endif
    @if ($data['ticket']->status_id == 9)
    @if ($data['ticket']->assign_to == auth()->user()->nik)
    <div class="d-flex">
        <button type="button" id="btn_hold_resume_employee" class="btn btn-info btn-xs me-2"
            data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('ticket.ict.employee.show.modal', $data['ticket']->id) }}">Resume</button>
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
                                <p class="fs-13 font-w200 text-start" style="font-weight: bold;">
                                    {{ $data['ticket']->description }}
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            @if ($data['severity']->name == 'KRITIKAL')
                                <div class="col-lg-6 col-md-6 col-xxl-6 mb-3">
                                    <div class="media alert-danger p-3 rounded align-items-center">
                                        <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-danger"></span>
                                        <div class="media-body">
                                            <span class="fs-12 d-block mb-1 text-danger">Severity</span>
                                            <span class="fs-18 text-black">{{ $data['severity']->name }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-xxl-12">
                                    <div class="media alert-danger p-3 rounded align-items-center">
                                        <span class="mdi mdi-calendar-month-outline mdi-36px me-4 text-danger"></span>
                                        <div class="media-body">
                                            <span class="fs-12 d-block mb-1 text-danger">Date Set</span>
                                            <span class="fs-18 text-black">{{ $startTime }} - {{ $endTime }}</span>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($data['severity']->name == 'TINGGI')
                                <div class="col-lg-6 col-md-6 col-xxl-6 mb-3">
                                    <div class="media alert-secondary p-3 rounded align-items-center">
                                        <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-warning""></span>
                                        <div class=" media-body">
                                            <span class="fs-12 d-block mb-1 text-warning">Severity</span>
                                            <span class="fs-18 text-black">{{ $data['severity']->name }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-xxl-12">
                                    <div class="media alert-secondary p-3 rounded align-items-center">
                                        <span class="mdi mdi-calendar-month-outline mdi-36px me-4 text-secondary"></span>
                                        <div class="media-body">
                                            <span class="fs-12 d-block mb-1 text-secondary">Date Set</span>
                                            <span class="fs-18 text-black">{{ $startTime }} - {{ $endTime }}</span>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($data['severity']->name == 'NORMAL')
                                <div class="col-lg-6 col-md-6 col-xxl-6 mb-3">
                                    <div class="media alert-info p-3 rounded align-items-center">
                                        <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-info"></span>
                                        <div class="media-body">
                                            <span class="fs-12 d-block mb-1 text-info">Severity</span>
                                            <span class="fs-18 text-black">{{ $data['severity']->name }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-xxl-12">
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
                                <div class="col-lg-6 col-md-6 col-xxl-6 mb-3">
                                    <div class="media alert-primary p-3 rounded align-items-center">
                                        <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-primary"></span>
                                        <div class="media-body">
                                            <span class="fs-12 d-block mb-1 text-primary">Severity</span>
                                            <span class="fs-18 text-black">{{ $data['severity']->name }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-xxl-12">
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
                            <p class="mb-2 font-w100">Subcategory</p>
                            <h3 class="mb-0 fs-24 font-w600">{{ $data['subcategory']->name ?? '-' }}</h3>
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
                            <h3 class="mb-0 fs-24 font-w600">{{ $data['case']->name ?? '-' }}</h3>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="col-7 px-0 offset-5 mt-widget">
                            <canvas id="chart_widget_3" height="85"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="card overflow-hidden">
                    <div class="card-header border-0 pb-0">
                        <div>
                            <p class="mb-2 font-w100">Ticket Type</p>
                            <h3 class="mb-0 fs-24 font-w600">{{ $data['ticket']->ticket_type ?? '-' }}</h3>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="col-7 px-0 offset-5 mt-widget">
                            <canvas id="chart_widget_3" height="85"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            @if ($data['ticket']->request_form_id !=NULL)
            <div class="col-md-6 col-sm-6">
                <div class="card overflow-hidden">
                    <div class="card-header border-0 pb-0">
                        <div>
                            <p class="mb-2 font-w100">Request For</p>
                            <h3 class="mb-0 fs-24 font-w600">{{ ucwords($data['requestform']->request_for) ?? '-' }} 
                                @if ($data['requestform']->request_for_name != NULL)
                                    ({{ $data['requestform']->request_for_name ?? '-' }})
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
                                    @elseif ($status == 'On Progress' || $status == 'Clarify' || $status == 'Clarified')
                                    <div class="timeline-badge warning"></div>
                                    @elseif ($status == 'Assign' || $status == 'Re-Open' || $status == 'Request Extend')
                                    <div class="timeline-badge info"></div>
                                    @elseif ($status == 'Closed' || $status == 'Resolve')
                                    <div class="timeline-badge success"></div>
                                    @elseif ($status == 'Hold' || $status == 'Cancel' || $status == 'Rejected' || $status == 'Request Change to Development')
                                    <div class="timeline-badge danger"></div>
                                    @elseif ($status == 'Transfer')
                                    <div class="timeline-badge secondary"></div>
                                    @endif
                                    <a class="timeline-panel text-muted" href="javascript:void(0);">
                                        <span>
                                        {{ Carbon::parse($item->updated_at)
                                            ->setTimezone(env('APP_TIMEZONE'))
                                            ->format('d/m/Y H:i') }}
                                        </span>
                                        <h6 class="mb-0">{{ $item->subject_ticket ?? '-' }}, by <strong
                                                class="text-info">{{ User::where('id', $item->creator_id)->first()->name ?? $item->creator_name }}</strong>
                                        </h6>
                                        <p class="mb-0">{{ $item->description ?? '-' }}</p>
                                        @if (!empty($item->last_progress))
                                            @if ($item->last_progress < 50) 
                                            <h6>
                                                <span class="text-end">{{ $item->last_progress }}%</span>
                                            </h6>
                                            <div class="progress-bar bg-danger progress-animated"
                                                style="width: {{ $item->last_progress }}%; height:10px;" role="progressbar">
                                                <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                            </div>
                                            @elseif ($item->last_progress >= 50 && $item->last_progress < 80) 
                                            <h6>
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
                                        @php
                                            $historyImages = $data['attachment']->where('history_ticket_id', $item->id);
                                        @endphp

                                        @if ($historyImages->isNotEmpty())
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <div class="ms-5 sp4" id="lightgallery">
                                                        @foreach ($historyImages as $image)
                                                            <a href="data:image/{{$image->attachment_ext}};base64,{{ $image->attachment_img }}"
                                                                data-exthumbimage="data:image/{{$image->attachment_ext}};base64,{{ $image->attachment_img }}"
                                                                data-src="data:image/{{$image->attachment_ext}};base64,{{ $image->attachment_img }}"
                                                                class="mb-1 col-lg-4 col-xl-4 col-sm-4 col-6">
                                                                <img src="data:image/{{$image->attachment_ext}};base64,{{ $image->attachment_img }}"
                                                                    alt=""
                                                                    class="img-fluid rounded"
                                                                    width="200" height="200">
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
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
                @elseif ($status_ticket == 'Re-Open' || $status_ticket == 'Request Extend')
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
                @elseif ($status_ticket == 'Hold' || $status_ticket == 'Rejected' || $status_ticket == 'Request Change to Development')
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
                <div class="card overflow-hidden bg-image-2" >
                    <div class="card-header  border-0">
                        <div>
                            <p class="mb-2 font-w100">Requestor Name </p>
                            <h6 class="mb-0 fs-18 font-w600">{{ MasterEmployee::where('nik_karyawan', $data['ticket']->creator_id)->first()->nama_karyawan . '('.MasterEmployee::where('nik_karyawan', $data['ticket']->creator_id)->first()->nik_karyawan.') / ' . MasterEmployee::where('nik_karyawan', $data['ticket']->creator_id)->first()->department_name ?? '-' }} <br/ > {{ 'Mobile: ' . MasterEmployee::where('nik_karyawan', $data['ticket']->creator_id)->first()->mobile_number ?? '-' }}</h6>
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
        </div>
    </div>
</div>

<div id="modal_proses_employee" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Proses employee</h5>
                <button type="button" class="btn-close" id="btn-close_modal_proses_employee"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="assignemployeeForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="status_id" name="status_id"
                        value="{{ $data['ticket']->status_id ?? '-' }}" />
                    <input type="hidden" id="from_transfer" name="from_transfer"
                        value="{{ MasterEmployee::where('nik_karyawan', $data['ticket']->assign_to)->first()->nama_karyawan ?? '-' }}" />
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
                        <label for="requestByproses" class="form-label">Request By</label>
                        <input type="text" class="form-control" id="requestByproses" name="requestByproses"
                            placeholder="Request By" readonly>
                    </div>
                    <hr>
                    @if ($data['ticket']->status_id == 3)
                    @if ($data['ticket']->ticket_type == 'Non Development')
                    <div class="col-md-4" style="margin-top: 20px;">
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input type="checkbox" name="checkbox_change_to_development" class="form-check-input mt-0" id="checkbox_change_to_development">
                                <label for="checkbox_change_to_development" class="ms-2 fw-bold text-dark mt-2">Request Change to Development?</label>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-3" style="margin-top: 20px;">
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input type="checkbox" name="checkbox_request_extend" class="form-check-input mt-0" id="checkbox_request_extend">
                                <label for="checkbox_request_extend" class="ms-2 fw-bold text-dark mt-2">Request Extend?</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" style="margin-top: 20px;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="verify-sub-box">
                                <div class="file-loading">
                                    <input id="multiplefileupload" type="file" accept=".jpg,.png,.jpeg" name="attachment[]" multiple>
                                </div>
                            </div>
                            <strong>Attachment</strong>
                        </div>
                    </div>
                    <div class="container mt-5" id="progressSection">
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
                                @foreach($data['employee_ict'] as $row)
                                <option value="{{$row->nik_karyawan}}">{{ $row->nama_karyawan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6" style="margin-top: 23px;">
                        <strong>Attachment</strong>
                        <div class="verify-sub-box">
                            <div class="file-loading">
                                <input id="multiplefileupload" type="file" accept=".jpg,.png,.jpeg"
                                    name="attachment[]" multiple>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description employee<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiEmployee"
                                name="deskripsiEmployee" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                @if ($data['ticket']->status_id == 2 || $data['ticket']->status_id == 5 || $data['ticket']->status_id ==
                8)
                <button type="button" id="ClarifyToSubmit" class="btn btn-secondary">Clarify</button>
                @endif
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="transferToSubmit" class="btn btn-danger">Transfer</button>
                <button type="button" id="requestchangeToSubmit" class="btn btn-danger">Request Change to Development</button>
                <button type="button" id="extendToSubmit" class="btn btn-info">Request Extend</button>
                <button type="button" id="prosesToSubmit" class="btn btn-primary">Proses</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_hold_employee" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hold employee</h5>
                <button type="button" class="btn-close" id="btn-close_modal_hold_employee"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="holdemployeeForm" class="row g-3" method="POST" enctype="multipart/form-data">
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
                            <strong>Description employee<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiEmployeehold"
                                name="deskripsiEmployeehold" spellcheck="false"></textarea>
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

<div id="modal_hold_resume_employee" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Resume employee</h5>
                <button type="button" class="btn-close" id="btn-close_modal_hold_resume_employee"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="holdResumeemployeeForm" class="row g-3" method="POST" enctype="multipart/form-data">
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
                            <strong>Description employee<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiEmployeeholdresume"
                                name="deskripsiEmployeeholdresume" spellcheck="false"></textarea>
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
@endsection

@section('script')
@parent
<script src="{!! url('assets/vendor/lightgallery/js/lightgallery-all.min.js') !!}"></script>
<script src="{!! url('assets/vendor/owl-carousel/owl.carousel.js') !!}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/js/ion.rangeSlider.min.js"></script>
<script src="{!! url('assets/vendor/fileinput/fileinput.min.js') !!}"></script>

<script>
    $(document).ready(function() {
    $("#multiplefileupload").fileinput({
        'theme': 'fa',
        'uploadUrl': '#',
        showRemove: false,
        showUpload: false,
        showZoom: false,
        showCaption: false,
        browseClass: "btn btn-danger",
        browseLabel: "",
        browseIcon: "<i class='fa fa-plus'></i>",
        overwriteInitial: false,
        initialPreviewAsData: true,
        fileActionSettings: {
            showUpload: false,
            showZoom: false,
            removeIcon: "<i class='fa fa-times'></i>",
        },
        dropZoneEnabled: false
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    $("#transferToSubmit").hide();
    $("#requestchangeToSubmit").hide();
    $("#extendToSubmit").hide();
    $("#prosesToSubmit").show();
    $("#ClarifyToSubmit").show();

    var checkbox_transfer = document.getElementById("checkbox_transfer");
    var transfer_to = document.getElementById("transfer_to");
    var checkbox_change_to_development = document.getElementById("checkbox_change_to_development");
    var checkbox_request_extend = document.getElementById("checkbox_request_extend");

    if (checkbox_transfer) {
        checkbox_transfer.addEventListener("change", function() {
            if (checkbox_transfer.checked) {
                $('#transfer_to').prop('disabled', false);
                $('#transfer_to').selectpicker('refresh');
                $("#transferToSubmit").show();
                $("#prosesToSubmit").hide();
                $("#ClarifyToSubmit").hide();
            } else {
                $('#transfer_to').prop('disabled', true);
                $('#transfer_to').selectpicker('refresh');
                $("#transferToSubmit").hide();
                $("#prosesToSubmit").show();
                $("#ClarifyToSubmit").show();
            }
        });
    }

    if (checkbox_change_to_development) {
        checkbox_change_to_development.addEventListener("change", function() {
            if (checkbox_change_to_development.checked) {
                $("#checkbox_request_extend").prop('disabled', true);
                $("#requestchangeToSubmit").show();
                $("#prosesToSubmit").hide();
                $("#progressSection").hide();
            } else {
                $("#checkbox_request_extend").prop('disabled', false);
                $("#requestchangeToSubmit").hide();
                $("#prosesToSubmit").show();
                $("#progressSection").show();
            }
        });
    }

    if (checkbox_request_extend) {
        checkbox_request_extend.addEventListener("change", function() {
            if (checkbox_request_extend.checked) {
                $("#checkbox_change_to_development").prop('disabled', true);
                $("#extendToSubmit").show();
                $("#prosesToSubmit").hide();
                $("#progressSection").hide();
            } else {
                $("#checkbox_change_to_development").prop('disabled', false);
                $("#extendToSubmit").hide();
                $("#prosesToSubmit").show();
                $("#progressSection").show();
            }
        });
    }
});

$(document).ready(function() {
    $("#progress").ionRangeSlider({
        min: 0,
        max: 100,
        grid: true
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

$('#btn_proses_employee').click(function() {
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
            $('#requestByproses').val(response.employee[0]['nama_karyawan']);
            $('#modal_proses_employee').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#btn_hold_employee').click(function() {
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
            $('#modal_hold_employee').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#btn_hold_resume_employee').click(function() {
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
            $('#modal_hold_resume_employee').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#prosesToSubmit').click(function() {
    var error = false;
    $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#assignemployeeForm').find('.form-group .required .dropdown-toggle').css("border-color",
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
    var form = $('#assignemployeeForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('ticket.ict.employee.proses', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_proses_employee').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Employee proses successfully!",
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
                    text: "There was an error proses the employee.",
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
    $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#assignemployeeForm').find('.form-group .required .dropdown-toggle').css("border-color",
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
    var form = $('#assignemployeeForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('ticket.ict.employee.transfer', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_proses_employee').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Employee transfer successfully!",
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
                    text: "There was an error Transfer the employee.",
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
    $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#assignemployeeForm').find('.form-group .required .dropdown-toggle').css("border-color",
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

    var form = $('#assignemployeeForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('ticket.ict.employee.clarify', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_proses_employee').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Employee clarify successfully!",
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
                    text: "There was an error Clarifying the ticket.",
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
    $('#holdemployeeForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#holdemployeeForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdemployeeForm').find('.form-group .required .dropdown-toggle').css("border-color",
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

    var form = $('#holdemployeeForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('ticket.ict.employee.hold', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_hold_employee').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Employee hold successfully!",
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
                    text: "There was an error Hold the employee.",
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

$('#requestchangeToSubmit').click(function() {
    var error = false;
    $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#assignemployeeForm').find('.form-group .required .dropdown-toggle').css("border-color",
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

    var form = $('#assignemployeeForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('ticket.ict.employee.request.change', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_proses_employee').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Change request to development successful!",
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
                    text: "There was an error creating the change request.",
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

$('#extendToSubmit').click(function() {
    var error = false;
    $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#assignemployeeForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#assignemployeeForm').find('.form-group .required .dropdown-toggle').css("border-color",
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

    var form = $('#assignemployeeForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('ticket.ict.employee.extend', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_proses_employee').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Request extend ticket successful!",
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
                    text: "There was an error extending the ticket.",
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
    $('#holdResumeemployeeForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#holdResumeemployeeForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdResumeemployeeForm').find('.form-group .required .dropdown-toggle').css(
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

    var form = $('#holdResumeemployeeForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData
    console.log(formData);
    $.ajax({
        url: "{{ route('ticket.ict.employee.hold', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_hold_resume_employee').modal('hide');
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