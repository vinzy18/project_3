@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Menu Edit</h4>
                </div>
                <div class="col-auto">
                    @can('menu_management_show')
                    <a href="{{ route('menu.manager.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left">
                        Back</a>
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

                <form action="{{ route('menu.manager.update', $menu->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Menu Name</strong>
                                <input type="text" name="name" value="{{ $menu->name }}" class="form-control"
                                    placeholder="Menu Name" required>
                            </div>
                            <div class="form-group">
                                <strong>Tipe Menu</strong>
                                <select class="multi-select form-control select2" id="tipe_menu" name="tipe_menu"
                                    required>
                                    <option value="HEAD" @if ($menu->tipe_menu == 'HEAD') selected @endif>HEAD</option>
                                    <option value="SUBMENU" @if ($menu->tipe_menu == 'SUBMENU') selected @endif>SUBMENU
                                    </option>
                                    <option value="SUBMENU2" @if ($menu->tipe_menu == 'SUBMENU2') selected
                                        @endif>SUBMENU 2</option>
                                </select>
                            </div>
                            <div class="form-group" id="parent_menu_form" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Parent Menu</strong>
                                            <select class="multi-select form-control select2" data-live-search="true"
                                                data-size="10" id="parent_menu_id" name="parent_menu_id"
                                                onchange="getLastMenuID()">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Last Menu ID</strong>
                                        <input type="text" name="last_menu_id" id="last_menu_id"
                                            class="form-control form-control-sm" placeholder="Last Menu ID" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <strong>Menu ID</strong>
                                <input type="text" name="menu_id" value="{{ $menu->menu_id }}" class="form-control"
                                    placeholder="Menu ID" required>
                            </div>
                            <div class="form-group">
                                <strong>Menu Route</strong>
                                <select class="multi-select form-control select2" data-live-search="true" data-size="10"
                                    id="link_menu" name="link_menu">
                                    <option value=""></option>
                                    @foreach ($data['menu'] as $menus)
                                    <option value="{{ $menus->name }}" @if ($menus->name == $menu->link_menu) selected
                                        @endif >{{ $menus->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <strong>Menu Icon</strong>
                                <input type="text" name="icon_menu" value="{{ $menu->icon_menu }}" class="form-control"
                                    placeholder="Menu Icon">
                            </div>
                            <div class="form-group">
                                <label><strong>Permission Name</strong></label>
                                <select class="multi-select form-control select2" data-live-search="true" data-size="10"
                                    id="permission_id" name="permission_id" required>
                                    <option value=""></option>
                                    @foreach ($data['permissions'] as $permission)
                                    <option value="{{ $permission->id }}" @if ($permission->id == $menu->permission_id)
                                        selected @endif >{{ $permission->name }}</option>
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
function getLastMenuID() {
    let parent_menu_id = $('#parent_menu_id').val();
    $('#last_menu_id').val('');
    $.ajax({
        url: "{{ route('menu.manager.getLastMenuID') }}",
        type: 'POST',
        data: {
            parent_menu_id: parent_menu_id
        },
        headers: {
            'x-csrf-token': '{{ csrf_token() }}',
        },
        dataType: 'json',
        success: function(res) {
            swal.close();
            $('#last_menu_id').val(res);
        }
    });
}

function getParentMenu() {
    let tipe_menu = $('#tipe_menu').val();

    $('#parent_menu_id').html('');
    $('#last_menu_id').val('');
    $('#parent_menu_form').prop('required', false);
    $('#parent_menu_form').hide();
    if (tipe_menu == 'SUBMENU' || tipe_menu == 'SUBMENU2') {
        $('#parent_menu_form').show();
        $('#parent_menu_form').prop('required', true);
        let content = '';
        $.ajax({
            url: "{{ route('menu.manager.getParentMenu') }}",
            type: 'GET',
            data: {
                tipe_menu: tipe_menu,
            },
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: 'json',
            beforeSend: function() {
                Swal.fire({
                    title: 'Fetch Data',
                    text: 'Please Wait....',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                })
                Swal.showLoading()
            },
            success: function(res) {
                swal.close();
                for (let i = 0; i < res.parent_menu.length; i++) {
                    if (res.parent_menu[i].id == '<?= $menu->parent_menu_id; ?>') {
                        content += '<option value="' + res.parent_menu[i].id + '" selected>' + res
                            .parent_menu[i].name + '</option>';
                    } else {
                        content += '<option value="' + res.parent_menu[i].id + '">' + res.parent_menu[i]
                            .name + '</option>';
                    }
                }
                $('#parent_menu_id').html(content);
                $("#parent_menu_id").selectpicker('refresh');
                getLastMenuID();
            }
        });
    }
}
</script>
<script>
$(document).ready(function() {
    $(".select2").selectpicker('refresh');
    getParentMenu();

    // $(".select2").select2({
    //     theme: "bootstrap-5",
    // });
    $(".select2").selectpicker('refresh');

    // Select All button click event
    $('#tipe_menu').on('change', function(event) {
        event.preventDefault();
        getParentMenu();
    });
});
</script>
@endsection