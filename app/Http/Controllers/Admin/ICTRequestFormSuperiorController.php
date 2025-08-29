<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryICTRequestForm;
use Illuminate\Http\Request;
use App\Models\ICTRequestForm;
use App\Models\ICTSeverity;
use App\Models\Status;
use DataTables;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\HRIS\LokasiKerja;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\JobMailer;
use DateTime;
use App\Models\ICTRequestFormItems;
use App\Models\TicketICT;

class ICTRequestFormSuperiorController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ict_requestform_superior'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:ict_requestform_superior_show'], ['only' => ['show']]);
        $this->middleware(['permission:ict_requestform_superior_show_modal'], ['only' => ['showModal']]);
        $this->middleware(['permission:ict_requestform_superior_approve'], ['only' => ['approve']]);
        $this->middleware(['permission:ict_requestform_superior_reject'], ['only' => ['reject']]);
    }

    public function index()
    {
        $data = [
            "title" => "ICT Request Form Superior",
        ];
        return view('backend.ict_request_form_superior.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $requestform_superior = auth()->user();
                $data = ICTRequestForm::where('approve_superior_1_by', $requestform_superior->nik)->orWhere('approve_superior_2_by', $requestform_superior->nik)->orWhere('approve_superior_1_by', $requestform_superior->nik)->orWhere('approve_superior_3_by', $requestform_superior->nik)->orderBy('created_at', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('status_id', function ($row) {
                        $status = Status::where('id', $row->status_id)->first()->name;
                        $status_approve_1 = Status::where('id', $row->status_approve_superior_1)->first()->name;
                        $status_approve_2 = Status::where('id', $row->status_approve_superior_2)->first()->name ?? null;
                        $status_approve_3 = Status::where('id', $row->status_approve_superior_3)->first()->name ?? null;
                        if ($row->approve_superior_3_by == null) {
                            if ($status === 'Waiting' && $status_approve_1 === 'Waiting') {
                                return '<label class="badge light badge-dark">' . 'Waiting for Superior 1' . '</label>';
                            } else if ($status === 'Waiting' && $status_approve_1 === 'Clarified' && $status_approve_2 === 'Waiting') {
                                return '<label class="badge light badge-dark">' . 'Waiting for Superior 2' . '</label>';
                            } else if ($status === 'Waiting' && $status_approve_1 === 'Clarified' && $status_approve_2 === 'Clarified') {
                                return '<label class="badge badge-success">' . 'Approved' . '</label>';
                            } else if ($status === 'Waiting' && $status_approve_1 === 'Clarified' && $status_approve_2 === NULL) {
                                return '<label class="badge badge-success">' . 'Approved' . '</label>';
                            } else if ($status == 'Assign') {
                                return '<label class="badge light badge-primary">' . $status . '</label>';
                            } else if ($status == 'On Progress') {
                                return '<label class="badge badge-warning">' . $status . '</label>';
                            } else if ($status == 'Resolve') {
                                return '<label class="badge badge-info">' . $status . '</label>';
                            } else if ($status == 'Closed') {
                                return '<label class="badge badge-success">' . $status . '</label>';
                            } else if ($status == 'Hold') {
                                return '<label class="badge light badge-danger">' . $status . '</label>';
                            } else if ($status == 'Re-Open') {
                                return '<label class="badge light badge-info">' . $status . '</label>';
                            } else if ($status == 'Clarify') {
                                return '<label class="badge badge-secondary">' . $status . '</label>';
                            } else if ($status == 'Clarified') {
                                return '<label class="badge light badge-secondary">' . $status . '</label>';
                            } else if ($status == 'Cancel') {
                                return '<label class="badge badge-danger">' . $status . '</label>';
                            } else if ($status == 'Rejected') {
                                return '<label class="badge badge-danger">' . $status . '</label>';
                            } else if ($status == 'Transfer') {
                                return '<label class="badge light badge-dark">' . $status . '</label>';
                            } else if ($status == 'Request Change to Development') {
                                return '<label class="badge badge-danger">' . $status . '</label>';
                            } else {
                                return '';
                            }
                        } else {
                            if ($status === 'Waiting' && $status_approve_1 === 'Waiting') {
                                return '<label class="badge light badge-dark">' . 'Waiting for Superior 1' . '</label>';
                            } else if ($status === 'Waiting' && $status_approve_1 === 'Clarified' && $status_approve_2 === 'Waiting') {
                                return '<label class="badge light badge-dark">' . 'Waiting for Superior 2' . '</label>';
                            } else if ($status === 'Waiting' && $status_approve_1 === 'Clarified' && $status_approve_2 === 'Clarified' && $status_approve_3 === 'Waiting') {
                                return '<label class="badge light badge-dark">' . 'Waiting for Superior 3' . '</label>';
                            } else if ($status === 'Waiting' && $status_approve_1 === 'Clarified' && $status_approve_2 === 'Clarified' && $status_approve_3 === 'Clarified') {
                                return '<label class="badge badge-success">' . 'Approved' . '</label>';
                            } else if ($status == 'Assign') {
                                return '<label class="badge light badge-primary">' . $status . '</label>';
                            } else if ($status == 'On Progress') {
                                return '<label class="badge badge-warning">' . $status . '</label>';
                            } else if ($status == 'Resolve') {
                                return '<label class="badge badge-info">' . $status . '</label>';
                            } else if ($status == 'Closed') {
                                return '<label class="badge badge-success">' . $status . '</label>';
                            } else if ($status == 'Hold') {
                                return '<label class="badge light badge-danger">' . $status . '</label>';
                            } else if ($status == 'Re-Open') {
                                return '<label class="badge light badge-info">' . $status . '</label>';
                            } else if ($status == 'Clarify') {
                                return '<label class="badge badge-secondary">' . $status . '</label>';
                            } else if ($status == 'Clarified') {
                                return '<label class="badge light badge-secondary">' . $status . '</label>';
                            } else if ($status == 'Cancel') {
                                return '<label class="badge badge-danger">' . $status . '</label>';
                            } else if ($status == 'Rejected') {
                                return '<label class="badge badge-danger">' . $status . '</label>';
                            } else if ($status == 'Transfer') {
                                return '<label class="badge light badge-dark">' . $status . '</label>';
                            } else if ($status == 'Request Change to Development') {
                                return '<label class="badge badge-danger">' . $status . '</label>';
                            } else {
                                return '';
                            }
                        }
                    })
                    ->addColumn('item_request', function ($row) {
                        $checkedItems = [
                            'hardware_req' => explode(',', $row->hardware_request),
                            'license_req' => explode(',', $row->license_request),
                            'access_req' => explode(',', $row->access_request),
                        ];

                        $allItems = array_merge($checkedItems['hardware_req'], $checkedItems['license_req'], $checkedItems['access_req']);

                        $allItems = array_filter($allItems);

                        // Remove null or empty values from the merged array
                        $items = ICTRequestFormItems::whereIn('item_id', $allItems)
                            ->where('request_form_id', $row->id)
                            ->get();

                        $itemNames = $items->pluck('item_name')->toArray();

                        return !empty($itemNames) ? implode(', ', $itemNames) : null;
                    })
                    ->addColumn('waiting_for', function ($row) {
                        $superior1 = $row->approve_superior_1_name;
                        $superior2 = $row->approve_superior_2_name;
                        $superior3 = $row->approve_superior_3_name;
                        $status_approve_1 = $row->status_approve_superior_1;
                        $status_approve_2 = $row->status_approve_superior_2;
                        $status_approve_3 = $row->status_approve_superior_3;
                        $status = $row->status_id;

                        if ($superior1 != NULL && $status_approve_1 === 1 && $status === 1) {
                            return $superior1;
                        } else if ($status_approve_1 === 5 && $superior2 != NULL && $status_approve_2 === 1 && $status === 1) {
                            return $superior2;
                        } else if ($status_approve_1 === 5 && $status_approve_2 === 5 && $superior3 != NULL && $status_approve_3 === 1 && $status === 1) {
                            return $superior3;
                        } else if ($status_approve_1 === 5 && $status_approve_2 === 5 && $superior3 != NULL) {
                            return null;
                        } else if ($status_approve_1 === 5 && $status_approve_2 === 5 && $status_approve_3 === 5) {
                            return null;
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
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="viewForm' . $row->id . '" action="
                                ' . csrf_field() . '
                                ' . (auth()->user()->can('ict_requestform_superior_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.requestform.superior.show', $row->id) . '"> View</a> ' : '') . '
                                <a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.requestform.user.print', $row->id) . '"> Print</a>
                            </form>';
                    })
                    ->rawColumns(['action', 'status_id', 'progress'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function show($id)
    {
        $requestform = ICTRequestForm::find($id);

        $checkedItems = [
            'hardware_req' => explode(',', $requestform->hardware_request),
            'license_req' => explode(',', $requestform->license_request),
            'access_req' => explode(',', $requestform->access_request),
        ];

        $allItems = array_merge(
            $checkedItems['hardware_req'] ?? [],
            $checkedItems['license_req'] ?? [],
            $checkedItems['access_req'] ?? []
        );

        // Remove null or empty values from the merged array
        $allItems = array_filter($allItems);

        $list_items = ICTRequestFormItems::whereIn('item_id', $allItems)->where('request_form_id', $requestform->id)->get();

        $itemNames = $list_items->pluck('item_name', 'item_id')->toArray();

        $ticketICT = TicketICT::whereIn('id', $list_items->pluck('ticket_ict_id'))->get();

        $karyawan_assignments = [];
        foreach ($ticketICT as $ticket) {
            $employee = MasterEmployee::where('nik_karyawan', $ticket->assign_to)->first();
            if ($employee) {
                $karyawan_assignments[$ticket->id] = $employee->nama_karyawan;
            }
        }

        $data = [
            "title" => "Request Form Superior",
            "requestform" => $requestform,
            "severity" => ICTSeverity::find($requestform->ict_severity_id),
            "department" => MasterDepartment::find($requestform->creator_dept),
            "status" => Status::find($requestform->status_id),
            "history" => HistoryICTRequestForm::where('request_form_id', $requestform->id)->orderBy('id', 'desc')->get(),
            "itemnames" => $itemNames,
            "items" => $list_items,
            "karyawan_assign" => $karyawan_assignments,
        ];
        return view('backend.ict_request_form_superior.show', compact('data'));
    }

    public function show_modal($id)
    {
        $requestform = ICTRequestForm::findOrFail($id);
        $data = [
            "title" => "Request Form Approval",
            "requestform" => $requestform,
        ];
        return response()->json($data);
    }
    public function approve(Request $request, $id)
    {
        $this->validate($request, [
            'deskripsiSuperiorApprove' => 'required',
        ]);

        $user = auth()->user();
        $superior_1 = ICTRequestForm::where('approve_superior_1_by', $user->nik)->where('id', $id)->exists();
        $superior_2 = ICTRequestForm::where('approve_superior_2_by', $user->nik)->where('id', $id)->exists();
        $superior_3 = ICTRequestForm::where('approve_superior_3_by', $user->nik)->where('id', $id)->exists();

        $get_status = [
            'status_id' => Status::where('name', 'Clarified')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        $requestform = ICTRequestForm::find($id);

        // Update data post
        if (!$requestform) {
            return response()->json(['success' => false, 'message' => 'Request Form not found'], 404);
        } else {
            if ($superior_1) {
                $requestform->status_approve_superior_1 = $get_status['status_id'];
                $requestform->approve_superior_1_date   = now();
                $requestform->save();
            } elseif ($superior_2) {
                $requestform->status_approve_superior_2 = $get_status['status_id'];
                $requestform->approve_superior_2_date   = now();
                $requestform->save();
            } elseif ($superior_3) {
                $requestform->status_approve_superior_3 = $get_status['status_id'];
                $requestform->approve_superior_3_date   = now();
                $requestform->save();
            }

            $requestor = MasterEmployee::where('nik_karyawan', $requestform->creator_id)->first();
            $sup1 = MasterEmployee::where('nik_karyawan', $requestform->approve_superior_1_by)->first();
            $sup2 = MasterEmployee::where('nik_karyawan', $requestform->approve_superior_2_by)->first();
            $sup3 = MasterEmployee::where('nik_karyawan', $requestform->approve_superior_3_by)->first();


            $mail_to = [];
            $mail_cc = [];

            // Cek status approval dan tambahkan email ke array dengan benar
            if ($requestform->status_approve_superior_1 == 5 && !$sup2) {
                $mail_to[] = $sup1->corporate_mail;
                $mail_cc = array_merge($mail_cc, [$sup1->corporate_mail, $requestor->corporate_mail]);
            }

            if ($requestform->status_approve_superior_1 == 5 && isset($sup2)) {
                $mail_to[] = $sup2->corporate_mail;
                $mail_cc = array_merge($mail_cc, [$sup1->corporate_mail, $requestor->corporate_mail]);
            }

            if ($requestform->status_approve_superior_2 == 5 && isset($sup3)) {
                $mail_to[] = $sup3->corporate_mail;
                $mail_cc = array_merge($mail_cc, [$sup2->corporate_mail, $sup1->corporate_mail, $requestor->corporate_mail]);
            }

            // Hapus email yang kosong/null (jika ada)
            $mail_to = array_filter($mail_to);
            $mail_cc = array_filter($mail_cc);

            // Hilangkan email duplikat
            $mail_to = array_unique($mail_to);
            $mail_cc = array_unique($mail_cc);



            if(($requestform->approve_superior_1_by == $requestform->creator_id) || (!$sup2 && $requestform->status_approve_superior_1 == 5) || (!$sup3 && $requestform->status_approve_superior_1 == 5 && $requestform->status_approve_superior_2 == 5) || ($requestform->status_approve_superior_1 == 5 && $requestform->status_approve_superior_2 == 5 && $requestform->status_approve_superior_3 == 5) ){
                // Insert ke History Table
                $history_request = HistoryICTRequestForm::create([
                    'request_form_id' => $requestform->id,
                    'subject_email' => 'Request Form Approved',
                    'description' => $request->input('deskripsiSuperiorApprove'),
                    'status_id' => $get_status['status_id'],
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                ]);

                // Insert ke Job Mail Table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => implode(',', $mail_to), // Gabungkan email dengan koma
                    'cc_to' => implode(',', $mail_cc),   // Gabungkan email CC dengan koma
                    'subject_mail' => '[APPROVED] ' . $requestform->requestform_number,
                    'description_mail' => $request->input('deskripsiSuperiorApprove'),
                    'mail_type' => 'approve',
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                    'ticket_id' => $requestform->id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'ict-form',
                ]);
            } else {
                $history_request = HistoryICTRequestForm::create([
                    'request_form_id' => $requestform->id,
                    'subject_email' => 'Request Form Approved',
                    'description' => $request->input('deskripsiSuperiorApprove'),
                    'status_id' => $get_status['status_id'],
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                ]);

                // Insert ke Job Mail Table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => implode(',', $mail_to), // Gabungkan email dengan koma
                    'cc_to' => implode(',', $mail_cc),   // Gabungkan email CC dengan koma
                    'subject_mail' => '[WAITING APPROVAL] ' . $requestform->requestform_number,
                    'description_mail' => $request->input('deskripsiSuperiorApprove'),
                    'mail_type' => 'approve',
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                    'ticket_id' => $requestform->id,
                    'status_id' => $get_status['status_id'],
                    'ticket_type' => 'ict-form',
                ]);
            }
        }

        $response = ['success' => true, 'message' => 'Request Form Approval Success', 'ticket_id' => $requestform->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ict.requestform.superior.show', $requestform->id)->with('success', 'Request Form Approval Success');
        }
    }

    public function reject_modal($id)
    {
        $requestform = ICTRequestForm::findOrFail($id);


        $checkedItems = [
            'hardware_req' => explode(',', $requestform->hardware_request),
            'license_req' => explode(',', $requestform->license_request),
            'access_req' => explode(',', $requestform->access_request),
        ];

        $allItems = array_merge(
            $checkedItems['hardware_req'] ?? [],
            $checkedItems['license_req'] ?? [],
            $checkedItems['access_req'] ?? []
        );

        // Remove null or empty values from the merged array
        $allItems = array_filter($allItems);

        $items = ICTRequestFormItems::whereIn('item_id', $allItems)
            ->where('request_form_id', $requestform->id)
            ->whereNull('item_status') // Filter items with a null status
            ->get();

        // Prepare item names
        $itemNames = $items->pluck('item_name', 'item_id')->toArray();

        $data = [
            "title" => "Request Form Reject",
            "severity" => ICTSeverity::find($requestform->ict_severity_id),
            "severity_assign" => ICTSeverity::all(),
            "requestform" => $requestform,
            "employee_ict" => MasterEmployee::where('department_hris_id', 3)->where('status_desc', 'Active')->get(),
            "items" => $itemNames,
        ];

        return response()->json($data);
    }

    public function reject(Request $request, $id)
    {
        // Validasi data
        $this->validate($request, [
            'deskripsiSuperiorReject' => 'required',
        ]);

        // Assign Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Rejected')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        // Temukan ticket berdasarkan ID
        $requestform = ICTRequestForm::find($id);

        // Update data post
        if (!$requestform) {
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        } else {
            $requestform->status_id       = $get_status['status_id'];
            $requestform->save();

            // Insert to History Table
            $history_request = HistoryICTRequestForm::create([
                'request_form_id' => $requestform->id,
                'subject_email' => 'Request Form Rejected',
                'description' => $request->input('deskripsiSuperiorReject'),
                'status_id' => $get_status['status_id'],
                'creator_id' => auth()->user()->id,
                'creator_name' => auth()->user()->samaccountname,
            ]);

            // Insert to job mail table
            $job_mailer = JobMailer::create([
                'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                'mail_to' => User::where('nik', $requestform->creator_id)->first()->email,
                'cc_to' => auth()->user()->email,
                'subject_mail' => 'Request Form Rejected',
                'description_mail' => $request->input('deskripsiSuperiorReject'),
                'mail_type' => 'rejected',
                'creator_id' => auth()->user()->id,
                'creator_name' => auth()->user()->samaccountname,
                'ticket_id' => $requestform->id,
                'status_id' => $get_status['status_id'],
                'ticket_type' => 'ict-form',
            ]);
        }

        $response = ['success' => true, 'message' => 'Request Form Reject Success', 'requestform_id' => $requestform->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ict.requestform.superior.show', $requestform->id)->with('success', 'Form Request Reject Success');
        }
    }
}
