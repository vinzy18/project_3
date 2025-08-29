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
use App\Models\ICTRequestForm;


$status_request = Status::where('id', $data['requestform']->status_id)->first()->name ?? null;
$status_approve_1 = Status::where('id', $data['requestform']->status_approve_superior_1)->first()->name ?? null;
$status_approve_2 = Status::where('id', $data['requestform']->status_approve_superior_2)->first()->name ?? null;
$status_approve_3 = Status::where('id', $data['requestform']->status_approve_superior_3)->first()->name ?? null;
$user = auth()->user();
$superior_1 = $data['requestform']->approve_superior_1_by == $user->nik;
$superior_2 = $data['requestform']->approve_superior_2_by == $user->nik;
$superior_3 = $data['requestform']->approve_superior_3_by == $user->nik;

@endphp
<div class="page-titles d-flex justify-content-between align-items-center">
    <ol class="breadcrumb m-0 p-0">
        @can('access_ict_requestform_superior')
        <a href="{{ route('ict.requestform.superior.index') }}" class="btn btn-secondary btn-xs mdi mdi-arrow-left"> Back</a>
        @endcan
    </ol>
    @can('access_ict_requestform_superior')
        @if (($superior_1 && $status_approve_1 === 'Waiting') || ($superior_2 && $status_approve_1 === 'Clarified' && $status_approve_2 === 'Waiting') || ($superior_3 && $status_approve_1 === 'Clarified' && $status_approve_2 === 'Clarified' && $status_approve_3 === 'Waiting'))
            @if(($status_request === 'Waiting'))
            <div class="d-flex">
                <button type="button" id="btn_approve_superior" class="btn btn-primary btn-xs me-2" data-id="{{ $data['requestform']->id }}" data-url="{{ route('ict.requestform.superior.show.modal', $data['requestform']->id) }}" >Approve</button>
                <button type="button" id="btn_reject_superior" class="btn btn-danger btn-xs me-2" data-id="{{ $data['requestform']->id }}" data-url="{{ route('ict.requestform.superior.reject.modal', $data['requestform']->id) }}" >Reject</button>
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
                                    <h4 class="fs-22">{{ $data['requestform']->requestform_number }}</h4>
                                </div>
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
                                        <div class="col-md-3">
                                            <label>Requested Items</label>
                                            @foreach ($data['items'] as $items)
                                                <div class="mb-3">
                                                    <input type="text" class="form-control" name="item_request" value="{{ $items->item_name }}" readonly>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="col-md-3">
                                            <label>Request Detail</label>
                                            @foreach ($data['items'] as $items)
                                                <div class="mb-3">
                                                    <input type="text" class="form-control" name="request_detail" value="{{ $items->request_detail }}" readonly>
                                                    </div>
                                            @endforeach
                                        </div>
                                        <div class="col-md-3">
                                            <label>Status Item</label>
                                            @foreach ($data['items'] as $items)
                                                <div class="mb-3">
                                                    <input type="text" class="form-control" name="request_detail" value="{{ $items->item_status }}" readonly>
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
                                                    <input type="text" class="form-control" name="assign_to_item" value="{{ $assignedTo }}" readonly>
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
                                <?php $status = Status::where('id', $item->status_id)->first()->name ?? null; ?>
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
                @endif
                @if ($status_request == 'Assign')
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

