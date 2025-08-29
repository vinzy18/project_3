@extends('backend.layout.app-master')

@section('content')
@section('css')

<!--Plugin CSS file with desired skin-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/css/ion.rangeSlider.min.css"/>
<link href="{!! url('assets/vendor/lightgallery/css/lightgallery.min.css') !!}" rel="stylesheet">
<link href="{!! url('assets/vendor/fileinput/fileinput.min.css') !!}" rel="stylesheet">
<style>
    .custom-textarea {
        background-color: #f9f9f9;
        border: 2px solid #007bff;
        border-radius: 10px;
        padding: 15px;
        font-size: 1.1em;
        color: #333;
    }
    .custom-textarea:focus {
        border-color: #0056b3;
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.25);
    }
</style>

@endsection


@php
use Carbon\Carbon;
use App\Models\User;
use App\Models\Status;
use App\Models\HistoryTicket;
use App\Models\MasterTipePelaporan;
use App\Models\MasterQualityCategory;
use App\Models\MasterHseCategory;
use App\Models\HRIS\MasterEmployee;

@endphp

<div class="row">
    <div class="col">
        <h4 class="card-title">HOC Employee Show</h4>
    </div>
    <div class="col-auto mb-3">
        @can('hoc_admin_show')
        <a href="{{ route('hoc.admin.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
        @endcan
    </div>
