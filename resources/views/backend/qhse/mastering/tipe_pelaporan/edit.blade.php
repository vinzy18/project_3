@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Tipe Pelaporan Edit</h4>
                </div>
                <div class="col-auto">
                    @can('tipe_pelaporan_show')
                    <a href="{{ route('master.tipe.pelaporan.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('master.tipe.pelaporan.update', $tipe_pelaporan->id) }}" method="POST">
                    @csrf
                    <input type="text" name="created_by" value="{{ $data['user']->name }}" readonly hidden>
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                            <div class="form-group">
                                <strong>Tipe Pelaporan</strong>
                                <input type="text" name="name" value="{{ $tipe_pelaporan->name }}" class="form-control" placeholder="Nama Tipe Pelaporan" required>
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
</script>
@endsection
