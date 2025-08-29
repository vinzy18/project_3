@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">{{ $data['title'] }} Create</h4>
                </div>
                <div class="col-auto">
                    @can('quality_category_show')
                    <a href="{{ route('master.fix.asset.approval.index') }}"
                        class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
                    @endcan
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

                <form action="{{ route('master.fix.asset.approval.store') }}" method="POST">
                    @csrf
                    <input type="text" name="created_by" value="{{ $data['user']->name }}" readonly hidden>
                    <div class="row">
                        <div class="col-xs-12 mb-1">
                            <div class="form-group">
                                <strong>Type Approval</strong>
                                <select name="type_approval" class="form-control" required>
                                    <option value="">Select type of approval</option>
                                    <option value="Disposal Asset">Disposal Asset</option>
                                    <option value="HOC">HOC</option>
                                    <option value="MDC">MDC</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 mb-1">
                            <div class="form-group">
                                <strong>Level Approval</strong>
                                <select name="approval_levels[]" class="form-control" required>
                                    <option value="">Select Approval Level</option>
                                    <option value="1">Level 1</option>
                                    <option value="2">Level 2</option>
                                    <option value="3">Level 3</option>
                                    <!-- Add more levels if needed -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 mb-1">
                            <div class="form-group">
                                <strong>List Employee</strong>
                                <select name="approval_niks[]" class="form-control" required>
                                    <option value="">Select Employee List</option>
                                    @foreach($data['list_employee'] as $employee)
                                    <option value="{{ (int) $employee->nik_karyawan }}">
                                        {{ $employee->nama_karyawan }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="col-xs-12 mb-3 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection

@section('script')
@parent
<script>
$(document).ready(function() {
    $('select[name="approval_niks[]"]').select2({
        placeholder: "Select Employee List",
        allowClear: true
    });
});
</script>
@endsection
