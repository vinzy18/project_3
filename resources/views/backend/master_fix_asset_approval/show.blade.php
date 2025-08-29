@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Fix Asset Master Approval Show</h4>
                </div>
                <div class="col-auto">
                    <!-- @can('quality_category_show') -->
                    <a href="{{ route('master.fix.asset.approval.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
                    <!-- @endcan -->
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table header-border table-responsive-sm">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Approval Type</th>
                                <td style="width: 70%;">{{ $fixassetmaster->type_approval }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Approval Level</th>
                                <td style="width: 70%;">{{ $fixassetmaster->approval_level }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Name</th>
                                <td style="width: 70%;">{{ $fixassetmaster->name }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Approval Nik</th>
                                <td style="width: 70%;">{{ $fixassetmaster->approval_nik }}</td>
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
