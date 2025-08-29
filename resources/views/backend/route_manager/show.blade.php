@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Route Manager Show</h4>
                </div>
                <div class="col-auto">
                    @can('route_manager_show')
                    <a href="{{ route('route.manager.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table header-border table-responsive-sm">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Menu Name</th>
                                <td style="width: 70%;">{{ $data['route']->name }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Method</th>
                                @if($data['route']->method == 'get')
                                <td style="width: 70%;">
                                    <label class="label label-success text-white">{{ $data['route']->method }}</label>
                                </td>
                                @elseif($data['route']->method == 'post')
                                <td style="width: 70%;">
                                    <label class="label label-warning text-white">{{ $data['route']->method }}</label>
                                </td>
                                @elseif($data['route']->method == 'put')
                                <td style="width: 70%;">
                                    <label class="label label-primary text-white">{{ $data['route']->method }}</label>
                                </td>
                                @elseif($data['route']->method == 'patch')
                                <td style="width: 70%;">
                                    <label class="label label-info text-white">{{ $data['route']->method }}</label>
                                </td>
                                @elseif($data['route']->method == 'delete')
                                <td style="width: 70%;">
                                    <label class="label label-danger text-white">{{ $data['route']->method }}</label>
                                </td>
                                @endif
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">URL</th>
                                <td style="width: 70%;">{{ $data['route']->url }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Controller</th>
                                <td style="width: 70%;">{{ $data['route']->controller }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Action</th>
                                <td style="width: 70%;">{{ $data['route']->action }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
@parent
@endsection