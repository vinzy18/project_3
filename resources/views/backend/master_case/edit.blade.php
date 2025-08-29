@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Create Case</h4>
                </div>
                <div class="col-auto">
                    @can('access_mdc_master_case')
                    <a href="{{ route('mdc.master.case.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('mdc.master.case.update', $data['case']->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Case Name</strong>
                                <input type="text" name="name" class="form-control" value="{{$data['case']->name}}" placeholder="Name">
                            </div>
                            <div class="form-group">
                                <label><strong>Category</strong></label>
                                <div class="row">
                                    <div class="col-md-12">
                                        <select class="multi-select form-control" id="category_id" name="category_id" style="width: 100%!important;">
                                            <option value="">Select Category</option>
                                            @foreach ($data['category'] as $value)
                                                <option value="{{ $value->id }}" @if($value->id == $data['case']->category_id) selected @endif>{{ $value->name }}</option>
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
        $("#category_id").select2({
            theme: "bootstrap-5",
            closeOnSelect: false,
            width: '100%',
            closeOnSelect: true,
        });
    });
</script>
@endsection