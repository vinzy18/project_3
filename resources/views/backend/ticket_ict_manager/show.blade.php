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
        @can('access_ticket_ict_manager')
        <a href="{{ route('ticket.ict.manager.index') }}" class="btn btn-secondary btn-xs mdi mdi-arrow-left"> Back</a>
        @endcan
    </ol>
    @can('access_ticket_ict_manager')
    @if ($status_ticket == 'Waiting' || $status_ticket == 'Clarified')
    <div class="d-flex">
        <button type="button" id="btn_assign_manager" class="btn btn-primary btn-xs me-2"
            data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('ticket.ict.manager.show.modal', $data['ticket']->id) }}">Assign</button>
        <button type="button" id="btn_reject_manager" class="btn btn-danger btn-xs me-2" data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('ticket.ict.manager.reject.modal', $data['ticket']->id) }}">Reject</button>
        <button type="button" id="btn_clarify_manager" class="btn btn-secondary btn-xs" data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('ticket.ict.manager.show.modal', $data['ticket']->id) }}">Clarify</button>
    </div>
    @elseif ($status_ticket == 'Transfer')
    <div class="d-flex">
        <button type="button" id="btn_transfer_approve" class="btn btn-info btn-xs me-2"
            data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('ticket.ict.manager.show.modal', $data['ticket']->id) }}">Approve Transfer</button>
        <button type="button" id="btn_reject_manager" class="btn btn-danger btn-xs" data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('ticket.ict.manager.reject.modal', $data['ticket']->id) }}">Reject Transfer</button>
    </div>
    @elseif ($status_ticket == 'Assign' || $status_ticket == 'On Progress' || $status_ticket == 'Hold')
    <div class="d-flex">
        <button type="button" id="btn_reassign_manager" class="btn btn-info btn-xs me-2"
            data-id="{{ $data['ticket']->id }}"
            data-url="{{ route('ticket.ict.manager.show.modal', $data['ticket']->id) }}">Re-Assign</button>
    </div>
    @elseif ($status_ticket == 'Request Change to Development')
        <div class="d-flex">
            <button type="button" id="btn_change_request_approve" class="btn btn-info btn-xs me-2" data-id="{{ $data['ticket']->id }}" data-url="{{ route('ticket.ict.manager.show.modal', $data['ticket']->id) }}" >Approve Change Request</button>
        </div>
    @elseif ($status_ticket == 'Request Extend')
        <div class="d-flex">
            <button type="button" id="btn_extend_approve" class="btn btn-info btn-xs me-2" data-id="{{ $data['ticket']->id }}" data-url="{{ route('ticket.ict.manager.show.modal', $data['ticket']->id) }}" >Approve Extend</button>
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
                            <canvas id="chart_widget_3" height="85"></canvas>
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
                                                ->format('d/m/Y H:i') }}</span>
                                        <h6 class="mb-0">{{ $item->subject_ticket ?? '-' }}, by <strong
                                                class="text-info">{{ User::where('id', $item->creator_id)->first()->name ?? $item->creator_name }}</strong>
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
                                    <div class="progress-bar progress-animated bg-light"
                                        style="width: {{$data['ticket']->progress}}%"></div>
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
                <div class="card overflow-hidden bg-image-2">
                    <div class="card-header  border-0">
                        <div>
                            <p class="mb-2 font-w100">Requestor Name </p>
                            <h6 class="mb-0 fs-18 font-w600">
                                {{ MasterEmployee::where('nik_karyawan', $data['ticket']->creator_id)->first()->nama_karyawan . '('.MasterEmployee::where('nik_karyawan', $data['ticket']->creator_id)->first()->nik_karyawan.') / ' . MasterEmployee::where('nik_karyawan', $data['ticket']->creator_id)->first()->department_name ?? '-' }}
                                <br />
                                {{ 'Mobile: ' . MasterEmployee::where('nik_karyawan', $data['ticket']->creator_id)->first()->mobile_number ?? '-' }}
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
        </div>
    </div>
</div>


