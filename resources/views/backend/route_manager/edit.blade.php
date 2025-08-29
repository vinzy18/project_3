@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Menu Create</h4>
                </div>
                <div class="col-auto">
                    @can('route_manager_show')
                    <a href="{{ route('route.manager.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('route.manager.update', $route->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Route Name</strong>
                                <input type="text" name="name" value="{{ $route->name }}" class="form-control" placeholder="Route Name" required>
                            </div>
                            <div class="form-group">
                                <strong>Method</strong>
                                <select class="multi-select form-control select2" id="method" name="method" required>
                                    <option value="get" @if ($route->method == 'get') selected @endif>GET</option>
                                    <option value="post" @if ($route->method == 'post') selected @endif>POST</option>
                                    <option value="put" @if ($route->method == 'put') selected @endif>PUT</option>
                                    <option value="patch" @if ($route->method == 'patch') selected @endif>PATCH</option>
                                    <option value="delete" @if ($route->method == 'delete') selected @endif>DELETE</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <strong>URL</strong>
                                <input type="text" name="url" value="{{ $route->url }}" class="form-control" placeholder="URL" required>
                            </div>
                            <div class="form-group">
                                <strong>Controller</strong>
                                <input type="text" name="controller" value="{{ $route->controller }}" class="form-control" placeholder="Controller">
                            </div>
                            <div class="form-group">
                                <strong>Action Controller</strong>
                                <input type="text" name="action" value="{{ $route->action }}" class="form-control" placeholder="Action Controller">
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
        $(".select2").select2({
            theme: "bootstrap-5",
        });
    });
</script>
@endsection