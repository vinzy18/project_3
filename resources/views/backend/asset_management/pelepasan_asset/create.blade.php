@extends('backend.layout.app-master')
@section('css')
<!-- Material date picker -->
<link href="{!! url('assets/vendor/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') !!}"
    rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Create Disposal Asset</h4>
                </div>
                <div class="col-auto">
                    <!-- @can('access_penyerahan_asset_ict') -->
                    <a href="{{ route('pelepasan.asset.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left">
                        Back</a>
                    <!-- @endcan -->
                </div>
            </div>
            <div class="card-body">
                @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @if ($message = Session::get('error'))
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        <li>{{ $message }}</li>
                    </ul>
                </div>
                @endif
                <form action="{{ route('pelepasan.asset.store_disposal') }}" id="disposal_form" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <strong>Disposal Number</strong>
                                        <input type="text" name="disposal_no" class="form-control"
                                            placeholder="Disposal Number" value="Will be auto generate" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <strong>Disposal Asset</strong>
                                        <input type="text" name="disposal_asset" class="form-control "
                                            placeholder="Asset yang dikeluarkan berupa (ex : Benda)">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <strong>Search Asset</strong>
                                        <div class="input-group">
                                            <input class="form-control" id="search_item" value=""
                                                placeholder="Search Asset">
                                            <button type="button" id="btn_search_asset"
                                                class="btn waves-effect waves-light btn-ft btn-success border-left-end">Search</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div id="accordion-nine" class="accordion accordion-active-header">
                                        <div class="asset_list">
                                            <!-- Existing Accordion Item -->

                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-md-12 text-center mb-3">
                                    <button type="submit" id="button_save" class="btn btn-primary">Add Disposal
                                        Asset</button>
                                </div>
                            </div>
                </form>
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

<div id="modal_employee" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Employee</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="datatable_emp" class="display table table-auto table-hover dtEmp">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>NIK</th>
                                <th style="width: 350px;">Fullname</th>
                                <th>Department</th>
                                <th>Work Location</th>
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

<div id="modal_item" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Item Master</h5>
                <button type="button" class="btn-close" id="btn-close_modal_alat" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="datatable_item" class="display table table-auto table-hover dtItem">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Item Code</th>
                                <th style="width: 350px;">Item Name</th>
                                <th>Min/Max Stock</th>
                                <th>Stock</th>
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
@endsection

@section('script')
@parent
<!-- Material color picker -->
<script src="{!! url('assets/vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') !!}">
</script>
<script>
function confirmDelete(id) {
    const isConfirmed = confirm('Are you sure?');

    if (isConfirmed) {
        // Submit the form
        document.getElementById('deleteForm' + id).submit();
    }
    return false;
}
</script>
<script>
function list_item(item_type) {
    $.ajax({
        url: "{{ route('inventory.transfer.temp.search.item') }}",
        type: 'POST',
        headers: {
            'x-csrf-token': '{{ csrf_token() }}',
        },
        data: {
            item_type: item_type
        },
        dataType: "json",
        cache: false,
        beforeSend: function() {
            LoadingOverlay.show();
        },
        success: function(data) {
            LoadingOverlay.hide();
            table_item(data);
        },
        error: function(data) {
            LoadingOverlay.hide();
            alert("error get data tools or data not found");
        }
    });
}

function list_asset(params) {
    $.ajax({
        url: "{{ route('pelepasan.asset.temp.search_asset') }}",
        type: 'POST',
        headers: {
            'x-csrf-token': '{{ csrf_token() }}',
        },
        dataType: "json",
        cache: false,
        data: {
            params: params
        },
        beforeSend: function() {
            LoadingOverlay.show();
        },
        success: function(data) {
            LoadingOverlay.hide();
            table_asset(data);
        },
        error: function(data) {
            LoadingOverlay.hide();
            alert("error get data tools or data not found");
        }
    });
}

