@extends('backend.layout.app-master')
@section('css')
<style>
    .bootstrap-select .dropdown-menu.inner {
        white-space: normal;
    }
    .bootstrap-select .dropdown-menu.inner li a {
        white-space: normal;
    }
    .bootstrap-select .btn .filter-option-inner-inner {
        white-space: normal;
    }
</style>
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Role Edit</h4>
                </div>
                <div class="col-auto">
                    @can('roles_show')
                    <a href="{{ route('roles.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Name</strong>
                                <input type="text" name="name" value="{{ $role->name }}" class="form-control" placeholder="Name">
                            </div>
                            <div class="form-group">
                                <label><strong>Permission</strong></label>
                                <br/>
                                <button type="button" class="btn btn-primary btn-xs btn-square" id="select-all">Select All</button>
                                <button type="button" class="btn btn-primary btn-xs btn-square" id="deselect-all">Deselect All</button>
                                <br/>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <select class="multi-select mt-3 form-control" id="permission" data-live-search="true" data-size="10" name="permission[]" multiple="multiple" data-width="100%">
                                            @foreach ($permission as $value)
                                                <option value="{{ $value->id }}" @if (in_array($value->id, $rolePermissions)) selected @endif>{{ $value->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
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
        $("#permission").selectpicker('refresh')
        // $("#permission").select2({
        //     theme: "bootstrap-5",
        //     closeOnSelect: false
        // });
    });
    // Select All button click event
    $('#select-all').on('click', function() {
        $('#permission').find('option').prop('selected', true);
        $('#permission').trigger('change');
        $("#permission").selectpicker('refresh')
    });

    // Deselect All button click event
    $('#deselect-all').on('click', function() {
        $('#permission').find('option').prop('selected', false);
        $('#permission').trigger('change');
        $("#permission").selectpicker('refresh')
    });
</script>
@endsection