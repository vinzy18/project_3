@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Risk Level Show</h4>
                </div>
                <div class="col-auto">
                    @can('risk_level_show')
                    <a href="{{ route('master.risk.level.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table header-border table-responsive-sm">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Risk Level</th>
                                <td style="width: 70%;">{{ $risk_level->name }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Created By</th>
                                <td style="width: 70%;">{{ $risk_level->created_by }}</td>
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
