<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;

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
use DateTime;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\DetailKalibrasiRequest;
use App\Models\SAP\SAPBussinessPartner;

class TicketMDCTechnicianController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_mdc_tickets_technician'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:mdc_tickets_technician_show'], ['only' => ['show', 'show_modal']]);
        $this->middleware(['permission:mdc_tickets_technician_proses'], ['only' => ['proses', 'transfer','clarify','hold']]);
    }

    public function index()
    {
        $data = [
            "title" => "Ticket Technician",
        ];
        return view('backend.ticket_mdc_technician.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $ticket_user = auth()->user();
                $data = TicketMDC::where('to', $ticket_user->nik)->orderBy('created_at', 'desc')->get();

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
                        }else {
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
                                    ' . (auth()->user()->can('mdc_tickets_technician_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('mdc.ticket.technician.show', $row->id) . '"> View</a>' . $btn_print : '') . '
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
            "title" => "Ticket Technician",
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

            "employee_mdc" => MasterEmployee::where('department_hris_id',16)->where('status_desc', 'Active')->get(),
            "employee_procurement" => MasterEmployee::where('department_hris_id',4)->where('status_desc', 'Active')->get(),
            "severity_approve" => MasterSeverity::all(),
            "detail_kalibrasi" => DetailKalibrasiRequest::where('ticket_id', $ticket->id)->get(),
        ];
         return view('backend.ticket_mdc_technician.show', compact('data'));
    }

    public function show_modal($id)
    {
        // $ticket = TicketMDC::find($id);
        $ticket = TicketMDC::findOrFail($id);
        $data = [
            "title" => "Ticket Technician Proses",
            "ticket" => $ticket,
            "employee" => MasterEmployee::where('nik_karyawan', $ticket->from)->get(),
            "severity" => MasterSeverity::find($ticket->severity_id),
            "service_report" => ServiceReportMDC::where('ticket_id', $ticket->id)->first(),
        ];

        return response()->json($data);
    }

    public function proses(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'deskripsiTechnician' => 'required',
        ]);

        if($request->input('status_id') == 2 || $request->input('status_id') == 5 || $request->input('status_id') == 8 ) {
            // Proses Ticket
            $get_status = [
                'status_id' => Status::where('name', 'On Progress')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Temukan ticket berdasarkan ID
            $ticket = TicketMDC::find($id);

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

                if($ticket->category_id == '3' && $ticket->state_proses != '88' && $ticket->state_proses != '13' && $ticket->state_proses != '14' && $ticket->state_proses != '15') {
                    $ticket->state_proses       = 88;
                    $ticket->save();
                }

                $detailtickets = DetailKalibrasiRequest::where('ticket_id', $id)->get();

                if ($detailtickets->isNotEmpty()) {
                    foreach ($detailtickets as $detailticket) {
                        $detailticket->state_proses = 88;
                        $detailticket->save();
                    }
                }

                // Insert to History Table
                $history_ticket = HistoryTicket::create([
                    'ticket_id' => $ticket->id,
                    'subject_ticket' => 'Ticket On Progress',
                    'description' => $request->input('deskripsiTechnician'),
                    'status_id' => $get_status['status_id'],
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                ]);

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => User::where('nik', $ticket->from)->first()->email,
                    'cc_to' => auth()->user()->email,
                    'subject_mail' => 'Ticket was On Progress',
                    'description_mail' => $request->input('deskripsiTechnician'),
                    'mail_type' => 'progress',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'mdc',
                ]);
            }
        } else {

             if($request->input('progress') >= 100) {
                $get_status = [
                    'status_id' => Status::where('name', 'Resolve')->first()->id ?? null,
                ];

                $ticket = TicketMDC::find($id);
                 $cek_status = ['status_id' => Status::where('id', $ticket->state_proses)->first()->name ?? null,];

                if($ticket->category_id == '3' && $cek_status['status_id'] == 'Already Check By Procurement')
                {
                    $detailtickets = DetailKalibrasiRequest::where('ticket_id', $id)->get();
                    if ($detailtickets) {
                        foreach ($detailtickets as $detailticket) {
                            if($detailticket->state_proses != '6'){
                                return response()->json(['success' => false, 'message' => 'Masih ada alat yang belum dilangkapi'], 404);
                            } 
                        }
                    }
                }
                // Temukan ticket berdasarkan ID
                $ticket = TicketMDC::find($id);
                $end_time = $ticket->end_time;
                $today_date = now();

                if($end_time > $today_date){
                    $status_resolving="Ontime";
                } else {
                    $status_resolving="Delay";
                }

                // Update data post
                if (!$ticket) {
                    return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
                } else {
                    $ticket->progress                  = $request->input('progress');
                    $ticket->status_resolving          = $status_resolving;
                    $ticket->status_id                 = $get_status['status_id'];
                    $ticket->calibration_date          = $request->input('calibration_date');
                    $ticket->next_calibration_date     = $request->input('next_calibration_date');
                    $ticket->certificate_no            = $request->input('certificate_no');
                    $ticket->progress          = $request->input('progress');
                    $ticket->status_resolving   = $status_resolving;
                    $ticket->status_id          = $get_status['status_id'];

                    // Jika ada file PDF yang diunggah, konversi ke base64 dan simpan
                   if ($request->hasFile('upload_pdf')) {
                        $file = $request->file('upload_pdf');
                        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];

                        if (in_array(strtolower($file->getClientOriginalExtension()), $allowedExtensions)) {
                            $fileContent = file_get_contents($file->getPathname());
                            $imageBase64 = base64_encode($fileContent); // Encode base64
                            $ticket->pdf_attachment = $imageBase64; // Simpan base64 ke kolom 'image_attachment'
                        } else {
                            return response()->json(['success' => false, 'message' => 'File harus berupa gambar'], 400);
                        }
                    }
                    $ticket->save();

                    // $asset_master = FixAssetsMaster::find($request->input('id_alat'));

                    // $asset_master = FixAssetsMaster::find($request->input('id_alat'));
                    // if ($ticket->category_id == '3') {
                    //     $asset_master->last_calibration_date = $request->input('calibration_date');
                    //     $asset_master->next_calibration_date = $request->input('next_calibration_date');
                    //     $asset_master->last_certificate_no   = $request->input('certificate_no');
                    //     $asset_master->save();
                    // }
                    // Insert to History Table
                    $history_ticket = HistoryTicket::create([
                        'ticket_id'         => $ticket->id,
                        'subject_ticket'    => 'Ticket Resolve',
                        'description'       => $request->input('deskripsiTechnician'),
                        'last_progress'     => $request->input('progress'),
                        'status_id'         => $get_status['status_id'],
                        'user_id'           => auth()->user()->id,
                        'user_name'         => auth()->user()->samaccountname,
                    ]);

                    // Insert to job mail table
                    $job_mailer = JobMailer::create([
                        'mail_from'             => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                        'mail_to'               => User::where('nik', $ticket->from)->first()->email,
                        'cc_to'                 => auth()->user()->email,
                        'subject_mail'          => 'Ticket was Resolve',
                        'description_mail'      => $request->input('deskripsiTechnician'),
                        'mail_type'             => 'resolve',
                        'user_id'               => auth()->user()->id,
                        'user_name'             => auth()->user()->samaccountname,
                        'ticket_id'             => $ticket->id,
                        'status_id'             => $get_status['status_id'],
                        'ticket_type' => 'mdc',
                    ]);
                }
             } else {
                // Temukan ticket berdasarkan ID
                $ticket = TicketMDC::find($id);
                $cek_status = ['status_id' => Status::where('id', $ticket->state_proses)->first()->name ?? null,];
                if($ticket->category_id == '3' && ($ticket->state_proses == '88' || $cek_status['status_id'] == 'Request Procurement' || $cek_status['status_id'] == 'Check Procurement' || $cek_status['status_id'] == 'Resolve'))
                {
                    $detailtickets = DetailKalibrasiRequest::where('ticket_id', $id)->get();
                   
                   
                    if($cek_status['status_id'] == 'Check Procurement'){

                        $get_status = [
                            'status_id' => Status::where('name', 'Already Check By Procurement')->first()->id ?? null,
                            // Add other permissions here if needed
                        ];
                        
                        if ($detailtickets) {
                            foreach ($detailtickets as $detailticket) {
                                $detail_status = ['status_id' => Status::where('id', $detailticket->state_proses)->first()->name ?? null,];
                                if($detail_status['status_id'] != 'Already Check By Procurement'){
                                    return response()->json(['success' => false, 'message' => 'Masih ada alat yang belum dilangkapi'], 404);
                                } 
                            }
                        }
    
                        $ticket->status_id           = 3;
                        $ticket->state_proses        = $get_status['status_id'];
                        $ticket->save();

                        if ($detailtickets->isNotEmpty()) {
                            foreach ($detailtickets as $detailticket) {
                                $detailticket->state_proses = $get_status['status_id'];
                                $detailticket->save();
                            }
                        }

                        $history_ticket = HistoryTicket::create([
                            'ticket_id'         => $ticket->id,
                            'subject_ticket'    => 'Already Check By Procurement',
                            'description'       => $request->input('deskripsiTechnician'),
                            'last_progress'     => 0,
                            'status_id'         => 3,
                            'user_id'           => auth()->user()->id,
                            'user_name'         => auth()->user()->samaccountname,
                        ]);

                        $job_mailer = JobMailer::create([
                            'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                            'mail_to' => User::where('nik', $ticket->to)->first()->email,
                            'cc_to' => User::where('nik', $ticket->assign_proc)->first()->email,
                            'subject_mail' => 'Ticket was Request Calibration Already Check By Procurement',
                            'description_mail' => $request->input('description'),
                            'mail_type' => 'new',
                            'user_id' => auth()->user()->id,
                            'user_name' => auth()->user()->samaccountname,
                            'ticket_id' => $ticket->id,
                            'status_id' => 3,
                            'ticket_type' => 'mdc',
                        ]);
                    }
                    else if($ticket->state_proses == '88')
                    {
                        $get_status = [
                            'status_id' => Status::where('name', 'Check Procurement')->first()->id ?? null,
                            // Add other permissions here if needed
                        ];
                        if ($detailtickets) {
                            foreach ($detailtickets as $detailticket) {
                                $detail_status = ['status_id' => Status::where('id', $detailticket->state_proses)->first()->name ?? null,];
                                if($detail_status['status_id'] != 'Request Procurement'){
                                    return response()->json(['success' => false, 'message' => 'Masih ada alat yang belum dilangkapi'], 404);
                                } 
                            }
                        }
    
                        $today_date_proc = date('Y-m-d');
                        $ticket->status_id           = $get_status['status_id'];
                        $ticket->assign_proc         = $request->input('request_to_proc');
                        $ticket->assign_proc_date    = $today_date_proc;
                        $ticket->lintasdep_id        = 4;
                        $ticket->state_proses        = $get_status['status_id'];
                        $ticket->save();

                        if ($detailtickets->isNotEmpty()) {
                            foreach ($detailtickets as $detailticket) {
                                $detailticket->state_proses = $get_status['status_id'];
                                $detailticket->save();
                            }
                        }

                        $history_ticket = HistoryTicket::create([
                            'ticket_id'         => $ticket->id,
                            'subject_ticket'    => 'Check Procurement',
                            'description'       => $request->input('deskripsiTechnician'),
                            'last_progress'     => 0,
                            'status_id'         => $get_status['status_id'],
                            'user_id'           => auth()->user()->id,
                            'user_name'         => auth()->user()->samaccountname,
                        ]);

                         $job_mailer = JobMailer::create([
                            'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                            'mail_to' => User::where('nik', $request->input('request_to_proc'))->first()->email,
                            'cc_to' => User::where('nik', $ticket->to)->first()->email,
                            'subject_mail' => 'New Ticket was Request Calibration',
                            'description_mail' => $request->input('description'),
                            'mail_type' => 'new',
                            'user_id' => auth()->user()->id,
                            'user_name' => auth()->user()->samaccountname,
                            'ticket_id' => $ticket->id,
                            'status_id' => $get_status['status_id'],
                            'ticket_type' => 'mdc',
                        ]);
                    } else {
                        if ($detailtickets) {
                            foreach ($detailtickets as $detailticket) {
                                 $detail_status = ['status_id' => Status::where('id', $detailticket->state_proses)->first()->name ?? null,];
                                if($detail_status['status_id'] != 'Resolve'){
                                    return response()->json(['success' => false, 'message' => 'Masih ada alat yang belum dilangkapi'], 404);
                                } 
                            }
                        }
                        $get_status = ['status_id' => Status::where('name', 'Resolve')->first()->id ?? null,];
    
                        $today_date_proc = date('Y-m-d');
                        $ticket->status_id           = $get_status['status_id'];
                        $ticket->state_proses        = $get_status['status_id'];
                        $ticket->save();

                        if ($detailtickets->isNotEmpty()) {
                            foreach ($detailtickets as $detailticket) {
                                $detailticket->state_proses = $get_status['status_id'];
                                $detailticket->save();
                            }
                        }

                        $history_ticket = HistoryTicket::create([
                            'ticket_id'         => $ticket->id,
                            'subject_ticket'    => 'Resolve',
                            'description'       => $request->input('deskripsiTechnician'),
                            'last_progress'     => 0,
                            'status_id'         => $get_status['status_id'],
                            'user_id'           => auth()->user()->id,
                            'user_name'         => auth()->user()->samaccountname,
                        ]);
                    }


                } else {
                    $ticket = TicketMDC::find($id);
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
                        $history_ticket = HistoryTicket::create([
                            'ticket_id'         => $ticket->id,
                            'subject_ticket'    => 'On Progress',
                            'description'       => $request->input('deskripsiTechnician'),
                            'last_progress'     => $request->input('progress'),
                            'status_id'         => $get_status['status_id'],
                            'user_id'           => auth()->user()->id,
                            'user_name'         => auth()->user()->samaccountname,
                        ]);

                        // Insert to job mail table
                        $job_mailer = JobMailer::create([
                            'mail_from'         => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                            'mail_to'           => User::where('nik', $ticket->from)->first()->email,
                            'cc_to'             => auth()->user()->email,
                            'subject_mail'      => 'Ticket was On Progress',
                            'description_mail'  => $request->input('deskripsiTechnician'),
                            'mail_type'         => 'progress',
                            'user_id'           => auth()->user()->id,
                            'user_name'         => auth()->user()->samaccountname,
                            'ticket_id'         => $ticket->id,
                            'status_id'         => $get_status['status_id'],
                            'ticket_type' => 'mdc',
                        ]);
                    }
                }
             }
        }

        $response = ['success' => true, 'message' => 'Ticket Proses successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('mdc.ticket.technician.show', $ticket->id)->with('success', 'Ticket Proses successfully');
        }
    }

    public function transfer(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'deskripsiTechnician' => 'required',
            'transfer_to' => 'required',
        ]);

        // transfer Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Transfer')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        $employee = MasterEmployee::where('nik_karyawan', $request->input('transfer_to'))->get();

        // Temukan ticket berdasarkan ID
        $ticket = TicketMDC::find($id);

        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $ticket->status_id              = $get_status['status_id'];
            $ticket->transfer_from          = $ticket->to;
            $ticket->to                     = $request->input('transfer_to');
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicket::create([
                'ticket_id'             => $ticket->id,
                'subject_ticket'        => 'Ticket Transfer',
                'description'           => $request->input('from_transfer'). 'to' .$employee[0]['nama_karyawan']. ' ' .$request->input('deskripsiTechnician'),
                'status_id'             => $get_status['status_id'],
                'user_id'               => auth()->user()->id,
                'user_name'             => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->from)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Ticket was Transfer',
                'description_mail' => $request->input('from_transfer') . '_' . 'to'. '_' . $employee[0]['nama_karyawan'] . ' ' . $request->input('deskripsiTechnician'),
                'mail_type' => 'transfer',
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
            return redirect()->route('mdc.ticket.technician.show', $ticket->id)->with('success', 'Ticket Transfer successfully');
        }
    }

    public function clarify(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'deskripsiTechnician' => 'required',
        ]);

        // transfer Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Clarify')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        // Temukan ticket berdasarkan ID
        $ticket = TicketMDC::find($id);

        // Update data post
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Clarify not found'], 404);
        } else {
            $ticket->status_id        = $get_status['status_id'];
            $ticket->save();

            // Insert to History Table
            $history_ticket = HistoryTicket::create([
                'ticket_id'             => $ticket->id,
                'subject_ticket'        => 'Ticket Clarify',
                'description'           => $request->input('deskripsiTechnician'),
                'status_id'             => $get_status['status_id'],
                'user_id'               => auth()->user()->id,
                'user_name'             => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $ticket->from)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Ticket was Clarify',
                'description_mail' => $request->input('deskripsiTechnician'),
                'mail_type' => 'clarify',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->samaccountname,
                'ticket_id' => $ticket->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'mdc',
            ]);
        }

        $response = ['success' => true, 'message' => 'Ticket Clarify successfully', 'ticket_id' => $ticket->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('mdc.ticket.technician.show', $ticket->id)->with('success', 'Ticket Transfer successfully');
        }
    }

    public function service(Request $request, $id)
    {

        $count = ServiceReportMDC::where('ticket_id', $request->input('tiketid'))->count();
        $ticket = TicketMDC::find($request->input('tiketid'));

        if ($count > 0) {
            $history_ticket = ServiceReportMDC::where('ticket_id', $request->input('tiketid'))->first();
                $history_ticket->analysis                   = $request->input('analysis');
                $history_ticket->action_plan                = $request->input('action_plan');
                $history_ticket->kategori_kerusakan         = $request->input('kategori_kerusakan');
                $history_ticket->penyebab_kerusakan         = $request->input('penyebab_kerusakan');
                $history_ticket->penyebab_kerusakan_lainnya = $request->input('penyebab_kerusakan_lainnya');
                $history_ticket->hasil_perbaikan            = $request->input('hasil_perbaikan');
                $history_ticket->hasil_perbaikan_text       = $request->input('hasil_perbaikan_text');
                $history_ticket->save();

        }else {
            $history_ticket = ServiceReportMDC::create([
                "ticket_id" => $request->input('tiketid'),
                "analysis" => $request->input('analysis'),
                "action_plan" => $request->input('action_plan'),
                "kategori_kerusakan" => $request->input('kategori_kerusakan'),
                "penyebab_kerusakan" => $request->input('penyebab_kerusakan'),
                "penyebab_kerusakan_lainnya" => $request->input('penyebab_kerusakan_lainnya'),
                "hasil_perbaikan" => $request->input('hasil_perbaikan'),
                "hasil_perbaikan_text" => $request->input('hasil_perbaikan_text'),
                "status" => 'need_response_user',
                "teknisi_id" => auth()->user()->id,
                "teknisi_name" => auth()->user()->samaccountname,
            ]);
        }


         // Insert to History Table
        $history_ticket = HistoryTicket::create([
            'ticket_id'             => $request->input('tiketid'),
            'subject_ticket'        => 'Reporting Service',
            'description'           => 'Reporting sudah di buat mohoh untuk di konfirmasi terkait hasil nya',
            'status_id'             => $request->input('status_id'),
            'user_id'               => auth()->user()->id,
            'user_name'             => auth()->user()->samaccountname,
        ]);

        // Get Mail Manager Dept Requestor
        $emp_dept_id = MasterEmployee::where('nik_karyawan', $ticket->from)->first()->department_hris_id;
        $data = DB::select("SELECT me.hris_id, me.nama_karyawan, me.corporate_mail FROM master_employees me LEFT JOIN master_departments md ON me.hris_id = md.head_department_id WHERE md.hris_id = :hris_id", ['hris_id' => $emp_dept_id]);
        $email_managers = $data[0]->corporate_mail ?? '';

        // Insert to job mail table
        $job_mailer = JobMailer::create([
            'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
            'mail_to' => User::where('nik', $ticket->from)->first()->email.';'.$email_managers,
            'cc_to' => auth()->user()->email,
            'subject_mail' => 'Reporting Service',
            'description_mail' => 'Reporting sudah di buat mohoh untuk di konfirmasi terkait hasil nya',
            'mail_type' => 'service_report',
            'user_id' => auth()->user()->id,
            'user_name' => auth()->user()->samaccountname,
            'ticket_id' => $request->input('tiketid'),
            'status_id' => $request->input('status_id'),
            'ticket_type' => 'mdc',
        ]);

        $response = ['success' => true, 'message' => 'Report Service successfully', 'ticket_id' => $request->input('tiketid')];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('mdc.ticket.technician.show', $request->input('tiketid'))->with('success', 'Ticket Transfer successfully');
        }


    }

    public function hold(Request $request, $id)
    {
        if($request->input('hold') == 'resume') {
            // Validasi data
            $this->validate($request, [
                'deskripsiTechnicianholdresume' => 'required',
            ]);

            // transfer Ticket
            $get_status = [
                'status_id' => Status::where('name', 'On Progress')->first()->id ?? null,
                // Add other permissions here if needed
            ];
            // Temukan ticket berdasarkan ID
            $ticket = TicketMDC::find($id);
            $start_time     = strtotime($ticket->start_time);
            $end_time       = strtotime($ticket->end_time);
            $hold_time      = strtotime($ticket->hold_time);

            // Hitung sisa waktu antara hold_time dan end_time
            $additional_time = $end_time - $hold_time;

            // Tambahkan additional_time ke end_time
            $new_end_time = $end_time + $additional_time;

            // Mengubah new_end_time ke format yang sesuai (misalkan 'Y-m-d H:i:s')
            $new_end_time_formatted = date('Y-m-d H:i:s', $new_end_time);

            // Mencari Hari Libur
            $today = Carbon::today()->toDateString(); // Get today's date in 'Y-m-d' format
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
                $todayDateTime = new DateTime(date($ticket->end_time));
                $end = new DateTime($new_end_time_formatted);

                // Calculate the difference between the two DateTime objects
                $interval = $todayDateTime->diff($end);

                // Convert the interval to total hours
                $total_hours = (int)date('H', $additional_time);
                $total_minutes = (int)date('i', $additional_time);
                $total_second = (int)date('s', $additional_time);

                $currentDateTime = new DateTime(date('Y-m-d H:i:s'));
                $hoursToAdd = $total_hours;
                $addedHours = 0;
                $addedMinutes = 0;
                $addedSecond = 0;

                // Added hours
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
                $new_end_time_formatted = $currentDateTime->format('Y-m-d H:i:s');
                $date_add_hours = new DateTime($new_end_time_formatted);

                // Added minutes
                while ($addedMinutes < $total_minutes) {
                    // Increment the current datetime by 1 minute
                    $date_add_hours->modify('+1 minute');

                    // Check if the current datetime falls within the excluded range or is a weekend
                    if (($date_add_hours >= $dateFrom && $date_add_hours <= $dateTo) || ($date_add_hours >= $nextFrom && $date_add_hours <= $nextTo) || $date_add_hours->format('N') >= 6) {
                        continue; // Skip this datetime
                    }

                    // Increment the count of added minutes
                    $addedMinutes++;
                }
                $new_end_time_formatted = $date_add_hours->format('Y-m-d H:i:s');
                $date_add_minutes = new DateTime($new_end_time_formatted);

                // Added second
                while ($addedSecond < $total_second) {
                    // Increment the current datetime by 1 second
                    $date_add_minutes->modify('+1 second');

                    // Check if the current datetime falls within the excluded range or is a weekend
                    if (($date_add_minutes >= $dateFrom && $date_add_minutes <= $dateTo) || ($date_add_minutes >= $nextFrom && $date_add_minutes <= $nextTo) || $date_add_minutes->format('N') >= 6) {
                        continue; // Skip this datetime
                    }

                    // Increment the count of added seconds
                    $addedSecond++;
                }
                $new_end_time_formatted = $date_add_minutes->format('Y-m-d H:i:s');
            }
            // Update data post
            if (!$ticket) {
                return response()->json(['success' => false, 'message' => 'Hold not found'], 404);
            } else {
                 // Insert to History Table
                $history_ticket = HistoryTicket::create([
                    'ticket_id'             => $ticket->id,
                    'subject_ticket'        => 'Ticket Resume',
                    'description'           => 'Tanggal Selesai Sebelumnya '. date('Y-m-d H:i:s', $end_time) .' '.'Sisa Waktu Setelah di Hold' .' '. $new_end_time_formatted .' '. $request->input('deskripsiTechnicianholdresume'),
                    'status_id'             => $get_status['status_id'],
                    'user_id'               => auth()->user()->id,
                    'user_name'             => auth()->user()->samaccountname,
                ]);


                $ticket->status_id        = $get_status['status_id'];
                $ticket->end_time         = $new_end_time_formatted;
                $ticket->resume_time      = date('Y-m-d H:i:s');
                $ticket->save();

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => User::where('nik', $ticket->from)->first()->email,
                    'cc_to' => auth()->user()->email,
                    'subject_mail' => 'Ticket was Resume',
                    'description_mail' => $request->input('deskripsiTechnicianholdresume'),
                    'mail_type' => 'progress',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'mdc',
                ]);
            }

            $response = ['success' => true, 'message' => 'Ticket Resume successfully', 'ticket_id' => $ticket->id];

            if ($request->ajax()) {
                return response()->json($response);
            } else {
                return redirect()->route('mdc.ticket.technician.show', $ticket->id)->with('success', 'Ticket Resume successfully');
            }
        } else {
            // Validasi data
            $this->validate($request, [
                'deskripsiTechnicianhold' => 'required',
            ]);

            // transfer Ticket
            $get_status = [
                'status_id' => Status::where('name', 'Hold')->first()->id ?? null,
                // Add other permissions here if needed
            ];
            // Temukan ticket berdasarkan ID
            $ticket = TicketMDC::find($id);
            $hold_date = now();

            // Update data post
            if (!$ticket) {
                return response()->json(['success' => false, 'message' => 'Hold not found'], 404);
            } else {
                $ticket->status_id        = $get_status['status_id'];
                $ticket->hold_time        = $hold_date;
                $ticket->save();

                // Insert to History Table
                $history_ticket = HistoryTicket::create([
                    'ticket_id'             => $ticket->id,
                    'subject_ticket'        => 'Ticket Hold',
                    'description'           => $request->input('deskripsiTechnicianhold'),
                    'status_id'             => $get_status['status_id'],
                    'user_id'               => auth()->user()->id,
                    'user_name'             => auth()->user()->samaccountname,
                ]);

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => User::where('nik', $ticket->from)->first()->email,
                    'cc_to' => auth()->user()->email,
                    'subject_mail' => 'Ticket was Hold',
                    'description_mail' => $request->input('deskripsiTechnicianhold'),
                    'mail_type' => 'hold',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'mdc',
                ]);
            }

            $response = ['success' => true, 'message' => 'Ticket Hold successfully', 'ticket_id' => $ticket->id];

            if ($request->ajax()) {
                return response()->json($response);
            } else {
                return redirect()->route('mdc.ticket.technician.show', $ticket->id)->with('success', 'Ticket Hold successfully');
            }
        }

    }

    public function vendor_action(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                $vendor_mail = $request->input('email');
                $confirmationLink = env('APP_URL').'/service_request/vendor/'.encrypt($id);

                $service_report = ServiceReportMDC::where('ticket_id', $id)->first();
                $service_report->vendor_mail = $vendor_mail;
                $service_report->save();

                $ticket = TicketMDC::find($id);
                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => $vendor_mail,
                    'cc_to' => auth()->user()->email,
                    'subject_mail' => 'Confirm Service Report',
                    'description_mail' => $confirmationLink,
                    'mail_type' => 'vendor_action',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->samaccountname,
                    'ticket_id' => $ticket->id,
                    'status_id' => $ticket->status_id,
                    'ticket_type' => 'mdc',
                ]);

                $data = [
                    'error' => false,
                    'message' => 'Email sent successfully',
                ];

                return $data;
            } catch (\Exception $e) {
                // Log or handle the error
                $data = [
                    'error' => true,
                    'message' => 'Error sending email: ' . $e->getMessage()
                ];
                return $data;
            }
        }
    }

    public function create_lokasi(Request $request) 
    {
        $id = $request->input('detail_id');
        $ticket = $request->input('ticket_id');
        $detailtickets = DetailKalibrasiRequest::find($id);

        if ($detailtickets) {
            $get_status = ['status_id' => Status::where('name', 'Request Procurement')->first()->id ?? null,];
            $detailtickets->nama_ruang_alat = $request->input('nama_ruang_alat_proses');
            $detailtickets->lokasi_pengerjaan = $request->input('lokasi_pengerjaan_proses');
            $detailtickets->state_proses = $get_status['status_id'];
            $detailtickets->save();

             // Insert to History Table
             $history_ticket = HistoryTicket::create([
                'ticket_id'         => $detailtickets->ticket_id,
                'subject_ticket'    => 'Insert Detail oleh MDC',
                'description'       => $request->input('nama_alat_proses') . ', ' . $request->input('merk_alat_proses') . ', ' . $request->input('serial_number_proses') . ', ' . $request->input('nama_ruang_alat_proses') . ', ' . $request->input('lokasi_pengerjaan_proses'),
                'last_progress'     => 0,
                'status_id'         => $get_status['status_id'],
                'user_id'           => auth()->user()->id,
                'user_name'         => auth()->user()->samaccountname,
            ]);
        }

        $response = ['success' => true, 'message' => 'Detail Alat successfully', 'ticket_id' => $ticket];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('mdc.ticket.technician.show', $ticket)->with('success', 'Detail Alat successfully');
        }

    }

    public function update_sertifikat(Request $request) 
    {
        $id = $request->input('detail_id');
        $ticket = $request->input('ticket_id');
        $detailtickets = DetailKalibrasiRequest::find($id);
     
        if ($detailtickets) {
            $detailtickets->calibration_date = $request->input('calibration_date');
            $detailtickets->next_calibration_date = $request->input('next_calibration_date');
            $get_status = ['status_id' => Status::where('name', 'Already Check By Procurement')->first()->id ?? null,];
            $detailtickets->state_proses = $get_status['status_id'];
            $detailtickets->hasil_kalibrasi = $request->input('hasil_kalibrasi_proses');
            $detailtickets->save();

            $asset_master = FixAssetsMaster::find($detailtickets->id_alat);

            $asset_master->last_calibration_date = $request->input('calibration_date');
            $asset_master->next_calibration_date = $request->input('next_calibration_date');
            $asset_master->save();

             // Insert to History Table
             $history_ticket = HistoryTicket::create([
                'ticket_id'         => $detailtickets->ticket_id,
                'subject_ticket'    => 'Update Kalibrasi',
                'description'       => 'Tanggal Kalibrasi '. ' ' .$request->input('calibration_date') . ' next ' . $request->input('next_calibration_date') . ' Dengan Kondisi ' . $request->input('hasil_kalibrasi_proses'),
                'last_progress'     => 0,
                'status_id'         => $get_status['status_id'],
                'user_id'           => auth()->user()->id,
                'user_name'         => auth()->user()->samaccountname,
            ]);
        }

            $response = ['success' => true, 'message' => 'Detail Alat successfully', 'ticket_id' => $ticket];

            if ($request->ajax()) {
                return response()->json($response);
            } else {
                return redirect()->route('mdc.ticket.technician.show', $ticket)->with('success', 'Detail Alat successfully');
            }
    }

    public function upload_sertifikat(Request $request) 
    {
        $request->validate([
            'certificate_upload' => 'required|file|mimes:pdf|max:5120' // 5 MB
        ]);
        $id = $request->input('detail_id');
        $ticket = $request->input('ticket_id');
        $detailtickets = DetailKalibrasiRequest::find($id);
     
        if ($detailtickets) {
            $get_status = ['status_id' => Status::where('name', 'Resolve')->first()->id ?? null,];
            $detailtickets->state_proses = $get_status['status_id'];
            $detailtickets->certificate_no = $request->input('certificate_no');

           if ($request->hasFile('certificate_upload')) {
                $file = $request->file('certificate_upload');

                if ($file->getClientOriginalExtension() === 'pdf') {
                    $fileContent = file_get_contents($file->getPathname());
                    $pdfBase64 = base64_encode($fileContent);
                    $detailtickets->attecment_alat = $pdfBase64;
                } else {
                    return response()->json(['success' => false, 'message' => 'File harus berupa PDF'], 400);
                }
            }
            $detailtickets->save();

            $asset_master = FixAssetsMaster::find($detailtickets->id_alat);
            $asset_master->last_certificate_no   = $request->input('certificate_no');
            $asset_master->save();

             // Insert to History Table
             $history_ticket = HistoryTicket::create([
                'ticket_id'         => $detailtickets->ticket_id,
                'subject_ticket'    => 'Upload Kalibrasi',
                'description'       => 'Tanggal '. ' ' .$request->input('calibration_date') . ' next ' . $request->input('next_calibration_date') . ' Dengan Nomor ' . $request->input('certificate_no'),
                'last_progress'     => 0,
                'status_id'         => $get_status['status_id'],
                'user_id'           => auth()->user()->id,
                'user_name'         => auth()->user()->samaccountname,
            ]);
        }

            $response = ['success' => true, 'message' => 'Detail Alat successfully', 'ticket_id' => $ticket];

            if ($request->ajax()) {
                return response()->json($response);
            } else {
                return redirect()->route('mdc.ticket.technician.show', $ticket)->with('success', 'Detail Alat successfully');
            }
    }

    public function view_index()
    {
        $data = [
            "title" => "Ticket MDC Procurement",
        ];
        return view('backend.ticket_mdc_procurement.index', compact('data'));
    }

    public function indexdata_proc(Request $request)
    {
        if ($request->ajax()) {
            try {
                $ticket_user = auth()->user();
                $data = TicketMDC::where('lintasdep_id', 4)->orderBy('created_at', 'desc')->get();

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
                        }else {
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
                           
                            return '
                                <form>
                                    ' . (auth()->user()->can('access_procurement_mdc_menu') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('mdc.ticket.technician.show.proc', $row->id) . '"> View</a>': '') . '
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

    public function show_proc($id)
    {
        $ticket = TicketMDC::find($id);

        $data = [
            "title" => "Ticket MDC Procurement",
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

            "employee_mdc" => MasterEmployee::where('department_hris_id',16)->where('status_desc', 'Active')->get(),
            "sapbisnispartner" => SAPBussinessPartner::where('CardType','S')->get(),
            "severity_approve" => MasterSeverity::all(),
            "detail_kalibrasi" => DetailKalibrasiRequest::with('status')->where('ticket_id', $ticket->id)->get(),
        ];
         return view('backend.ticket_mdc_procurement.show', compact('data'));
    }

    public function update_proc(Request $request)
    {
        $id = $request->input('detail_id');
        $ticket = $request->input('ticket_id');
        $detailtickets = DetailKalibrasiRequest::find($id);

         $get_status = ['status_id' => Status::where('name', 'Already Check By Procurement')->first()->id ?? null,];

        if ($detailtickets) {
            $detailtickets->calibration_date_schedule = $request->input('calibration_date_schedule');
            $detailtickets->nama_vendor = $request->input('input_nama_vendor');
            $detailtickets->state_proses =  $get_status['status_id'];
            $detailtickets->save();

             // Insert to History Table
             $history_ticket = HistoryTicket::create([
                'ticket_id'         => $detailtickets->ticket_id,
                'subject_ticket'    => 'Insert Detail oleh Porcurement',
                'description'       => 'Jadwal Kalibrasi '. $request->input('calibration_date_schedule') . 'by ' . $request->input('input_nama_vendor') . ', ' . $request->input('nama_alat_proses') . ', ' . $request->input('serial_number_proses') . ', ' . $request->input('nama_ruang_alat_proses') . ', ' . $request->input('lokasi_pengerjaan_proses'),
                'last_progress'     => 0,
                'status_id'         => $get_status['status_id'],
                'user_id'           => auth()->user()->id,
                'user_name'         => auth()->user()->samaccountname,
            ]);
        }

        $response = ['success' => true, 'message' => 'Detail Alat successfully', 'ticket_id' => $ticket];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('mdc.ticket.technician.show.proc', $ticket)->with('success', 'Detail Alat successfully');
        }
    
    }
    
    public function upload_berita_acara(Request $request)
    {
        $request->validate([
            'bap_upload' => 'required|file|mimes:pdf|max:5120' // 5 MB
        ]);

         $ticket = TicketMDC::find($request->ticket_id);

        if ($ticket) {
            if ($request->hasFile('bap_upload')) {
                $file = $request->file('bap_upload');

                if ($file->getClientOriginalExtension() === 'pdf') {
                    $fileContent = file_get_contents($file->getPathname());
                    $pdfBase64 = base64_encode($fileContent);
                    $ticket->attecment_bap = $pdfBase64;
                    $ticket->status_id = 7;
                } else {
                    return response()->json(['success' => false, 'message' => 'File harus berupa PDF'], 400);
                }

                $ticket->save();
            }

            $response = ['success' => true, 'message' => 'Upload berhasil', 'ticket_id' => $ticket->id];

            if ($request->ajax()) {
                return response()->json($response);
            } else {
                return redirect()->route('mdc.ticket.technician.show', $ticket->id)->with('success', 'Upload berhasil');
            }
        }

        return redirect()->back()->with('error', 'Ticket tidak ditemukan');
    }
}
