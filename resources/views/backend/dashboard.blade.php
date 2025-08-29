@extends('backend.layout.app-master')

@section('content')
<div class="row">
    <div class="col-xl-12 col-xxl-12 col-lg-12 col-sm-12">
        <div class="row">
            <div class="col-xl-3 col-xxl-6 col-lg-12 col-sm-12">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-dark text-dark">
                                <i class="mdi mdi-ticket-confirmation-outline"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Total Ticket Created</p>
                                <h4 class="mb-0">{{ $data['ticket_all'] }}</h4>
                                {{-- @if ($data['percentage'] > 0)
                                <span class="badge badge-success">{{ $data['percentage'] }}%</span>
                                @else
                                <span class="badge badge-danger">{{ $data['percentage'] }}%</span>
                                @endif --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-12">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-danger text-danger">
                                <i class="mdi mdi-ticket-confirmation-outline"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Need Clarify</p>
                                <h4 class="mb-0">{{ $data['ticket_clarify'] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-12">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-secondary text-secondary">
                                <i class="mdi mdi-ticket-confirmation-outline"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Need Confirmation to Close Ticket</p>
                                <h4 class="mb-0">{{ $data['ticket_resolve'] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-12">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-success text-success">
                                <i class="mdi mdi-ticket-confirmation-outline"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Ticket Close</p>
                                <h4 class="mb-0">{{ $data['ticket_close'] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@can('access_mdc_dashboard_technician')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="col">
                    <h4 class="card-title">Ticket List</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatable" class="display table table-auto table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Ticket No.</th>
                                <th>Category</th>
                                <th>Requestor</th>
                                <th>Department</th>
                                <th>Created Date</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <!-- <th>Progress</th> -->
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endcan
@endsection

@section('script')
@parent
<script>
    $(document).ready(function() {
        $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('mdc.ticket.technician.data') }}',
            columns: [
                { data: 'ticket_number' },
                { data: 'category_id' },
                { data: 'from'},
                { data: 'dept_name' },
                { data: 'created_at'},
                { data: 'status_ticket' },
                { data: 'progress' },
                // Add more columns if needed
            ],
            order: [6, 'asc']
        });
    });
</script>
@endsection