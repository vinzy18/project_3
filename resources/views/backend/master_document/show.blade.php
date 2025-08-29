@extends('backend.layout.app-master')

@section('content')
@php
use Carbon\Carbon;
@endphp
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Document Number Show</h4>
                </div>
                <div class="col-auto">
                    @can('access_mdc_master_document')
                    <a href="{{ route('mdc.master.document.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left">
                        Back</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table header-border table-responsive-sm">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Form Number</th>
                                <td style="width: 70%;">{{ $data['document']->no_formulir }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Revision Number</th>
                                <td style="width: 70%;">{{ $data['document']->no_revisi }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Issued Date</th>
                                <td style="width: 70%;">
                                    {{ Carbon::parse($data['document']->tanggal_terbit)->setTimezone(env('APP_TIMEZONE'))->format('d F Y') ?? '' }}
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