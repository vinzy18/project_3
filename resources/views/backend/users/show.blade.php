@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">User Show</h4>
                </div>
                <div class="col-auto">
                    @can('users_show')
                    <a href="{{ route('users.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table header-border table-responsive-sm">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Username</th>
                                <td style="width: 70%;">{{ $user->samaccountname }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Name</th>
                                <td style="width: 70%;">{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Email</th>
                                <td style="width: 70%;">{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Roles</th>
                                <td style="width: 70%;">
                                    @if(!empty($user->getRoleNames()))
                                        @foreach($user->getRoleNames() as $v)
                                            <label class="label label-info text-white">{{ $v }}</label>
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