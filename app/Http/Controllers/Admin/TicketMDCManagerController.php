<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;
use DateTime;

use App\Models\User;
use App\Models\TicketMDC;
use App\Models\Status;
use App\Models\Category;
use App\Models\Lokasi;
use App\Models\CaseModel;
use App\Models\MasterSeverity;
use App\Models\MasterAsset;
use App\Models\TiketMDCAttachment;
use App\Models\HistoryTicket;
use App\Models\JobMailer;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\HRIS\MasterHoliday;
use Spatie\Permission\Models\Permission;
use App\Models\ServiceReportMDC;
use App\Models\DetailKalibrasiRequest;

class TicketMDCManagerController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_mdc_tickets_manager'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:mdc_tickets_manager_show'], ['only' => ['show']]);
        $this->middleware(['permission:mdc_tickets_manager_show_modal'], ['only' => ['display']]);
        $this->middleware(['permission:mdc_tickets_manager_assign'], ['only' => ['assign']]);
        $this->middleware(['permission:mdc_tickets_manager_reject'], ['only' => ['reject']]);
        $this->middleware(['permission:mdc_tickets_manager_reject_modal'], ['only' => ['reject_modal']]);
    }
    
    public function index()
    {
        $data = [
            "title" => "Ticket Manager",
        ];
        return view('backend.ticket_mdc_manager.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = TicketMDC::orderBy('created_at', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('dept_name', function ($row) {
                        $department = MasterDepartment::where('hris_id', $row->department_id)->first()->nama_departemen;
                        return $department;
                    })
                    ->addColumn('status_ticket', function ($row) {
                        $status = Status::where('id', $row->status_id)->first()->name ?? null;
                        if ($status == 'Waiting') {
                            return '<label class="label label-dark text-white">'. $status .'</label>';
                        } else if ($status == 'Assign') {
                            return '<label class="badge light badge-primary">'. $status .'</label>';
                        } else if ($status == 'On Progress') {
                            return '<label class="badge badge-secondary">'. $status .'</label>';
                        } else if ($status == 'Resolve') {
                            return '<label class="badge badge-info">'. $status .'</label>';
                        } else if ($status == 'Closed') {
                            return '<label class="badge badge-success">'. $status .'</label>';
                        } else if ($status == 'Hold') {
                            return '<label class="badge light badge-danger">'. $status .'</label>';
                        }else if ($status == 'Re-Open') {
                            return '<label class="badge light badge-info">'. $status .'</label>';
                        } else if ($status == 'Clarify') {
                            return '<label class="badge badge-secondary">'. $status .'</label>';
                        } else if ($status == 'Clarified') {
                            return '<label class="badge light badge-secondary">'. $status .'</label>';
                        } else if ($status == 'Cancel') {
                            return '<label class="badge badge-danger">'. $status .'</label>';
                        } else if ($status == 'Rejected') {
                            return '<label class="badge badge-danger">'. $status .'</label>';
                        } else if ($status == 'Transfer') {
                            return '<label class="badge light badge-dark">'. $status .'</label>';
                        } else if ($status == 'Check Procurement') {
                            return '<label class="badge light badge-dark">'. $status .'</label>';
                        } else {
                            return '';
                        }
                    })
                        ->editColumn('category_id', function ($row) {
                            $category = Category::where('id', $row->category_id)->first()->name ?? null;
                            return $category;
                        })
                        ->editColumn('case_id', function ($row) {
                            if (!empty($row->case_id)) {
                                $case = CaseModel::where('id', $row->case_id)->first()->name ?? null;
                                return $case;
                            } else {
                                return $row->case_text;
                            }
                        })
                        ->editColumn('from', function ($row) {
                            if (!empty($row->from)) {
                                $nama_karyawan_from = MasterEmployee::where('nik_karyawan', $row->from)->first()->nama_karyawan;
                                return $nama_karyawan_from;
                            } else {
                               return null;
                            }
                        })
                        ->editColumn('to', function ($row) {
                            if (!empty($row->to)) {
                                $nama_karyawan_to = MasterEmployee::where('nik_karyawan', $row->to)->first()->nama_karyawan;
                                return $nama_karyawan_to;
                            } else {
                               return null;
                            }
                        })
                        ->editColumn('created_at', function ($row) {
                            if ($row->created_at) {
                                return Carbon::parse($row->created_at)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i');
                            } else {
                                return null;
                            }
                        })
                        ->editColumn('progress', function ($row) {
                            if (!empty($row->progress)) {
                                if ($row->progress < 50 ) {
                                    return '<h6>
                                            <span class="pull-end">'.$row->progress.'%</span>
                                        </h6>
                                        <div class="progress-bar bg-danger progress-animated" style="width: '.$row->progress.'%; height:10px;" role="progressbar">
                                            <span class="sr-only">'.$row->progress.'% Complete</span>
                                        </div>';
                                } else if ($row->progress >= 50 && $row->progress < 80 ) {
                                    return '<h6>
                                            <span class="pull-end">'.$row->progress.'%</span>
                                        </h6>
                                        <div class="progress-bar bg-warning progress-animated" style="width: '.$row->progress.'%; height:10px;" role="progressbar">
                                            <span class="sr-only">'.$row->progress.'% Complete</span>
                                        </div>';
                                } else if ($row->progress >= 80) {
                                    return '<h6>
                                            <span class="pull-end">'.$row->progress.'%</span>
                                        </h6>
                                        <div class="progress-bar bg-success progress-animated" style="width: '.$row->progress.'%; height:10px;" role="progressbar">
                                            <span class="sr-only">'.$row->progress.'% Complete</span>
                                        </div>';
                                }
                            } else {
                                return null;
                            }
                        })
                        ->addColumn('action', function ($row) {
                            $found_service_report = ServiceReportMDC::where('ticket_id', $row->id)->get();   
                            $status = Status::where('id', $row->status_id)->first()->name ?? null;
                            $category_ = $row->category_id;
                            $btn_print = '';
                            if ($status == 'Closed' || ($status == 'Resolve' && count($found_service_report) > 0)) {
                                if($category_ == '3') {
                                     $btn_print =  '';
                                } else {
                                    $btn_print =  '<a class="btn btn-info btn-xs btn-square mdi mdi-printer" target="_blank" href="' . route('mdc.ticket.employee.print', $row->id) . '"> Print</a>';
                                }
                            }
                            return '
                                <form id="deleteForm' .$row->id. '" action="' . route('mdc.ticket.employee.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                    ' . csrf_field() . '
                                    ' . method_field('DELETE') . '
                                    ' . (auth()->user()->can('mdc_tickets_manager_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('mdc.ticket.manager.show', $row->id) . '"> View</a>' . $btn_print : '') . '
                                </form>';
                        })
                        ->rawColumns(['action', 'status_ticket', 'progress'])
                        ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function show($id)
    {
        $ticket = TicketMDC::find($id);

        $data = [
            "title" => "Ticket Manager",
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->from)->get(),
            "severity" => MasterSeverity::find($ticket->severity_id),
            "departmet" => MasterDepartment::find($ticket->department_id),
            "category" => Category::find($ticket->category_id),
            "lokasi" => Lokasi::find($ticket->lokasi_id),
            "case" => CaseModel::find($ticket->case_id),
            "asset" => MasterAsset::find($ticket->id_alat),
            "status" => Status::find($ticket->status_id),
            "history" => HistoryTicket::where('ticket_id', $ticket->id)->orderBy('id', 'desc')->get(),
            "attachment" => TiketMDCAttachment::where('ticket_id', $ticket->id)->get(),

            "employee_mdc" => MasterEmployee::where('department_hris_id',16)->where('status_desc', 'Active')->get(),
            "severity_approve" => MasterSeverity::all(),
            "detail_kalibrasi" => DetailKalibrasiRequest::with('status')->where('ticket_id', $ticket->id)->get(),
        ];
         return view('backend.ticket_mdc_manager.show', compact('data'));
    }
    
    public function display($id)
    {
        // $ticket = TicketMDC::find($id);
        $ticket = TicketMDC::findOrFail($id);
        $data = [
            "title" => "Ticket Manager Assign",
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->from)->get(),
            "employee_to" => MasterEmployee::where('nik_karyawan', $ticket->to)->get(),
            "employee_transfer_from" => MasterEmployee::where('nik_karyawan', $ticket->transfer_from)->get(),
            "severity" => MasterSeverity::find($ticket->severity_id),
        ];
        
        return response()->json($data);
    }

    public function assign(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'nomorTiket' => 'required',
            'severity_approve' => 'required',
            'requestBy' => 'required',
            'assignTo' => 'required',
            'deskripsiManager' => 'required',
        ]);

        // Assign Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Assign')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        //get user assign
        $ticket_manager = auth()->user();
        // Temukan ticket berdasarkan ID
        $ticket = TicketMDC::find($id);

        // Mencari Severity after apprive
        $get_severity = MasterSeverity::find($request->severity_approve);

        // Mencari Hari Libur
        $today = Carbon::today()->toDateString(); // Get today's date in 'Y-m-d' format
        // $holiday = MasterHoliday::where('date_from', '>=', $today)->orderBy('date_from', 'asc')->first();
        $holiday = DB::select("SELECT
                                    mh.*,
                                        (SELECT id 
                                    FROM master_holidays 
                                    WHERE date_from >= mh.date_to + INTERVAL '1 day'
                                        AND date_from <= mh.date_to + INTERVAL '3 day'
                                    ORDER BY date_from ASC 
                                    LIMIT 1) AS holiday_next_id,
                                    (SELECT date_from 
                                    FROM master_holidays 
                                    WHERE date_from >= mh.date_to + INTERVAL '1 day'
                                        AND date_from <= mh.date_to + INTERVAL '3 day'
                                    ORDER BY date_from ASC 
                                    LIMIT 1) AS next_holiday_start,
                                        (SELECT date_to 
                                    FROM master_holidays 
                                    WHERE date_from >= mh.date_to + INTERVAL '1 day'
                                        AND date_from <= mh.date_to + INTERVAL '3 day'
                                    ORDER BY date_from ASC 
                                    LIMIT 1) AS next_holiday_end
                                FROM
                                    master_holidays mh
                                WHERE
                                    mh.date_from >= :today 
                                ORDER BY
                                    mh.date_from ASC 
                                LIMIT 1", ['today' => $today]);

        if (!empty($holiday)) {
            $holiday = $holiday[0];

            $date_from = $holiday->date_from ?? null;
            $date_to = $holiday->date_to ?? null;
            // Convert the dates to DateTime objects
            $dateFrom = new DateTime($date_from . ' 00:00:00');
            $dateTo = new DateTime($date_to . ' 23:59:59');

            // Next Holiday
            $next_holiday_start = $holiday->next_holiday_start ?? null;
            $next_holiday_end = $holiday->next_holiday_end ?? null;
            if (!empty($next_holiday_start) || !empty($next_holiday_end)) {
                // Convert the dates to DateTime objects
                $nextFrom = new DateTime($next_holiday_start . ' 00:00:00');
                $nextTo = new DateTime($next_holiday_end . ' 23:59:59');
            } else {
                $nextFrom = $dateFrom;
                $nextTo = $dateTo;
            }

            $todayDateTime = now();
        
            $currentDateTime = clone $todayDateTime;
            $hoursToAdd = $get_severity->resolving_time;
            $addedHours = 0;

            $get_severity_start_time = $todayDateTime;

            while ($addedHours < $hoursToAdd) {
                // Increment the current datetime by 1 hour
                $currentDateTime->modify('+1 hour');
            
                // Check if the current datetime falls within the excluded range or is a weekend
                if (($currentDateTime >= $dateFrom && $currentDateTime <= $dateTo) || ($currentDateTime >= $nextFrom && $currentDateTime <= $nextTo) || $currentDateTime->format('N') >= 6) {
                    continue; // Skip this datetime
                }
            
                // Increment the count of added hours
                $addedHours++;
            }
            $get_severity_end_time = $currentDateTime->format('Y-m-d H:i:s');
        } else {
            //get waktu penyelesaian berbentuk jam
            $get_severity_resolving = $get_severity->resolving_time;

            //tanggal saat klik update
            $get_severity_start_time = now();

            // tanggal $get_severity_start_time ditambah jam $get_severity_resolving
            $get_severity_end_time = $get_severity_start_time->copy()->addHours($get_severity_resolving);
        }
        
        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $ticket->to              = $request->input('assignTo');
            $ticket->severity_id     = $request->input('severity_approve');
            $ticket->status_id       = $get_status['status_id'];
            $ticket->assign_by       = $ticket_manager->nik;
            $ticket->response_time   = $get_severity->response_time;
            $ticket->start_time      = $get_severity_start_time;
            $ticket->end_time        = $get_severity_end_time;
            $ticket->state_proses    = $get_status['status_id'];
            $ticket->progress        = 0;
            $ticket->assign_time     = now();
            $ticket->save();

            $detailtickets = DetailKalibrasiRequest::where('ticket_id', $id)->get();

            if ($detailtickets->isNotEmpty()) {
                foreach ($detailtickets as $detailticket) {
                    $detailticket->state_proses = $get_status['status_id'];
                    $detailticket->save();
                }
            }

            // Insert to History Table
            $history_ticket = HistoryTicket::create([
                'ticket_id' => $ticket->id,
                'subject_ticket' => 'Ticket Assign',
                'description' => $request->input('deskripsiManager'),
                'status_id' => $get_status['status_id'],
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->from)->first()->email.';'.User::where('nik', $ticket->to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Ticket was Assign',
                'description_mail' => $request->input('deskripsiManager'),
                'mail_type' => 'assign',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'mdc',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket Assign successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('mdc.ticket.manager.show', $ticket->id)->with('success', 'Ticket Assign successfully');
        }
    }

    public function reject_modal($id)
    {
        // $ticket = TicketMDC::find($id);
        $ticket = TicketMDC::findOrFail($id);
        $data = [
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->from)->get(),
            "severity" => MasterSeverity::find($ticket->severity_id),
        ];
        
        return response()->json($data);
    }
    
    public function reject(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'deskripsiManagerReject' => 'required',
        ]);

        // Assign Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Rejected')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        //get user assign
        $ticket_manager = auth()->user();
        // Temukan ticket berdasarkan ID
        $ticket = TicketMDC::find($id);

        $get_status_cancal = [
            'status_id' => Status::where('name', 'Assign')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            if($ticket->status_id == 10) {        
                $ticket->status_id       = $get_status_cancal['status_id'];
                $ticket->to              = $ticket->transfer_from;
                $ticket->transfer_from   = null;
                $ticket->save();

                // Insert to History Table
                $history_ticket = HistoryTicket::create([
                    'ticket_id' => $ticket->id,
                    'subject_ticket' => 'Ticket Transfer Reject',
                    'description' => $request->input('deskripsiManagerReject'),
                    'status_id' => $get_status_cancal['status_id'],
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                ]);

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => User::where('nik', $ticket->from)->first()->email.';'.User::where('nik', $ticket->to)->first()->email,
                    'cc_to' => auth()->user()->email,
                    'subject_mail' => 'Ticket was Reject Transfer',
                    'description_mail' => $request->input('deskripsiManagerReject'),
                    'mail_type' => 'reject_transfer',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $get_status_cancal['status_id'],
                    'ticket_type' => 'mdc',
                ]);
            } else {

                $ticket->status_id       = $get_status['status_id'];
                $ticket->progress        = 100;
                $ticket->assign_time     = now();
                $ticket->save();

                // Insert to History Table
                $history_ticket = HistoryTicket::create([
                    'ticket_id' => $ticket->id,
                    'subject_ticket' => 'Ticket Reject',
                    'description' => $request->input('deskripsiManagerReject'),
                    'status_id' => $get_status['status_id'],
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                ]);

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => User::where('nik', $ticket->from)->first()->email,
                    'cc_to' => auth()->user()->email,
                    'subject_mail' => 'Ticket was Reject',
                    'description_mail' => $request->input('deskripsiManagerReject'),
                    'mail_type' => 'rejected',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'mdc',
                ]);
            }
        }

        $response = ['success' => true, 'message' => 'Ticket Reject successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('mdc.ticket.manager.show', $ticket->id)->with('success', 'Ticket Reject successfully');
        }
    }

    public function transfer_approve(Request $request, $id)
    {
       
        $this->validate($request, [
            'deskripsiManagerTransfer' => 'required',
        ]);

        // Assign Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Assign')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        // Temukan ticket berdasarkan ID
        $ticket = TicketMDC::find($id);

        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $ticket->status_id       = $get_status['status_id'];
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicket::create([
                'ticket_id'         => $ticket->id,
                'subject_ticket'    => 'Ticket Transfer Approve',
                'description'       => $request->input('deskripsiManagerTransfer'),
                'status_id'         => $get_status['status_id'],
                'user_id'           => auth()->user()->id,
                'user_name'         => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->from)->first()->email.';'.User::where('nik', $ticket->to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Ticket was Transfer Approve',
                'description_mail' => $request->input('deskripsiManagerTransfer'),
                'mail_type' => 'transfer_approve',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'mdc',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket Transfer successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('mdc.ticket.manager.show', $ticket->id)->with('success', 'Ticket Transfer successfully');
        }
    }
}