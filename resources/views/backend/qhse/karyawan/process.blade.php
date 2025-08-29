<form action="{{ route('hoc.karyawan.update', $data['hoc']->id) }}" id="processForm" method="POST" enctype="multipart/form-data">
    @csrf
    <div id="processHoc" class="modal fade bd-example-modal-xl" data-bs-keyboard="false" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Keterangan Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <textarea id="employee_detail" name="employee_detail" class="form-control custom-textarea mb-3" rows="6" placeholder="Fill your detail description"></textarea>
                    {{-- Evidence --}}
                    <div class="form-group" id="evidence" hidden>
                        <h6 class="text-muted fw-400">Evidence <span style="color: red; font-size: 10px; font-weight: 50;">(Restricted to 2MB Max Total File Size)</span></h6>
                        <div class="verify-sub-box">
                            <div class="file-loading">
                                <input id="multiplefileupload" type="file" accept="image/*" name="emp_evidence[]" class="required" multiple required>
                            </div>
                       </div>
                    </div>
                    @if ($data['hoc']->status_id == 3)
                    <h6 class="text-muted fw-400">Progress :</h6>
                    <input type="text" id="progress" name="progress" value="{{ $data['hoc']->progress }}" />
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                    @if ($data['hoc']->status_id == 2)
                    <button type="button" id="process-btn" class="btn btn-primary light">Process</button>
                    @else
                    <button type="button" id="update-btn" class="btn btn-primary light">Update</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>
