<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryTicketICT;
use App\Models\ICTRequestFormItems;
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
use App\Models\JobMailer;
use DateTime;
use App\Models\ICTRequestForm;
use App\Models\MasterRequestFormItem;
use App\Models\SAP\SAPWarehouse;
use PDF;

class TicketICTEmployeeController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ticket_ict_employee'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:ticket_ict_employee_show'], ['only' => ['show', 'showModal']]);
        $this->middleware(['permission:ticket_ict_employee_proses'], ['only' => ['proses', 'transfer','clarify','hold']]);
    }

    public function index()
    {
        $data = [
            "title" => "Ticket Employee",
        ];
        return view('backend.ticket_ict_employee.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $ticket_user = auth()->user();
                $data = TicketICT::select('ticket_ict.*', 'status.name as status_name')
            ->leftJoin('status', 'ticket_ict.status_id', '=', 'status.id')
            ->selectRaw("
                CASE status.name
                    WHEN 'Assign' THEN 1
                    WHEN 'Waiting' THEN 2
                    WHEN 'Re-Open' THEN 3
                    WHEN 'Clarified' THEN 4
                    WHEN 'Transfer' THEN 5
                    WHEN 'Request Change to Development' THEN 6
                    WHEN 'Request Extend' THEN 7
                    WHEN 'On Progress' THEN 8
                    WHEN 'Clarify' THEN 9
                    WHEN 'Hold' THEN 10
                    WHEN 'Resolve' THEN 11
                    WHEN 'Closed' THEN 12
                    WHEN 'Rejected' THEN 13
                    ELSE 14
                END as status_order
            ")
            ->where('assign_to', $ticket_user->nik)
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
                        $status = Status::where('id', $row->status_id)->first()->name ?? null;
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
                        }else if ($status == 'Request Extend') {
                            return '<label class="badge light badge-info">'. $status .'</label>';
                        } else {
                            return '';
                        }
                    })
                        ->editColumn('category_id', function ($row) {
                            $category = ICTCategory::where('id', $row->category_id)->first()->name ?? null;
                            return $category;
                        })
                        ->editColumn('subcategory_id', function ($row) {
                            $subcategory = ICTSubcategory::where('id', $row->subcategory_id)->first()->name ?? null;
                            return $subcategory;
                        })
                        ->editColumn('case_id', function ($row) {
                            $case = ICTCases::where('id', $row->case_id)->first()->name ?? null;
                            return $case;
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
                            $btn_print = '';
                            if ($row->request_form_id != NULL) {
                                $btn_print = '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ticket.ict.employee.print', $row->id) . '"> Print</a>';
                            }
                        
                            // Prepare the "View" button if the user has permission
                            $btn_view = '';
                            if (auth()->user()->can('ticket_ict_employee_show')) {
                                $btn_view = '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ticket.ict.employee.show', $row->id) . '"> View</a>';
                            }
                        
                            // Return buttons wrapped in a form
                            return '
                                <form id="viewForm' . $row->id . '" method="POST">
                                    ' . csrf_field() . '
                                    ' . $btn_view . '
                                    ' . $btn_print . '
                                </form>
                            ';
                        })
                        ->rawColumns(['action', 'status_id', 'ict_severity_id', 'progress'])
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
        $requestform = ICTRequestForm::where('id', $ticket->request_form_id)->get()->first();

        $data = [
            "title" => "Ticket Employee",
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->creator_id)->get(),
            "severity" => ICTSeverity::find($ticket->ict_severity_id),
            "departmet" => MasterDepartment::find($ticket->creator_dept),
            "category" => ICTCategory::find($ticket->category_id),
            "subcategory" => ICTSubCategory::find($ticket->subcategory_id),
            "case" => ICTCases::find($ticket->case_id),
            "status" => Status::find($ticket->status_id),
            "history" => HistoryTicketICT::where('ticket_id', $ticket->id)->orderBy('id', 'desc')->get(),
            "attachment" => TicketICTAttachment::where('ticket_id', $ticket->id)->get() ?? null,
            "employee_ict" => MasterEmployee::where('department_hris_id',3)->where('status_desc', 'Active')->get(),
            "severity_approve" => ICTSeverity::all(),
            "requestform" => $requestform,
        ];
         return view('backend.ticket_ict_employee.show', compact('data'));
    }

    public function show_modal($id)
    {
        $ticket = TicketICT::findOrFail($id);
        $data = [
            "title" => "Ticket Employee Proses",
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->creator_id)->get(),
            "severity" => ICTSeverity::find($ticket->ict_severity_id),
        ];

        return response()->json($data);
    }

    public function proses(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'deskripsiEmployee' => 'required',
            'attachment.*' => 'file|mimes:jpg,gif,png,jpeg|max:2048',
        ]);

        if($request->input('status_id') == 2 || $request->input('status_id') == 5 || $request->input('status_id') == 8 ) {
            // Proses Ticket
            $get_status = [
                'status_id' => Status::where('name', 'On Progress')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Temukan ticket berdasarkan ID
            $ticket = TicketICT::find($id);

            //get waktu
            $get_time_resolving = (int)$ticket->response_time;

            $get_assign_time = Carbon::parse($ticket->assign_time);

            // tanggal $get_severity_start_time ditambah jam $get_severity_resolving
            $get_response_end_time = $get_assign_time->copy()->addHours($get_time_resolving);

            $response_date = now();

            if($response_date > $get_response_end_time ){
                $status_response="Delay";
            } else {
                $status_response="OnTime";
            }

            // Update data post
            if (!$ticket) {
                return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
            } else {
                $ticket->status_response    = $status_response;
                $ticket->response_date      = $response_date;
                $ticket->status_id          = $get_status['status_id'];

                $ticket->save();

                // Insert to History Table
                $history_ticket = HistoryTicketICT::create([
                    'ticket_id' => $ticket->id,
                    'subject_ticket' => 'Ticket On Progress',
                    'description' => $request->input('deskripsiEmployee'),
                    'status_id' => $get_status['status_id'],
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                ]);

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                    'cc_to' => auth()->user()->email,
                    'subject_mail' => '[On Progress] ' . $ticket->ticket_number,
                    'description_mail' => $request->input('deskripsiEmployee'),
                    'mail_type' => 'progress',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'ict',
                ]);

                $uploadedFiles = $request->file('attachment');
                $ticketId = $ticket->id;

                if ($uploadedFiles != null) {
                    foreach ($uploadedFiles as $file) {
                        // Convert file to base64
                        $base64String = base64_encode(file_get_contents($file->path()));
                        $extension = $file->getClientOriginalExtension();

                        // Save to the TicketICTAttachment model
                        TicketICTAttachment::create([
                            'ticket_id' => $ticketId,
                            'attachment_img' => $base64String,
                            'attachment_ext' => $extension,
                            'history_ticket_id' => $history_ticket->id,
                        ]);
                    }
                }

                $uploadedFiles = $request->file('attachment');
                $ticketId = $ticket->id;

                if ($uploadedFiles != null) {
                    foreach ($uploadedFiles as $file) {
                        // Convert file to base64
                        $base64String = base64_encode(file_get_contents($file->path()));
                        $extension = $file->getClientOriginalExtension();

                        // Save to the TicketICTAttachment model
                        TicketICTAttachment::create([
                            'ticket_id' => $ticketId,
                            'attachment_img' => $base64String,
                            'attachment_ext' => $extension,
                            'history_ticket_id' => $history_ticket->id,
                        ]);
                    }
                }
            }
        } else {

             if($request->input('progress') >= 100) {
                $get_status = [
                    'status_id' => Status::where('name', 'Resolve')->first()->id ?? null,
                ];

                // Temukan ticket berdasarkan ID
                $ticket = TicketICT::find($id);
                $end_time = $ticket->end_time;
                $today_date = now();

                if($end_time > $today_date){
                    $status_resolve="Ontime";
                } else {
                    $status_resolve="Delay";
                }

                // Update data post
                if (!$ticket) {
                    return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
                } else {
                    $ticket->progress          = $request->input('progress');
                    $ticket->status_resolve    = $status_resolve;
                    $ticket->status_id         = $get_status['status_id'];
                    $ticket->resolve_date         = now();
                    $ticket->save();

                    // Insert to History Table
                    $history_ticket = HistoryTicketICT::create([
                        'ticket_id'         => $ticket->id,
                        'subject_ticket'    => 'Ticket Resolved',
                        'description'       => $request->input('deskripsiEmployee'),
                        'last_progress'     => $request->input('progress'),
                        'status_id'         => $get_status['status_id'],
                        'creator_id'           => auth()->user()->id,
                        'creator_name'         => auth()->user()->samaccountname,
                    ]);

                    // Insert to job mail table
                    $job_mailer = JobMailer::create([
                        'mail_from'             => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                        'mail_to'               => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                        'cc_to'                 => auth()->user()->email,
                        'subject_mail'          => '[Resolve] '. $ticket->ticket_number,
                        'description_mail'      => $request->input('deskripsiEmployee'),
                        'mail_type'             => 'resolve',
                        'user_id'               => auth()->user()->id,
                        'user_name'             => auth()->user()->samaccountname,
                        'ticket_id'             => $ticket->id,
                        'status_id'             => $get_status['status_id'],
                        'ticket_type'           => 'ict',
                    ]);

                    $uploadedFiles = $request->file('attachment');
                    $ticketId = $ticket->id;

                    if ($uploadedFiles != null) {
                        foreach ($uploadedFiles as $file) {
                            // Convert file to base64
                            $base64String = base64_encode(file_get_contents($file->path()));
                            $extension = $file->getClientOriginalExtension();

                            // Save to the TicketICTAttachment model
                            TicketICTAttachment::create([
                                'ticket_id' => $ticketId,
                                'attachment_img' => $base64String,
                                'attachment_ext' => $extension,
                                'history_ticket_id' => $history_ticket->id,
                            ]);
                        }
                    }

                    $uploadedFiles = $request->file('attachment');
                    $ticketId = $ticket->id;

                    if ($uploadedFiles != null) {
                        foreach ($uploadedFiles as $file) {
                            // Convert file to base64
                            $base64String = base64_encode(file_get_contents($file->path()));
                            $extension = $file->getClientOriginalExtension();

                            // Save to the TicketICTAttachment model
                            TicketICTAttachment::create([
                                'ticket_id' => $ticketId,
                                'attachment_img' => $base64String,
                                'attachment_ext' => $extension,
                                'history_ticket_id' => $history_ticket->id,
                            ]);
                        }
                    }
                }
             } else {
                // Temukan ticket berdasarkan ID
                $ticket = TicketICT::find($id);
                $get_status = [
                    'status_id' => Status::where('name', 'On Progress')->first()->id ?? null,
                    // Add other permissions here if needed
                ];
                // Update data post
                if (!$ticket) {
                    return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
                } else {
                    $ticket->progress           = $request->input('progress');
                    $ticket->save();


                    // Insert to History Table
                    $history_ticket = HistoryTicketICT::create([
                        'ticket_id'         => $ticket->id,
                        'subject_ticket'    => 'Ticket On Progress',
                        'description'       => $request->input('deskripsiEmployee'),
                        'last_progress'     => $request->input('progress'),
                        'status_id'         => $get_status['status_id'],
                        'creator_id'           => auth()->user()->id,
                        'creator_name'         => auth()->user()->samaccountname,
                    ]);

                    // Insert to job mail table
                    $job_mailer = JobMailer::create([
                        'mail_from'         => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                        'mail_to'           => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                        'cc_to'             => auth()->user()->email,
                        'subject_mail'      => '[On Progress] ' . $ticket->ticket_number,
                        'description_mail'  => $request->input('deskripsiEmployee'),
                        'mail_type'         => 'progress',
                        'user_id'           => auth()->user()->id,
                        'user_name'         => auth()->user()->samaccountname,
                        'ticket_id'         => $ticket->id,
                        'status_id'         => $get_status['status_id'],
                        'ticket_type'       => 'ict',
                    ]);

                    $uploadedFiles = $request->file('attachment');
                    $ticketId = $ticket->id;

                    if ($uploadedFiles != null) {
                        foreach ($uploadedFiles as $file) {
                            // Convert file to base64
                            $base64String = base64_encode(file_get_contents($file->path()));
                            $extension = $file->getClientOriginalExtension();

                            // Save to the TicketICTAttachment model
                            TicketICTAttachment::create([
                                'ticket_id' => $ticketId,
                                'attachment_img' => $base64String,
                                'attachment_ext' => $extension,
                                'history_ticket_id' => $history_ticket->id,
                            ]);
                        }
                    }

                    $uploadedFiles = $request->file('attachment');
                    $ticketId = $ticket->id;

                    if ($uploadedFiles != null) {
                        foreach ($uploadedFiles as $file) {
                            // Convert file to base64
                            $base64String = base64_encode(file_get_contents($file->path()));
                            $extension = $file->getClientOriginalExtension();

                            // Save to the TicketICTAttachment model
                            TicketICTAttachment::create([
                                'ticket_id' => $ticketId,
                                'attachment_img' => $base64String,
                                'attachment_ext' => $extension,
                                'history_ticket_id' => $history_ticket->id,
                            ]);
                        }
                    }
                }
             }
        }

        if ($ticket->request_form_id) {
            $ticketRequestForm = TicketICT::where('request_form_id', $ticket->request_form_id)->get();
        
            $allClosed = true;
            $hasInProgress = false;
        
            $onProgressStatus = Status::where('name', 'On Progress')->first()->id;
            $resolvedStatus = Status::where('name', 'Resolve')->first()->id;
            $closedStatus = Status::where('name', 'Closed')->first()->id;
        
            foreach ($ticketRequestForm as $relatedTicket) {
                if ($relatedTicket->status_id == $onProgressStatus) {
                    $hasInProgress = true;
                    $allClosed = false;
                    break;
                } elseif ($relatedTicket->status_id != $resolvedStatus) {
                    $allClosed = false;
                }
            }
        
            // Check for unassigned items in the request form
            $hasUnassignedItems = ICTRequestFormItems::where('request_form_id', $ticket->request_form_id)
                ->whereNull('ticket_ict_id')
                ->exists();
        
            // Update the request form status based on conditions
            $requestForm = ICTRequestForm::find($ticket->request_form_id);
            if ($requestForm) {
                if ($hasInProgress) {
                    $requestForm->status_id = $onProgressStatus;
                } elseif ($allClosed && !$hasUnassignedItems) {
                    $requestForm->status_id = $closedStatus;
                }
                $requestForm->save();
            }
        }

        $response = ['success' => true, 'message' => 'Ticket resolved successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            if (ob_get_length()) {
                ob_clean(); // Prevent unexpected HTML before JSON
            }
            return response()->json($response);
        } else {
            return redirect()->route('ticket.ict.employee.show', $ticket->id)->with('success', 'Ticket resolved successfully');
        }
    }

    public function transfer(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'deskripsiEmployee' => 'required',
            'transfer_to' => 'required',
        ]);

        // transfer Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Transfer')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        $employee = MasterEmployee::where('nik_karyawan', $request->input('transfer_to'))->get();

        // Temukan ticket berdasarkan ID
        $ticket = TicketICT::find($id);

        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $ticket->status_id              = $get_status['status_id'];
            $ticket->transfer_from          = $ticket->assign_to;
            $ticket->assign_to              = $request->input('transfer_to');
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id'             => $ticket->id,
                'subject_ticket'        => 'Ticket Transfer',
                'description'           => $request->input('from_transfer'). 'to' .$employee[0]['nama_karyawan']. ' ' .$request->input('deskripsiEmployee'),
                'status_id'             => $get_status['status_id'],
                'creator_id'            => auth()->user()->id,
                'creator_name'          => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => '[Transfer] '.$ticket->ticket_number,
                'description_mail' => $request->input('from_transfer') . '_' . 'to'. '_' . $employee[0]['nama_karyawan'] . ' ' . $request->input('deskripsiEmployee'),
                'mail_type' => 'transfer',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'ict',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket transfer successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ticket.ict.employee.show', $ticket->id)->with('success', 'Ticket transfer successfully');
        }
    }
    public function clarify(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'deskripsiEmployee' => 'required',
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
                'description'           => $request->input('deskripsiEmployee'),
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
                'description_mail' => $request->input('deskripsiEmployee'),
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
            return redirect()->route('ticket.ict.employee.show', $ticket->id)->with('success', 'Ticket clarify successfully');
        }
    }

    public function hold(Request $request, $id)
    {
        if ($request->input('hold') == 'resume') {
            // Validate input
            $this->validate($request, [
                'deskripsiEmployeeholdresume' => 'required',
            ]);

            // Fetch the ticket
            $ticket = TicketICT::find($id);
            if (!$ticket) {
                return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
            }

            $statusOnProgress = Status::where('name', 'On Progress')->first()->id ?? null;

            // Calculate time to add based on hold duration
            $hold_duration = strtotime(date('Y-m-d H:i:s')) - strtotime($ticket->hold_time);
            $new_end_time = strtotime($ticket->end_time) + $hold_duration;

            // Adjust for holidays
            $new_end_time = $this->calculateNewEndTimeWithHolidays($new_end_time);

            // Format the new end time
            $new_end_time_formatted = date('Y-m-d H:i:s', $new_end_time);

            // Update ticket details
            $ticket->status_id = $statusOnProgress;
            $ticket->end_time = $new_end_time_formatted;
            $ticket->resume_time = date('Y-m-d H:i:s');
            $ticket->save();

            // Log in history
            HistoryTicketICT::create([
                'ticket_id' => $ticket->id,
                'subject_ticket' => 'Ticket Resumed',
                'description' => 'Previous End Date ' . date('Y-m-d H:i:s', strtotime($ticket->end_time)) . 
                                 ' New End Date ' . $new_end_time_formatted . 
                                 ' ' . $request->input('deskripsiEmployeeholdresume'),
                'status_id' => $statusOnProgress,
                'creator_id' => auth()->user()->id,
                'creator_name' => auth()->user()->samaccountname,
            ]);

            return response()->json(['success' => true, 'message' => 'Ticket Resumed successfully', 'ticket_id' => $ticket->id]);
        } else {
            // Validasi data
            $this->validate($request, [
                'deskripsiEmployeehold' => 'required',
            ]);

            // transfer Ticket
            $get_status = [
                'status_id' => Status::where('name', 'Hold')->first()->id ?? null,
                // Add other permissions here if needed
            ];
            // Temukan ticket berdasarkan ID
            $ticket = Ticketict::find($id);
            $hold_date = now();

            // Update data post
            if (!$ticket) {
                return response()->json(['success' => false, 'message' => 'Hold not found'], 404);
            } else {
                $ticket->status_id        = $get_status['status_id'];
                $ticket->hold_time        = $hold_date;
                $ticket->save();

                // Insert to History Table
                $history_ticket = HistoryTicketICT::create([
                    'ticket_id'             => $ticket->id,
                    'subject_ticket'        => 'Ticket Hold',
                    'description'           => $request->input('deskripsiEmployeehold'),
                    'status_id'             => $get_status['status_id'],
                    'creator_id'               => auth()->user()->id,
                    'creator_name'             => auth()->user()->samaccountname,
                ]);

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com') . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                    'mail_to' => User::where('nik', $ticket->creator_id)->first()->email,
                    'cc_to' => auth()->user()->email,
                    'subject_mail' => '[Hold Ticket] ' . $ticket->ticket_number,
                    'description_mail' => $request->input('deskripsiEmployeehold'),
                    'mail_type' => 'hold',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'ict',
                ]);
            }

            $response = ['success' => true, 'message' => 'Ticket Hold successfully', 'ticket_id' => $ticket->id];

            if ($request->ajax()) {
                return response()->json($response);
            } else {
                return redirect()->route('ict.ticket.employee.show', $ticket->id)->with('success', 'Ticket Hold successfully');
            }

        }
    }

    public function request_change(Request $request, $id)
    {
        $this->validate($request, [
            'deskripsiEmployee' => 'required',
            'deskripsiEmployee' => 'required',
        ]);

        $get_status = [
            'status_id' => Status::where('name', 'Request Change to Development')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        // Temukan ticket berdasarkan ID
        $ticket = Ticketict::find($id);
            // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $ticket->status_id        = $get_status['status_id'];
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id'             => $ticket->id,
                'subject_ticket'        => 'Ticket was requested to be changed to development',
                'description'           => $request->input('deskripsiEmployee'),
                'description'           => $request->input('deskripsiEmployee'),
                'status_id'             => $get_status['status_id'],
                'creator_id'            => auth()->user()->id,
                'creator_name'          => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => '[Request Change to Development] '.$ticket->ticket_number,
                'description_mail' => $request->input('deskripsiEmployee'),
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
            return redirect()->route('ict.ticket.employee.show', $ticket->id)->with('success', 'Ticket changed to development');
        }
    }

    /**
     * Calculate the new end time considering holidays and weekends.
     *
     * @param int $new_end_time Timestamp of the new end time.
     * @return int Adjusted end time considering holidays and weekends.
     */
    private function calculateNewEndTimeWithHolidays($new_end_time)
    {
        $holidays = $this->getUpcomingHolidays();
        $new_end_time_dt = new DateTime("@$new_end_time"); // Convert timestamp to DateTime

        foreach ($holidays as $holiday) {
            $holiday_start = new DateTime($holiday->date_from . ' 00:00:00');
            $holiday_end = new DateTime($holiday->date_to . ' 23:59:59');

            // If the new end time falls within a holiday or weekend, adjust it
            if ($new_end_time_dt >= $holiday_start && $new_end_time_dt <= $holiday_end) {
                $new_end_time_dt->modify('+1 day');
            } elseif ($new_end_time_dt->format('N') >= 6) { // Check for weekends (Saturday=6, Sunday=7)
                $new_end_time_dt->modify('+1 day');
            }
        }

        return $new_end_time_dt->getTimestamp();
    }

    /**
     * Retrieve upcoming holidays.
     *
     * @return array List of holiday objects.
     */
    private function getUpcomingHolidays()
    {
        $today = Carbon::today()->toDateString();

        return DB::select("
            SELECT mh.*
            FROM master_holidays mh
            WHERE mh.date_from >= :today
            ORDER BY mh.date_from ASC", ['today' => $today]);
    }

    public function print($id)
    {
        $ticket_ict = TicketICT::find($id);
        $requestform = ICTRequestForm::where('id', $ticket_ict->request_form_id)->first();

        // Retrieve the selected hardware, license, and access items
        $selectedHardware = explode(',', $requestform->hardware_request ?? '');
        $selectedLicenses = explode(',', $requestform->license_request ?? '');
        $selectedAccess = explode(',', $requestform->access_request ?? '');

        // Prepare the data for the PDF view
        $data = [
            "requestform" => $requestform,
            "employee" => MasterEmployee::where('nik_karyawan', $requestform->creator_id)->get(),
            "severity" => ICTSeverity::find($requestform->ict_severity_id),
            "status" => Status::find($requestform->status_id),
            "hardwareItems" => MasterRequestFormItem::where('item_category_id', 1)->get(),
            "licenseItems" => MasterRequestFormItem::where('item_category_id', 2)->get(),
            "accessItems" => MasterRequestFormItem::where('item_category_id', 3)->get(),
            "selectedHardware" => $selectedHardware,
            "selectedLicenses" => $selectedLicenses,
            "selectedAccess" => $selectedAccess,
        ];

        // Generate the PDF from the view
        $pdf = PDF::loadView('backend.pdf_template.ict_request_form', $data)->setPaper('a4', 'portrait');

        // Return the generated PDF as a stream
        return $pdf->stream('ict_request_form.pdf');
    }

    public function extend(Request $request, $id){
        $this->validate($request, [
            'deskripsiEmployee' => 'required',
        ]);

        $get_status = [
            'status_id' => Status::where('name', 'Request Extend')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        // Temukan ticket berdasarkan ID
        $ticket = Ticketict::find($id);
            // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $ticket->status_id        = $get_status['status_id'];
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id'             => $ticket->id,
                'subject_ticket'        => 'Ticket was requested to be extended',
                'description'           => $request->input('deskripsiEmployee'),
                'status_id'             => $get_status['status_id'],
                'creator_id'            => auth()->user()->id,
                'creator_name'          => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => '[Request Extend] '.$ticket->ticket_number,
                'description_mail' => $request->input('deskripsiEmployee'),
                'mail_type' => 'request_extend',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'ict',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket was requested to be extended', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ict.ticket.employee.show', $ticket->id)->with('success', 'Ticket was requested to be extended');
        }
    }
}