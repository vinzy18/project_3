<form id="assignForm" method="POST">
    @csrf
    <div id="assignModal" class="modal fade bd-example-modal-xl" data-bs-keyboard="false" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">HOC Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div id="accordion-nine" class="accordion accordion-active-header">
                            <div class="accordion__item">
                                <div class="accordion__header" data-bs-toggle="collapse" data-bs-target="#active-header_collapseOne">
                                    <span class="accordion__header--icon"></span>
                                    <span class="accordion__header--text">Requestor Details</span>
                                    <span class="accordion__header--indicator"></span>
                                </div>
                                <div id="active-header_collapseOne" class="collapse accordion__body show"  style="background-color: #e7e7e7; border-radius: 10px">
                                    <div class="row pt-3 mt-1 accordion__body--text">
                                        <div class="col-lg-4 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Full Name</h6>
                                                <input type="text" name="full_name" id="full_name" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Lokasi Kerja</h6>
                                                <input type="text" name="working_location" id="working_location" class="form-control"  required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Departemen</h6>
                                                <input type="text" name="department" id="department"class="form-control disabled"  required disabled>
                                            </div>
                                        </div>
                                        <div class="col-lg-5 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Email Address</h6>
                                                <input type="email" class="form-control" id="email" name="email" aria-describedby="inputGroupPrepend2" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mb-2">
                                            <div class="form-group">
                                                <h6 class="text-label">Phone Number<h6>
                                                <input type="text" name="phone" id="phone" class="form-control" required>
                                            </div>
                                        </div>
                                        {{-- @if ($data['hoc']->site_location) --}}
                                        <div class="col-lg-4 mb-2" id="site">
                                            <div class="form-group">
                                                <h6 class="text-label">Lokasi Site</h6>
                                                <input type="text" name="site_location" class="form-control disabled" disabled>
                                            </div>
                                        </div>
                                        {{-- @endif --}}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion__item">
                                <div class="accordion__header collapsed" data-bs-toggle="collapse" data-bs-target="#active-header_collapseTwo">
                                    <span class="accordion__header--icon"></span>
                                    <span class="accordion__header--text">HOC Details</span>
                                    <span class="accordion__header--indicator"></span>
                                </div>
                                <div id="active-header_collapseTwo" class="collapse accordion__body"  style="background-color: #e7e7e7; border-radius: 10px">
                                    <div class="accordion__body--text row pt-3 mt-1">
                                        <h4 class="mb-3" id="breadcrumbs" style="font-weight: bold"></h4>
                                        <div class="row" id="detail_report">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <h6 class="text-label">Area kerja yang diamati</h6>
                                                    <input class="form-control disabled" type="text" id="working_area" name="working_area" disabled>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <h6 class="text-label">Tanggal Observasi</h6>
                                                    <input class="form-control disabled" type="date" id="obs_date" name="obs_date" disabled>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <h6 class="text-label">Waktu Observasi</h6>
                                                    <input class="form-control disabled" type="time" id="obs_time" name="obs_time" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Quality --}}
                                        <div class="row mb-4" id="quality">
                                            <h5 class="col-sm-12" id="quality_category" style="font-weight: bold;"></h5>
                                            <div class="col-sm-12 mb-3">
                                                <input class="form-control disabled" type="text" id="quality_specific" name="quality_specific" disabled>
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <div class="form-group">
                                                    <h6 class="text-label">Deskripsi dari pengamatan yang dilakukan</h6>
                                                    <textarea class="form-control disabled" type="text" id="quality_detail" name="quality_detail" value="" disabled></textarea>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <div class="form-group">
                                                    <h6 class="text-label">Hal dilakukan segera untuk memperbaiki keadaan</h6>
                                                    <textarea class="form-control disabled" type="text" id="quality_respond" name="quality_respond" value="" disabled></textarea>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 mb-3">
                                                <h6 class="text-label">Dampak Risiko*</h6>
                                                <select id="quality_impact" name="impact" class="col-sm-4 select2 form-select custom-select required" style="width: 100%; height:36px;" required>
                                                </select>
                                            </div>
                                            <div class="col-sm-4 mb-3">
                                                <h6 class="text-label">Kemungkinan Risiko*</h6>
                                                <select id="quality_probability" name="probability" class="col-sm-4 select2 form-select custom-select required" style="width: 100%; height:36px;" required>
                                                </select>
                                            </div>
                                            <div class="col-sm-4 mb-3">
                                                <h6 class="text-label">Matrix Level Risiko*</h6>
                                                <select id="quality_risk_level" name="risk_level" class="col-sm-4 select2 form-select custom-select required quality_risk_level" style="width: 100%; height:36px;" required readonly>
                                                </select>
                                            </div>
                                            <div class="col-sm-4 mb-3">
                                                <h6 class="text-label">Department yang bertanggungjawab*</h6>
                                                <select id="quality_escalation" name="escalation" class="col-sm-4 select2 form-select mt-2 custom-select disabled required" style="width: 100%; height:36px;" required>
                                                </select>
                                            </div>
                                            <div class="col-sm-4 mb-3">
                                                <h6 class="text-label">Tenggat waktu penyelesaian*</h6>
                                                <input class="form-control mt-2 required" type="date" id="quality_end_date" name="end_date" required readonly>
                                            </div>
                                            <div class="col-lg-4 mb-4">
                                                <div class="form-group">
                                                    <h6 class="text-label">Assign To*</h6>
                                                    <select name="assign_to_id" class="col-lg-4 select2 form-select mt-2 custom-select d-block required" required>
                                                        <option value="" selected></option>
                                                        @foreach ($data['admin'] as $admin)
                                                            <option value="{{ $admin->nik_karyawan }}">{{ $admin->nama_karyawan }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Health, Safety, Environment -->
                                        <div class="row mb-4" id="hse">
                                            {{-- Safe Condition --}}
                                            <div id="safe" style="display: none;">
                                                <h5 class="my-2" style="font-weight: bold;">Kondisi/Tindakan Aman</h5>
                                                <div class="col-sm-10 mb-3">
                                                    <div class="form-group">
                                                        <h6 class="text-label">Rincian dari Tindakan atau Kondisi Aman yang diamati
                                                        <textarea class="form-control mt-2 disabled" type="text" id="safe_detail" name="safe_detail" disabled></textarea>
                                                    </div>
                                                </div>
                                                {{-- <div class="col-sm-10 mb-4">
                                                    <h6 class="text-label">Evidence/Bukti
                                                    <input class="form-control mt-2" type="file" name="safe_evidence" id="safe_evidence" required>
                                                </div> --}}
                                            </div>
                                            {{-- End of Safe Condition --}}

                                            {{-- Unsafe Condition --}}
                                            <div id="unsafe" class="row"  style="display: none;">
                                                {{-- Kondisi / Tindakan (JQuery) --}}
                                                <div id="tindakan_kondisi"></div>
                                                <div class="col-sm-6 mb-3">
                                                    <div class="form-group">
                                                        <h6 class="text-label">Rincian dari Tindakan atau Kondisi Tidak Aman yang Diamati
                                                        <textarea class="form-control mt-2 disabled" type="text" id="unsafe_detail" name="unsafe_detail" value="" disabled></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 mb-3">
                                                    <div class="form-group">
                                                        <h6 class="text-label">Respon yang Telah Dilakukan Setelah Melihat Tindakan atau Kondisi Tidak Aman Tersebut (Perbaikan Langsung)</h6>
                                                        <textarea class="form-control mt-2 disabled" type="text" id="unsafe_response" name="unsafe_response" value="" disabled></textarea>
                                                    </div>
                                                </div>
                                                {{-- <div class="col-sm-10 mb-4">
                                                    <h6 class="text-label">Evidence/Bukti
                                                    <input class="form-control mt-2 disabled" type="file" name="unsafe_evidence" id="unsafe_evidence" disabled>
                                                </div> --}}

                                                <div class="row">
                                                    <div class="col-lg-4 mb-3">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Probability Temuan Terjadi*</h6>
                                                            <select id="probability" name="probability" class="col-lg-3 select2 form-select mb-3 custom-select probability required" required>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 mb-3">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Dampak Akibat Terjadinya Temuan*</h6>
                                                            <select id="impact" name="impact" class="col-lg-3 select2 form-select mb-3 custom-select required" required>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 mb-3">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Matrix Level Risiko*</h6>
                                                            <select id="risk_level" name="risk_level" class="col-lg-3 select2 form-select mb-3 custom-select required risk_level" required readonly>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-6 mb-4">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Department yang bertanggungjawab*</h6>
                                                            <select id="escalation" name="escalation" class="col-lg-5 select2 form-select mt-2 custom-select required" required>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 mb-4">
                                                        <div class="form-group">
                                                            <h6 class="text-label">Tenggat waktu penyelesaian*</h6>
                                                            <input class="form-control mt-2 disabled required" type="date" id="hse_end_date" name="end_date" placeholder="Rincian Tindakan" required readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- End of Unsafe Condition --}}

                                            {{-- Nearmiss --}}
                                            <div class="row mb-2" id="nearmiss" style="display: none;">
                                                <h5 class="col-sm-12 my-3" style="font-weight: bold;">Nearmiss*</h5>
                                                <div class="col-sm-6 mb-3">
                                                    <h6 class="text-label">Rincian dari Kejadian Nearmiss yang Diamati</h6>
                                                    <textarea class="form-control mt-2 disabled" type="text" id="nearmiss_detail" name="nearmiss_detail" value="" disabled></textarea>
                                                </div>
                                                <div class="col-sm-6 mb-4">
                                                    <h6 class="text-label">Respon yang Telah Dilakukan Setelah Melihat Kejadian Nearmiss (Perbaikan Langsung)</h6>
                                                    <textarea class="form-control mt-2 disabled" type="text" id="nearmiss_response" name="nearmiss_response"
                                                        placeholder="Respon..." disabled></textarea>
                                                </div>
                                                <div class="col-sm-10 mb-4">
                                                    <h6 class="text-label">Apakah Laporan Kecelakaan sudah dibuat?</h6>
                                                    <div class="row col-md-4">
                                                        <div class="form-check col-sm-6 justify-content-center d-flex">
                                                            <input class="form-check-input disabled" type="radio" name="accident_report" id="accident_report1" disabled>
                                                            <label class="form-check-label" style="font-weight: bold;" for="accident_report1">
                                                                Sudah
                                                            </label>
                                                        </div>
                                                        <div class="form-check col-sm-6 justify-content-center d-flex">
                                                            <input class="form-check-input disabled" type="radio" name="accident_report" id="accident_report2" disabled>
                                                            <label class="form-check-label" style="font-weight: bold;" for="accident_report2">
                                                                Belum
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- <div class="col-sm-10 mb-4">
                                                    <h6 class="text-label">Evidence/Bukti
                                                    <input class="form-control mt-2 disabled" type="file" name="nearmiss_evidence" id="nearmiss_evidence" disabled>
                                                </div> --}}
                                            </div>
                                            {{-- End of Nearmiss --}}


                                            <div class="col-lg-6 mb-4">
                                                <div class="form-group">
                                                    <h6 class="text-label">Assign To*</h6>
                                                    <select name="assign_to_id" class="col-lg-5 select2 form-select mt-2 custom-select d-block assign_to_id required" required>
                                                        <option value=""></option>
                                                        @foreach ($data['admin'] as $admin)
                                                            <option value="{{ $admin->nik_karyawan }}">{{ $admin->nama_karyawan }}</option>
                                                        @endforeach
                                                    </select>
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
                                                <h6 class="text-label">Keterangan Manager*</h6>
                                                <textarea class="form-control mt-2 required" type="text" id="pic_detail" name="pic_detail" rows="4" cols="50" required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    @can('hoc_admin_reject')
                    <button type="button" id="reject-btn" class="btn btn-danger light">Reject</button>
                    @endcan
                    @can('hoc_admin_assign')
                    <button type="button" id="assign-btn" class="btn btn-warning light">Assign</button>
                    <button type="button" id="resolved-btn" class="btn btn-primary light">Resolved</button>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</form>