<div id="modal_approve_superior" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve Request Form</h5>
                <button type="button" class="btn-close" id="btn-close_modal_approve_superior" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="approveSuperiorForm" class="row g-3" action="{{ route('ict.requestform.superior.approve', $data['requestform']->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-4">
                            <label for="item_request" class="form-label">Item Request</label>
                            <input type="text" class="form-control" id="item_request_modal" name="item_request_modal" placeholder="Item Request"
                                value="{{ implode(', ', $data['itemnames']) }}" readonly>
                        </div>
                    <div class="col-md-4">
                        <label for="other_information_modal" class="form-label">Keterangan Request</label>
                        <input type="text" class="form-control" id="other_information_modal" name="other_information_modal" placeholder="Keterangan Request" readonly>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                        <strong>Description Superior Approve<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiSuperiorApprove"
                                name="deskripsiSuperiorApprove" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="approveToSubmit" class="btn btn-primary">Approve</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_reject_superior" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Request Form</h5>
                <button type="button" class="btn-close" id="btn-close_modal_reject_superior" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rejectSuperiorForm" class="row g-3" action="{{ route('ict.requestform.superior.reject', $data['requestform']->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-4">
                            <label for="item_request" class="form-label">Item Request</label>
                            <input type="text" class="form-control" id="item_request_modal" name="item_request_modal" placeholder="Item Request"
                                value="{{ implode(', ', $data['itemnames']) }}" readonly>
                        </div>
                    <div class="col-md-4">
                        <label for="other_information_reject" class="form-label">Keterangan Request</label>
                        <input type="text" class="form-control" id="other_information_reject" name="other_information_reject" placeholder="Keterangan Request" readonly>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                        <strong>Description Superior Reject<span class="text-danger">*</span></strong>
                            <textarea class="form-control required" rows="8" id="deskripsiSuperiorReject"
                                name="deskripsiSuperiorReject" spellcheck="false"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="rejectToSubmit" class="btn btn-primary">Reject</button>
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



    $('#btn_approve_superior').click(function() {
        var url = $(this).data('url');
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {

                $('#other_information_modal').val(response.requestform['other_information']);
                $('#modal_approve_superior').modal('show');

            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    $('#btn_reject_superior').click(function() {
        var url = $(this).data('url');
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {

                $('#other_information_reject').val(response.requestform['other_information']);
                $('#modal_reject_superior').modal('show');

            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    // $(document).on('change', 'input[type="checkbox"][name="item_request[]"]', function() {
    //     var itemId = $(this).data('item');
    //     var dropdowns = $(this).closest('.form-check').find('.dropdowns');

    //     if ($(this).prop('checked')) {
    //         // Show the dropdowns if the checkbox is checked
    //         dropdowns.show();
    //     } else {
    //         // Hide the dropdowns if the checkbox is unchecked
    //         dropdowns.hide();
    //     }
    // });

    // function reloadModalContent() {
    //     var url = $('#btn_assign_manager').data('url'); // Use the original URL
    //     $.ajax({
    //         url: url,
    //         method: 'GET',
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include CSRF token
    //         },
    //         success: function (response) {
    //             // Ensure `response.items` contains only unassigned items
    //             const items = response.items || {};
    //             const severityOptions = Array.isArray(response.severity_assign) ?
    //                 response.severity_assign.map(severity => `
    //                     <option value="${severity.id}">${severity.name}</option>
    //                 `).join('') : '';

    //             const employeeOptions = Array.isArray(response.employee_ict) ?
    //                 response.employee_ict.map(employee => `
    //                     <option value="${employee.nik_karyawan}">${employee.nama_karyawan}</option>
    //                 `).join('') : '';

    //             const itemRequestContainer = $('#itemRequestContainer');
    //             itemRequestContainer.empty(); // Clear the container

    //             // Append updated items
    //             Object.entries(items).forEach(([itemId, itemName]) => {
    //                 itemRequestContainer.append(`
    //                     <div class="form-check">
    //                         <input class="form-check-input" type="checkbox" name="item_request[]" value="${itemId}" id="checkbox_${itemId}" data-item="${itemId}">
    //                         <label class="form-check-label" for="checkbox_${itemId}">
    //                             ${itemName.charAt(0).toUpperCase() + itemName.slice(1)}
    //                         </label>
    //                         <div class="dropdowns" style="display: none; margin-top: 10px;">
    //                             <div class="col-md-4">
    //                                 <label for="severity_${itemId}">Severity</label>
    //                                 <select class="form-control" name="severity_${itemId}" id="severity_${itemId}">
    //                                     <option value="">Select Severity</option>
    //                                     ${severityOptions}
    //                                 </select>
    //                             </div>
    //                             <div class="col-md-4">
    //                                 <label for="assignTo_${itemId}">Assign To</label>
    //                                 <select id="assignTo_${itemId}" name="assignTo_${itemId}" class="form-control">
    //                                     <option value="">Select Assign To</option>
    //                                     ${employeeOptions}
    //                                 </select>
    //                             </div>
    //                             <div class="col-md-4">
    //                                 <label for="deskripsiManager_${itemId}">Deskripsi Manager</label>
    //                                 <input type="text" id="deskripsiManager_${itemId}" name="deskripsiManager_${itemId}" class="form-control" placeholder="Deskripsi Manager">
    //                             </div>
    //                         </div>
    //                     </div>
    //                 `);
    //             });

    //             // Reopen the modal with updated content
    //             $('#modal_assign_manager').modal('show');
    //         },
    //         error: function (xhr, status, error) {
    //             console.error(xhr.responseText);
    //             alert('Failed to reload modal content. Please try again.');
    //         }
    //     });
    // }

    // $('#modal_reject_superior').on('hidden.bs.modal', function () {
    //     location.reload();
    // });

    $('#approveToSubmit').on('click', function(event) {
        event.preventDefault();

        var user_ttd = @json(auth()->user()->user_ttd);
        var error = false;
        $('#approveSuperiorForm').find('input.required, textarea.required').each(function() {
            if ($(this).val() === '') {
                error = true;
                $(this).css("border-color", "red");
            } else {
                $(this).css("border-color", "");
            }
        });

        if(!user_ttd){
            Swal.fire({
                title: "Error!",
                text: "Please input your signature in your profile first.",
                icon: "error",
                confirmButtonText: "Close",
            });
            return;
        };

        var form = $('#approveSuperiorForm');
        var formData = new FormData(form[0]);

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
                    $('#modal_approve_superior').modal('hide');
                    Swal.fire({
                        title: "Success!",
                        icon: "success",
                        text: "Superior approved successfully!",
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
                        text: "There was an error approving the request form.",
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

        var form = $('#rejectSuperiorForm');

        // Set the form's action to the reject route
        form.attr('action', '{{ route("ict.requestform.superior.reject", $data["requestform"]->id ?? "") }}');

        var formData = new FormData(form[0]);

        $.ajax({
            url: form.attr('action'), // Use the dynamically set action
            type: form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Ensure CSRF is included
            },
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        title: "Success!",
                        icon: "success",
                        text: "Request rorm rejected",
                        confirmButtonText: "Close",
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "There was an error rejecting the request form.",
                        confirmButtonText: "Close",
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error('Error:', error);
                Swal.fire({
                    title: "Error!",
                    icon: "error",
                    text: xhr.responseJSON?.message || "An unexpected error occurred.",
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
