<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryTicketICT;
use App\Models\TicketICTAttachment;
use Illuminate\Http\Request;
use App\Models\TicketICT;
use App\Models\ICTCases;
use App\Models\ICTCategory;
use App\Models\ICTSubcategory;
use App\Models\ICTSeverity;
use App\Models\Status;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use DateTime;
use App\Models\JobMailer;
use App\Models\ICTRequestForm;

class TicketICTManagerController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ticket_ict_manager'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:ticket_ict_manager_show'], ['only' => ['show']]);
        $this->middleware(['permission:ticket_ict_manager_show_modal'], ['only' => ['show_modal']]);
        $this->middleware(['permission:ticket_ict_manager_assign'], ['only' => ['assign']]);
        $this->middleware(['permission:ticket_ict_manager_reject'], ['only' => ['reject']]);
        $this->middleware(['permission:ticket_ict_manager_reject_modal'], ['only' => ['reject_modal']]);
    }

    public function index()
    {
        $data = [
            "title" => "Ticket Manager",
        ];
        return view('backend.ticket_ict_manager.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = TicketICT::select('ticket_ict.*', 'status.name as status_name')
            ->leftJoin('status', 'ticket_ict.status_id', '=', 'status.id')
            ->selectRaw("
                CASE status.name
                    WHEN 'Waiting' THEN 1
                    WHEN 'Transfer' THEN 2
                    WHEN 'Request Change to Development' THEN 3
                    WHEN 'Request Extend' THEN 4
                    WHEN 'Clarified' THEN 5
                    WHEN 'Assign' THEN 6
                    WHEN 'Re-Open' THEN 7
                    WHEN 'On Progress' THEN 8
                    WHEN 'Clarify' THEN 9
                    WHEN 'Hold' THEN 10
                    WHEN 'Resolve' THEN 11
                    WHEN 'Closed' THEN 12
                    WHEN 'Rejected' THEN 13
                    ELSE 14
                END as status_order
            ")
            ->orderBy('status_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->orderBy('ticket_number',  'desc');
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('dept_name', function ($row) {
                        $department = MasterDepartment::where('hris_id', $row->creator_dept)->first()->nama_departemen;
                        return $department;
                    })
                    ->addColumn('status_id', function ($row) {
                        $status = Status::where('id', $row->status_id)->first()->name;
                        if ($status == 'Waiting') {
                            return '<label class="badge badge-dark text-white">'. $status .'</label>';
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
                        } else if ($status == 'Request Change to Development') {
                            return '<label class="badge badge-danger">'. $status .'</label>';
                        } else if ($status == 'Request Extend') {
                            return '<label class="badge light badge-info">'. $status .'</label>';
                        } else {
                            return '';
                        }
                    })
                        ->editColumn('category_id', function ($row) {
                            $category = ICTCategory::where('id', $row->category_id)->first()->name;
                            return $category;
                        })
                        ->editColumn('subcategory_id', function ($row) {
                            $subcategory = ICTSubcategory::where('id', $row->subcategory_id)->first()->name;
                            return $subcategory;
                        })
                        ->editColumn('case_id', function ($row) {
                            if (!empty($row->case_id)) {
                                $cases = ICTCases::where('id', $row->case_id)->first()->name;
                                return $cases;
                            } else {
                                return null;
                            }
                        })
                        ->addColumn('ict_severity_id', function ($row) {
                            $severity = ICTSeverity::where('id', $row->ict_severity_id)->first()->name;
                            if ($severity == 'KRITIKAL') {
                                return '<label class="badge badge-danger text-white">'. $severity .'</label>';
                            } else if ($severity == 'TINGGI') {
                                return '<label class="badge badge-warning">'. $severity .'</label>';
                            } else if ($severity == 'NORMAL') {
                                return '<label class="badge badge-secondary">'. $severity .'</label>';
                            }else if ($severity == 'RENDAH') {
                                return '<label class="badge light badge-primary">'. $severity .'</label>';
                            } else {
                                return '';
                            }
                        })
                        ->editColumn('creator_name', function ($row) {
                            return $row->creator_name;
                        })
                        ->editColumn('assign_to', function ($row) {
                            if (!empty($row->assign_to)) {
                                $nama_karyawan_to = MasterEmployee::where('nik_karyawan', $row->assign_to)->first()->nama_karyawan;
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
                        ->editColumn('end_time', function ($row) {
                            if ($row->end_time) {
                                return Carbon::parse($row->end_time)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i');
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
                            return '
                                <form id="viewForm' .$row->id. '" action="
                                ' . csrf_field() . '
                                ' . (auth()->user()->can('ticket_ict_manager_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ticket.ict.manager.show', $row->id) . '"> View</a> ' : '') . '
                                </form>';
                        })
                        ->rawColumns(['action', 'status_id', 'ict_severity_id', 'subcategory_id', 'progress'])
                        ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function show($id)
    {
        $ticket = TicketICT::find($id);
        $requestform = ICTRequestForm::where('id', $ticket->request_form_id)->get()->first();

        $data = [
            "title" => "Ticket Manager",
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->creator_id)->get(),
            "severity" => ICTSeverity::find($ticket->ict_severity_id),
            "department" => MasterDepartment::find($ticket->creator_id),
            "category" => ICTCategory::find($ticket->category_id),
            "subcategory" => ICTSubcategory::find($ticket->subcategory_id),
            "case" => ICTCases::find($ticket->case_id),
            "status" => Status::find($ticket->status_id),
            "history" => HistoryTicketICT::where('ticket_id', $ticket->id)->orderBy('id', 'desc')->get(),
            "attachment" => TicketICTAttachment::where('ticket_id', $ticket->id)->get() ?? null,
            "category_ict" => ICTCategory::where('active', true)->get(),
            "subcategory_ict" => ICTSubcategory::where('active', true)->get(),
            "case_ict" => ICTCases::where('active', true)->get(),
            "case_ict_reassign" => ICTCases::where('active', true)->get(),
            "employee_ict" => MasterEmployee::where('department_hris_id', 3)->where('status_desc', 'Active')->get(),
            "severity_approve" => ICTSeverity::all(),
            "severity_approve_reassign" => ICTSeverity::all(),
            "progress" => $ticket->progress,
            "requestform" => $requestform,
        ];

        // Pass the $data array to the view without compact
        return view('backend.ticket_ict_manager.show', ['data' => $data]);
    }

    public function show_modal($id)
    {
        $ticket = TicketICT::findOrFail($id);
        $data = [
            "title" => "Ticket Manager Assign",
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->creator_id)->get(),
            "employee_to" => MasterEmployee::where('nik_karyawan', $ticket->assign_to)->get(),
            "employee_transfer_from" => MasterEmployee::where('nik_karyawan', $ticket->transfer_from)->get(),
            "severity" => ICTSeverity::find($ticket->ict_severity_id),
            "category" => ICTCategory::find($ticket->category_id),
            "subcategory" => ICTSubcategory::find($ticket->subcategory_id),
            "case_reassign" => ICTCases::find($ticket->case_id) ?? null,
            "progress" => $ticket['progress'],
            "case" => ICTCases::all(),
            "ticket_type" => $ticket['ticket_type'],
            "history_ticket" => HistoryTicketICT::where('ticket_id', $ticket->id)->latest()->first(),
        ];
        return response()->json($data);
    }

    public function assign(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'nomorTiket' => 'required',
            'case_ict' => 'required',
            'severity_approve' => 'required',
            'requestBy' => 'required',
            'assignTo' => 'required',
            'deskripsiManager' => 'required',
            'ticket_type' => 'required',
        ]);

        // Assign Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Assign')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        //get user assign
        $ticket_manager = auth()->user();
        // Temukan ticket berdasarkan ID
        $ticket = TicketICT::find($id);

        // Mencari Severity after approve
        $get_severity = ICTSeverity::find($request->severity_approve);

        // Case assign by Ticket Manager
        $get_case = ICTCases::find($request->case_ict);

        $ticket_type = $request->input('ticket_type');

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

        
        if($request->severity_approve == '1'){
            $get_severity_start_time = now();
            $get_severity_end_time = $get_severity_start_time->copy()->addHours(4);
        } else {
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
                $hoursToAdd = $get_severity->resolve_time;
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
                $get_severity_resolving = $get_severity->resolve_time;

                //tanggal saat klik update
                $get_severity_start_time = now();

                // tanggal $get_severity_start_time ditambah jam $get_severity_resolving
                $get_severity_end_time = $get_severity_start_time->copy()->addHours($get_severity_resolving);
            }
        }

        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $ticket->assign_to       = $request->input('assignTo');
            $ticket->ict_severity_id = $request->input('severity_approve');
            $ticket->category_id         = $request->input('category_id');
            $ticket->subcategory_id         = $request->input('subcategory_form');
            $ticket->case_id         = $request->input('case_ict');
            $ticket->status_id       = $get_status['status_id'];
            $ticket->assign_by       = $ticket_manager->nik;
            $ticket->response_time   = $get_severity->response_time;

            $end_time = $request->input('end_ticket');
            $end_time = Carbon::parse($end_time);

            if ($ticket_type == 'Non Development') {
                $ticket->start_time      = $get_severity_start_time;
                $ticket->end_time        = $get_severity_end_time;
            } else {
                $ticket->start_time      = now();
                $ticket->end_time        = $end_time->copy()->addHours()->setTime(16,59,0);
            }

            $ticket->ticket_type     = $ticket_type;
            $ticket->progress        = 0;
            $ticket->assign_time     = now();
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id' => $ticket->id,
                'subject_ticket' => 'Ticket Assign',
                'description' => $request->input('deskripsiManager'),
                'status_id' => $get_status['status_id'],
                'creator_id' => auth()->user()->id,
                'creator_name' => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->creator_id)->first()->email.';'.User::where('nik', $ticket->assign_to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => '[Assigned] '.$ticket->ticket_number,
                'description_mail' => $request->input('deskripsiManager'),
                'mail_type' => 'assign',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'ict',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket Assign successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ticket.ict.manager.show', $ticket->id)->with('success', 'Ticket Assign successfully');
        }
    }

    public function reject_modal($id)
    {
        $ticket = TicketICT::findOrFail($id);
        $data = [
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->creator_id)->get(),
            "severity" => ICTSeverity::find($ticket->ict_severity_id),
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
        $ticket = TicketICT::find($id);

        $get_status_cancel = [
            'status_id' => Status::where('name', 'Assign')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            if($ticket->status_id == 10) {
                $ticket->status_id       = $get_status_cancel['status_id'];
                $ticket->assign_to       = $ticket->transfer_from;
                $ticket->transfer_from   = null;
                $ticket->save();

                // Insert to History Table
                $history_ticket = HistoryTicketICT::create([
                    'ticket_id' => $ticket->id,
                    'subject_ticket' => 'Ticket Transfer Reject',
                    'description' => $request->input('deskripsiManagerReject'),
                    'status_id' => $get_status_cancel['status_id'],
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                ]);

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                    'cc_to' => auth()->user()->email,
                    'subject_mail' => '[Reject Transfer] '.$ticket->ticket_number,
                    'description_mail' => $request->input('deskripsiManagerReject'),
                    'mail_type' => 'reject_transfer',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $get_status_cancel['status_id'],
                    'ticket_type' => 'ict',
                ]);
            } else {

                $ticket->status_id       = $get_status['status_id'];
                $ticket->progress        = 100;
                $ticket->save();

                // Insert to History Table
                $history_ticket = HistoryTicketICT::create([
                    'ticket_id' => $ticket->id,
                    'subject_ticket' => 'Ticket Reject',
                    'description' => $request->input('deskripsiManagerReject'),
                    'status_id' => $get_status['status_id'],
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                ]);

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                    'subject_mail' => '[Rejected] '.$ticket->ticket_number,
                    'description_mail' => $request->input('deskripsiManagerReject'),
                    'mail_type' => 'rejected',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'ict',
                ]);
            }
        }

        $response = ['success' => true, 'message' => 'Ticket Reject successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ticket.ict.manager.show', $ticket->id)->with('success', 'Ticket Reject successfully');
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
        $ticket = TicketICT::find($id);

        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $ticket->status_id       = $get_status['status_id'];
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id'         => $ticket->id,
                'subject_ticket'    => 'Ticket Transfer Approve',
                'description'       => $request->input('deskripsiManagerTransfer'),
                'status_id'         => $get_status['status_id'],
                'creator_id'        => auth()->user()->id,
                'creator_name'      => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->creator_id)->first()->email.';'.User::where('nik', $ticket->assign_to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Ticket was transferred to'.User::where('nik', $ticket->assign_to)->first()->name.$ticket->ticket_number,
                'description_mail' => $request->input('deskripsiManagerTransfer'),
                'mail_type' => 'transfer_approve',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'ict',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket Transfer successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ticket.ict.manager.show', $ticket->id)->with('success', 'Ticket Transfer successfully');
        }
    }

    public function reassign(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'nomorTiketreassign' => 'required',
            'severity_approve_reassign' => 'required',
            'requestByreassign' => 'required',
            'reassignTo' => 'required',
            'deskripsiManagerreassign' => 'required',
            'ticket_type_reassign' => 'required',
        ]);

        // Assign Ticket
        $get_status = [
            'status_id_reassign' => Status::where('name', 'Assign')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        //get user assign
        $ticket_manager = auth()->user();
        // Temukan ticket berdasarkan ID
        $ticket = TicketICT::find($id);

        // Mencari Severity after approve
        $get_severity = ICTSeverity::find($request->severity_approve_reassign);

        $ticket_type = $request->input('ticket_type_reassign');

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


        if($request->severity_approve == '1'){
            $get_severity_start_time = now();
            $get_severity_end_time = $get_severity_start_time->copy()->addHours(4);
        } else {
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
                $hoursToAdd = $get_severity->resolve_time;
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
                $get_severity_resolving = $get_severity->resolve_time;

                //tanggal saat klik update
                $get_severity_start_time = now();

                // tanggal $get_severity_start_time ditambah jam $get_severity_resolving
                $get_severity_end_time = $get_severity_start_time->copy()->addHours($get_severity_resolving);
            }
        }

        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $ticket->assign_to       = $request->input('reassignTo');
            $ticket->ict_severity_id = $request->input('severity_approve_reassign');
            $ticket->status_id       = $get_status['status_id_reassign'];
            $ticket->assign_by       = $ticket_manager->nik;
            $ticket->response_time   = $get_severity->response_time;

            $end_time = $request->input('end_ticket_reassign');
            $end_time = Carbon::parse($end_time);
            
            if ($ticket_type == 'Non Development') {
                $ticket->start_time      = $get_severity_start_time;
                $ticket->end_time        = $get_severity_end_time;
            } else {
                $ticket->start_time      = now();
                $ticket->end_time        = $end_time->copy()->addHours()->setTime(16,59,0);
            }
                
        
            $ticket->ticket_type     = $ticket_type;
            $ticket->progress        = 0;
            $ticket->reassign_time   = now();
            $ticket->save();
        
            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id' => $ticket->id,
                'subject_ticket' => 'Ticket Re-Assign',
                'description' => $request->input('deskripsiManagerreassign'),
                'status_id' => $get_status['status_id_reassign'],
                'creator_id' => auth()->user()->id,
                'creator_name' => auth()->user()->samaccountname,
            ]);
        
            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->creator_id)->first()->email.';'.User::where('nik', $ticket->assign_to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Ticket was re-assigned to ' . User::where('nik', $ticket->assign_to)->first()->name . $ticket->ticket_number,
                'description_mail' => $request->input('deskripsiManagerreassign'),
                'mail_type' => 'assign',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id_reassign'],
                'ticket_type' => 'ict',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket Re-Assign successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ticket.ict.manager.show', $ticket->id)->with('success', 'Ticket Re-Assign successfully');
        }
    }

    public function request_change_approve(Request $request, $id)
    {
        $this->validate($request, [
            'deskripsiManagerchangerequest' => 'required',
        ]);

        $get_status = [
            'status_id' => Status::where('name', 'On Progress')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        // Temukan ticket berdasarkan ID
        $ticket = Ticketict::find($id);
            // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $end_time = $request->input('end_ticket_change_request');
            $end_time = Carbon::parse($end_time);

            $ticket->status_id        = $get_status['status_id'];
            $ticket->end_time        = $end_time->copy()->addHours()->setTime(16,59,0);
            $ticket->ticket_type    = 'Development';
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id'             => $ticket->id,
                'subject_ticket'        => 'Ticket was changed to Development',
                'description'           => $request->input('deskripsiManagerchangerequest'),
                'status_id'             => $get_status['status_id'],
                'creator_id'            => auth()->user()->id,
                'creator_name'          => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->creator_id)->first()->email.';'.User::where('nik', $ticket->assign_to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Ticket changed to development'.$ticket->ticket_number,
                'description_mail' => $request->input('deskripsiManagerchangerequest'),
                'mail_type' => 'request_change',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'ict',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket changed to development', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ict.ticket.manager.show', $ticket->id)->with('success', 'Ticket changed to development');
        }
    }

    public function getCases(Request $request)
    {
        $subcategoryId = $request->input('subcategory_form');

        if ($subcategoryId) {
            // Find subcategory by id
            $subcategory = ICTSubcategory::find($subcategoryId);

            // Check if the subcategory exists
            if (!$subcategory) {
                return response()->json(['error' => 'Subcategory not found'], 404);
            }

            // Proceed if subcategory exists
            $cases = ICTCases::where('subcategory_id', $subcategory->id)->where('active', true)->get();
            return response()->json($cases);
        }

        return response()->json(['error' => 'No subcategory provided'], 400);
    }

    public function extend_approve(Request $request, $id)
    {
        $this->validate($request, [
            'deskripsiManagerextend' => 'required',
        ]);

        $get_status = [
            'status_id' => Status::where('name', 'On Progress')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        // Temukan ticket berdasarkan ID
        $ticket = Ticketict::find($id);
            // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $end_time = $request->input('end_ticket_extend');
            $end_time = Carbon::parse($end_time);

            $ticket->status_id        = $get_status['status_id'];
            $ticket->end_time        = $end_time->copy()->addHours()->setTime(16,59,0);
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id'             => $ticket->id,
                'subject_ticket'        => 'Ticket was extended',
                'description'           => $request->input('deskripsiManagerextend'),
                'status_id'             => $get_status['status_id'],
                'creator_id'            => auth()->user()->id,
                'creator_name'          => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->creator_id)->first()->email.';'.User::where('nik', $ticket->assign_to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Ticket was extended'.$ticket->ticket_number,
                'description_mail' => $request->input('deskripsiManagerextend'),
                'mail_type' => 'extend',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'ict',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket time extended', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ict.ticket.manager.show', $ticket->id)->with('success', 'Ticket time extended');
        }
    }

    public function clarify(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'deskripsiManagerclarify' => 'required',
        ]);

        // transfer Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Clarify')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        // Temukan ticket berdasarkan ID
        $ticket = TicketICT::find($id);

        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Clarify not found'], 404);
        } else {
            $ticket->status_id        = $get_status['status_id'];
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id'             => $ticket->id,
                'subject_ticket'        => 'Ticket Clarified',
                'description'           => $request->input('deskripsiManagerclarify'),
                'status_id'             => $get_status['status_id'],
                'creator_id'            => auth()->user()->id,
                'creator_name'          => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com') . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                'mail_to' => User::where('nik', $ticket->creator_id)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => '[Clarify] ' . $ticket->ticket_number,
                'description_mail' => $request->input('deskripsiManagerclarify'),
                'mail_type' => 'clarify',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'ict',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket clarify successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ticket.ict.manager.show', $ticket->id)->with('success', 'Ticket clarify successfully');
        }
    }
}
