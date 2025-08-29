@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Quality Specific Edit</h4>
                </div>
                <div class="col-auto">
                    @can('quality_specific_show')
                    <a href="{{ route('master.quality.specific.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('master.quality.specific.update', $quality_specific->id) }}" method="POST">
                    @csrf
                    <input type="text" name="created_by" value="{{ $data['user']->name }}" readonly hidden>
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Quality Specific</strong>
                                <input type="text" name="name" value="{{ $quality_specific->name }}" class="form-control" placeholder="Nama Quality Specific" required>
                            </div>
                        </div>
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Quality Category</strong>
                                <select class="multi-select form-control select2" id="quality_category_id" name="quality_category_id" required>
                                    <option value="{{ $quality_category->id }}">{{ $quality_category->name }}</option>
                                    @foreach ($quality_category_list as $data)
                                        <option value="{{ $data->id }}">{{ $data->name }}</option>
                                    @endforeach
                                </select>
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
</script>
@endsection
