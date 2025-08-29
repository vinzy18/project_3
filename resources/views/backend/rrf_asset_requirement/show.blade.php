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

.modal-body {
  display: flex;
}

.info,
.new_emp {
  flex: 1;
  padding: 15px;
}

.separator {
  width: 1px;
  background-color: #ccc; /* Warna garis */
  margin: 0 15px; /* Jarak antar kolom */
}

.form-control {
    border: none;
    border-bottom: 1px solid #ccc;
    background-color: transparent;
    font-size: 16px;
    width: 100%;
    box-shadow: none;
}

.form-control:focus {
    border-bottom: 1px solid #007bff;
    outline: none;
}

</style>
@endsection
@section('content')
@php
use Carbon\Carbon;
use App\Models\User;
use App\Models\Status;
use App\Models\MasterAsset;

$status = Status::where('id', $data['rrf']->status)->first()->name;
@endphp
<div class="page-titles d-flex justify-content-between align-items-center">
    <ol class="breadcrumb m-0 p-0">
        @can('access_rrf_asset_requirement')
        <a href="{{ route('rrf.asset.requirement.index') }}" class="btn btn-secondary btn-xs mdi mdi-arrow-left"> Back</a>
        @endcan
    </ol>
    @csrf
    @can('access_rrf_asset_requirement')
    @if ($data['rrf']->status == 1)
    <div class="d-flex">
        <button type="button" id="btn_proses" class="btn btn-info btn-xs me-2"
            data-id="{{ $data['rrf']->id }}"
            data-url="{{ route('rrf.asset.requirement.process', $data['rrf']->id) }}">Process</button>
    </div>
    @elseif ($data['rrf']->status == 3)
    <div class="d-flex">
        <button type="button" id="btn_save" class="btn btn-primary btn-xs me-2"
            data-id="{{ $data['rrf']->id }}"
            data-url="{{ route('rrf.asset.requirement.update', $data['rrf']->id) }}">Save</button>
        <button type="button" id="btn_set_draft" class="btn btn-primary btn-xs me-2"
            data-id="{{ $data['rrf']->id }}"
            data-url="{{ route('rrf.asset.requirement.edit', $data['rrf']->id) }}">Set to Draft</button>
        <button type="button" id="btn_ready_to_deliver" class="btn btn-secondary btn-xs me-2"
            data-id="{{ $data['rrf']->id }}"
            data-url="{{ route('rrf.asset.requirement.ready.deliver', $data['rrf']->id) }}">Ready to Deliver</button>
    </div>
    @elseif ($data['rrf']->status == 13)
    <div class="d-flex">
        <button type="button" id="btn_save" class="btn btn-primary btn-xs me-2"
            data-id="{{ $data['rrf']->id }}"
            data-url="{{ route('rrf.asset.requirement.update', $data['rrf']->id) }}">Save</button>
        <button type="button" id="btn_set_draft" class="btn btn-primary btn-xs me-2"
            data-id="{{ $data['rrf']->id }}"
            data-url="{{ route('rrf.asset.requirement.edit', $data['rrf']->id) }}">Set to Draft</button>
        <button type="button" id="btn_deliver" class="btn btn-secondary btn-xs me-2"
            data-id="{{ $data['rrf']->id }}"
            data-url="{{ route('rrf.asset.requirement.done', $data['rrf']->id) }}">Deliver to User</button>
    </div>
    @endif
    @endcan