function table_item(myData = {
    action: '',
    kode_item: '',
    item_name: '',
    min_max_stock: '',
    stock: ''
}) {
    $(".dtItem").DataTable().clear().destroy();
    $('.dtItem').DataTable({
        data: myData,
        dom: 'lrftip',
        columns: [{
                data: 'action'
            },
            {
                data: 'disposal_no'
            },
            {
                data: 'disposal_asset'
            },
            {
                data: 'state',
            },
        ],
        orderCellsTop: true,
        order: [
            [2, 'asc']
        ],
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"]
        ],
        columnDefs: [{
            targets: 0, // First column index
            orderable: false, // Disable sorting
            checkboxes: false, // Remove checkbox column
            width: 20
        }],
    });
}

function table_asset(myData = {
    action: '',
    asset_number: '',
    asset_name: '',
    asset_status: '',
    category_item: ''
}) {
    $(".dtAlat").DataTable().clear().destroy();
    $('.dtAlat').DataTable({
        data: myData,
        dom: 'lrftip',
        columns: [{
                data: 'action'
            },
            {
                data: 'asset_number'
            },
            {
                data: 'asset_name'
            },
            {
                data: 'category_item'
            },
            {
                data: 'asset_status'
            },
        ],
        orderCellsTop: true,
        order: [
            [2, 'asc']
        ],
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"]
        ],
        columnDefs: [{
            targets: 0, // First column index
            orderable: false, // Disable sorting
            checkboxes: false, // Remove checkbox column
            width: 20
        }],
    });
}
</script>
<script>
$(document).ready(function() {
    $('#tanggal').bootstrapMaterialDatePicker({
        weekStart: 0,
        time: false
    });

    // var emp_id = $('#employee_id').val();
    var table_temp = $('#datatable-temp').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('pelepasan.asset.temp.data') }}",
            data: function(d) {
                console.log(d)
            }
        },
        columns: [{
                data: 'action',
                orderable: false,
                searchable: false
            },
            {
                data: 'kode_asset'
            },
            {
                data: 'kode_item'
            },
            {
                data: 'nama_item'
            },
            {
                data: 'item_type'
            },
            {
                data: 'qty'
            },
            // Add more columns if needed
        ]
    });

    $('#relation_from').change(function() {
        $('#relation_from_text').val('');
        if ($(this).val() == 'ASSET' || $(this).val() == 'LAINNYA') {
            $('#relation_from_text').addClass('required');
            $('#relation_from_text').show();
        } else {
            $('#relation_from_text').removeClass('required');
            $('#relation_from_text').hide();
        }
    });

    $('#search_item').keypress(function() {
        if (event.keyCode == 13) {
            params_search = $('#search_item').val();

            list_asset(params_search);
            $('#modal_asset').modal('toggle');
        }
    });

    $('#search_employee').keypress(function() {
        if (event.keyCode == 13) {
            params_search = $('#search_employee').val();

            list_employee(params_search);
            $('#modal_employee').modal('toggle');
        }
    });

    $('#btn_search_asset').click(function() {
        params_search = $('#search_item').val();

        list_asset(params_search);
        $('#modal_asset').modal('toggle');
    });

    $('#btn_search_employee').click(function() {
        params_search = $('#search_employee').val();

        list_employee(params_search);
        $('#modal_employee').modal('toggle');
    });

    $('#btn_search_item').click(function() {
        list_item('item');
        $('#modal_item').modal('toggle');
    });

    $(document).ready(function() {
        // Define a counter to track the number of accordion items
        let accordionCount = 0;

        function handleAssetAddition(asset_id, asset_name) {
            $.ajax({
                type: 'POST',
                url: '{{ route('pelepasan.asset.temp.create') }}',
                headers: {
                    'x-csrf-token': "{{ csrf_token() }}",
                },
                data: {
                    id: asset_id,
                    asset_name: asset_name
                },
                dataType: 'JSON',
                success: function(data) {
                    console.log(data);
                    if (!data.data) {
                        Swal.fire({
                            title: "Items not found!",
                            icon: "error",
                            text: "Please input items to the asset first.",
                            confirmButtonText: "Close",
                        });
                    } else {
                        list_asset();

                        // Increment the accordion counter for a unique ID
                        accordionCount++;

                        let accordionItem = `
                    <div class="accordion__item asset_${data.id}">
                        <div class="accordion__header" data-bs-toggle="collapse" data-bs-target="#active-header_collapse_${accordionCount}">
                            <span class="accordion__header--icon"></span>
                            <span class="accordion__header--text">Asset Details ${accordionCount}</span>
                            <span class="accordion__header--indicator"></span>
                        </div>
                        <div id="active-header_collapse_${accordionCount}" class="collapse accordion__body show" style="background-color: #ffffff; border-radius: 10px;">
                            <div class="row pt-3 mt-1 accordion__body--text">
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <strong>Asset Name</strong>
                                        <input type="text" name="assets[${accordionCount}][asset_name]" class="form-control" placeholder="Asset Name" value="${data.data.asset_name}" readonly>
                                        <input type="hidden" name="assets[${accordionCount}][asset_id]" class="form-control" value="${data.data.asset_id}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <strong>Year of Purchase</strong>
                                        <input type="text" name="assets[${accordionCount}][year_of_purchase]" class="form-control" value="${data.data.year_of_purchase}" readonly>
                                    </div>
                                </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                    <strong>Asset Condition</strong>
                                    <input type="text" name="assets[${accordionCount}][asset_condition]" 
                                        class="form-control" 
                                        value="${data.data.asset_condition.toLowerCase() === 'new' ? 'NEW' : data.data.asset_condition}" 
                                        readonly
                                        style="color: ${data.data.asset_condition.toLowerCase() === 'new' ? 'green' : 'inherit'}">
                                </div>
                            </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <strong>Asset Photo</strong>
                                        <input type="file" name="assets[${accordionCount}][photo_asset]" 
                                            class="form-control" 
                                            style="width: 430px;"
                                            accept=".jpg, .jpeg, .png">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Description</strong>
                                        <textarea name="assets[${accordionCount}][description]" class="form-control" style="width: 540px; height: 100px;" placeholder="Enter description"></textarea>
                                    </div>
                                </div>
                                
                            </div>

                            <!-- Data Item Section -->
                            
                        </div>
                    </div>
                    `;

                        // Append the new accordion item to the asset list
                        $('.asset_list').append(accordionItem);
                    }
                }
            });
        }

        // Trigger handleAssetAddition when #addAccordion is clicked
        $('#addAccordion').on('click', function() {
            let asset_id = $(this).data('id');
            let asset_name = $(this).data('asset_name');
            handleAssetAddition(asset_id, asset_name);
        });

        // Trigger handleAssetAddition when .btn_add inside .dtAlat is clicked
        $('.dtAlat').on('click', '.btn_add', function() {
            let asset_id = $(this).data('id');
            let asset_name = $(this).data('asset_name');
            handleAssetAddition(asset_id, asset_name);
        });
    });
});

$(document).on('click', '.btn_search_asset', function() {
    let params_search = $('#search_item').val();
    list_asset(params_search);
    $('#modal_asset').modal('toggle');
});

// Functionality to remove a row in the Data Item section
$(document).on('click', '.removeRow', function() {
    $(this).closest('tr').remove();
});

    $('#button_save').click(function(event) {
        var error = false;

        // Iterate through required fields and check for empty values
        $('#disposal_form').find('input.required, textarea.required').each(function() {
            if ($(this).val() === '') {
                error = true;
                $(this).css("border-color", "red"); // Mark the required field with a red border
            }
        });

        if (error) {
            // Display error message if there is an empty required field
            Swal.fire({
                title: "Error!",
                icon: "error",
                text: "Please complete this form!",
                confirmButtonText: "Close",
            });
        } else {
            // Submit the form if there are no errors
            $('#disposal_form').submit(); // Submit the form if validation passes
        }
    });
</script>
@endsection
