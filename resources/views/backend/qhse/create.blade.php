<form action="{{ route('hoc.store') }}" method="POST" class="needs-validation" novalidate id="form_hoc" enctype="multipart/form-data">
    @csrf
    <div id="createModal1" class="modal fade bd-example-modal-xl" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hazard Observation Card</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>

                    <div class="modal-body">

                        <input type="text" id="user_id" name="user_id" value="{{ $data['userid'] }}" hidden>
                        <input type="text" id="department_id" name="department_id" value="{{ $data['department_id'] }}" hidden>
                        <input type="text" id="created_by" name="created_by" value="{{ $data['created_by'] }}" hidden>
                        <input type="text" id="nik" name="nik" value="{{ $data['nik'] }}" hidden>
                        <input type="text" id="status_id" name="status_id" value="1" hidden>
                        <input type="text" id="progress" name="progress" hidden>
                        {{-- Lokasi Site --}}
                        @if ($data['work_location'] == "Site")
                        <div class="form-group row mb-4" id="site">
                            <h5 class="col-sm-12" style="font-weight: bold;">Lokasi Site*</h5>
                            <div class="col-sm-6">
                                <h6 class="text-muted fw-400">Nama Spesifik Lokasi Site <span class="text-danger">(Perusahaan - Site)</span></h6>
                                <input class="form-control required" type="text" id="site_location" name="site_location" placeholder="Contoh: MP - Kolaka" required>
                                    <div class="invalid-feedback">
                                        Please fill this field.
                                    </div>
                            </div>
                        </div>
                        @endif
                        {{-- Rincian Pelaporan --}}
                        <div class="form-group row mb-4" id="detail_report">
                            <h5 class="col-sm-12" style="font-weight: bold;">Rincian Pelaporan*</h5>
                            <div class="col-sm-6">
                                <h6 class="text-muted fw-400">Area kerja yang diamati <span class="text-danger">(Lokasi Spesifik)</span></h6>
                                <input class="form-control required" type="text" id="working_area" name="working_area"
                                    placeholder="Tempat/Area Temuan (Contoh: Pantry BOP Lt. 2)" required>
                                    <div class="invalid-feedback">
                                        Please fill this field.
                                    </div>
                            </div>
                            <div class="col-sm-3">
                                <h6 class="text-muted fw-400">Tanggal Observasi</h6>
                                <input class="form-control required" type="date" id="obs_date" name="obs_date"
                                    placeholder="Tanggal Observasi" required>
                                <div class="invalid-feedback">
                                    Please fill this field.
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <h6 class="text-muted fw-400">Waktu Observasi</h6>
                                <input class="form-control required" type="time" id="obs_time" name="obs_time"
                                    placeholder="Waktu Observasi" required>
                                <div class="invalid-feedback">
                                    Please fill this field.
                                </div>
                            </div>
                        </div>

                        {{-- Jenis Pelaporan --}}
                        <div class="form-group row mb-4" id="report_type">
                            <h5 class="col-sm-12" style="font-weight: bold;">Jenis Pelaporan*</h5>
                            <div class="col-sm-3">
                                <h6 class="text-muted fw-400">Quality/HSE</h6>
                                <select id="type" name="type" class="select2 form-select mb-3 custom-select" style="width: 100%; height:36px;">
                                    <option value=""></option>
                                    @foreach ($data['tipe'] as $tipe)
                                        <option value="{{ $tipe->id }}">{{ $tipe->name }}</option>
                                    @endforeach
                                </select>
                                {{-- <select id="type" name="type" class="select2 custom-select form-select mb-3"
                                    style="width: 100%; height:36px;" required>
                                    <option value="" selected>Select</option>
                                    <option value="1">Quality</option>
                                    <option value="2">Health, Safety and Environment</option>
                                </select> --}}
                            </div>
                            <div class="invalid-feedback">
                                Please fill this field.
                            </div>
                        </div>

                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="next-page" class="btn btn-primary">Next Page</button>
                </div>
            </div>
        </div>
    </div>
    <div id="createModal2" class="modal fade bd-example-modal-xl" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hazard Observation Card</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                    <div class="modal-body">

                        <!-- Health, Safety, Environment -->
                        <div class=" form-group row mb-2" id="hse">
                            <h5 class="col-sm-12" style="font-weight: bold;">Health, Safety, and Environment*</h5>
                            <fieldset class="form-group border">
                                <div class="row">
                                    <div class="col-sm-6 my-2">
                                        <h4 class="w-auto px-2 h6">Kriteria Pengamatan:</h4>
                                        <img src="{{ URL('assets/images/qhse/kriteria_pengamatan_hse.png') }}" style="max-width: 90%; max-width: 90%;">
                                    </div>
                                    <div class="col-sm-6 my-2">
                                        <h6 class="text-muted fw-400">Tindakan/Kondisi yang diamati</h6>
                                        <select id="obs_action" name="obs_action" class="select2 form-control mb-3 custom-select"
                                            style="width: 100%; height:36px;" required>
                                            <option value=""></option>
                                            <option value="1">Tindakan/Kondisi Aman</option>
                                            <option value="2">Tindakan/Kondisi Tidak Aman</option>
                                            <option value="3">Near Miss</option>
                                        </select>
                                    </div>
                                </div>
                            </fieldset>

                            {{-- Safe Condition --}}
                            <div id="safe">
                                <h5 class="col-sm-12 my-3" style="font-weight: bold;">Safe Condition*</h5>
                                <div class="col-sm-10 mb-3">
                                    <h6 class="text-muted fw-400">Rincian dari Tindakan atau Kondisi Aman yang Diamati
                                    <input class="form-control mt-2 required" type="text" id="safe_detail" name="safe_detail"
                                        placeholder="Rincian Tindakan" required>
                                </div>
                                {{-- <div class="col-sm-10 mb-4">
                                    <h6 class="text-muted fw-400">Evidence/Bukti
                                    <input class="form-control mt-2" type="file" name="safe_evidence" id="safe_evidence" required>
                                </div> --}}
                            </div>
                            {{-- End of Safe Condition --}}

                            {{-- Unsafe Condition --}}
                            <div id="unsafe">
                                <h5 class="col-sm-12 my-3" style="font-weight: bold;">Unsafe Condition*</h5>
                                <fieldset class="form-group border">
                                    <div class="row">
                                        <div class="col-sm-12 m-2">
                                            <h4 class="w-auto px-2">1. Tindakan Tidak Aman Yang Diamati</h4>
                                            <h6 class="text-muted fw-400 px-2 mb-2">Deskripsi: <br>Tindakan Tidak Aman adalah cara kerja yang tidak sesuai dengan prosedur kerja yang aman</h6>
                                            <h4 class="w-auto px-2">2. Kondisi Tidak Aman Yang Diamati</h4>
                                            <h6 class="text-muted fw-400 px-2 mb-2">Deskripsi: <br>Kondisi Tidak Aman adalah keadaan yang berbahaya yang langsung menimbulkan peluang terjadinya kecelakaan</h6>
                                        </div>
                                        <div class="col-sm-5 m-2">
                                            <h6 class="text-muted fw-400">Tindakan/Kondisi</h6>
                                            <select id="tindakan_kondisi" name="tindakan_kondisi" class="select2 form-control mb-3 custom-select" style="width: 100%; height:36px;" required>
                                                <option value="">Select</option>
                                                <option value="tindakan">Tindakan</option>
                                                <option value="kondisi">Kondisi</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-5 mb-4" id="tindakan_input">
                                            <h6 for="tindakan_risk" class="text-muted fw-400">Tindakan Tidak Aman Yang Diamati</h6>
                                            <select id="tindakan_risk" name="tindakan_risk" class="select2 form-control mt-2 custom-select" style="width: 100%; height:36px;">
                                                <option value="">Select</option>
                                                @foreach ($data['tindakan'] as $tindakan)
                                                    <option value="{{ $tindakan->id }}">{{ $tindakan->tindakan }}</option>
                                                @endforeach
                                                <option value="99">Lainnya</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-5 mb-4" id="kondisi_input">
                                            <h6 for="kondisi_risk" class="text-muted fw-400">Kondisi Tidak Aman Yang Diamati</h6>
                                            <select id="kondisi_risk" name="kondisi_risk" class="select2 form-control mt-2 custom-select" style="width: 100%; height:36px;">
                                                <option value="">Select</option>
                                                @foreach ($data['kondisi'] as $kondisi)
                                                    <option value="{{ $kondisi->id }}">{{ $kondisi->kondisi }}</option>
                                                @endforeach
                                                <option value="99">Lainnya</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 m-2" id="others_input">
                                            <input type="text" id="others_risk" name="others_risk" class="form-control mt-2" disabled>
                                        </div>
                                    </div>
                                </fieldset>
                                <div class="col-sm-10 mb-4">
                                    <h6 class="text-muted fw-400">Rincian dari Tindakan atau Kondisi Tidak Aman yang Diamati
                                    <input class="form-control mt-2 required" type="text" id="unsafe_detail" name="unsafe_detail" placeholder="Rincian Tindakan" required>
                                </div>
                                <div class="col-sm-10 mb-4">
                                    <h6 class="text-muted fw-400">Respon yang Telah Dilakukan Setelah Melihat Tindakan atau Kondisi Tidak Aman Tersebut (Perbaikan Langsung)</h6>
                                    <input class="form-control mt-2 required" type="text" id="unsafe_response" name="unsafe_response" placeholder="Respon..." required>
                                </div>
                                {{-- <div class="col-sm-10 mb-4">
                                    <h6 class="text-muted fw-400">Evidence/Bukti
                                    <input class="form-control mt-2" type="file" name="unsafe_evidence" id="unsafe_evidence" required>
                                </div> --}}
                                <fieldset class="form-group border">
                                    <div class="row">
                                        <div class="col-sm-12 m-2">
                                            <h4 class="w-auto px-2 h6">Probability Temuan Terjadi</h4>
                                            <img src="{{ URL('assets/images/qhse/probability_temuan_terjadi.png') }}" style="max-width: 90%; max-width: 90%;">
                                        </div>
                                        <div class="col-sm-6 m-2">
                                            <h6 class="text-muted fw-400">Pilihan Probability</h6>
                                            <select id="probability" name="probability" class="select2 form-control mb-3 custom-select" style="width: 100%; height:36px;" required>
                                                <option value=""></option>
                                                @foreach ($data['probability'] as $prob)
                                                    <option value="{{ $prob->value }}">{{ $prob->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset class="form-group border">
                                    <div class="row">
                                        <div class="col-sm-12 m-2">
                                            <h4 class="w-auto px-2 h6">Dampak Akibat Terjadinya Temuan</h4>
                                            <img src="{{ URL('assets/images/qhse/dampak_akibat_terjadinya_temuan.png') }}" style="max-width: 90%; max-width: 90%;">
                                        </div>
                                        <div class="col-sm-6 m-2">
                                            <h6 class="text-muted fw-400">Pilihan Dampak</h6>
                                            <select id="impact" name="impact" class="select2 form-control mb-3 custom-select"
                                                style="width: 100%; height:36px;" required>
                                                <option value=""></option>
                                                @foreach ($data['impact'] as $imp)
                                                    <option value="{{ $imp->value }}">{{ $imp->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </fieldset>
                                <div class="col-sm-10 mb-4">
                                    <h6 class="text-muted fw-400">Departemen yang Bertanggung Jawab untuk Menindaklanjuti Temuan <br>
                                        <span style="font-size: 12px; color: darkgrey">Pilih satu (1) departemen yang menurut Anda memiliki tanggung jawab paling besar untuk menindaklanjuti temuan tersebut</span></h6>
                                    <select id="escalation" name="escalation" class="select2 form-control mt-2 custom-select" style="width: 100%; height:36px;" required>
                                        <option value=""></option>
                                        @foreach ($data['department'] as $dept)
                                            <option value="{{ $dept->id }}">{{ $dept->nama_departemen }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- End of Unsafe Condition --}}

                            {{-- Nearmiss --}}
                            <div id="nearmiss">
                                <h5 class="col-sm-12 my-3" style="font-weight: bold;">Nearmiss*</h5>
                                <div class="col-sm-10 mb-3">
                                    <h6 class="text-muted fw-400">Rincian dari Kejadian Nearmiss yang Diamati</h6>
                                    <input class="form-control mt-2 required" type="text" id="nearmiss_detail" name="nearmiss_detail" placeholder="Rincian Tindakan" required>
                                </div>
                                {{-- <div class="col-sm-10 mb-4">
                                    <h6 class="text-muted fw-400">Evidence/Bukti
                                    <input class="form-control mt-2" type="file" name="nearmiss_evidence" id="nearmiss_evidence" required>
                                </div> --}}
                                <div class="col-sm-10 mb-4">
                                    <h6 class="text-muted fw-400">Apakah Laporan Kecelakaan sudah dibuat?</h6>
                                    <div class="row col-md-4">
                                        <div class="form-check col-sm-6 justify-content-center d-flex">
                                            <input class="form-check-input" type="radio" name="accident_report" id="accident_report1" value="Sudah" checked required>
                                            <label class="form-check-label" for="accident_report1">
                                                Sudah
                                            </label>
                                        </div>
                                        <div class="form-check col-sm-6 justify-content-center d-flex">
                                            <input class="form-check-input" type="radio" name="accident_report" id="accident_report2" value="Belum" required>
                                            <label class="form-check-label" for="accident_report2">
                                                Belum
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-10 mb-4">
                                    <h6 class="text-muted fw-400">Respon yang Telah Dilakukan Setelah Melihat Kejadian Nearmiss (Perbaikan Langsung)</h6>
                                    <input class="form-control mt-2 required" type="text" id="nearmiss_response" name="nearmiss_response"
                                        placeholder="Respon..." required>
                                </div>
                            </div>
                            {{-- End of Nearmiss --}}
                        </div>
                        {{-- End of HSE --}}

                        {{-- Quality --}}
                        <div class="form-group row mb-2" id="quality">
                            <h5 class="col-sm-12" style="font-weight: bold;">Quality*</h5>
                            <div class="form-group row mb-4" id="report_type">
                                <div class="col-sm-6">
                                    <h6 class="text-muted fw-400">Kategori Pelaporan</h6>
                                    <select id="quality_report_type" name="quality_report_type" class="select2 form-control mb-3 custom-select" style="width: 100%; height:36px;" required>
                                        <option value="" selected>Select</option>
                                        <option value="HOC">HOC (1x/Bulan)</option>
                                        <option value="Reguler">Regular (Setiap saat)</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <h6 class="text-muted fw-400">Lokasi Pengamatan Spesifik</h6>
                                    <input class="form-control required" type="text" name="spesific_location" placeholder="Isi lokasi dengan spesifik" required>
                                </div>
                                <div class="row col-sm-12">
                                    <div class="col-12">
                                        <h6 class="text-muted fw-400">Kategori Mutu Yang Diamati Yang Memerlukan Ruang Perbaikan <i>(Room of Improvement)</i></h6>
                                    </div>
                                    <div class="col-4">
                                        <select id="quality_category" name="quality_category" class="select2 form-control mb-3 custom-select" style="width: 100%; height:36px;" required>
                                            <option value=""></option>
                                            @foreach ($data['quality_category'] as $qty_cat)
                                                <option value="{{ $qty_cat->id }}">{{ $qty_cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-8">
                                        <fieldset class="quality_specific" disabled>
                                            <select id="quality_specific" name="quality_specific" class="select2 form-control mb-3 ms-4 custom-select" style="width: 100%; height:36px;" required>
                                                <option value="" selected></option>
                                            </select>
                                        </fieldset>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <h6 class="text-muted fw-400">Deskripsi dari pengamatan yang dilakukan</h6>
                                    <textarea class="form-control mb-3 required" type="text" id="quality_detail" name="quality_detail" placeholder="Deskripsi pengamatan" required></textarea>
                                </div>
                                <div class="col-sm-12">
                                    <h6 class="text-muted fw-400">Hal dilakukan segera untuk memperbaiki keadaan</h6>
                                    <textarea class="form-control mb-3 required" type="text" id="quality_respond" name="quality_respond" placeholder="Respon perbaikan" required></textarea>
                                </div>
                                <fieldset class="form-group border">
                                    <div class="row">
                                        <div class="col-sm-12 my-2">
                                            <h4 class="w-auto px-2 h6">Dampak Risiko:</h4>
                                            <img src="{{ URL('assets/images/qhse/dampak_risiko.png') }}" style="max-width: 90%; max-width: 90%;">
                                        </div>
                                        <div class="col-sm-12 my-2">
                                            <h4 class="w-auto px-2 h6">Kemungkinan Risiko:</h4>
                                            <img src="{{ URL('assets/images/qhse/kemungkinan_risiko.png') }}" style="max-width: 90%; max-width: 90%;">
                                        </div>
                                        <div class="col-sm-6 my-2">
                                            <h6 class="text-muted fw-400">Dampak</h6>
                                            <select id="quality_impact" name="impact" class="select2 form-control mb-3 custom-select" style="width: 100%; height:36px;" required>
                                                <option value=""></option>
                                                @foreach ($data['impact'] as $imp)
                                                    <option value="{{ $imp->value }}">{{ $imp->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-6 my-2">
                                            <h6 class="text-muted fw-400">Kemungkinan</h6>
                                            <select id="quality_probability" name="probability" class="select2 form-control mb-3 custom-select"
                                                style="width: 100%; height:36px;" required>
                                                <option value=""></option>
                                                @foreach ($data['probability'] as $prob)
                                                    <option value="{{ $prob->value }}">{{ $prob->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </fieldset>
                                <div class="col-sm-10 mb-4">
                                    <h6 class="text-muted fw-400">Departemen yang Bertanggung Jawab untuk Menindaklanjuti Temuan <br>
                                        <span style="font-size: 12px; color: darkgrey">Pilih satu (1) departemen yang menurut Anda memiliki tanggung jawab paling besar untuk menindaklanjuti temuan tersebut</span></h6>
                                    <select id="quality_escalation" name="escalation" class="select2 form-control mt-2 custom-select" style="width: 100%; height:36px;" required>
                                        <option value=""></option>
                                        @foreach ($data['department'] as $dept)
                                            <option value="{{ $dept->id }}">{{ $dept->nama_departemen }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Evidence --}}
                        <div class="form-group" id="evidence">
                            <h6 class="text-muted fw-400">Evidence <span style="color: red; font-size: 10px; font-weight: 50;">(Restricted to 2MB Max Total File Size)</span></h6>
                            <div class="verify-sub-box">
                                <div class="file-loading">
                                    <input id="multiplefileupload" type="file" accept="image/*" class="required" name="attachment[]" multiple required>
                                </div>
                           </div>
                        </div>

                        {{-- Counting Risk Level --}}
                        <input id="risk_level" name="risk_level" hidden>
                        <input id="end_date" name="end_date" type="date" hidden>
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-target="#createModal1" data-bs-toggle="modal">Previous Page</button>
                    <button type="button" id="submit-form" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    (() => {
        'use strict'

        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation')

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }

            form.classList.add('was-validated')
            }, false)
        })
    })()
</script>

