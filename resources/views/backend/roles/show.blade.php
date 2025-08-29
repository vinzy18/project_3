@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Role Show</h4>
                </div>
                <div class="col-auto">
                    @can('roles_show')
                    <a href="{{ route('roles.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table header-border table-responsive-sm">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Name</th>
                                <td style="width: 70%;">{{ $role->name }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Permissions</th>
                                <td style="width: 70%;">
                                    @if (!empty($rolePermissions))
                                        @foreach ($rolePermissions as $v)
                                            <label class="label label-info text-white">{{ $v->name }}</label>
                                        @endforeach
                                    @endif
                            </td>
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