<div id="modal_assign_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_assign_manager"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="col-md-4">
                <fieldset id="btnTfGroup">
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                        <label class="btn">
                            <input type="radio" name="ticket_type" value='Non Development' id="btn_non"
                                autocomplete="off" checked> Non Development
                        </label>
                        <label class="btn">
                            <input type="radio" name="ticket_type" value='Development' id="btn_dev" autocomplete="off"
                                class="enable_tb"> Development
                        </label>
                    </div>
                </fieldset>
            </div>
            <div class="modal-body">
                <form id="assignManagerForm" class="row g-3"
                    action="{{ route('ticket.ict.manager.assign', $data['ticket']->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiket" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiket" name="nomorTiket"
                            placeholder="Ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket" name="date_tiket"
                            placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket" name="time_tiket"
                            placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="severity_req" class="form-label">Severity Request</label>
                        <input type="text" class="form-control" id="severity_req" name="severity_req"
                            placeholder="Severity Request" readonly>
                    </div>
                    <div class="col-md-6">
                        <label><strong>Severity Approve <span class="text-danger">*</span></strong></label>
                        <select id="severity_approve" name="severity_approve" class="form-control required"
                            placeholder="Please Select">
                            <option value="" selected>Select Severity</option>
                            @foreach($data['severity_approve'] as $row)
                            <option value="{{$row->id}}">{{ $row->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="requestBy" class="form-label">Request By</label>
                        <input type="text" class="form-control" id="requestBy" name="requestBy" placeholder="Request By"
                            readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="assignTo" class="form-label"><strong>Assign To <span
                                    class="text-danger">*</span></strong></label>
                        <select id="assignTo" name="assignTo" class="form-control required" placeholder="Please Select">
                            <option value="" selected>Select Assign To</option>
                            @foreach($data['employee_ict'] as $row)
                            <option value="{{$row->nik_karyawan}}">{{ $row->nama_karyawan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-xs-12">
                        <div class="form-group">
                            <label><strong>Category <span class="text-danger">*</span></strong></label>
                            <select id="category_id" name="category_id" class="form-control required"
                                placeholder="Please Select">
                                <option value="" selected>{{$data['category']['name']}}</option>
                                @foreach($data['category_ict'] as $row)
                                <option value="{{$row->id}}">{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-xs-12">
                        <div class="form-group">
                            <label><strong>Subcategory <span class="text-danger">*</span></strong></label>
                            <select id="subcategory_form" name="subcategory_form" class="form-control required"
                                placeholder="Please Select">
                                <option value="" selected>{{$data['subcategory']['name']}}</option>
                                @foreach($data['subcategory_ict'] as $row)
                                <option value="{{$row->id}}">{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-xs-12">
                        <div class="form-group">
                            <label><strong>Case <span class="text-danger">*</span></strong></label>
                            <select id="case_ict" name="case_ict" class="form-control required"
                                placeholder="Please Select">
                                <option value="" selected>Select Case</option>
                                @foreach($data['case_ict'] as $row)
                                <option value="{{$row->id}}">{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-xs-12" id="start-ticket">
                        <label for="start_ticket" class="form-label">Start Ticket</label>
                        <input type="text" class="form-control" id="start_ticket" name="start_ticket" placeholder="Start Ticket" readonly>
                    </div>
                    <div class="col-md-6 col-xs-12" id="end-ticket">
                        <label for="end_ticket" class="form-label">End Ticket</label>
                        <input type="date" class="form-control" id="end_ticket" name="end_ticket" placeholder="End Ticket">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Manager<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManager"
                                name="deskripsiManager" spellcheck="false"></textarea>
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

<div id="modal_reassign_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Re-assign Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_reassign_manager"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="col-md-4">
                <fieldset id="btnTfGroup">
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                        <label class="btn">
                            <input type="radio" name="ticket_type_reassign" value='Non Development'
                                id="btn_non_reassign" autocomplete="off" checked> Non Development
                        </label>
                        <label class="btn">
                            <input type="radio" name="ticket_type_reassign" value='Development' id="btn_dev_reassign"
                                autocomplete="off" class="enable_tb"> Development
                        </label>
                    </div>
                </fieldset>
            </div>
            <div class="modal-body">
                <form id="reassignManagerForm" class="row g-3"
                    action="{{ route('ticket.ict.manager.reassign', $data['ticket']->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiketreassign" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketreassign" name="nomorTiketreassign"
                            placeholder="Ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket_reassign" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_reassign" name="date_tiket_reassign"
                            placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket_reassign" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket_reassign" name="time_tiket_reassign"
                            placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6" id="form_severity_req">
                        <label for="severity_req_reassign" class="form-label">Severity Request</label>
                        <input type="text" class="form-control" id="severity_req_reassign" name="severity_req_reassign"
                            placeholder="Severity Request" readonly>
                    </div>
                    <div class="col-md-6">
                        <label><strong>Severity Approve <span class="text-danger">*</span></strong></label>
                        <select id="severity_approve_reassign" name="severity_approve_reassign"
                            class="form-control required" placeholder="Please Select"
                            {{ $data['ticket']->ict_severity_id ? : '' }}>
                            <option value="" selected>Select Severity</option>
                            @foreach($data['severity_approve_reassign'] as $row)
                            <option value="{{ $row->id }}"
                                {{ $row->id == $data['ticket']->ict_severity_id ? 'selected' : '' }}>
                                {{ $row->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="requestByreassign" class="form-label">Request By</label>
                        <input type="text" class="form-control" id="requestByreassign" name="requestByreassign"
                            placeholder="Request By" readonly>
                    </div>
                    <div class="col-md-6">
                        <label><strong>Re-assign To <span class="text-danger">*</span></strong></label>
                        <select id="reassignTo" name="reassignTo" class="form-control required"
                            placeholder="Please Select">
                            <option value="" selected>Select Re-assign To</option>
                            @foreach($data['employee_ict'] as $row)
                            <option value="{{$row->nik_karyawan}}">{{ $row->nama_karyawan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="category_form_reassign" class="form-label">Category</label>
                        <input type="text" class="form-control" id="category_form_reassign" name="category_form_reassign"
                            placeholder="Category" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="subcategory_form_reassign" class="form-label">Subcategory</label>
                        <input type="text" class="form-control" id="subcategory_form_reassign" name="subcategory_form_reassign"
                            placeholder="Subcategory" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="case_ict_reassign" class="form-label">Case</label>
                        <input type="text" class="form-control" id="case_ict_reassign" name="case_ict_reassign"
                            readonly>
                    </div>
                    <div class="col-md-4 col-xs-12" id="start-ticket-reassign">
                        <label for="start_ticket_reassign" class="form-label">Start Ticket</label>
                        <input type="text" class="form-control" id="start_ticket_reassign" name="start_ticket_reassign" placeholder="Start Ticket" readonly>
                    </div>
                    <div class="col-md-4 col-xs-12" id="end-ticket-reassign">
                        <label for="end_ticket_reassign" class="form-label">End Ticket</label>
                        <input type="date" class="form-control" id="end_ticket_reassign" name="end_ticket_reassign" placeholder="End Ticket">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Manager<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManagerreassign"
                                name="deskripsiManagerreassign" spellcheck="false"></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <input type="hidden" class="form-control" id="progress" name="progress">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="reassignToSubmit" class="btn btn-primary">Re-Assign</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_reject_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_reject_manager"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rejectManagerForm" class="row g-3"
                    action="{{ route('ticket.ict.manager.reject', $data['ticket']->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiket" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketReject" name="nomorTiketReject"
                            placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket_reject" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_reject" name="date_tiket_reject"
                            placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket_reject" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket_reject" name="time_tiket_reject"
                            placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="severity_req_reject" class="form-label">Severity Request</label>
                        <input type="text" class="form-control" id="severity_req_reject" name="severity_req_reject"
                            placeholder="Severity Request" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="requestBy_reject" class="form-label">Request By</label>
                        <input type="text" class="form-control" id="requestBy_reject" name="requestBy_reject"
                            placeholder="Request By" readonly>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Manager Reject<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManagerReject"
                                name="deskripsiManagerReject" spellcheck="false"></textarea>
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

<div id="modal_transfer_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve Transfer Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_transfer_manager"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="transferManagerForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiketTransfer" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketTransfer" name="nomorTiketTransfer"
                            placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket_transfer" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_transfer" name="date_tiket_transfer"
                            placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="time_tiket_transfer" class="form-label">Time Tiket</label>
                        <input type="time" class="form-control" id="time_tiket_transfer" name="time_tiket_transfer"
                            placeholder="Time Tiket" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="requestBy_transfer" class="form-label">Request Transfer By</label>
                        <input type="text" class="form-control" id="requestBy_transfer" name="requestBy_transfer"
                            placeholder="Request By" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="requestTo_transfer" class="form-label">Request Transfer to</label>
                        <input type="text" class="form-control" id="requestTo_transfer" name="requestTo_transfer"
                            placeholder="Request To" readonly>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Manager Approve<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManagerTransfer"
                                name="deskripsiManagerTransfer" spellcheck="false"></textarea>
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

<div id="modal_change_request_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve Change to Development Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_change_request_manager"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="col-md-4">
                        <fieldset id="btnTfGroup">
                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                <label class="btn">
                                    <input type="radio" name="ticket_type_change_request" value='Development' id="btn_dev_change_request" autocomplete="off"
                                        class="enable_tb" checked> Development
                                </label>
                            </div>
                        </fieldset>
                    </div>
            <div class="modal-body">
                <form id="changerequestManagerForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiketchangerequest" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketchangerequest" name="nomorTiketchangerequest"
                            placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket_change_request" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_change_request" name="date_tiket_change_request"
                            placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-4 col-xs-12" id="start-ticket">
                        <label for="start_ticket_change_request" class="form-label">Start Ticket</label>
                        <input type="text" class="form-control" id="start_ticket_change_request" name="start_ticket_change_request" placeholder="Start Ticket" readonly>
                    </div>
                    <div class="col-md-4 col-xs-12" id="end-ticket">
                        <label for="end_ticket_change_request" class="form-label">End Ticket</label>
                        <input type="date" class="form-control required" id="end_ticket_change_request" name="end_ticket_change_request" placeholder="End Ticket">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Employee Change Request</strong>
                            <textarea class="form-control" rows="8" id="deskripsiEmployeechangerequest"
                                name="deskripsiEmployeechangerequest" spellcheck="false" readonly></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Manager Approve<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManagerchangerequest"
                                name="deskripsiManagerchangerequest" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="approvechangerequest" class="btn btn-info">Approve Change to Development</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_extend_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve Extend Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_extend_manager"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="extendManagerForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiketextend" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketextend" name="nomorTiketextend"
                            placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="date_tiket_extend" class="form-label">Date Tiket</label>
                        <input type="date" class="form-control" id="date_tiket_extend" name="date_tiket_extend"
                            placeholder="Date Tiket" readonly>
                    </div>
                    <div class="col-md-4 col-xs-12" id="start-ticket">
                        <label for="start_ticket_extend" class="form-label">Start Ticket</label>
                        <input type="text" class="form-control" id="start_ticket_extend" name="start_ticket_extend" placeholder="Start Ticket" readonly>
                    </div>
                    <div class="col-md-4 col-xs-12" id="end-ticket">
                        <label for="end_ticket_extend" class="form-label">End Ticket</label>
                        <input type="date" class="form-control required" id="end_ticket_extend" name="end_ticket_extend" placeholder="End Ticket">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Employee Change Request</strong>
                            <textarea class="form-control" rows="8" id="deskripsiEmployeeextend"
                                name="deskripsiEmployeeextend" spellcheck="false" readonly></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Manager Approve<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManagerextend"
                                name="deskripsiManagerextend" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="approveextend" class="btn btn-info">Approve Extend Ticket</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_clarify_manager" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Clarify Manager</h5>
                <button type="button" class="btn-close" id="btn-close_modal_clarify_manager"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="clarifyManagerForm" class="row g-3" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <label for="nomorTiketclarify" class="form-label">Nomor Tiket</label>
                        <input type="text" class="form-control" id="nomorTiketclarify" name="nomorTiketclarify"
                            placeholder="Enter ticket number" readonly>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Tiket</strong>
                            <textarea class="form-control" rows="8" id="deskripsiTiketclarify"
                                name="deskripsiTiketclarify" spellcheck="false" readonly></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Description Clarify<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiManagerclarify"
                                name="deskripsiManagerclarify" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="clarifytiket" class="btn btn-info">Clarify</button>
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



$('#btn_assign_manager').click(function() {
    var url = $(this).data('url');
    $.ajax({
        url: url,
        method: 'GET',
        success: function(response) {
            var createdAt = response.ticket['created_at'];
            var date = new Date(createdAt);
            var formattedDate = date.toISOString().split('T')[0];
            var formattedTime = date.toTimeString().split(':')[0] + ':' + date.toTimeString().split(
                ':')[1]; // HH:MM

            var startTicket = new Date();
            var formattedStartDate = startTicket.toISOString().split('T')[0];
            var formattedStartTime = startTicket.toTimeString().split(':')[0] + ':' + startTicket
                .toTimeString().split(':')[1];

                $('#date_tiket').val(formattedDate);
                $('#time_tiket').val(formattedTime);
                $('#nomorTiket').val(response.ticket['ticket_number']);
                $('#category_id').val(response.category['id']);
                $('#subcategory_form').val(response.subcategory['id']);
                $('#severity_req').val(response.severity['name']);
                $('#requestBy').val(response.employee[0]['nama_karyawan']);
                $('#start_ticket').val(formattedStartDate + ' ' + formattedStartTime);
                $('#modal_assign_manager').modal('show');

                $('#start-ticket, #end-ticket').hide(); // Hide initially

            // Set the default ticket type to 'Non Development'
            $('#btn_non').prop('checked', true).trigger('change');

            let subcategory = response.subcategory['id'];
            let category = response.category['id'];
            
            if (category) {
                $.ajax({
                    url: "{{ route('ticket.ict.user.get.subcategory') }}",
                    type: 'POST',
                    headers: {
                        'x-csrf-token': '{{ csrf_token() }}',
                    },
                    dataType: "json",
                    cache: false,
                    data: {
                        category_id: category // Make sure the name matches what the controller expects
                    },
                    beforeSend: function() {
                        console.log('Fetching Subcategory for category:', category);
                        LoadingOverlay.show();
                    },
                    success: function(data) {
                        LoadingOverlay.hide();
                        console.log('Subcategory Loaded:', data);
                        
                       
                        if (data.length > 0) {
                            let options = '';
                            for (let i = 0; i < data.length; i++) {
                                options += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                            }
                            $('#subcategory_form').html(options).selectpicker('refresh');
                            $('#subcategory_form').addClass('required');
                        } else {
                            $('#subcategory_form').val('').selectpicker('refresh').removeClass('required');
                        }
                    },
                    error: function(xhr, status, error) {
                        LoadingOverlay.hide();
                        console.error('AJAX Error:', status, error, xhr.responseText);
                    }
                });
            }

            if (subcategory) {
                $.ajax({
                    url: "{{ route('ticket.ict.manager.get.cases') }}",
                    type: 'POST',
                    headers: {
                        'x-csrf-token': '{{ csrf_token() }}',
                    },
                    dataType: "json",
                    cache: false,
                    data: {
                        subcategory_form: subcategory // Make sure the name matches what the controller expects
                    },
                    beforeSend: function() {
                        console.log('Fetching cases for subcategory:', subcategory);
                        LoadingOverlay.show();
                    },
                    success: function(data) {
                        LoadingOverlay.hide();
                        console.log('Cases Loaded:', data);
                        
                        $('#case_ict').html('').selectpicker('refresh');
                        if (data.length > 0) {
                            let options = '';
                            for (let i = 0; i < data.length; i++) {
                                options += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                            }
                            $('#case_ict').html(options).selectpicker('refresh');
                            $('#case_ict').addClass('required');
                        } else {
                            $('#case_ict').val('').selectpicker('refresh').removeClass('required');
                        }
                    },
                    error: function(xhr, status, error) {
                        LoadingOverlay.hide();
                        console.error('AJAX Error:', status, error, xhr.responseText);
                    }
                });
            }
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
    });
});

$('#category_id').change(function() {
    let categoryId = $(this).val();

    // Clear the subcategory and case dropdowns immediately when the category changes
    $('#subcategory_form').html('<option value="" selected>Select Subcategory</option>').selectpicker('refresh');
    $('#case_ict').html('<option value="" selected>Select Case</option>').selectpicker('refresh');

    if (categoryId) {
        $.ajax({
            url: "{{ route('ticket.ict.user.get.subcategory') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            data: {
                category_id: categoryId // Pass the selected category ID
            },
            beforeSend: function() {
                console.log('Fetching subcategories for category:', categoryId);
                LoadingOverlay.show();  // Show loading overlay
            },
            success: function(data) {
                LoadingOverlay.hide();  // Hide loading overlay
                console.log('Subcategories Loaded:', data);
                
                $('#subcategory_form').html('<option value="" selected>Select Subcategory</option>').selectpicker('refresh');
                
                if (data.length > 0) {
                    let options = '';
                    for (let i = 0; i < data.length; i++) {
                        options += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                    }
                    $('#subcategory_form').html(options).selectpicker('refresh');
                    $('#subcategory_form').addClass('required');
                } else {
                    $('#subcategory_form').val('').selectpicker('refresh').removeClass('required');
                }
            },
            error: function(xhr, status, error) {
                LoadingOverlay.hide();  // Hide loading overlay even if there is an error
                console.error('AJAX Error:', status, error, xhr.responseText);
            }
        });
    } else {
        // If no category is selected, reset the subcategory and case options
        $('#subcategory_form').html('<option value="" selected>Select Subcategory</option>').selectpicker('refresh');
        $('#case_ict').html('<option value="" selected>Select Case</option>').selectpicker('refresh');
    }
});

$('#subcategory_form').change(function() {
    let subcategoryId = $(this).val();

    if (subcategoryId) {
        $.ajax({
            url: "{{ route('ticket.ict.manager.get.cases') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            data: {
                subcategory_form: subcategoryId // Pass the selected subcategory ID
            },
            beforeSend: function() {
                console.log('Fetching cases for subcategory:', subcategoryId);
                LoadingOverlay.show();
            },
            success: function(data) {
                LoadingOverlay.hide();
                console.log('Cases Loaded:', data);
                
                $('#case_ict').html('<option value="" selected>Select Case</option>').selectpicker('refresh');
                if (data.length > 0) {
                    let options = '';
                    for (let i = 0; i < data.length; i++) {
                        options += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                    }
                    $('#case_ict').html(options).selectpicker('refresh');
                    $('#case_ict').addClass('required');
                } else {
                    $('#case_ict').val('').selectpicker('refresh').removeClass('required');
                }
            },
            error: function(xhr, status, error) {
                LoadingOverlay.hide();
                console.error('AJAX Error:', status, error, xhr.responseText);
            }
        });
    } else {
        // Reset cases when subcategory is cleared
        $('#case_ict').html('<option value="" selected>Select Case</option>').selectpicker('refresh');
    }
});

    $('#btn_dev').on('change', function() {
        if ($(this).is(':checked')) {
            $('#start-ticket, #end-ticket').show();
        }
    });

    $('#btn_non').on('change', function() {
        if ($(this).is(':checked')) {
            $('#start-ticket, #end-ticket').hide();
        }
    });

$('#modal_assign_manager').on('hidden.bs.modal', function() {
    $(this).find('form').trigger('reset');
    $('#btn_non').prop('checked', true).trigger('change');
});

    $('#btn_reassign_manager').click(function(){
        // Fetch data and populate modal fields
        var url = $(this).data('url');
        $.ajax({
            url: url, // Change this to your actual endpoint
            method: 'GET',
            success: function(response) {
                console.log(response);
                // Parse the date string into a Date object
                var date = new Date();
                var formattedDate = date.toISOString().split('T')[0];
                var formattedTime = date.toTimeString().split(':')[0] + ':' + date.toTimeString().split(':')[1]; // HH:MM

                var startTicket = new Date();
                var formattedStartDate = startTicket.toISOString().split('T')[0];
                var formattedStartTime = startTicket.toTimeString().split(':')[0] + ':' + startTicket.toTimeString().split(':')[1];

                $('#date_tiket_reassign').val(formattedDate);
                $('#time_tiket_reassign').val(formattedTime);
                $('#severity_req_reassign').val(response.severity['name']);
                $('#category_form_reassign').val(response.category['name']);
                $('#subcategory_form_reassign').val(response.subcategory['name']);
                $('#case_ict_reassign').val(response.case_reassign['name']);
                $('#nomorTiketreassign').val(response.ticket['ticket_number']);
                $('#requestByreassign').val(response.employee[0]['nama_karyawan']);
                $('#start_ticket_reassign').val(formattedStartDate + ' ' + formattedStartTime);
                $('#modal_reassign_manager').modal('show');


                $('#start-ticket-reassign, #end-ticket-reassign').hide();

            $('#btn_non_reassign').prop('checked', true).trigger('change');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });
});

    $('#btn_dev_reassign').on('change', function() {
        if ($(this).is(':checked')) {
            $('#start-ticket-reassign, #end-ticket-reassign').show();
        }
    });

    $('#btn_non_reassign').on('change', function() {
        if ($(this).is(':checked')) {
            $('#start-ticket-reassign, #end-ticket-reassign').hide();
        }
    });

$('#modal_reassign_manager').on('hidden.bs.modal', function() {
    $(this).find('form').trigger('reset');
    $('#btn_non_reassign').prop('checked', true).trigger('change'); // Reset to Non-Development
});

$('#btn_transfer_approve').click(function() {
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
            $('#modal_transfer_manager').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#btn_change_request_approve').click(function() {
    // Fetch data and populate modal fields
    var url = $(this).data('url');
    $.ajax({
        url: url, // Change this to your actual endpoint
        method: 'GET',
        success: function(response) {

            var createdAt = response.ticket['created_at'];
            var date = new Date(createdAt);
            var formattedDate = date.toISOString().split('T')[0];
            var formattedTime = date.toTimeString().split(':')[0] + ':' + date.toTimeString().split(
                ':')[1]; // HH:MM

            var startTicket = new Date();
            var formattedStartDate = startTicket.toISOString().split('T')[0];
            var formattedStartTime = startTicket.toTimeString().split(':')[0] + ':' + startTicket
                .toTimeString().split(':')[1];
            // Set the formatted date and time into the input fields
            $('#date_tiket_change_request').val(formattedDate);
            $('#nomorTiketchangerequest').val(response.ticket['ticket_number']);
            $('#start_ticket_change_request').val(formattedStartDate + ' ' + formattedStartTime);
            $('#deskripsiEmployeechangerequest').val(response.history_ticket['description']);
            $('#modal_change_request_manager').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#btn_clarify_manager').click(function() {
    // Fetch data and populate modal fields
    var url = $(this).data('url');
    $.ajax({
        url: url, // Change this to your actual endpoint
        method: 'GET',
        success: function(response) {

            var createdAt = response.ticket['created_at'];
            var date = new Date(createdAt);
            var formattedDate = date.toISOString().split('T')[0];
            var formattedTime = date.toTimeString().split(':')[0] + ':' + date.toTimeString().split(
                ':')[1]; // HH:MM

            var startTicket = new Date();
            var formattedStartDate = startTicket.toISOString().split('T')[0];
            var formattedStartTime = startTicket.toTimeString().split(':')[0] + ':' + startTicket
                .toTimeString().split(':')[1];
            // Set the formatted date and time into the input fields
            $('#nomorTiketclarify').val(response.ticket['ticket_number']);
            $('#deskripsiTiketclarify').val(response.history_ticket['description']);
            $('#modal_clarify_manager').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#btn_extend_approve').click(function() {
    // Fetch data and populate modal fields
    var url = $(this).data('url');
    $.ajax({
        url: url, // Change this to your actual endpoint
        method: 'GET',
        success: function(response) {

            var createdAt = response.ticket['created_at'];
            var date = new Date(createdAt);
            var formattedDate = date.toISOString().split('T')[0];
            var formattedTime = date.toTimeString().split(':')[0] + ':' + date.toTimeString().split(
                ':')[1]; // HH:MM

            var startTicket = new Date();
            var formattedStartDate = startTicket.toISOString().split('T')[0];
            var formattedStartTime = startTicket.toTimeString().split(':')[0] + ':' + startTicket
                .toTimeString().split(':')[1];
            // Set the formatted date and time into the input fields
            $('#date_tiket_extend').val(formattedDate);
            $('#nomorTiketextend').val(response.ticket['ticket_number']);
            $('#start_ticket_extend').val(formattedStartDate + ' ' + formattedStartTime);
            $('#deskripsiEmployeeextend').val(response.history_ticket['description']);
            $('#modal_extend_manager').modal('show');
        },
        error: function(xhr, status, error) {
            // Handle error if any
            console.error(xhr.responseText);
        }
    });

});

$('#btn_reject_manager').click(function() {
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

    // Check if ticket_type is selected
    if ($("input[name='ticket_type']:checked").length === 0) {
        error = true;
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please select a ticket type!",
            confirmButtonText: "Close",
        });
    }

    if (error) {
        return false;
    }

    var form = $('#assignManagerForm');
    var formData = new FormData(form[0]);
    // Add ticket_type to formData manually
    formData.append('ticket_type', $("input[name='ticket_type']:checked").val());

        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#modal_assign_manager').modal('hide');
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

    $('#reassignToSubmit').on('click', function(event) {
        event.preventDefault();

        var error = false;
        $('#reassignManagerForm').find('input.required, textarea.required').each(function() {
            if ($(this).val() === '') {
                error = true;
                $(this).css("border-color", "red");
            } else {
                $(this).css("border-color", "");
            }
        });

        if ($('#severity_approve_reassign').val() === '') {
            error = true;
            $('#severity_approve_reassign').css("border-color", "red");
        } else {
            $('#severity_approve_reassign').css("border-color", "");
        }

        if ($('#reassignTo').val() === '') {
            error = true;
            $('#reassignTo').css("border-color", "red");
        } else {
            $('#reassignTo').css("border-color", "");
        }

        // Check if ticket_type is selected
        if ($("input[name='ticket_type_reassign']:checked").length === 0) {
            error = true;
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please select a ticket type!",
                confirmButtonText: "Close",
            });
        }

        if (error) {
            return false;
        }

        var form = $('#reassignManagerForm');
        var formData = new FormData(form[0]);
        // Add ticket_type to formData manually
        formData.append('ticket_type_reassign', $("input[name='ticket_type_reassign']:checked").val());

        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#modal_reassign_manager').modal('hide');
                    Swal.fire({
                        title: "Success!",
                        icon: "success",
                        text: "Manager reassigned successfully!",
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
                        text: "There was an error reassigning the manager.",
                        confirmButtonText: "Close",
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

    $('#rejectManagerForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#rejectManagerForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdResumeManagerForm').find('.form-group .required .dropdown-toggle').css(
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

$('#approvechangerequest').on('click', function(event) {
    event.preventDefault();

    var error = false;
    $('#changerequestManagerForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            $(this).css("border-color", "red");
        } else {
            $(this).css("border-color", "");
        }
    });

    $('#changerequestManagerForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#changerequestManagerForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdResumeManagerForm').find('.form-group .required .dropdown-toggle').css(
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

    // If no validation errors, proceed with AJAX submission
    var form = $('#changerequestManagerForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData

    $.ajax({
        url: "{{ route('ticket.ict.manager.request.change', $data['ticket']->id) }}",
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
                $('#modal_change_request_manager').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Manager approved successfully!",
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
                    text: "There was an error approving the change request.",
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

$('#clarifytiket').on('click', function(event) {
    event.preventDefault();

    var error = false;
    $('#clarifyManagerForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            $(this).css("border-color", "red");
        } else {
            $(this).css("border-color", "");
        }
    });

    $('#clarifyManagerForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#clarifyManagerForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdResumeManagerForm').find('.form-group .required .dropdown-toggle').css(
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

    // If no validation errors, proceed with AJAX submission
    var form = $('#clarifyManagerForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData

    $.ajax({
        url: "{{ route('ticket.ict.manager.clarify', $data['ticket']->id) }}",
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
                $('#modal_clarify_manager').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Manager clarify successful!",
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
                    text: "There was an error while trying to clarify the ticket.",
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

$('#approveextend').on('click', function(event) {
    event.preventDefault();

    var error = false;
    $('#extendManagerForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            $(this).css("border-color", "red");
        } else {
            $(this).css("border-color", "");
        }
    });

    $('#extendManagerForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#extendManagerForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdResumeManagerForm').find('.form-group .required .dropdown-toggle').css(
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

    // If no validation errors, proceed with AJAX submission
    var form = $('#extendManagerForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData

    $.ajax({
        url: "{{ route('ticket.ict.manager.extendapprove', $data['ticket']->id) }}",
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
                $('#modal_extend_manager').modal('hide');
                // Optionally, update the UI or show a success message
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Manager approved successfully!",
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
                    text: "There was an error approving the change request.",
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

    $('#transferManagerForm').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#transferManagerForm').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#holdResumeManagerForm').find('.form-group .required .dropdown-toggle').css(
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


    // If no validation errors, proceed with AJAX submission
    var form = $('#transferManagerForm'); // Correctly reference the form using jQuery
    var formData = new FormData(form[0]); // Pass the form element to FormData

    $.ajax({
        url: "{{ route('ticket.ict.manager.transfer', $data['ticket']->id) }}", // Generate the URL with the route helper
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
                $('#modal_transfer_manager').modal('hide');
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
