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
use App\Models\HRIS\MasterEmployee;
use App\Models\HistoryTicketICT;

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
<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
            @can('access_ticket_ict_user')
            <a href="{{ route('ticket.ict.user.index') }}" class="btn btn-danger btn-sm mdi mdi-arrow-left"> Back</a>
            @endcan
        </div>
        <div class="col-md-6 text-end">
            @if ($status_ticket == 'Clarify')
            @if ($data['ticket']->creator_id == auth()->user()->nik)
            @can('ticket_ict_user_edit')
            <button type="button" class="btn btn-secondary btn-sm mb-2" data-bs-toggle="modal"
                data-bs-target="#modalClarify">Clarify Ticket</button>
            @endcan
            @endif
            @elseif ($status_ticket == 'Resolve')
            @if ($data['ticket']->creator_id == auth()->user()->nik)
            @can('ticket_ict_user_reopen')
            <button type="button" class="btn btn-info btn-sm mb-2" id="btn_reopen">Re-Open Ticket</button>
            @endcan
            @can('ticket_ict_user_edit')
            <button type="button" class="btn btn-info btn-sm mb-2" id="btn_close">Close Ticket</button>
            @endcan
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
                                <p class="fs-13 font-w200 text-start" style="font-weight: bold;">
                                    {{ $data['ticket']->description }}
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            @if ($data['severity']->name == 'KRITIKAL')
                                <div class="col-lg-6 col-md-10 col-xxl-12 mb-3">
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
                                <div class="col-lg-6 col-md-10 col-xxl-12 mb-3">
                                    <div class="media alert-secondary p-3 rounded align-items-center">
                                        <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-warning"></span>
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
                                <div class="col-lg-6 col-md-10 col-xxl-12 mb-3">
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
                                <div class="col-lg-6 col-md-10 col-xxl-12 mb-3">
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
                    <strong>Message from Employee</strong>
                    @php
                    $clarify_status = Status::where('name', 'Clarify')->first()->id;
                    $latestHistoryTicket = HistoryTicketICT::where([
                    ['ticket_id', '=', $data['ticket']->id],
                    ['status_id', '=', $clarify_status], // Add more conditions as needed
                    ])->orderBy('id', 'desc')->first()->description ?? '';
                    @endphp
                    <textarea class="form-control" rows="8" id="message" name="message" spellcheck="false"
                        readonly>{{ $latestHistoryTicket }}</textarea>
                </div>
                <div class="form-group">
                    <strong>Clarify Description <span class="text-danger">*</span></strong>
                    <textarea class="form-control required" rows="8" id="reason" name="reason"
                        spellcheck="false"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-secondary light" id="btn_clarify_ticket">Clarify</button>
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

$('#btn_clarify_ticket').on('click', function(e) {
    e.preventDefault();

    var error = false;
    $('#fromClarifyTicketICT').find('input.required, textarea.required').each(function() {
        if ($(this).val() === '') {
            error = true;
            return false;
        }
    });
    if (error == true) {
        $('#fromClarifyTicketICT').find('input.required, textarea.required').each(function() {
            $(this).css("border-color", "red");
            $('#fromClarifyTicketICT').find('.form-group .required .dropdown-toggle').css(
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
                url: "{{ route('ticket.ict.user.update', $data['ticket']->id) }}",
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
                url: "{{ route('ticket.ict.user.update', $data['ticket']->id) }}",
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
                url: "{{ route('ticket.ict.user.update', $data['ticket']->id) }}",
                method: "POST",
                headers: {
                    'x-csrf-token': '{{ csrf_token() }}',
                },
                data: {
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
@endsection