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
use App\Models\HistoryICTRequestForm;


$status_request = Status::where('id', $data['requestform']->status_id)->first()->name;

@endphp
<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
            @can('access_ict_requestform')
            <a href="{{ route('ict.requestform.user.index') }}" class="btn btn-danger btn-sm mdi mdi-arrow-left"> Back</a>
            @endcan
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
                                    <h4 class="fs-22">{{ $data['requestform']->requestform_number }}</h4>
                                </div>
                                <span class="text-primary d-block mb-3 text-start">{{ $data['requestform']->other_information }}</span>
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
                            @endif
                            <div class="col-md-4">
                                <!-- <div class="accordion" id="requirementsAccordion"> -->
                                    <!-- Accordion items will be dynamically added here -->
                                <!-- </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                    <div class="col-lg-12">
                        <div id="accordion-nine" class="accordion accordion-active-header">
                            <div class="accordion__item">
                                <div class="accordion__header collapsed" data-bs-toggle="collapse" data-bs-target="#active-header_collapseTwo">
                                    <span class="accordion__header--icon"></span>
                                    <span class="accordion__header--text">Item Request</span>
                                    <span class="accordion__header--indicator"></span>
                                </div>
                                <div id="active-header_collapseTwo" class="collapse accordion__body"  style="background-color: #e7e7e7; border-radius: 10px">
                                    <div class="accordion__body--text row pt-3 mt-1">
                                    <div class="col-md-2">
                                            <label>Items</label>
                                            @foreach ($data['items'] as $list_items)
                                                <div class="mb-3">
                                                    <textarea style="resize: none;" class="form-control" readonly>{{ $list_items->item_name }}</textarea>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="col-md-3">
                                            <label>Request Detail</label>
                                            @foreach ($data['items'] as $list_items)
                                                <div class="mb-3">
                                                    <textarea style="resize: none;" class="form-control" readonly>{{ $list_items->request_detail }}</textarea>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="col-md-2">
                                            <label>Status</label>
                                            @foreach ($data['items'] as $item)
                                                @php
                                                    $status_item = $data['status_items'][$item->ticket_ict_id] ?? $item->item_status;
                                                @endphp
                                                <div class="mb-3">
                                                    <textarea style="resize: none;" class="form-control" readonly>{{ $status_item }}</textarea>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="col-md-3">
                                            <label>Assigned To</label>
                                            @foreach ($data['items'] as $item)
                                                @php
                                                    // Look up the employee assigned to the ticket_ict_id
                                                    $assignedTo = $data['karyawan_assign'][$item->ticket_ict_id] ?? '';
                                                @endphp
                                                <div class="mb-3">
                                                    <textarea style="resize: none;" class="form-control" readonly>{{ $assignedTo }}</textarea>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="col-md-2">
                                            <label>Severity</label>
                                            @foreach ($data['items'] as $item)
                                                @php
                                                    $severity_item = $data['severity_items'][$item->ticket_ict_id] ?? '';
                                                @endphp
                                                <div class="mb-3">
                                                    <textarea style="resize: none;" class="form-control" readonly>{{ $severity_item }}</textarea>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="col-xl-12">
                <h4 class="fs-20 mb-4">History Request Form</h4>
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
                                        <h6 class="mb-0">{{ $item->subject_email ?? '-' }}, by <strong class="text-info">{{ User::where('id', $item->creator_id)->first()->name ?? $item->creator_name }}</strong></h6>
                                        <p class="mb-0">{{ $item->description ?? '-' }}</p>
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
                @if ($status_request == 'Waiting')
                    <div class="widget-stat card bg-dark ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">Request Form Status</p>
                                    <h3 class="text-white">{{ $status_request ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($status_request == 'On Progress')
                    <div class="widget-stat card bg-primary ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">Request Form Status</p>
                                    <h3 class="text-white">{{ $status_request ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($status_request == 'Closed')
                    <div class="widget-stat card bg-success ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">Request Form Status</p>
                                    <h3 class="text-white">{{ $status_request ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($status_request == 'Rejected')
                    <div class="widget-stat card bg-red ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">Request Form Status</p>
                                    <h3 class="text-white">{{ $status_request ?? '-' }}</h3>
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
                            <h6 class="mb-0 fs-18 font-w600">{{ MasterEmployee::where('nik_karyawan', $data['requestform']->creator_id)->first()->nama_karyawan . '('.MasterEmployee::where('nik_karyawan', $data['requestform']->creator_id)->first()->nik_karyawan.') / ' . MasterEmployee::where('nik_karyawan', $data['requestform']->creator_id)->first()->department_name ?? '-' }} <br/ > {{ 'Mobile: ' . MasterEmployee::where('nik_karyawan', $data['requestform']->creator_id)->first()->mobile_number ?? '-' }}</h6>
                        </div>
                    </div>
                </div>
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
