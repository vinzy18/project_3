@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Request Form Item Edit</h4>
                </div>
                <div class="col-auto">
                    @can('access_ict_requestform_master_show')
                    <a href="{{ route('ict.requestform.master.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('ict.requestform.master.update', $requestform_items->id) }}" method="POST">
                    @csrf
                    <input type="text" name="created_by" value="{{ $data['user']->name }}" readonly hidden>
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Request Form Item</strong>
                                <input type="text" name="name" value="{{ $requestform_items->name }}" class="form-control" placeholder="Nama Item Request Form" required>
                            </div>
                            <div class="form-group">
                                <strong>Item Category</strong>
                                <select id="item_category_id" name="item_category_id" class="form-control required" placeholder="Please Select">
                                    <option value="" selected>{{$category->name}}</option>
                                    @foreach($data['item_category'] as $row)
                                    <option value="{{$row->id}}">{{ $row->name }}</option>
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
