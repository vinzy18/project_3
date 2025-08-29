@extends('backend.layout.app-master')
@section('css')
<!-- Material date picker -->
<link href="{!! url('assets/vendor/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') !!}" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Edit Document Number</h4>
                </div>
                <div class="col-auto">
                    @can('access_mdc_master_document')
                    <a href="{{ route('mdc.master.document.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('mdc.master.document.update', $data['document']->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Form Number</strong>
                                <input type="text" name="no_formulir" value="{{ $data['document']->no_formulir }}" class="form-control" required placeholder="Form Number">
                            </div>
                            <div class="form-group">
                                <strong>Revision Number</strong>
                                <input type="text" name="no_revisi" value="{{ $data['document']->no_revisi }}" class="form-control" required placeholder="Revision Number">
                            </div>
                            <div class="form-group">
                                <strong>Issued Date</strong>
                                <input type="text" name="tanggal_terbit" id="tanggal_terbit" value="{{ $data['document']->tanggal_terbit }}" class="form-control" required placeholder="Issued Date">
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
<!-- Material color picker -->
<script src="{!! url('assets/vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') !!}"></script>
<script>
    $(document).ready(function() {
        $('#tanggal_terbit').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
    });
</script>
@endsection