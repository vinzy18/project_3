<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use DataTables;
use Carbon\Carbon;
use PDF; // Import the facade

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
use App\Models\ServiceReportMDC;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use Spatie\Permission\Models\Permission;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\DetailKalibrasiRequest;
use App\Models\SAP\SAPWarehouse;

class TicketMDCController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_mdc_tickets_user'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:mdc_tickets_user_show'], ['only' => ['show']]);
        $this->middleware(['permission:mdc_tickets_user_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:mdc_tickets_user_destroy'], ['only' => ['destroy']]);
        $this->middleware(['permission:mdc_tickets_user_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:mdc_tickets_user_reopen'], ['only' => ['reopen']]);
    }

    public function index()
    {
        $data = [
            "title" => "Ticket User",
        ];
        return view('backend.ticket_mdc_user.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $ticket_user = auth()->user();
                $data = TicketMDC::where('from', $ticket_user->nik)->orderBy('created_at', 'desc')->get();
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
                    ->editColumn('to', function ($row) {
                        if (!empty($row->to)) {
                            $employee = MasterEmployee::where('nik_karyawan', $row->to)->first()->nama_karyawan;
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
                        $status = Status::where('id', $row->status_id)->first()->name ?? null;
                        $btn_print = '';
                        $category_ = $row->category_id;
                        if ($status == 'Closed') {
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
                                ' . (auth()->user()->can('mdc_tickets_user_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('mdc.ticket.employee.show', $row->id) . '"> View</a> ' . $btn_print : '') . '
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

    public function create()
    {
        // Generate the ticket number
        $ticket = new TicketMDC();
        $ticketNumber = $ticket->generateTicketNumber();

        $data = [
            "title" => "Create MDC Ticket",
            "ticket_number" => $ticketNumber,
            "employee" => MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get(),
            "severity" => MasterSeverity::all(),
            "category" => Category::all(),
            "lokasi" => Lokasi::all(),
            "case" => CaseModel::all(),
        ];
        return view('backend.ticket_mdc_user.create', compact('data'));
    }


    function store(Request $request) {
        try {
          
            if($request->input('category') == '3'){

                $this->validate($request, [
                    'ticket_number' => 'required',
                    'requestor_nik' => 'required',
                    'requestor_name' => 'required',
                    'department_id' => 'required',
                    'department_name' => 'required',
                    'severity' => 'required',
                    'category' => 'required',
                ]);

                $selectedAlat = Session::get('selected_alat');
                if (!$selectedAlat || !is_array($selectedAlat)) {
                    throw new \Exception('Tidak ada alat yang dipilih. Silakan tambahkan alat terlebih dahulu sebelum mengirim tiket.');
                }

                // Generate the ticket number
                $ticket_model = new TicketMDC();
                $ticketNumber = $ticket_model->generateTicketNumber();

                // Insert new Ticket
                $get_status = [
                    'status_id' => Status::where('name', 'Waiting')->first()->id ?? null,
                    // Add other permissions here if needed
                ];
                // dd($request->input('liability'));


                $ticket = Ticketmdc::create([
                    'ticket_number' => $ticketNumber,
                    'from' => $request->input('requestor_nik'),
                    'requestor_name' => $request->input('requestor_name'),
                    'department_id' => $request->input('department_id'),
                    'severity_id' => $request->input('severity'),
                    'category_id' => $request->input('category'),
                    'case_id' => $request->input('case_id') !== '' ? $request->input('case_id') : null,
                    'case_text' => $request->input('case_text') !== '' ? $request->input('case_text') : null,
                    'subject' => $request->input('subject'),
                    'description' => $request->input('description'),
                    'liability' => $request->input('liability'),
                    'status_id' => $get_status['status_id'],
                    'state_proses'  => 1,
                    'lokasi_id' => '9999',
                ]);

                $ticketId = $ticket->id;

                $selectedAlat = Session::get('selected_alat');

                if ($selectedAlat && is_array($selectedAlat)) {
                    foreach ($selectedAlat as $alat) {
                        DetailKalibrasiRequest::create([
                            'nama_alat'         => $alat['nama_alat'],
                            'id_alat'           => $alat['alat_id'],
                            'ticket_id'         => $ticketId,
                            'merk_alat'         => $alat['merk'],
                            'serial_number'     => $alat['serial_number'],
                            'lokasi_alat'       => $alat['lokasi'],
                            'state_proses'      => 1,
                        ]);
                    }
                    Session::forget('selected_alat');
                }

            } else {
                $this->validate($request, [
                    'ticket_number' => 'required',
                    'requestor_nik' => 'required',
                    'requestor_name' => 'required',
                    'department_id' => 'required',
                    'department_name' => 'required',
                    'severity' => 'required',
                    'category' => 'required',
                    'id_alat' => 'required',
                    'nama_alat' => 'required',
                    'lokasi_id' => 'required',
                    'subject' => 'required',
                    'description' => 'required',
                    'attachment.*' => 'file|mimes:jpg,gif,png|max:2048',
                ]);
                // Validate the uploaded files
                // Generate the ticket number
                $ticket_model = new TicketMDC();
                $ticketNumber = $ticket_model->generateTicketNumber();

                // Insert new Ticket
                $get_status = [
                    'status_id' => Status::where('name', 'Waiting')->first()->id ?? null,
                    // Add other permissions here if needed
                ];

                $ticket = Ticketmdc::create([
                    'ticket_number' => $ticketNumber,
                    'from' => $request->input('requestor_nik'),
                    'requestor_name' => $request->input('requestor_name'),
                    'department_id' => $request->input('department_id'),
                    'severity_id' => $request->input('severity'),
                    'category_id' => $request->input('category'),
                    'case_id' => $request->input('case_id') !== '' ? $request->input('case_id') : null,
                    'case_text' => $request->input('case_text') !== '' ? $request->input('case_text') : null,
                    'id_alat' => $request->input('id_alat'),
                    'alat' => $request->input('nama_alat'),
                    'merk' => $request->input('merk'),
                    'serial_number' => $request->input('serial_number'),
                    'lokasi_id' => $request->input('lokasi_id'),
                    'subject' => $request->input('subject'),
                    'description' => $request->input('description'),
                    'status_id' => $get_status['status_id'],
                ]);
               
            }

            // Upload Attachment file
            $uploadedFiles = $request->file('attachment');
            $ticketId = $ticket->id; // Assume you have a ticket_id in the request

            // Process each file
            if ($uploadedFiles != null) {
                foreach ($uploadedFiles as $file) {
                    // Convert file to base64
                    $base64String = base64_encode(file_get_contents($file->path()));

                    // Get the file extension
                    $extension = $file->getClientOriginalExtension();

                    // Save to the TiketMDCAttachment model
                    TiketMDCAttachment::create([
                        'ticket_id' => $ticketId,
                        'attachment_img' => $base64String,
                        'attachment_ext' => $extension,
                    ]);
                }
            }

            // Insert to History Table
            $history_ticket = HistoryTicket::create([
                'ticket_id' => $ticketId,
                'subject_ticket' => 'Ticket Created',
                'description' => $request->input('description'),
                'status_id' => $get_status['status_id'],
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $data = DB::select("SELECT me.hris_id, me.nama_karyawan, me.corporate_mail FROM master_employees me LEFT JOIN master_departments md ON me.hris_id = md.head_department_id WHERE md.hris_id = :hris_id", ['hris_id' => 16]);
            $email_managers = $data[0]->corporate_mail ?? '';

            $data = DB::select("SELECT me.hris_id, me.nama_karyawan, me.corporate_mail FROM master_employees me LEFT JOIN master_departments md ON me.hris_id = md.head_department_id WHERE md.hris_id = :hris_id", ['hris_id' => 16]);
            $email_managers = $data[0]->corporate_mail ?? '';

            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => auth()->user()->email,
                'cc_to' => $email_managers,
                'cc_to' => $email_managers,
                'subject_mail' => 'New Ticket was Created',
                'description_mail' => $request->input('description'),
                'mail_type' => 'new',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticketId,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'mdc',
            ]);

            return redirect()->route('mdc.ticket.employee.index')
            ->with('success','Ticket created successfully');
        } catch (\Throwable $th) {
            return redirect()->route('mdc.ticket.employee.index')
            ->with('failed', $th->getMessage());
        }
    }

    public function show($id)
    {
        $ticket = TicketMDC::find($id);

        $data = [
            "title" => "Ticket User",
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
            "detail_kalibrasi" => DetailKalibrasiRequest::with('status')->where('ticket_id', $ticket->id)->get(),
        ];
        return view('backend.ticket_mdc_user.show', compact('data'));
    }

    public function edit()
    {
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                $data_ticket = TicketMDC::find($id);
                if ($request->input('update_type') == 'clarify') {
                    $get_status = [
                        'status_id' => Status::where('name', 'Clarified')->first()->id ?? null,
                    ];

                    $ticket = TicketMDC::find($id);
                    $ticket->status_id = $get_status['status_id'];
                    $ticket->save();

                    // Insert to History Table
                    $history_ticket = HistoryTicket::create([
                        'ticket_id' => $id,
                        'subject_ticket' => 'Ticket Clarified',
                        'description' => $request->input('reason'),
                        'status_id' => $get_status['status_id'],
                        'user_id' => auth()->user()->id,
                        'user_name' => auth()->user()->samaccountname,
                    ]);

                    // Insert to job mail table
                    $job_mailer = JobMailer::create([
                        'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                        'mail_to' => User::where('nik', $ticket->to)->first()->email,
                        'cc_to' => auth()->user()->email,
                        'subject_mail' => 'Ticket Clarified: '.$data_ticket->ticket_number,
                        'description_mail' => $request->input('reason'),
                        'mail_type' => 'clarified',
                        'user_id' => auth()->user()->id,
                        'user_name' => auth()->user()->samaccountname,
                        'ticket_id' => $id,
                        'status_id' => $get_status['status_id'],
                        'ticket_type' => 'mdc',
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

                    $ticket = TicketMDC::find($id);
                    $ticket->status_id = $get_status['status_id'];
                    $ticket->progress = 0;
                    $ticket->save();

                    // Insert to History Table
                    $history_ticket = HistoryTicket::create([
                        'ticket_id' => $id,
                        'subject_ticket' => 'Ticket Re-Open',
                        'description' => $request->input('reason'),
                        'status_id' => $get_status['status_id'],
                        'user_id' => auth()->user()->id,
                        'user_name' => auth()->user()->samaccountname,
                    ]);

                    // Insert to job mail table
                    $job_mailer = JobMailer::create([
                        'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                        'mail_to' => User::where('nik', $ticket->to)->first()->email,
                        'cc_to' => auth()->user()->email,
                        'subject_mail' => 'Ticket Re-Open: '.$data_ticket->ticket_number,
                        'description_mail' => $request->input('reason'),
                        'mail_type' => 're-open',
                        'user_id' => auth()->user()->id,
                        'user_name' => auth()->user()->samaccountname,
                        'ticket_id' => $id,
                        'status_id' => $get_status['status_id'],
                        'ticket_type' => 'mdc',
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

                    $ticket = TicketMDC::find($id);
                    $ticket->status_id = $get_status['status_id'];
                    $ticket->save();

                    // Service Report Update
                    $service_report_id = ServiceReportMDC::where('ticket_id', $id)->first()->id;
                    $service_report = ServiceReportMDC::find($service_report_id);
                    $service_report->user_id = auth()->user()->id;
                    $service_report->user_name = auth()->user()->samaccountname;
                    $service_report->status = 'done';
                    $service_report->save();

                    // Update ttd User
                    if (empty(auth()->user()->user_ttd)) {
                        $user = User::find(auth()->user()->id);
                        $user->user_ttd = $request->input('sign_url');
                        $user->save();
                    }

                    // Insert to History Table
                    $history_ticket = HistoryTicket::create([
                        'ticket_id' => $id,
                        'subject_ticket' => 'Ticket Closed',
                        'description' => $request->input('reason'),
                        'status_id' => $get_status['status_id'],
                        'user_id' => auth()->user()->id,
                        'user_name' => auth()->user()->samaccountname,
                    ]);

                    // Insert to job mail table
                    $job_mailer = JobMailer::create([
                        'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                        'mail_to' => User::where('nik', $ticket->to)->first()->email,
                        'cc_to' => auth()->user()->email,
                        'subject_mail' => 'Ticket Closed: '.$data_ticket->ticket_number,
                        'description_mail' => $request->input('reason'),
                        'mail_type' => 'close',
                        'user_id' => auth()->user()->id,
                        'user_name' => auth()->user()->samaccountname,
                        'ticket_id' => $id,
                        'status_id' => $get_status['status_id'],
                        'ticket_type' => 'mdc',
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

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                $get_status = [
                    'status_id' => Status::where('name', 'Cancel')->first()->id ?? null,
                ];

                $ticket = TicketMDC::find($id);
                $ticket->status_id = $get_status['status_id'];
                $ticket->save();

                // Insert to History Table
                $history_ticket = HistoryTicket::create([
                    'ticket_id' => $id,
                    'subject_ticket' => 'Ticket Cancelled',
                    'description' => $request->input('reason'),
                    'status_id' => $get_status['status_id'],
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                ]);

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => auth()->user()->email,
                    'subject_mail' => 'Ticket Cancelled: '.$data_ticket->ticket_number,
                    'description_mail' => $request->input('reason'),
                    'mail_type' => 'cancel',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'mdc',
                ]);

                $data = [
                    'error' => false,
                    'message' => 'Ticket cancel successfully',
                ];

                return $data;

            } catch (\Throwable $th) {
                $data = [
                    'error' => true,
                    'message' => 'Error cancel ticket: ' . $e->getMessage()
                ];
                return $data;
            }
        }
    }

    public function reopen()
    {
    }

    public function print($id)
    {
        $ticket = TicketMDC::find($id);

        $data = [
            "title" => "Ticket User",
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
            "service_report" => ServiceReportMDC::where('ticket_id', $ticket->id)->first(),
        ];

        $pdf = PDF::loadView('backend.pdf_template.service_report_mdc', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('service_report.pdf');
        // return view('backend.pdf_template.service_report_mdc', compact('data'));
    }

    public function search_alat(Request $request)
    {
        if ($request->ajax()) {
            $params = strtoupper($request->input('params'));
            $category_id = strtoupper($request->input('category'));

            $selected = session()->get('selected_alat', []);

            // Normalisasi agar $selected menjadi array satu dimensi ID
            if (!empty($selected)) {
                // Jika nested array, ambil nilai 'alat_id'
                if (is_array($selected[0])) {
                    $selected = array_column($selected, 'alat_id');
                }
                // Ubah semua ke integer (opsional, lebih aman)
                $selected = array_map('intval', $selected);
            }

            // Ambil alat_id yang belum selesai kalibrasi
            $alatDalamProses = DetailKalibrasiRequest::where('state_proses', '!=', '6')
                                ->pluck('id_alat')
                                ->toArray();

            // Gabungkan semua pengecualian
            $excludeIds = array_merge($selected, $alatDalamProses);

            if ($category_id == 3) {
                $calibrationValues = ['yes'];
            } else {
                $calibrationValues = ['yes', 'no', null];
            }

            try {
                $params = '%' . $params . '%';

                $data_asset = FixAssetsMaster::where(function ($query) use ($params, $calibrationValues) {
                        $query->whereRaw('LOWER(fix_asset_name) ILIKE ?', [$params])
                            ->orWhereRaw('LOWER(merk) ILIKE ?', [$params])
                            ->orWhereRaw('LOWER(type) ILIKE ?', [$params])
                            ->orWhereRaw('LOWER(serial_number) ILIKE ?', [$params]);
                    })
                    ->where('asset_department_id', '16')
                    ->whereIn('calibration', $calibrationValues)
                    ->when(!empty($excludeIds), function ($query) use ($excludeIds) {
                            $query->whereNotIn('id', $excludeIds);
                        })
                    ->get();

                $arr_result = [];
                foreach ($data_asset as $row){
                    $project_name = SAPWarehouse::where('WhsCode', $row['warehouse_code'])->first();
                    $asset_location_name = $project_name->WhsName ?? null;

                    $arr_result[] = array(
                        'alat_id'   	    => $row['id'],
                        'nama_alat'   	    => $row['fix_asset_name'],
                        'merk'   	        => $row['merk'],
                        'tipe'   	        => $row['tipe'],
                        'serial_number'   	=> $row['serial_number'],
                        'lokasi'   		    => $asset_location_name,
                        'last_calibration_date'  => $row['last_calibration_date'] ? Carbon::parse($row['last_calibration_date'])->format('d/m/Y') : null,
                    );
                }

                return response()->json($arr_result);

            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error search alat: ' . $th->getMessage()], 500);
            }
        }
    }

    public function search_case(Request $request)
    {
        if ($request->ajax()) {
			$category_id = strtoupper($request->input('category_id'));
            try {

                $data = CaseModel::where('category_id', $category_id)->get();
                $arr_result = array();
                foreach ($data as $row){
                    $arr_result[] = array(
                        'id'   	        => $row->id,
                        'name'   	    => $row->name,
                        'category_id'   => $row->category_id,
                    );
                }

                echo json_encode($arr_result);
            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error search case: ' . $th->getMessage()], 500);
            }
        }
    }

    public function add_session(Request $request)
    {
        $data = $request->validate([
            'alat_id' => 'required|integer',
            'nama_alat' => 'required|string',
            'merk' => 'required|string',
            'tipe' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'lokasi' => 'nullable|string',
            'last_calibration_date' => 'nullable|string',
        ]);

        $selectedAlat = Session::get('selected_alat', []);

        $selectedAlat[] = $data;
        Session::put('selected_alat', $selectedAlat);

        return response()->json(['message' => 'Alat ditambahkan ke session', 'data' => $selectedAlat]);
    }

    public function get_session_alat()
    {
        $selectedAlat = Session::get('selected_alat', []);

        return response()->json($selectedAlat);
    }
    
    public function delete_selected(Request $request)
    {
        $index = $request->input('index');
        $alat = session()->get('selected_alat', []);

        if (isset($alat[$index])) {
            unset($alat[$index]);
            session(['selected_alat' => array_values($alat)]);
        }

        return response()->json(['success' => true]);
    }

}
