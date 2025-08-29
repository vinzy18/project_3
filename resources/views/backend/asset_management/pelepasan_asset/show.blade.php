            @extends('backend.layout.app-master')
            @section('css')
            <!-- Magnific Popup CSS -->
            <link rel="stylesheet"
                href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js">
            </script>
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
            use App\Models\AssetManagement\DisposalAsset;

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

            // Ensure ticket object and 'to' property are set
            $ticketTo = $data['ticket']->to ?? null;

            // Retrieve the employee information if 'to' property is set
            $employee = $ticketTo ? MasterEmployee::where('nik_karyawan', $ticketTo)->first() : null;
            @endphp
            <div class="page-titles">
                <div class="row">
                    <div class="col-md-6 text-start">
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('pelepasan.asset.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
                        @if($data['is_head'] && $data['disposal_asset']->state == 1)
                        <a href="{{ route('pelepasan.asset.approve_disposal', $data['disposal_asset']->id) }}" class="btn btn-success btn-xs mdi mdi-check"> Approve</a>
                        @endif
                        @if($record && $data['disposal_asset']->state == 5)
                        <a href="{{ route('pelepasan.asset.approve_director', $data['disposal_asset']->id) }}" class="btn btn-success btn-xs mdi mdi-check"> Approve</a>
                        <a href="javascript:void(0)" class="btn btn-danger btn-xs" id="rejectButton">Reject</a>
                        @endif
                        @if($isInDepartment19 && $data['disposal_asset']->state == 7)
                        <a href="{{ route('pelepasan.asset.confirm_surat_perintah', $data['disposal_asset']->id) }}"
                            class="btn btn-success btn-xs mdi mdi-check"> Confirm</a>
                        @endif
                        @if($data['disposal_asset']->state == 8)
                        <a href="{{ route('pelepasan.asset.done_disposal', $data['disposal_asset']->id) }}" class="btn btn-success btn-xs mdi mdi-check"> Complete Disposal</a>
                        @endif
                        @if($isInDepartment12)
                        <button type="button" id="saveBookValueButton" class="btn btn-info btn-xs mdi mdi-content-save"> Save</button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12 col-xxl-8">
                    <div class="row">

                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <div
                                        class="media d-md-flex d-block border-bottom pb-sm-4 pb-2 mb-4 text-md-start text-center">
                                        <div class="media-body">
                                            <div class="d-md-flex d-block justify-content-between">
                                            </div>
                                            <p class="fs-13 font-w200 text-start">
                                                <span class="fs-18 d-block mb-2 text-black"
                                                    style="font-weight: bold;">Disposal Asset Detail</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 col-md-12 col-xxl-12">
                                            <div class="media alert-info p-3 rounded align-items-center">
                                                <span class="mdi mdi-delete-outline mdi-36px me-4 text-black"></span>
                                                <div class="media-body">
                                                    <span class="fs-15 d-block mb-1 text-black">Disposal Number</span>
                                                    <span
                                                        class="fs-18 text-black">{{ $data['disposal_asset']->disposal_no }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-xxl-6 mb-3">
                                            <div class="media alert-info p-3 rounded align-items-center">
                                                <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-black"></span>
                                                <div class="media-body">
                                                    <span class="fs-15 d-block mb-1 text-black">Asset yang dikeluarkan
                                                        berupa</span>
                                                    <span
                                                        class="fs-18 text-black">{{ $data['disposal_asset']->disposal_asset }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-6">
                            <form action="{{ route('pelepasan.asset.update_disposal', $data['disposal_asset']->id) }}"
                                method="POST">
                                @csrf
                                <div id="accordion-nine" class="accordion accordion-active-header">
                                    <div class="accordion__item">
                                        <div class="accordion__header collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#active-header_collapseTwo">
                                            <span class="accordion__header--icon"></span>
                                            <span class="accordion__header--text">Asset Disposal Details</span>
                                            <span class="accordion__header--indicator"></span>
                                        </div>
                                        <div id="active-header_collapseTwo" class="collapse accordion__body"
                                            style="background-color: #e7e7e7; border-radius: 10px">
                                            <div class="accordion__body--text row pt-3 mt-1">
                                                <div class="col-md-12 mb-3">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr
                                                                    style="background-color: #658CBB; color: white; text-align: center;">
                                                                    <th style="width: 400px;">Asset</th>
                                                                    <th style="width: 200px;">Year Of Purchase</th>
                                                                    <th style="width: 400px;">Asset Condition</th>
                                                                    <th style="width: 400px;">Asset Photo</th>
                                                                    <th style="width: 200px;">Book Value</th>
                                                                    <th style="width: 700px;">Description</th>
                                                                    <th style="width: 700px;">Status Disposal</th>
                                                                    <th style="width: 400px;">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($data['disposal_detail'] as $index => $detail)
                                                                <tr>
                                                                    <!-- Hidden field for detail_id -->
                                                                    <input type="hidden" name="id[{{ $index }}]"
                                                                        value="{{ $detail->id }}">
                                                                    <td>
                                                                        <input class="form-control mt-2"
                                                                            style="width: 300px;" type="text"
                                                                            id="asset_{{ $index }}"
                                                                            name="asset[{{ $index }}]"
                                                                            value="{{ $detail->asset_name }}" disabled>
                                                                    </td>
                                                                    <td>
                                                                        <input class="form-control" type="text" id="year_of_purchase_{{ $index }}" name="year_of_purchase[{{ $index }}]" value="{{ $detail->year_of_purchase }}" readonly>
                                                                    </td>
                                                                    <td>
                                                                        <input class="form-control" type="text"
                                                                            id="asset_condition_{{ $index }}"
                                                                            name="asset_condition[{{ $index }}]"
                                                                            value="{{ $detail->asset_condition }}"
                                                                            readonly>
                                                                    </td>
                                                                    <td>
                                                                        <!-- LightGallery container for individual image -->
                                                                        <div id="lightgallery">
                                                                            <a href="data:image/{{ $detail->photo_asset_format }};base64,{{ $detail->photo_asset }}"
                                                                                data-exthumbimage="data:image/{{ $detail->photo_asset_format }};base64,{{ $detail->photo_asset }}"
                                                                                data-src="data:image/{{ $detail->photo_asset_format }};base64,{{ $detail->photo_asset }}"
                                                                                class="mb-1 col-lg-4 col-xl-4 col-sm-4 col-6">
                                                                                <img src="data:image/{{ $detail->photo_asset_format }};base64,{{ $detail->photo_asset }}"
                                                                                    alt="Image"
                                                                                    class="img-fluid rounded"
                                                                                    width="200" height="200">
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        @if ($isInDepartment12 &&
                                                                        $data['disposal_asset']->state == 2)
                                                                        <!-- Editable input field -->
                                                                        <input class="form-control"
                                                                            style="width: 200px;" type="text"
                                                                            id="book_value_{{ $index }}"
                                                                            name="book_value[{{ $index }}]"
                                                                            value="{{ $detail->book_value }}"
                                                                            data-id="{{ $detail->id }}">
                                                                        @else
                                                                        <!-- Disabled input field -->
                                                                        <input type="number" style="width: 200px;"
                                                                            name="assets[{{ $detail->id }}][book_value]"
                                                                            id="book_value" class="form-control"
                                                                            value="{{ $detail->book_value }}" disabled
                                                                            style="background-color: #e9ecef; cursor: not-allowed;">
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <input class="form-control"
                                                                            style="width: 600px; height: 100px;"
                                                                            type="text" id="description_{{ $index }}"
                                                                            name="description[{{ $index }}]"
                                                                            value="{{ $detail->description }}" readonly>
                                                                    </td>
                                                                    <td>
                                                                        <input class="form-control mt-2"
                                                                            style="width: 300px;" type="text"
                                                                            id="asset_{{ $index }}"
                                                                            name="asset[{{ $index }}]"
                                                                            value="{{ $detail->status_disposal == 1 ? 'Sold' : ($detail->status_disposal == 2 ? 'Destroy' : '-') }}"
                                                                            disabled>
                                                                    </td>
                                                                    <td>
                                                                        @if ($isInDepartment19 &&
                                                                        $data['disposal_asset']->state == 3)
                                                                        <div class="d-flex">
                                                                            <!-- Show "Sold" button only if status_disposal is null -->
                                                                            @if ($detail->status_disposal === null)
                                                                            <a href="{{ route('pelepasan.asset.sold', $detail->id) }}" class="btn btn-success button-sold me-2">Sold</a>
                                                                            <!-- Always show the "Destroy" button -->
                                                                            <a href="{{ route('pelepasan.asset.destroy', $detail->id) }}" class="btn btn-danger button-destroy me-2">Destroy</a>
                                                                            <a href="{{ route('pelepasan.asset.remove_detail', $detail->id) }}" class="btn btn-danger button-destroy me-2">Remove</a>
                                                                        </div>
                                                                        @endif
                                                                    </td>
                                                                    @endif
                                                                    @if ($data['disposal_asset']->state == 7 ||
                                                                    $data['disposal_asset']->state == 8 ||
                                                                    $data['disposal_asset']->state == 9)
                                                                    <div class="d-flex">
                                                                        @if ($detail->status_disposal == 1)
                                                                        <a href="{{ route('pelepasan.asset.surat_perintah_sold', $detail->id) }}"
                                                                            class="btn btn-success button-sold me-2">Surat Perintah</a>
                                                                        @elseif ($detail->status_disposal == 2)
                                                                        <a href="{{ route('pelepasan.asset.surat_perintah_destroy', $detail->id) }}"
                                                                            class="btn btn-success button-sold me-2">Surat Perintah</a>
                                                                        @endif
                                                                    </div>
                                                                    @endif
                                                                    @if ($data['disposal_asset']->state == 8 ||
                                                                    $data['disposal_asset']->state == 9)
                                                                    <div class="d-flex">
                                                                        @if ($detail->status_disposal == 1)
                                                                        <a href="{{ route('pelepasan.asset.berita_acara_sold', $detail->id) }}"
                                                                            class="btn btn-success button-sold me-2">Berita
                                                                            Acara</a>
                                                                        @elseif ($detail->status_disposal == 2)
                                                                        <a href="{{ route('pelepasan.asset.berita_acara_destroy', $detail->id) }}"
                                                                            class="btn btn-success button-sold me-2">Berita
                                                                            Acara</a>
                                                                        @endif
                                                                        <!-- Always show the "Destroy" button if needed -->
                                                                    </div>
                                                                    @endif
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <h4 class="fs-20 mb-4">History Disposal Asset</h4>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-body px-0">
                                            <div id="DZ_W_TimeLine11"
                                                class="widget-timeline px-4 dz-scroll style-1 height370 ps ps--active-y">
                                                <ul class="timeline">
                                                    @foreach ($data['history_disposal'] as $item)
                                                    @php
                                                    // Retrieve the disposal state
                                                    $disposalStatus =
                                                    \App\Models\AssetManagement\DisposalAsset::where('state',
                                                    $item->last_state)->first();
                                                    @endphp
                                                    <li>
                                                        <!-- Display different badges depending on disposal state -->
                                                        @if ($disposalStatus && $disposalStatus->state == '1')
                                                        <div class="timeline-badge warning"></div>
                                                        @elseif ($disposalStatus && $disposalStatus->state == '2')
                                                        <div class="timeline-badge dark"></div>
                                                        @elseif ($disposalStatus && $disposalStatus->state == '3')
                                                        <div class="timeline-badge info"></div>
                                                        @elseif ($disposalStatus && $disposalStatus->state == '4')
                                                        <div class="timeline-badge primary"></div>
                                                        @endif

                                                        <!-- Changed to 'div' for non-clickable text -->
                                                        <div class="timeline-panel text-muted">
                                                            <span>
                                                                {{ \Carbon\Carbon::parse($item->updated_at)
                ->setTimezone(config('app.timezone'))
                ->format('d/m/Y H:i') }}
                                                            </span>
                                                            <h6 class="mb-2">{{ $item->subject }} by <strong
                                                                    class="text-info">{{ \App\Models\User::find($item->user_id)->name ?? $item->user_id }}</strong>
                                                            </h6>
                                                        </div>
                                                    </li>
                                                    @endforeach
                                                    <li>
                                                        <div class="timeline-badge success"></div>
                                                    </li>
                                                </ul>
                                                <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                                    <div class="ps__thumb-x" tabindex="0"
                                                        style="left: 0px; width: 0px;"></div>
                                                </div>
                                                <div class="ps__rail-y" style="top: 0px; height: 370px; right: 0px;">
                                                    <div class="ps__thumb-y" tabindex="0"
                                                        style="top: 0px; height: 295px;"></div>
                                                </div>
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
                    $(document).ready(function() {
                        // Initialize LightGallery
                        $('#lightgallery').lightGallery({
                            selector: 'a',
                        });

                        // Handle book value updates on blur (when the input loses focus)
                        $('input[type="text"]').on('input', function() {
                            let input = $(this);
                            let value = input.val();

                            // Remove non-digit characters and commas
                            value = value.replace(/\D/g, '');

                            // Format the number with thousands separator
                            let formattedValue = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                            // Set the formatted value back to the input
                            input.val(formattedValue);
                        });

                        $('input[type="text"]').on('blur', function() {
                            let input = $(this);
                            let id = input.data('id'); // Get the disposal asset ID
                            let formattedValue = input.val();

                            // Remove formatting for the raw numeric value
                            let book_value = parseFloat(formattedValue.replace(/\./g, ''));

                            // Validate the input
                            if (isNaN(book_value) || book_value < 1) {
                                Swal.fire({
                                    title: "Error!",
                                    icon: "error",
                                    text: "Book value cannot be less than 1!",
                                    confirmButtonText: "Close",
                                });
                                input.val(''); // Clear invalid input
                                return false;
                            }

                            // Perform AJAX request to update the book value
                            $.ajax({
                                url: '{{ route('pelepasan.asset.update_disposal') }}',
                                type: 'POST', // Use POST for updating data
                                data: {
                                    id: id,
                                    _token: '{{ csrf_token() }}',
                                    book_value: book_value, // Send raw value without formatting
                                },
                                success: function(data) {
                                    Swal.fire({
                                        title: "Success!",
                                        icon: "success",
                                        confirmButtonText: "Close",
                                    });

                                    // Reload only the updated row if possible
                                    if (typeof table_acc !== 'undefined') {
                                        let row = table_acc.row(`#row-${id}`); // Assuming rows have unique IDs
                                        row.data(data).draw(false); // Update the row data
                                    }
                                },
                                error: function(xhr) {
                                    Swal.fire({
                                        title: "Error!",
                                        icon: "error",
                                        text: "An error occurred while updating the book value. Please try again.",
                                        confirmButtonText: "Close",
                                    });
                                },
                            });
                        });
                    });

                    document.getElementById('saveBookValueButton').addEventListener('click', function() {
                        Swal.fire({
                            title: 'Are you sure to save book Value?',
                            showCancelButton: true,
                            confirmButtonText: 'Save',
                            cancelButtonText: 'Cancel',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Show confirmation for valid input
                                Swal.fire({
                                    title: 'Input Accepted',
                                    icon: 'success',
                                    text: 'Book value has been saved successfully.',
                                    confirmButtonText: 'Okay',
                                }).then(() => {
                                    // Redirect to the datatables route
                                    window.location.href = '{{ route('pelepasan.asset.index') }}';
                                });
                            }
                        });
                    });

                    // Remove asset row
                    window.removeAssetRow = function(id) {
                        // Find the row associated with the given id
                        var row = document.getElementById('row-' + id);

                        // If the row exists, remove it from the DOM
                        if (row) {
                            row.remove();
                        } else {
                            console.log('Row with ID ' + id + ' not found.');
                        }
                    };
                </script>
                @endsection