</div>
<div class="row">
    <div class="col-xl-9 col-xxl-8">
        <div class="card">
            <div class="card-body">
                <div class="media d-md-flex d-block border-bottom pb-sm-4 pb-2 mb-4 text-md-start text-center">
                    <div class="media-body">
                        <div class="d-md-flex d-block justify-content-between">
                            <h4 class="fs-22">HOC {{ $data['tipe_pelaporan']->name ?? '-' }}</h4>
                            @can('hoc_karyawan_edit')
                                @if ($data['hoc']->status_id == 2)
                                <button id="openModalBtn" class="btn btn-primary btn-xs mdi mdi-account-check processHoc" data-bs-toggle="modal" data-bs-target="#processHoc"> Process</button>
                                @elseif ($data['hoc']->status_id == 3)
                                <button id="openModalBtn" class="btn btn-primary btn-xs mdi mdi-account-check processHoc" data-bs-toggle="modal" data-bs-target="#processHoc"> Update</button>
                                @endif
                            @endcan
                        </div>
                        @if ($data['hoc']->type == 1)
                        <span class="text-primary d-block mb-3 text-start">Room Of Improvment: {{ $data['quality_category']->name ?? '-' }}</span>
                        <p class="fs-13 font-w200 text-start">
                            {{ $data['quality_specific']->name ?? '-' }}
                        </p>
                        @elseif ($data['hoc']->type == 2)
                        <span class="text-primary d-block mb-3 text-start">{{ $data['hse_category']->name ?? 'Test' }}</span>
                        @endif
                        @if ($data['hoc']->obs_action == 1)
                        <p class="fs-13 font-w200 text-start">
                            {{ $data['hoc']->safe_detail ?? 'Test' }}
                        </p>
                        @elseif($data['hoc']->obs_action == 2)
                            <p class="fs-13 font-w200 text-start">
                                {{ $data['hoc']->unsafe_detail ?? 'Test' }}
                            </p>
                        @elseif($data['hoc']->obs_action == 3)
                            <p class="fs-13 font-w200 text-start">
                                {{ $data['hoc']->nearmiss_detail ?? 'Test' }}
                            </p>
                        @endif
                    </div>
                </div>
                @if ($data['hoc']->type == 1 || $data['hoc']->obs_action == 2)
                <div class="row">
                    @if ($data['hoc']->risk_level == 3)
                    <div class="col-lg-3 col-md-4 col-xxl-4 mb-3">
                        <div class="media alert-danger p-3 rounded align-items-center">
                            <span class="mdi mdi-vector-polyline mdi-36px me-4 text-danger"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-danger">Impact</span>
                                <span class="fs-17 text-black">{{ $data['impact']->name ?? "-"}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-xxl-4 mb-3">
                        <div class="media alert-danger p-3 rounded align-items-center">
                            <span class="mdi mdi-speedometer mdi-36px me-4 text-danger"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-danger">Probability</span>
                                <span class="fs-17 text-black">{{ $data['probability']->name ?? "-"}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-xxl-4 mb-3">
                        <div class="media alert-danger p-3 rounded align-items-center">
                            <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-danger"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-danger">Risk Level</span>
                                <span class="fs-17 text-black">{{ $data['risk_level']->name }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-xxl-12 mb-3">
                        <div class="media alert-danger p-3 rounded align-items-center">
                            <span class="mdi mdi-calendar-month-outline mdi-36px me-4 text-danger"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-danger">End Date</span>
                                <span class="fs-17 text-black">
                                    {{ $data['hoc']->end_date }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @elseif ($data['hoc']->risk_level == 2)
                    <div class="col-lg-3 col-md-4 col-xxl-4 mb-3">
                        <div class="media alert-warning p-3 rounded align-items-center">
                            <span class="mdi mdi-vector-polyline mdi-36px me-4 text-warning"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-warning">Impact</span>
                                <span class="fs-17 text-black">{{ $data['impact']->name ?? "-"}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-xxl-4 mb-3">
                        <div class="media alert-warning p-3 rounded align-items-center">
                            <span class="mdi mdi-speedometer mdi-36px me-4 text-warning"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-warning">Probability</span>
                                <span class="fs-17 text-black">{{ $data['probability']->name ?? "-"}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-xxl-4 mb-3">
                        <div class="media alert-warning p-3 rounded align-items-center">
                            <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-warning"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-warning">Risk Level</span>
                                <span class="fs-17 text-black">{{ $data['risk_level']->name }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-xxl-12 mb-3">
                        <div class="media alert-warning p-3 rounded align-items-center">
                            <span class="mdi mdi-calendar-month-outline mdi-36px me-4 text-warning"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-warning">End Date</span>
                                <span class="fs-17 text-black">
                                    {{ $data['hoc']->end_date }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @elseif ($data['hoc']->risk_level == 1)
                    <div class="col-lg-3 col-md-4 col-xxl-4 mb-3">
                        <div class="media alert-primary p-3 rounded align-items-center">
                            <span class="mdi mdi-vector-polyline mdi-36px me-4 text-primary"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-primary">Impact</span>
                                <span class="fs-17 text-black">{{ $data['impact']->name ?? "-"}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-xxl-4 mb-3">
                        <div class="media alert-primary p-3 rounded align-items-center">
                            <span class="mdi mdi-speedometer mdi-36px me-4 text-primary"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-primary">Probability</span>
                                <span class="fs-17 text-black">{{ $data['probability']->name ?? "-"}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-xxl-4 mb-3">
                        <div class="media alert-primary p-3 rounded align-items-center">
                            <span class="mdi mdi-toolbox-outline mdi-36px me-4 text-primary"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-primary">Risk Level</span>
                                <span class="fs-17 text-black">{{ $data['risk_level']->name }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-xxl-12 mb-3">
                        <div class="media alert-primary p-3 rounded align-items-center">
                            <span class="mdi mdi-calendar-month-outline mdi-36px me-4 text-primary"></span>
                            <div class="media-body">
                                <span class="fs-12 d-block mb-1 text-primary">End Date</span>
                                <span class="fs-17 text-black">
                                    {{ $data['hoc']->end_date }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                @endif
                <div class="row">
                    <div class="col-lg-12">
                        <div id="accordion-nine" class="accordion accordion-active-header">
                            <div class="accordion__item">
                                <div class="accordion__header collapsed" data-bs-toggle="collapse" data-bs-target="#active-header_collapseTwo">
                                    <span class="accordion__header--icon"></span>
                                    <span class="accordion__header--text">HOC Details</span>
                                    <span class="accordion__header--indicator"></span>
                                </div>
                                <div id="active-header_collapseTwo" class="collapse accordion__body"  style="background-color: #e7e7e7; border-radius: 10px">
                                    <div class="accordion__body--text row pt-3 mt-1">
                                        <input type="text" id="tipe_pelaporan" value="{{ $data['hoc']->type }}" hidden>
                                        <input type="text" id="tipe_hse" value="{{ $data['hoc']->obs_action }}" hidden>
                                        @if ($data['hoc']->type == 1)
                                            <h4 class="mb-3" style="font-weight: bold">Quality Report {{ $data['hoc']->quality_report_type }}</h5>
                                        @elseif ($data['hoc']->type == 2)
                                            <h4 class="mb-3" style="font-weight: bold">Health, Safety, and Environment Report: {{ $data['hse_category']->name }}</h5>
                                        @endif
                                        <div class="row" id="detail_report">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <h6 class="text-label">Area kerja yang diamati</h6>
                                                    <input class="form-control disabled" type="text" id="working_area" name="working_area" value="{{ $data['hoc']->working_area }}" disabled>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <h6 class="text-label">Tanggal Observasi</h6>
                                                    <input class="form-control disabled" type="date" id="obs_date" name="obs_date"
                                                    value="{{ $data['hoc']->obs_date }}" disabled>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <h6 class="text-label">Waktu Observasi</h6>
                                                    <input class="form-control disabled" type="time" id="obs_time" name="obs_time" value="{{ $data['hoc']->obs_time }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Quality --}}
                                        @if ($data['hoc']->type == 1)
                                            <div class="row mb-4" id="quality">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <h6 class="text-label">Deskripsi dari pengamatan yang dilakukan</h6>
                                                        <textarea class="form-control disabled" type="text" id="quality_detail" name="quality_detail" rows="4" cols="50" disabled>{{ $data['hoc']->quality_detail }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <h6 class="text-label">Hal dilakukan segera untuk memperbaiki keadaan</h6>
                                                        <textarea class="form-control disabled" type="text" id="quality_respond" name="quality_respond" rows="4" cols="50" disabled>{{ $data['hoc']->quality_respond }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Health, Safety, Environment -->
                                        @if ($data['hoc']->type == 2)
                                            <div class="row mb-2" id="hse">

                                                @if ($data['hoc']->obs_action == 1)
                                                {{-- Safe Condition --}}
                                                <div id="safe">
                                                    <h5 class="my-2" style="font-weight: bold;">Kondisi/Tindakan Aman yang diamati</h5>
                                                    <div class="col-sm-10 mb-3">
                                                        <div class="form-group">
                                                            <input class="form-control mt-2 disabled" type="text" id="safe_detail" name="safe_detail" value="{{ $data['hoc']->safe_detail }}" disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- End of Safe Condition --}}
                                                @elseif ($data['hoc']->obs_action == 2)
                                                {{-- Unsafe Condition --}}
                                                <div id="unsafe" class="row">
                                                    @if ($data['hoc']->tindakan_kondisi == 'tindakan')
                                                        <div class="col-sm-12">
                                                            <div class="form-group">
                                                                <h6 class="text-label">Tindakan Tidak Aman yang diamati
                                                                <input class="form-control mt-2 disabled" type="text" id="tindakan_risk" name="tindakan_risk" value="{{ $data['tindakan'] }}" disabled>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="col-sm-12">
                                                            <div class="form-group">
                                                                <h6 class="text-label">Kondisi Tidak Aman yang diamati
                                                                <input class="form-control mt-2 disabled" type="text" id="kondisi_risk" name="kondisi_risk" value="{{ $data['kondisi'] }}" disabled>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Respon yang Telah Dilakukan Setelah Melihat Tindakan atau Kondisi Tidak Aman Tersebut (Perbaikan Langsung)</h6>
                                                            <textarea class="form-control mt-2 disabled" type="text" id="unsafe_response" name="unsafe_response" rows="4" cols="50" disabled>{{ $data['hoc']->unsafe_response }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- End of Unsafe Condition --}}
                                            @elseif ($data['hoc']->obs_action == 3)
                                                {{-- Nearmiss --}}
                                                <div class="row mb-2" id="nearmiss">
                                                    <h5 class="col-sm-12 my-3" style="font-weight: bold;">Nearmiss*</h5>
                                                    <div class="col-sm-12 mb-4">
                                                        <h6 class="text-label">Respon yang Telah Dilakukan Setelah Melihat Kejadian Nearmiss (Perbaikan Langsung)</h6>
                                                        <textarea class="form-control mt-2 disabled" type="text" id="nearmiss_response" name="nearmiss_response" placeholder="Respon..." rows="4" cols="50" disabled>{{ $data['hoc']->nearmiss_response }}</textarea>
                                                    </div>
                                                    <div class="col-sm-10 mb-4">
                                                        <h6 class="text-label">Apakah Laporan Kecelakaan sudah dibuat?</h6>
                                                        <div class="row col-md-4">
                                                            <div class="form-check col-sm-6 justify-content-center d-flex">
                                                                <input class="form-check-input disabled" type="radio" name="accident_report" id="accident_report1" @if($data['hoc']->accident_report == "Sudah") checked @endif  disabled>
                                                                <label class="form-check-label" style="font-weight: bold;" for="accident_report1">
                                                                    Sudah
                                                                </label>
                                                            </div>
                                                            <div class="form-check col-sm-6 justify-content-center d-flex">
                                                                <input class="form-check-input disabled" type="radio" name="accident_report" id="accident_report2" @if($data['hoc']->accident_report == "Belum") checked @endif disabled>
                                                                <label class="form-check-label" style="font-weight: bold;" for="accident_report2">
                                                                    Belum
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- End of Nearmiss --}}

                                                @endif
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            </div>
                            <div class="accordion__item">
                                <div class="accordion__header collapsed" data-bs-toggle="collapse" data-bs-target="#active-header_collapseFour">
                                    <span class="accordion__header--icon"></span>
                                    <span class="accordion__header--text">Evidences</span>
                                    <span class="accordion__header--indicator"></span>
                                </div>
                                <div id="active-header_collapseFour" class="collapse accordion__body"  style="background-color: #e7e7e7; border-radius: 10px">
                                    <div class="accordion__body--text row pt-3 mt-1">
                                        <div class="row">
                                            <div class="col-xl-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="profile-interest">
                                                            <h5 class="text-label">Evidences</h5>
                                                            <div class="row mt-4 sp4" id="lightgallery">
                                                                @foreach ($data['evidence'] as $item)
                                                                <a href="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" data-exthumbimage="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" data-src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" class="mb-1 col-lg-4 col-xl-4 col-sm-4 col-6">
                                                                    <img src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" alt="" class="img-fluid rounded" width="200" height="200">
                                                                </a>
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
                            <div class="accordion__item">
                                <div class="accordion__header collapsed" data-bs-toggle="collapse" data-bs-target="#active-header_collapseThree">
                                    <span class="accordion__header--icon"></span>
                                    <span class="accordion__header--text">Description</span>
                                    <span class="accordion__header--indicator"></span>
                                </div>
                                <div id="active-header_collapseThree" class="collapse accordion__body"  style="background-color: #e7e7e7; border-radius: 10px">
                                    <div class="accordion__body--text row pt-3 mt-1">
                                        <div class="row">
                                            <div class="col-lg-12 mb-4">
                                                <h6 class="text-label">Keterangan Manager</h6>
                                                <textarea class="form-control mt-2 disabled" type="text" id="pic_detail" name="pic_detail" rows="4" cols="50" disabled>{{ $data['hoc']->pic_detail }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-12 col-xxl-12 col-lg-12">
                        <h4 class="card-title">History HOC</h4>
                        <div id="DZ_W_TimeLine" class="widget-timeline px-4 dz-scroll height370 ps ps--active-y">
                            <ul class="timeline">
                                @foreach ($data['history'] as $item)
                                    @php
                                        $status = Status::where('id', $item->status_id)->first()->name;
                                        $report_type = MasterTipePelaporan::where('id', $item->report_type)->first()->name ?? null;
                                        $quality_report_type = MasterQualityCategory::where('id', $item->quality_report_type)->first()->name ?? null;
                                        $hse_report_type = MasterHseCategory::where('id', $item->hse_report_type)->first()->name ?? null;
                                    @endphp
                                    <li>
                                        @if ($status == 'Waiting')
                                            <div class="timeline-badge warning"></div>
                                        @elseif ($status == 'Assign')
                                            <div class="timeline-badge dark"></div>
                                        @elseif ($status == 'On Progress')
                                            <div class="timeline-badge info"></div>
                                        @elseif ($status == 'Resolve')
                                            <div class="timeline-badge primary"></div>
                                        @elseif ($status == 'Rejected')
                                            <div class="timeline-badge danger"></div>
                                        @endif
                                        <a class="timeline-panel text-muted" href="javascript:void(0);">
                                            <span>{{ Carbon::parse($item->updated_at)
                                                ->setTimezone(env('APP_TIMEZONE'))
                                                ->format('d/m/Y H:i') }}</span>
                                            <h6 class="mb-0">{{ $item->subject }} by <strong class="text-info">{{ User::where('id', $item->user_id)->first()->name ?? $item->user_name }}</strong></h6>
                                            @if ($quality_report_type)
                                                <p class="mb-0">{{ $report_type }}: {{ $quality_report_type }}</p>
                                            @elseif ($hse_report_type)
                                                <p class="mb-0">{{ $report_type }}: {{ $hse_report_type }}</p>
                                            @elseif (!empty($item->details))
                                                @if ($status == 'Rejected')
                                                <p class="mb-0 text-white">{{ $item->details }}</p>
                                                @else
                                                <p class="mb-0">{{ $item->details }}</p>
                                                @endif
                                            @endif
                                            @if (!empty($item->last_progress))
                                                @if ($item->last_progress < 50)
                                                    <h6>
                                                        <span class="text-end">{{ $item->last_progress }}%</span>
                                                    </h6>
                                                    <div class="progress-bar bg-danger progress-animated" style="width: {{ $item->last_progress }}%; height:10px;" role="progressbar">
                                                        <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                                    </div>
                                                @elseif ($item->last_progress >= 50 && $item->last_progress < 80)
                                                    <h6>
                                                        <span class="text-end">{{ $item->last_progress }}%</span>
                                                    </h6>
                                                    <div class="progress-bar bg-warning progress-animated" style="width: {{ $item->last_progress }}%; height:10px;" role="progressbar">
                                                        <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                                    </div>
                                                @elseif ($item->last_progress >= 80)
                                                    <h6>
                                                        <span class="text-end">{{ $item->last_progress }}%</span>
                                                    </h6>
                                                    <div class="progress-bar bg-success progress-animated" style="width: {{ $item->last_progress }}%; height:10px;" role="progressbar">
                                                        <span class="sr-only">{{ $item->last_progress }}% Complete</span>
                                                    </div>
                                                    @if ($status == 'Resolved' || $data['emp_evidence']->isNotEmpty())
                                                    <div class="ms-5 sp4" id="lightgallery">
                                                        @foreach ($data['emp_evidence'] as $item)
                                                        <a href="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" data-exthumbimage="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" data-src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" class="mb-1 col-lg-4 col-xl-4 col-sm-4 col-6">
                                                            <img src="data:image/{{$item->attachment_ext}};base64,{{ $item->attachment_img }}" alt="" class="img-fluid rounded" width="200" height="200">
                                                        </a>
                                                        @endforeach
                                                    </div>
                                                    @endif
                                                @endif
                                            @endif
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
    <div class="col-xl-3 col-xxl-4">
        <div class="row">
            <div class="col-xl-12 col-xxl-12 col-lg-12 col-sm-12">
                @if ($data['hoc']->status_id == 1)
                    <div class="widget-stat card bg-warning ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">HOC Status</p>
                                    <h3 class="text-white">{{ $data['status']->name ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($data['hoc']->status_id == 2)
                    <div class="widget-stat card bg-dark ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">HOC Status</p>
                                    <h3 class="text-white">{{ $data['status']->name ?? '-' }}</h3>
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
                @elseif ($data['hoc']->status_id == 3)
                    <div class="widget-stat card bg-primary ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">HOC Status</p>
                                    <h3 class="text-white">{{ $data['status']->name ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($data['hoc']->status_id == 6)
                    <div class="widget-stat card bg-success ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">HOC Status</p>
                                    <h3 class="text-white">{{ $data['status']->name ?? '-' }}</h3>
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
                @elseif ($data['hoc']->status_id == 11)
                    <div class="widget-stat card bg-danger ">
                        <div class="card-body p-4">
                            <div class="media">
                                <span class="me-3">
                                    <i class="mdi mdi-ticket-confirmation-outline"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">HOC Status</p>
                                    <h3 class="text-white">{{ $data['status']->name ?? '-' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-xl-12 col-xxl-12 col-lg-12 col-sm-12">
                <div class="row">
                    @if ($data['hoc']->escalation)
                    <div class="col-xl-12">
                        <div class="card overflow-hidden bg-image-2" >
                            <div class="card-header  border-0">
                                <div>
                                    <p class="mb-2 font-w100">Department In Charge</p>
                                    <h3 class="mb-0 fs-17 font-w600">
                                        {{ $data['department']->nama_departemen }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-lg-12">
                        <div id="accordion-nine" class="accordion accordion-active-header">
                            <div class="accordion__item">
                                <div class="accordion__header" data-bs-toggle="collapse" data-bs-target="#active-header_collapseOne">
                                    <span class="accordion__header--icon"></span>
                                    <span class="accordion__header--text">Requestor</span>
                                    <span class="accordion__header--indicator"></span>
                                </div>
                                <div id="active-header_collapseOne" class="collapse accordion__body show"  style="background-color: #e7e7e7; border-radius: 10px">
                                    <div class="row pt-3 mt-1 accordion__body--text">
                                        <div class="col-lg-12 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Full Name</h6>
                                                <input type="text" name="full_name" class="form-control disabled" value="{{ $data['employee']->nama_karyawan }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Lokasi Kerja</h6>
                                                <input type="text" name="working_location" class="form-control disabled" value="{{ $data['employee']->lokasi_kerja }}" required disabled>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Departemen</h6>
                                                <input type="text" name="department" class="form-control disabled" value="{{ $data['employee']->department_name }}" required disabled>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Email Address</h6>
                                                <input type="email" class="form-control disabled" id="email" name="email" aria-describedby="inputGroupPrepend2" value="{{ $data['employee']->corporate_mail }}" required disabled>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Phone Number</h6>
                                                <input type="text" name="phone" class="form-control disabled" value="{{ $data['employee']->mobile_number }}" required disabled>
                                            </div>
                                        </div>
                                        @if ($data['hoc']->site_location)
                                        <div class="col-lg-12 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Lokasi Site</h6>
                                                <input type="text" name="site_location" class="form-control disabled" value="{{ $data['hoc']->site_location }}" required disabled>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div id="accordion-nine" class="accordion accordion-active-header">
                            <div class="accordion__item">
                                <div class="accordion__header" data-bs-toggle="collapse" data-bs-target="#active-header_collapseFive">
                                    <span class="accordion__header--icon"></span>
                                    <span class="accordion__header--text">Assign To</span>
                                    <span class="accordion__header--indicator"></span>
                                </div>
                                <div id="active-header_collapseFive" class="collapse accordion__body show"  style="background-color: #e7e7e7; border-radius: 10px">
                                    <div class="row pt-3 mt-1 accordion__body--text">
                                        <div class="col-lg-12 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Full Name</h6>
                                                <input type="text" name="full_name" class="form-control disabled" value="{{ $data['admin']->nama_karyawan ?? "-" }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Phone Number</h6>
                                                <input type="text" name="phone" class="form-control disabled" value="{{ $data['admin']->mobile_number ?? "-"}}" required disabled>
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
    </div>
    @include('backend.qhse.karyawan.process')
</div>
@endsection

@section('script')

<!--Plugin JavaScript file-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/js/ion.rangeSlider.min.js"></script>
<script src="{!! url('assets/vendor/lightgallery/js/lightgallery-all.min.js') !!}"></script>
<script src="{!! url('assets/vendor/fileinput/fileinput.min.js') !!}"></script>

<script>

    $(document).ready(function() {

        var tipePelaporan = $('#tipe_pelaporan').val();

        console.log(tipePelaporan);

        if(tipePelaporan == 1){
            $('#quality').show();
            $('#hse').remove();
        } else if(tipePelaporan == 2){
            $('#hse').show();
            $('#quality').remove();
        }

        var tipeHse = $('#tipe_hse').val();

        console.log(tipeHse);

        if(tipeHse == 1){
            $('#safe').show();
            $('#unsafe').remove();
            $('#nearmiss').remove();
        } else if(tipeHse == 2){
            $('#safe').remove();
            $('#unsafe').show();
            $('#nearmiss').remove();
        } else if(tipeHse == 3){
            $('#safe').remove();
            $('#unsafe').remove();
            $('#nearmiss').show();
        }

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
            fileActionSettings :{
                showUpload: false,
                showZoom: false,
                removeIcon: "<i class='fa fa-times'></i>",
            },
            dropZoneEnabled: false,
            maxFileSize: 2048,
        })

        $("#multiplefileupload").on('click', function() {
            $('#multiplefileupload').fileinput('clear');
        })

        $('#progress').on('change', function(){
            let progress = $(this).val();
            if(progress == 100){
                $('#evidence').prop('hidden', false);
            } else {
                $('#evidence').prop('hidden', true);
            }
        })

        $('#process-btn').on('click', function(event){
            event.preventDefault();

            var error = false;
            if(!$('#employee_detail').val()){
                error = true
                $(this).css("border-color", "red");
            } else {
                $(this).css("border-color", "green");
            }

            if(error){
                Swal.fire({
                    title: "Fill the description!",
                    icon: "error",
                    text: "Please fill the description field!",
                    confirmButtonText: "Close",
                });
                return false;
            } else {
                Swal.fire({
                    title: "Process this HOC?",
                    text: "You can read again if you are not sure",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Process"
                }).then((result) => {

                    if (result.isConfirmed) {
                        Swal.fire({
                        title: "Processed!",
                        text: "HOC has been processed.",
                        icon: "success"
                        });
                        $('#processForm').submit();
                    }

                });
            }
        })

        $('#update-btn').on('click', function(event){
            event.preventDefault();

            var error = false;
            if(!$('#employee_detail').val()){
                error = true
                $(this).css("border-color", "red");
            } else {
                $(this).css("border-color", "green");
            }

            if(error){
                Swal.fire({
                    title: "Fill the description!",
                    icon: "error",
                    text: "Please fill the description field!",
                    confirmButtonText: "Close",
                });
                return false;
            } else {
                if($('#progress').val() == 100){
                    Swal.fire({
                        title: "Resolve?",
                        text: "Better cross-check if you're not sure",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Resolved!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: "Resolved!",
                                text: "HOC has been resolved.",
                                icon: "success"
                            });
                            $('#processForm').submit();
                        }
                    });
                } else {
                    Swal.fire({
                        title: "Update this HOC?",
                        text: "You can read again if you are not sure",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Update"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                            title: "Updated!",
                            text: "HOC has been updated.",
                            icon: "success"
                            });
                            $('#processForm').submit();
                        }
                    });
                }
            }
        })

    });

    $("#progress").ionRangeSlider({
        min: 0,
        max: 100,
        grid: true
    });

</script>

<script>
    document.getElementById('multiplefileupload').addEventListener('change', function(event) {
        const files = event.target.files;
        let invalidFileFound = false;
        let totalSize = 0;
        let maxSize = 2 * 1024 * 1024;
        let errorMsg = '';

        console.log(files);

        for (const file of files) {
            totalSize += file.size;

            if (!file.type.startsWith('image/')) {
                invalidFileFound = true;
                errorMsg = 'Only Picture File allowed!';
                break;
            }

            if (totalSize > maxSize || file.size > maxSize){
                invalidFileFound = true;
                errorMsg = 'Restricted to 2MB Total File Size!';
                break;
            }
        }

        if (invalidFileFound) {
            // Tampilkan pesan error menggunakan SweetAlert
            Swal.fire({
                icon: 'error',
                title: 'Invalid File',
                text: errorMsg,
            });
            // Kosongkan input file
            event.target.value = '';
        }
    });
</script>

@endsection
