@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Case Edit</h4>
                </div>
                <div class="col-auto">
                    @can('access_ict_case_master_show')
                    <a href="{{ route('ict.case.master.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('ict.case.master.update', $case->id) }}" method="POST">
                    @csrf
                    <input type="text" name="created_by" value="{{ $data['user']->name }}" readonly hidden>
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Category</strong>
                                <select id="category_id" name="category_id" class="form-control required" placeholder="Please Select">
                                    <option value="" selected>{{$category->name}}</option>
                                    @foreach($data['category'] as $row)
                                    <option value="{{$row->id}}">{{ $row->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <strong>SubCategory</strong>
                                <select id="subcategory_id" name="subcategory_id" class="form-control required" placeholder="Please Select">
                                    <option value="" selected>{{$subcategory->name}}</option>
                                    @foreach($data['subcategory'] as $row)
                                    <option value="{{$row->id}}">{{ $row->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <strong>Case</strong>
                                <input type="text" name="name" value="{{ $case->name }}" class="form-control" placeholder="Nama Case" required>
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
    $('#category_id').change(function() {
        let category = $('#category_id').val();
        $.ajax({
            url: "{{ route('ticket.ict.user.get.subcategory') }}",
            type: 'POST',
            headers: {
                'x-csrf-token': '{{ csrf_token() }}',
            },
            dataType: "json",
            cache: false,
            data: {
                category_id: category
            },
            beforeSend: function() {
                LoadingOverlay.show();
            },
            success: function(data) {
                LoadingOverlay.hide();
                $('#subcategory_id').html('').selectpicker('refresh');
                if (data.length > 0) {
                    let options = '';
                    for (let i = 0; i < data.length; i++) {
                        options += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                    }
                    $('#subcategory_id').html(options).selectpicker('refresh');
                    $('#subcategory_id').addClass('required');

                } else {
                    $('#subcategory_id').val('').removeClass('required').selectpicker('refresh');
                }
                $('#subcategory_id').html(options).selectpicker('refresh');
                $('#subcategory_id').addClass('required');
            }
        });
    });

    $('#formTicketICT').submit();
});
</script>
@endsection
