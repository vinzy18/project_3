@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Menu Manager Show</h4>
                </div>
                <div class="col-auto">
                    @can('menu_management_show')
                    <a href="{{ route('menu.manager.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left">
                        Back</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table header-border table-responsive-sm">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Menu ID</th>
                                <td style="width: 70%;">{{ $data['menu']->menu_id }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Menu Name</th>
                                <td style="width: 70%;">{{ $data['menu']->name }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Menu Type</th>
                                <td style="width: 70%;">{{ $data['menu']->tipe_menu }}</td>
                            </tr>
                            @if ($data['menu']->tipe_menu == 'SUBMENU' || $data['menu']->tipe_menu == 'SUBMENU2')
                            <tr>
                                <th style="width: 30%;" class="text-dark">Parent Menu</th>
                                <td style="width: 70%;">{{ $data['parent_menu']->name }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th style="width: 30%;" class="text-dark">Route Menu</th>
                                <td style="width: 70%;">{{ $data['menu']->link_menu }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Icon Menu</th>
                                <td style="width: 70%;">{{ $data['menu']->icon_menu }}</td>
                            </tr>
                            <tr>
                                <th style="width: 30%;" class="text-dark">Permission Name</th>
                                <td style="width: 70%;">
                                    <label class="label label-info text-white">{{ $data['permissions']->name }}</label>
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