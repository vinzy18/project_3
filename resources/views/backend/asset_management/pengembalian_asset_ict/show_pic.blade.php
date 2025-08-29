@extends('backend.layout.app-master')

@section('content')
@php
use Carbon\Carbon;
use App\Models\User;
@endphp
<div class="page-titles">
    <div class="row">
        <div class="col-md-6">
            @if (auth()->user()->can('access_penyerahan_asset_ict'))
                <a href="{{ route('pengembalian.asset.ict.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
            @else
                <a href="{{ route('profile.view') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
            @endif
        </div>
        <div class="col-md-6 text-end">
            @if ($data['form_return']->acknowledge_sign != 'done' && $data['form_return']->receiver_sign == 'done' && $data['form_return']->deliverer_sign == 'done' && $data['form_return']->manager_dept_sign == 'done' && auth()->user()->can('penyerahan_asset_ict_approve'))
                <button type="button" class="btn btn-success btn-xs mb-2" data-id="{{ $data['form_return']->id }}" id="btn_approve"> Approve</button>
            @endif
        </div>
    </div>
</div>
<div class="col-xl-12 col-lg-12">
    <div class="card  card-bx m-b30">
        <div class="card-header">
            <div class="col">
                <h6 class="title">Asset Detail</h6>
            </div>
            <div class="col-auto">
                <a href="{{ route('penyerahan.asset.ict.pic.print_qrcode', [$data['form_handover']->id, $data['asset_handover']->asset_id]) }}" class="badge badge-pill badge-success mdi mdi-qrcode btn_generate m-1" target="_blank" data-id="{{ $data['form_handover']->id }}" data-asset_id="{{ $data['asset_handover']->asset_id }}" > Generate QR</a> &nbsp;
                @if ($data['asset_handover']->ownership_status == 'ACTIVE')
                    <span class="badge badge-success">ACTIVE</span>
                @elseif ($data['asset_return']->returning_status == 'RETURNED')
                    <span class="badge badge-danger">RETURNED</span>
                @else
                    <span class="badge badge-warning">{{ $data['asset_return']->returning_status }}</span>
                @endif
            </div>
        </div>
        <div class="asset-detail">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6 mb-5 text-center">
                        <label class="form-label fw-bold">Handover Form</label>
                        <h4>{{ $data['form_handover']->form_number ?? '' }}</h4>
                    </div>
                    <div class="col-sm-6 mb-5 text-center">
                        <label class="form-label fw-bold">Returning Form</label>
                        <h4>{{ $data['form_return']->form_number ?? '-' }}</h4>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-bold">Asset No</label>
                        <p>{{ $data['asset_return']->asset_number }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-bold">Asset Name</label>
                        <p>{{ $data['asset_return']->asset_name }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-bold">Host Name</label>
                        <p>{{ $data['asset_master']->hostname }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-bold">Serial Number</label>
                        <p>{{ $data['asset_master']->serial_number }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-bold">Item Category</label>
                        <p>{{ $data['asset_master']->category_item_name }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-bold">Inventory No</label>
                        <p>{{ $data['asset_master']->inventory_number }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-bold">Handover Date</label>
                        <p>{{ Carbon::parse($data['asset_handover']->created_at)->format('j F Y') }} </p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-bold">Return Date</label>
                        <p>{{ !empty($data['asset_return']->created_at) ? Carbon::parse($data['asset_return']->created_at)->format('j F Y') : '-' }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-bold">PIC Name</label>
                        <p>{{ $data['asset_handover']->pic_name }}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Nav tabs -->
                            <div class="row">
                                <div class="col-md-10 default-tab">
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#accesories" aria-selected="false" role="tab" tabindex="-1">Items of this Form</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#data-backup" aria-selected="false" role="tab" tabindex="-1">Datas Backup</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#app-backup" aria-selected="false" role="tab" tabindex="-1">Applications Backup</a>
                                        </li>
                                        @if ($data['asset_handover']->project_id)
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" data-bs-toggle="tab" href="#users" aria-selected="false" role="tab" tabindex="-1">History User Owner</a>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                                <div class="col-md-2 text-center">
                                    <button type="button" id="btn-reset" class="btn btn-xs btn-secondary">Reset Owner</button>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane fade" id="accesories" role="tabpanel">
                                    <div class="pt-4">
                                        <div class="table-responsive">
                                            <table id="datatable-acc" class="display table table-auto table-hover" style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 200px;">Item Code</th>
                                                        <th style="width: 400px;">Item Name</th>
                                                        <th style="width: 150px;">Item Status</th>
                                                        <th style="width: 75px;" class="text-center">Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['item_return'] as $item)
                                                    <tr>
                                                        <td>{{ $item->item_code }}</td>
                                                        <td>{{ $item->item_name }}</td>
                                                        <td>@if ($item->status == 'ACTIVE')
                                                                <span class="badge badge-success">ACTIVE</span>
                                                            @elseif ($item->status == 'RETURNED')
                                                                <span class="badge badge-danger">RETURNED</span>
                                                            @else
                                                                <span class="badge badge-warning">{{ $item->status }}</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $item->qty }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                @if ($data['app_backup'] || $data['data_backup'])
                                    <div class="tab-pane fade" id="data-backup" role="tabpanel">
                                        <div class="pt-4">
                                            <div class="table-responsive">
                                                <table id="datatable-file" class="display table table-auto table-hover" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>File Name</th>
                                                            <th>File Locaction</th>
                                                            <th style="width: 300px;">Period</th>
                                                            <th>Size (KB)</th>
                                                            <th>Description</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($data['data_backup'] as $dt)
                                                            <tr>
                                                                <td>{{ $dt->file_name }}</td>
                                                                <td>{{ $dt->file_loc }}</td>
                                                                <td>{{ Carbon::parse($dt->start_period)->setTimezone(env('APP_TIMEZONE'))->format('j F Y') }} - {{ Carbon::parse($dt->end_period)->setTimezone(env('APP_TIMEZONE'))->format('j F Y') }}</td>
                                                                <td>{{ $dt->file_size }}</td>
                                                                <td>{{ $dt->description }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="app-backup" role="tabpanel">
                                        <div class="pt-4">
                                            <div class="table-responsive">
                                                <table id="datatable-app" class="display table table-auto table-hover" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 200px;">Application Name</th>
                                                            <th style="width: 400px;">Username</th>
                                                            <th style="width: 150px;">Password</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($data['app_backup'] as $list)
                                                            <tr>
                                                                <td>{{ $list->app_name }}</td>
                                                                <td>{{ $list->username }}</td>
                                                                <td>{{ $list->password }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="tab-pane fade" id="users" role="tabpanel">
                                    <div class="pt-4">
                                        <div class="table-responsive">
                                            <table id="datatable-users" class="display table table-auto table-hover" style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 200px;">Fullname</th>
                                                        <th style="width: 150px;">NIK</th>
                                                        <th style="width: 400px;">Location</th>
                                                        <th style="width: 200px;">Date of Fill Data</th>
                                                        <th style="width: 75px;" class="text-center">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['history_owner'] as $user)
                                                    <tr>
                                                        <td>{{ $user->user_name }}</td>
                                                        <td>{{ $user->user_nik }}</td>
                                                        <td>{{ $user->location }}</td>
                                                        <td>{{ Carbon::parse($user->created_at)->format('j F Y') }}</td>
                                                        <td class="text-center">
                                                            @if ($user->status_asset == 'active')
                                                                <span class="badge badge-success">Active</span>
                                                            @else
                                                                <span class="badge badge-warning">Not Active</span>
                                                            @endif
                                                        </td>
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
                </div>
            </div>
            @if ($data['reset_user'] == true)
                <h3 class="text-center"><b>Note: You have to reset owner of asset first to complete your returning.</b></h3>
            @endif
            <div class="card-footer">
                <div class="col-xl-12 col-xxl-12 col-lg-12 mt-5">
                    <h4 class="card-title">Handover History</h4>
                    <div id="DZ_W_TimeLine" class="widget-timeline px-4 dz-scroll height370 ps ps--active-y">
                        <ul class="timeline">
                            @foreach ($data['history_handover'] as $item)
                                <li>
                                    @if ($item->action_user == 'initiate')
                                        <div class="timeline-badge primary"></div>
                                    @elseif ($item->action_user == 'agree')
                                        <div class="timeline-badge dark"></div>
                                    @elseif ($item->action_user == 'manager_approve')
                                        <div class="timeline-badge info"></div>
                                    @elseif ($item->action_user == 'ict_approve')
                                        <div class="timeline-badge success"></div>
                                    @endif
                                    <a class="timeline-panel text-muted" href="javascript:void(0);">
                                        <span>{{ Carbon::parse($item->updated_at)
                                            ->setTimezone(env('APP_TIMEZONE'))
                                            ->format('d/m/Y H:i') }}</span>
                                        <h6 class="mb-0">{{ $item->subject }} by <strong class="text-info">{{ User::where('id', $item->user_id)->first()->name ?? $item->user_name }}</strong></h6>
                                        <p>{{ $item->description }} <b>{{ $item->status }}</b></p>
                                    </a>
                                </li>
                            @endforeach
                                <li>
                                    <div class="timeline-badge success"></div>
                                </li>
                        </ul>
                    <div class="ps__rail-x" style="left: 0px; bottom: 0px;"><div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div></div><div class="ps__rail-y" style="top: 0px; height: 370px; right: 0px;"><div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 295px;"></div></div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {

        $('#btn_approve').on('click', function(){
            var id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure want to approve Return Form ID ' + id + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ok',
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('pengembalian.asset.ict.approve') }}",
                        method: "POST",
                        headers: {'x-csrf-token': "{{ csrf_token() }}" },
                        data: {
                            id: id,
                            user_type: 'superior',
                        },
                        dataType: "json",
                        beforeSend :function() {
                            Swal.fire('Please wait')
                            Swal.showLoading()
                        },
                        success:function(res)
                        {
                            swal.fire({
                                title: "Success!",
                                text: res.message,
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                            window.location.reload();
                        },
                        error:function(res)
                        {
                            swal.fire({
                                title: "Failed!",
                                text: res.responseJSON.error,
                                icon: "error",
                            });
                        }
                    });
                }
            })
        })

        // Sembunyikan tombol reset saat pertama kali halaman dimuat
        $("#btn-reset").hide();

        // Event saat tab diubah
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            var target = $(e.target).attr("href"); // Ambil ID tab yang aktif

            if (target === "#users") {
                $("#btn-reset").show();  // Tampilkan tombol jika tab #users aktif
            } else {
                $("#btn-reset").hide();  // Sembunyikan jika tab lain aktif
            }
        });

        $("#btn-reset").on('click', function() {
            let id = {{ $data['asset_handover']->id }};

            console.log(id)
            Swal.fire({
                title: 'You will reset the user of this asset. Are you sure?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ok',
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('penyerahan.asset.ict.pic.deactive.asset.user') }}",
                        method: "POST",
                        headers: {'x-csrf-token': "{{ csrf_token() }}" },
                        data: {
                            handover_pic_id: id,
                        },
                        dataType: "json",
                        beforeSend :function() {
                            Swal.fire('Please wait')
                            Swal.showLoading()
                        },
                        success:function(res)
                        {
                            swal.fire({
                                title: "Success!",
                                text: res.message,
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                            window.location.reload();
                        },
                        error:function(res)
                        {
                            swal.fire({
                                title: "Failed!",
                                text: res.responseJSON.error,
                                icon: "error",
                            });
                        }
                    });
                }
            })
        });

    })

</script>
@endsection
