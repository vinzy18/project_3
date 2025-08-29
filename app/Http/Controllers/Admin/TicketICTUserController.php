<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryTicketICT;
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
use App\Models\TicketICTAttachment;
use App\Models\AssetManagement\HandoverAsset;
use App\Models\AssetManagement\AssetHandoverDetail;
use App\Models\ICTRequestForm;

class TicketICTUserController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ticket_ict_user'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:ticket_ict_user_show'], ['only' => ['show']]);
        $this->middleware(['permission:ticket_ict_user_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:ticket_ict_user_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:ticket_ict_user_reopen'], ['only' => ['reopen']]);
    }

    public function index()
    {
        $data = [
            "title" => "Ticket ICT User",
        ];
        return view('backend.ticket_ict_user.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $ticket_user = auth()->user();
                $data = TicketICT::where('creator_id', $ticket_user->nik)->orderBy('created_at', 'desc')->get();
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
                            return '<label class="badge badge-warning">'. $status .'</label>';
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
                        } else if ($status == 'Request Extend') {
                            return '<label class="badge light badge-info">'. $status .'</label>';
                        } else {
                            return '';
                        }
                    })
                    ->editColumn('category_id', function ($row) {
                        if (!empty($row->category_id)) {
                            $category = ICTCategory::where('id', $row->category_id)->first()->name;
                            return $category;
                        } else {
                            return null;
                        }
                    })
                    ->editColumn('subcategory_id', function ($row) {
                        if (!empty($row->subcategory_id)) {
                            $subcategory = ICTSubcategory::where('id', $row->subcategory_id)->first()->name;
                            return $subcategory;
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('ict_severity_id', function ($row) {
                        if (!$row->ict_severity_id) {
                            return '';
                        }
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
                    ->editColumn('assign_to', function ($row) {
                        if (!empty($row->assign_to)) {
                            $employee = MasterEmployee::where('nik_karyawan', $row->assign_to)->first()->nama_karyawan;
                            return $employee;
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
                        return '
                            <form id="viewForm' .$row->id. '" action="
                                ' . csrf_field() . '
                                ' . (auth()->user()->can('ticket_ict_user_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ticket.ict.user.show', $row->id) . '"> View</a> ' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'status_id', 'ict_severity_id','progress'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function create()
    {
        // Generate the ticket number
        $ticket = new TicketICT();
        $ticketNumber = $ticket->generateTicketNumber();

        $data = [
            "title" => "Create ICT Ticket",
            "ticket_number" => $ticketNumber,
            "employee" => MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get(),
            "severity" => ICTSeverity::all(),
            "category" => ICTCategory::where('active', true)->get(),
            "subcategory" => ICTSubcategory::where('active', true)->get(),
            "asset_id" => AssetHandoverDetail::where('employee_nik', auth()->user()->nik)->get(),
        ];
        return view('backend.ticket_ict_user.create', compact('data'));
    }


    function store(Request $request) {
        try {
            // Validate the uploaded files
            $this->validate($request, [
                'ticket_number' => 'required',
                'severity' => 'required',
                'category' => 'required',
                'subcategory' => 'required',
                'subject' => 'required',
                'description' => 'required',
                'creator_id' => 'required',
                'creator_name' => 'required',
                'creator_dept' => 'required',
                'attachment.*' => 'file|mimes:jpg,gif,png,jpeg|max:2048',
            ]);

            // Generate the ticket number
            $ticket_model = new TicketICT();
            $ticketNumber = $ticket_model->generateTicketNumber();

            // Insert new Ticket
            $get_status = [
                'status_id' => Status::where('name', 'Waiting')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $asset = AssetHandoverDetail::where('employee_nik', auth()->user()->nik)->pluck('asset_id')->last();

            $ticket = TicketICT::create([
                'ticket_number' => $ticketNumber,
                'status_id' => $get_status['status_id'],
                'category_id' => $request->input('category'),
                'subcategory_id' => $request->input('subcategory'),
                'ict_severity_id' => $request->input('severity'),
                'creator_id' => $request->input('creator_id'),
                'creator_name' => $request->input('creator_name'),
                'creator_dept' => $request->input('creator_dept'),
                'subject' => $request->input('subject'),
                'description' => $request->input('description'),
                'asset_id' => $request->input('asset_id'),
            ]);

            $ticketId = $ticket->id;
            $ticketId = $ticket->id;

            // Insert to History Table
            $history_ticket = HistoryTicketICT::create([
                'ticket_id' => $ticketId,
                'subject_ticket' => 'Ticket Created',
                'description' => $request->input('description'),
                'status_id' => $get_status['status_id'],
                'creator_id' => auth()->user()->id,
                'creator_name' => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => auth()->user()->email,
                'subject_mail' => 'New Ticket was Created '.$ticketNumber,
                'description_mail' => $request->input('description'),
                'mail_type' => 'new',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticketId,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'ict',
            ]);

            $uploadedFiles = $request->file('attachment');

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

            return redirect()->route('ticket.ict.user.index')
            ->with('success','Ticket created successfully');
        } catch (\Throwable $th) {
            return redirect()->route('ticket.ict.user.index')
            ->with('failed', $th->getMessage());
        }
    }

    public function show($id)
    {
        $ticket = TicketICT::find($id);
        $requestform = ICTRequestForm::where('id', $ticket->request_form_id)->get()->first();

        $data = [
            "title" => "Ticket User",
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->from)->get(),
            "severity" => ICTSeverity::find($ticket->ict_severity_id),
            "department" => MasterDepartment::find($ticket->creator_dept),
            "category" => ICTCategory::find($ticket->category_id),
            "subcategory" => ICTSubCategory::find($ticket->subcategory_id),
            "case" => ICTCases::find($ticket->case_id),
            "status" => Status::find($ticket->status_id),
            "history" => HistoryTicketICT::where('ticket_id', $ticket->id)->orderBy('id', 'desc')->get(),
            "attachment" => TicketICTAttachment::where('ticket_id', $ticket->id)->get() ?? null,
            "requestform" => $requestform,
        ];
        return view('backend.ticket_ict_user.show', compact('data'));
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                $data_ticket = TicketICT::find($id);
                if ($request->input('update_type') == 'clarify') {
                    $get_status = [
                        'status_id' => Status::where('name', 'Clarified')->first()->id ?? null,
                    ];

                    $ticket = TicketICT::find($id);
                    $ticket->status_id = $get_status['status_id'];
                    $ticket->save();

                    // Insert to History Table
                    $history_ticket = HistoryTicketICT::create([
                        'ticket_id' => $id,
                        'subject_ticket' => 'Ticket Clarified',
                        'description' => $request->input('reason'),
                        'status_id' => $get_status['status_id'],
                        'creator_id' => auth()->user()->id,
                        'creator_name' => auth()->user()->samaccountname,
                    ]);

                    // Insert to job mail table
                    $job_mailer = JobMailer::create([
                        'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                        'mail_to' => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                        'cc_to' => auth()->user()->email,
                        'subject_mail' => '[Clarified] '.$data_ticket->ticket_number,
                        'description_mail' => $request->input('reason'),
                        'mail_type' => 'clarified',
                        'user_id' => auth()->user()->id,
                        'user_name' => auth()->user()->samaccountname,
                        'ticket_id' => $id,
                        'status_id' => $get_status['status_id'],
                        'ticket_type' => 'ict',
                    ]);

                    $data = [
                        'error' => false,
                        'message' => 'Ticket clarified successfully',
                    ];

                    return $data;
                } else if ($request->input('update_type') == 're-open') {
                    $get_status = [
                        'status_id' => Status::where('name', 'Re-Open')->first()->id ?? null,
                    ];

                    $ticket = TicketICT::find($id);
                    $ticket->status_id = $get_status['status_id'];
                    $ticket->progress = 0;
                    $ticket->save();

                    // Insert to History Table
                    $history_ticket = HistoryTicketICT::create([
                        'ticket_id' => $id,
                        'subject_ticket' => 'Ticket Re-Open',
                        'description' => $request->input('reason'),
                        'status_id' => $get_status['status_id'],
                        'creator_id' => auth()->user()->id,
                        'creator_name' => auth()->user()->samaccountname,
                    ]);

                    // Insert to job mail table
                    $job_mailer = JobMailer::create([
                        'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                        'mail_to' => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                        'cc_to' => auth()->user()->email,
                        'subject_mail' => '[Re-open] '.$data_ticket->ticket_number,
                        'description_mail' => $request->input('reason'),
                        'mail_type' => 're-open',
                        'user_id' => auth()->user()->id,
                        'user_name' => auth()->user()->samaccountname,
                        'ticket_id' => $id,
                        'status_id' => $get_status['status_id'],
                        'ticket_type' => 'ict',
                    ]);

                    $data = [
                        'error' => false,
                        'message' => 'Ticket re-open successfully',
                    ];

                    return $data;
                } else if ($request->input('update_type') == 'close') {
                    $get_status = [
                        'status_id' => Status::where('name', 'Closed')->first()->id ?? null,
                    ];

                    $ticket = TicketICT::find($id);
                    $ticket->status_id = $get_status['status_id'];
                    $ticket->save();

                    // Insert to History Table
                    $history_ticket = HistoryTicketICT::create([
                        'ticket_id' => $id,
                        'subject_ticket' => 'Ticket Closed',
                        'description' => $request->input('reason'),
                        'status_id' => $get_status['status_id'],
                        'creator_id' => auth()->user()->id,
                        'creator_name' => auth()->user()->samaccountname,
                    ]);

                    // Insert to job mail table
                    $job_mailer = JobMailer::create([
                        'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                        'mail_to' => User::where('nik', $ticket->creator_id)->first()->email . ' ; '. User::where('nik', $ticket->assign_to)->first()->email,
                        'cc_to' => auth()->user()->email,
                        'subject_mail' => '[Closed] '.$data_ticket->ticket_number,
                        'description_mail' => $request->input('reason'),
                        'mail_type' => 'close',
                        'user_id' => auth()->user()->id,
                        'user_name' => auth()->user()->samaccountname,
                        'ticket_id' => $id,
                        'status_id' => $get_status['status_id'],
                        'ticket_type' => 'ict',
                    ]);

                    $data = [
                        'error' => false,
                        'message' => 'Ticket close successfully',
                    ];

                    return $data;
                }
            } catch (\Throwable $th) {
                $data = [
                    'error' => true,
                    'message' => 'Error '. $request->input('update_type') .' ticket: ' . $th->getMessage()
                ];
                return $data;
            }
        }
    }

    public function getSubcategory(Request $request)
    {
        $subcategory = ICTSubcategory::where('category_id', $request->input('category_id'))->where('active', true)->where('name', '!=', 'ICT Request Form')->get();

        return response()->json($subcategory);
    }
}