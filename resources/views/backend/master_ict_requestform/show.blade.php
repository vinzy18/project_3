@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Request Form Show</h4>
                </div>
                <div class="col-auto">
                    @can('access_ict_requestform_master_show')
                    <a href="{{ route('ict.requestform.master.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table header-border table-responsive-sm">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Item Request Form</th>
                                <td style="width: 70%;">{{ $requestform_items->name }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Created By</th>
                                <td style="width: 70%;">{{ $requestform_items->created_by }}</td>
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
