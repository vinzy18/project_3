@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Ticket Edit</h4>
                </div>
                <div class="col-auto">
                    @can('ticket_mdc_show')
                    <a href="{{ route('ticket.mdc.manager.index') }}" class="btn btn-danger btn-xs mdi mdi-arrow-left"> Back</a>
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

                <form action="{{ route('ticket.mdc.update', $ticket->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 mb-3">
                        <div class="form-group">
                                <strong>Tiket Number</strong>
                                <input type="text" id="ticket_number" name="ticket_number" class="form-control" value="{{ $ticket->ticket_number }}" placeholder="Tiket Number" required>
                            </div>
                            <div class="form-group">
                                <strong>Department</strong>
                                <input type="text" id="department" name="department" class="form-control" value="{{ $ticket->department }}" placeholder="Department" required>
                            </div>
                            <div class="form-group">
                                <strong>Lokasi</strong>
                                <input type="text" id="lokasi" name="lokasi" class="form-control" value="{{ $ticket->lokasi }}" placeholder="Lokasi" required>
                            </div>
                            <div class="form-group">
                                <strong>Status</strong>
                                <input type="text" class="form-control" id="status" name="status" value="{{ $ticket->status }}" placeholder="Status"required>
                            </div>
                            <div class="form-group">
                                <strong>Kategori</strong>
                                <input type="text" class="form-control" id="category" name="category"value="{{ $ticket->category }}" placeholder="Category"required>
                                <input type="text" id="department_id" name="department_id" class="form-control" placeholder="Department" required>
                            </div>
                            <div class="form-group">
                                <strong>Lokasi</strong>
                                <select id="lokasi_id" name="lokasi_id" class="form-control" placeholder="Pilih Lokasi" required>
                                    @foreach($lokasi as $id => $lokasiID)
                                        <option value="{{$id}}">{{ $lokasiID }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <strong>Status</strong>
                                <select id="status_id" name="status_id" class="form-control" placeholder="Status" required>
                                    @foreach($status as $id => $statusID)
                                        <option value="{{$id}}">{{ $statusID }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <strong>Kategori</strong>
                                <select id="category_id" name="category_id" class="form-control" placeholder="Pilih Category" required>
                                    @foreach($category as $id => $categoryID)
                                        <option value="{{$id}}">{{ $categoryID }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Nama Alat</strong>
                                            <input type="text" class="form-control" id="alat" name="alat" value="{{ $ticket->alat }}" placeholder="Nama Alat">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Merk Alat</strong>
                                        <input type="text" name="merk" id="merk" class="form-control form-control-sm" value="{{ $ticket->merk }}" placeholder="Merk Alat">
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Serial Number</strong>
                                        <input type="text" name="serial_number" id="serial_number" class="form-control form-control-sm" value="{{ $ticket->serial_number }}" placeholder="Serial Number">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Case</strong>
                                            <input type="text" class="form-control" id="case" name="case" value="{{ $ticket->case }}" placeholder="Case">
                                            <select id="case_id" name="case_id" class="form-control" placeholder="Case" required>
                                                @foreach($case as $id => $caseID)
                                                    <option value="{{$id}}">{{ $caseID }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Subject</strong>
                                        <input type="text" name="subject" id="subject" class="form-control form-control-sm" value="{{ $ticket->ticket_number }}" placeholder="Subject">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <strong>From</strong>
                                <input type="text" class="form-control" id="from" name="from" value="{{ $ticket->From }}" placeholder="From"required>
                            </div>
                            <div class="form-group">
                                <strong>To</strong>
                                <input type="text" class="form-control" name="to" class="to" value="{{ $ticket->to }}" placeholder="To" required>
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
@endsection