</div>
<div class="row">
    <div class="col-xl-9 col-xxl-8">
        <div class="row">
            <div class="col-xl-12">
                <div class="col-md-4">
                    <h5>Kode Reference</h5>
                </div>
                <div class="d-md-flex d-block justify-content-between" id="reference_code">
                    <h4 class="fs-22">{{ $data['rrf']->reference_code }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-9 col-xxl-8">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 col-xs-12">
                                <div class="form-group">
                                    <strong>Created Date</strong>
                                    <input type="text" id="created_date" name="created_date" class="form-control required"
                                        placeholder="Created Date" value="<?= $data['rrf']->created_at; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6 col-xs-12">
                                <div class="form-group">
                                    <strong>Required Date</strong>
                                    <input type="text" id="required_date" name="required_date" class="form-control required"
                                        placeholder="Required Date" value="<?= $data['rrf']->require_date; ?>"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xs-12">
                                <div class="form-group">
                                    <strong>Requestor Name</span></strong>
                                    <input type="text" id="requestor_name" name="requestor_name" class="form-control required"
                                        placeholder="Requestor Name" value="<?= $data['rrf']->requestor_name; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6 col-xs-12">
                                <div class="form-group">
                                    <strong>Department</span></strong>
                                    <input type="text" id="department" name="department" class="form-control required"
                                        placeholder="Department" value="<?= $data['dept']->nama_departemen; ?>"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xs-12">
                                <div class="form-group">
                                    <strong>Job Location</span></strong>
                                    <input type="text" id="job_location" name="job_location" class="form-control required"
                                        placeholder="Job Location" value="<?= $data['location']->nama_lokasi; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6 col-xs-12">
                                <div class="form-group">
                                    <strong>Project</span></strong>
                                    <input type="text" id="project" name="project" class="form-control required"
                                        placeholder="Project" value="<?= $data['rrf']->project ?? '-'; ?>"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xs-12">
                                <div class="form-group">
                                    <strong>Employement Status</span></strong>
                                    <input type="text" id="employement_status" name="employement_status" class="form-control required"
                                        placeholder="Employement Status" value="<?= $data['rrf']->employement_status ?? '-'; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6 col-xs-12">
                                <div class="form-group">
                                    <strong>Position</span></strong>
                                    <input type="text" id="position" name="position" class="form-control required"
                                        placeholder="Position" value="<?= $data['rrf']->position; ?>"
                                        readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-xxl-4">
        <div class="row">
            <div class="col-xl-12 col-xxl-12 col-lg-12 col-sm-12 mb-2">
                @if ($status == 'Waiting')
                    <div class="widget-stat card bg-dark ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">List Status</p>
                                    <h3 class="text-white">{{ $status ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($status == 'On Progress' || $status == 'Ready to Deliver')
                    <div class="widget-stat card bg-warning ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">List Status</p>
                                    <h3 class="text-white">{{ $status ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($status == 'Closed')
                    <div class="widget-stat card bg-success ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">List Status</p>
                                    <h3 class="text-white">{{ $status ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($status == 'Cancel')
                    <div class="widget-stat card bg-danger ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">List Status</p>
                                    <h3 class="text-white">{{ $status ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-md-12">
                <form id="chooseDeliverType" class="row g-3" method="POST" enctype="multipart/form-data"?>
                    @csrf
                    <fieldset id="btnTfGroup">
                        <!-- <div class="form-group"> -->
                            <strong class="my-2">Deliver Type<span class="text-danger">*</span></strong>
                            <div class="btn-group btn-group-toggle" data-toggle="buttons" id="deliver_button" name="deliver_button" required>
                                <label class="btn">
                                    <input type="radio" name="deliver_type" value='Use Existing' id="use_existing" class="deliver_type" autocomplete="off"> Use Existing
                                </label>
                                <label class="btn">
                                    <input type="radio" name="deliver_type" value='Purchase Request' id="purchase_request" class="deliver_type" autocomplete="off" class="enable_tb"> Purchase Request
                                </label>
                            </div>
                        <!-- </div> -->
                    </fieldset>
                </form>
            </div>
            <div class="row">
                <div class="col-md" id="asset-status">
                    <div class="form-group">
                        <strong>Asset Status</strong>
                        <input type="text" id="asset_status" name="asset_status" class="form-control required"
                            placeholder="Asset Status" value="<?= $data['rrf']->deliver_type ?? '-'; ?>"
                            readonly>
                    </div>
                </div>
            </div>
            <div class="col-md" id="asset-search">
                <div class="form-group">
                    <form id="chooseAsset" class="row g-3" method="POST" enctype="multipart/form-data"?>
                        @csrf
                        <strong>Choose Asset<span class="text-danger">*</span> <button class="border-0" id="btn_delete_asset"> <span class="mdi mdi-delete" style="color: red"></span></button></strong>
                        <div class="input-group">
                            <input type="hidden" id="asset_id" value="">
                            <input class="form-control" id="asset_number" value="<?= $data['rrf']->asset_number; ?>" placeholder="Asset Number" disable readonly>
                            <button type="button" id="btn_search_asset" class="btn waves-effect waves-light btn-ft btn-success border-left-end">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_asset" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Asset Master</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="datatable" class="display table table-auto table-hover dtAlat">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Asset Number</th>
                                <th style="width: 350px;">Asset Name</th>
                                <th>Category Asset</th>
                                <th>Asset Status</th>
                                <th>Hostname</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@if ($data['asset'])
<div id="modal_delivery" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #13b497">
                <h5 style="color: white">Delivering to user</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="info col-md-9">
                        <div class="row col-md-10 mb-2">
                            <h4>Asset Name</h4>
                            <input type="text" id="asset_name" name="asset_name" class="form-control" value="{{ $data['asset']->fix_asset_name }}" readonly>
                            <input type="text" id="asset_id_deliver" name="asset_id_deliver" class="form-control" value="{{ $data['asset']->id }}" hidden readonly>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4">
                                <h4>Merk</h4>
                                <input type="text" id="merk" name="merk" class="form-control" value="{{ $data['asset']->merk }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <h4>Asset Number</h4>
                                <input type="text" id="asset_number" name="asset_number" class="form-control" value="{{ $data['asset']->fix_asset_number }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <h4>Hostname</h4>
                                <input type="text" id="hostname" name="hostname" class="form-control" value="{{ $data['asset']->hostname }}" readonly>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4">
                                <h4>Serial Number</h4>
                                <input type="text" id="serial_number" name="serial_number" class="form-control" value="{{ $data['asset']->serial_number }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <h4>Service Tag</h4>
                                <input type="text" id="service_tag" name="service_tag" class="form-control" value="{{ $data['asset']->service_tag }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <h4>Asset Condition</h4>
                                <input type="text" id="asset_condition" name="asset_condition" class="form-control" value="{{ $data['asset']->asset_condition }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="accordion__item">
                        <div class="accordion__header collapsed" data-bs-toggle="collapse" data-bs-target="#active-header_collapseFour">
                            <span class="accordion__header--icon"></span>
                            <span class="accordion__header--text">Completeness of Asset</span>
                            <span class="accordion__header--indicator"></span>
                        </div>
                        <div id="active-header_collapseFour" class="collapse accordion__body"  style="background-color: #e7e7e7; border-radius: 10px">
                            <div class="accordion__body--text row pt-3 mt-1">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="profile-interest">
                                                    <h5 class="text-label">Completeness of Asset</h5>
                                                    <div class="row mt-4 sp4">
                                                        @foreach ($data['item_asset'] as $item)
                                                        <div class="col-md-6">
                                                            <h4>Item Name</h4>
                                                            <input type="text" id="nama_item" name="nama_item" class="form-control" value="{{ $item->nama_item }}" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h4>Quantity</h4>
                                                            <input type="text" id="qty" name="qty" class="form-control" value="{{ $item->qty }}" readonly>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="separator"></div>
                <div class="row new_emp">
                    <div class="col-md-12">
                        <h4>Department</h4>
                        <p>{{ $data['dept']->nama_departemen }}</p>
                    </div>
                    <div class="col-md-12">
                        <h4>Choose Employee<span class="text-danger">*</span></h4>
                        <select name="new_employee" id="new_employee">
                            <option value="">Select employee</option>
                            @foreach ($data['new_emp'] as $emp)
                                <option value="{{ $emp->nik_karyawan }}">{{ $emp->nama_karyawan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary light" data-bs-dismiss="modal" id="btn_submit">Deliver</button>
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

var reference_code = "{{ $data['rrf']->reference_code }}";

$(document).ready(function() {

    $('#btn_save').hide();
    $('#asset-status').hide();
    $('#asset-search').hide();
    $('#new_employee').select2({
        dropdownParent: $('#modal_delivery') // Atur dropdown agar dirender di dalam modal
    });
    $('#btn_delete_asset').hide();


    var response = @json($data);

    if (response.rrf.status == 3 || response.rrf.status == 7|| response.rrf.status == 13) {
        $('#deliver_button').hide();
        $('#btnTfGroup').hide();
        $('#asset-status').show();
        $('#asset-search').show();
        $('#btn_search_asset').hide();
    }

    // if ($('#asset_number').val()){
    //     $('#btn_delete_asset').show();
    // }
});

function list_asset(params) {
    $.ajax({
        url: "{{ route('rrf.asset.requirement.search.asset') }}",
        type: 'POST',
        headers: {
            'x-csrf-token': '{{ csrf_token() }}',
        },
        dataType: "json",
        cache: false,
        data: {
            params: params
        },
        beforeSend: function(){
            LoadingOverlay.show();
        },
        success:function(data){
            LoadingOverlay.hide();
            table_asset(data);
        },
        error: function (data) {
            LoadingOverlay.hide();
            alert("error get data tools or data not found");
        }
    });
}

function table_asset(myData = {action: '', asset_number: '', asset_name:'', asset_status:'', category_item:'', hostname:''}) {
    $(".dtAlat").DataTable().clear().destroy();
    $('.dtAlat').DataTable({
        data: myData,
        dom: 'lrftip',
        columns: [
            { data: 'action' },
            { data: 'asset_number' },
            { data: 'asset_name' },
            { data: 'category_item' },
            { data: 'asset_status' },
            { data: 'hostname' },
        ],
        orderCellsTop: true,
        order: [[ 2, 'asc' ]],
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        columnDefs: [
            {
                targets: 0, // First column index
                orderable: false, // Disable sorting
                checkboxes: false, // Remove checkbox column
                width: 20
            }
        ],
    });
}

$('.deliver_type').on('change', function() {
    console.log($(this).val());
    if($(this).val() == 'Use Existing'){
        $('#asset-search').show();
    } else {
        $('#asset-search').hide();
    }
})

$('#btn_search_asset').click(function(){
    // params_search = $('#asset_number').val();

    list_asset();
    $('#modal_asset').modal('toggle');
});

$('.dtAlat').on('click', '.btn_add', function() {
    let asset_id = $(this).data('id');
    let asset_number = $(this).data('asset_number');

    $.ajax({
        type: 'POST',
        url: '{{ route('rrf.asset.requirement.store.asset', $data['rrf']->id) }}',
        headers: {'x-csrf-token': "{{ csrf_token() }}" },
        data: {
            asset_id: asset_id,
            asset_number: asset_number,
        },
        dataType: 'JSON',
        success:function(data){
            console.log(data);  // Check the response data

            // Handle the response if no items are found
            if (data.message) {
                Swal.fire({
                    title: "Items not found!",
                    icon: "error",
                    text: data.message,
                    confirmButtonText: "Close",
                });
                $('#asset_number').val('');  // Clear asset number field if no items
            } else {
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Asset successfully inserted",
                    confirmButtonText: "Close",
                });
                $('#modal_asset').modal('hide');
                $('#asset_number').val(data.data.asset_number);
                $('#btn_delete_asset').show();
            }
            table_asset(data.data);
        },
        error: function (data) {
            Swal.fire({
                title: "Failed!",
                text: data.responseJSON.message,
                icon: "error",
            });
        }
    });
});

$('#btn_proses').click(function () {
    var error = false;
    var deliver_type = $(this).data('deliver_type');

    // Validate that at least one radio button is selected
    var deliverTypeSelected = $('#chooseDeliverType input[name="deliver_type"]:checked').val();
    if (!deliverTypeSelected) {
        error = true;
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please select a deliver type!",
            confirmButtonText: "Close",
        });
        return false;
    }

    var useexistingSelected = $('#chooseDeliverType input[id="use_existing"]:checked').val();
    var asset_number = $('#asset_number').val();
    if (useexistingSelected && !asset_number) {
        error = true;
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please choose an asset!",
            confirmButtonText: "Close",
        });
        return false;
    }

    if (error) {
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please complete this form!",
            confirmButtonText: "Close",
        });
        return false;
    } else {
        Swal.fire({
            title: `Are you sure you want to use "${deliverTypeSelected}" for "${reference_code}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                var form = $('#chooseDeliverType');
                var formData = new FormData(form[0]);

                // AJAX request
                return $.ajax({
                    url: "{{ route('rrf.asset.requirement.process', $data['rrf']->id) }}",
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                }).then(response => {
                    if (response.success) {
                        Swal.fire({
                            title: "Success!",
                            icon: "success",
                            text: "Request saved!",
                            confirmButtonText: "Close",
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    } else {
                        throw new Error("There was an error saving the request.");
                    }
                }).catch(error => {
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: error.message || "An unexpected error occurred.",
                        confirmButtonText: "Close",
                    });
                });
            },
        });
    }
});

$('#btn_set_draft').click(function() {
    var url = $(this).data('url');
    var is_edit = false;
    $.ajax({
        url: url,
        method: 'GET',
        success: function(response) {
            is_edit = true;

            if(is_edit == true){
                $('#btn_set_draft').hide();
                $('#btn_save').show();
                $('#asset_number').prop('disabled', false);
                $('#asset_number').prop('readonly', false);
                $('#btn_search_asset').show();
                $('#btn_delete_asset').show();
            }
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
    });
});

$('#btn_save').click(function() {
    var error = false;
    var asset_number = $('#asset_number').val();

    if (error) {
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please complete this form!",
            confirmButtonText: "Close",
        });
        return false;
    } else if (asset_number) {
        Swal.fire({
            title: `Are you sure you want to use "${asset_number}" for "${reference_code}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                var form = $('#chooseAsset');
                var formData = new FormData(form[0]);

                // AJAX request
                return $.ajax({
                    url: "{{ route('rrf.asset.requirement.update', $data['rrf']->id) }}",
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                }).then(response => {
                    if (response.success) {
                        Swal.fire({
                            title: "Success!",
                            icon: "success",
                            text: "Data saved!",
                            confirmButtonText: "Close",
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    } else {
                        throw new Error("There was an error saving the data.");
                    }
                }).catch(error => {
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: error.message || "An unexpected error occurred.",
                        confirmButtonText: "Close",
                    });
                });
            },
        });
    } else {
        var form = $('#chooseAsset');
        var formData = new FormData(form[0]);

        // AJAX request
        return $.ajax({
            url: "{{ route('rrf.asset.requirement.update', $data['rrf']->id) }}",
            method: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
        }).then(response => {
            if (response.success) {
                Swal.fire({
                    title: "Success!",
                    icon: "success",
                    text: "Data saved!",
                    confirmButtonText: "Close",
                }).then(result => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            } else {
                throw new Error("There was an error saving the data.");
            }
        }).catch(error => {
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: error.message || "An unexpected error occurred.",
                confirmButtonText: "Close",
            });
        });
    }
});

$('#btn_ready_to_deliver').click(function() {
    var error = false;
    var asset_number = $('#asset_number').val();

    if(!asset_number){
        error = true;
    }

    if (error) {
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please choose the asset!",
            confirmButtonText: "Close",
        });
        return false;
    } else {
        Swal.fire({
            title: `Are you sure you want to provide "${asset_number}" for "${reference_code}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                var form = $('#chooseAsset');
                var formData = new FormData(form[0]);

                // AJAX request
                return $.ajax({
                    url: "{{ route('rrf.asset.requirement.ready.deliver', $data['rrf']->id) }}",
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                }).then(response => {
                    if (response.success) {
                        Swal.fire({
                            title: "Success!",
                            icon: "success",
                            text: "Data saved!",
                            confirmButtonText: "Close",
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    } else {
                        throw new Error("There was an error saving the data.");
                    }
                }).catch(error => {
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: error.message || "An unexpected error occurred.",
                        confirmButtonText: "Close",
                    });
                });
            },
        });
    }
});

$('#btn_deliver').click(function() {
    var error = false;
    var asset_number = $('#asset_number').val();

    $('#modal_delivery').modal('toggle');
});

$('#btn_submit').click(function() {

    if(!$('#new_employee').val()){
        Swal.fire({
            title: "Error!",
            icon: "error",
            text: "Please select employee!",
            confirmButtonText: "Close",
        });
        return false;
    } else {
        Swal.fire({
            title: `Are you sure to update deliver to user for "${reference_code}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ok',
            showLoaderOnConfirm: true,
        }).then((result) => {
            if(result.isConfirmed){
                // window.location.reload()
                let nik = $('#new_employee').val();
                let asset_id = $('#asset_id_deliver').val();

                $.ajax({
                    url: "{{ route('rrf.asset.requirement.done', $data['rrf']->id) }}",
                    method: "POST",
                    headers: {
                        'x-csrf-token': "{{ csrf_token() }}"
                    },
                    data: {
                        request_for: 'personal',
                        nik: nik,
                        asset_id: asset_id,
                    },
                    dataType: "json",
                    beforeSend: function() {
                        Swal.fire('Please wait')
                        Swal.showLoading()
                    },
                    success: function(res) {
                        swal.fire({
                            title: "Success!",
                            text: res.message,
                            icon: "success",
                            timer: 2000,
                            showConfirmButton: false,
                        });
                        window.location.reload();
                    },
                    error: function(res) {
                        swal.fire({
                            title: "Failed!",
                            text: res.responseJSON.error,
                            icon: "error",
                        });
                    }
                });
            }
        });

    }
});

$('#btn_delete_asset').on('click', function(e) {
    e.preventDefault();
    let assetId = $('#asset_number').val();

    if (!assetId) {
        Swal.fire({
            title: "Error!",
            text: "No asset selected to delete.",
            icon: "error",
            confirmButtonText: "Close",
        });
        return;
    }

    Swal.fire({
        title: "Are you sure?",
        text: "Are you sure you want to remove the asset?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes",
        cancelButtonText: "Cancel",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'DELETE',
                url: '{{ route('rrf.asset.requirement.delete.asset', $data['rrf']->id) }}',
                headers: { 'x-csrf-token': "{{ csrf_token() }}" },
                data: { asset_id: assetId },
                success: function(response) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Asset has been removed.",
                        icon: "success",
                        confirmButtonText: "Close",
                    });
                    $('#asset_number').val('');
                    $('#btn_delete_asset').hide();
                    table_asset([]);
                },
                error: function(response) {
                    Swal.fire({
                        title: "Failed!",
                        text: response.responseJSON.message || "Failed to delete the asset.",
                        icon: "error",
                    });
                }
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

