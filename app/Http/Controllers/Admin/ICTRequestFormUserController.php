<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryICTRequestForm;
use App\Models\HistoryTicketICT;
use App\Models\ICTCases;
use App\Models\ICTRequestFormItems;
use App\Models\MasterRequestFormItemCategory;
use App\Models\TicketICT;
use App\Models\TicketICTAttachment;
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
use App\Models\MasterRequestFormItem;
use App\Models\ICTCategory;
use App\Models\ICTSubcategory;
use PDF;

class ICTRequestFormUserController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ict_requestform_user'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:ict_requestform_user_show'], ['only' => ['show']]);
        $this->middleware(['permission:ict_requestform_user_create'], ['only' => ['create', 'store']]);
    }

    public function index()
    {
        $data = [
            "title" => "ICT Request Form User",
        ];
        return view('backend.ict_request_form_user.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $requestform_user = auth()->user();
                $data = ICTRequestForm::where('creator_id', $requestform_user->nik)->orderBy('created_at', 'desc')->get();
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
                    ->addColumn('progress', function ($row) {
                        $checkedItems = [
                            'hardware_req' => explode(',', $row->hardware_request),
                            'license_req' => explode(',', $row->license_request),
                            'access_req' => explode(',', $row->access_request),
                        ];
                        $allItems = array_merge($checkedItems['hardware_req'], $checkedItems['license_req'], $checkedItems['access_req']);

                        $allItems = array_filter($allItems);

                        $totalItems = ICTRequestFormItems::whereIn('item_id', $allItems)
                            ->where('request_form_id', $row->id)
                            ->where(function ($query) {
                                $query->where('item_status', null)
                                    ->orWhere('item_status', 'Assigned');
                            })
                            ->count();

                        $processedItems = ICTRequestFormItems::whereIn('item_id', $allItems)
                            ->where('request_form_id', $row->id)
                            ->where('item_status', 'Assigned')
                            ->count();

                        $rejectedItems = ICTRequestFormItems::whereIn('item_id', $allItems)
                            ->where('request_form_id', $row->id)
                            ->where('item_status', 'Rejected')
                            ->count();

                        return '<div>
                                    <label class="badge badge-dark text-white d-block">' . $processedItems . ' of ' . $totalItems . ' items processed</label>
                                    <label class="badge badge-dark text-white d-block">Rejected ' . $rejectedItems . ' </label>
                                </div>';
                    })
                    ->addColumn('item_request', function ($row) {
                        $checkedItems = [
                            'hardware_req' => explode(',', $row->hardware_request),
                            'license_req' => explode(',', $row->license_request),
                            'access_req' => explode(',', $row->access_request),
                        ];

                        $allItems = array_merge(
                            $checkedItems['hardware_req'] ?? [],
                            $checkedItems['license_req'] ?? [],
                            $checkedItems['access_req'] ?? []
                        );

                        // Remove null or empty values from the merged array
                        $allItems = array_filter($allItems);

                        if (!empty($allItems)) {
                            // Fetch the item names based on IDs
                            $itemNames = MasterRequestFormItem::whereIn('id', $allItems)
                                ->pluck('name')
                                ->toArray();

                            // Return the concatenated string of item names
                            return implode(', ', $itemNames);
                        } else {
                            return null;
                        }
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
                                ' . (auth()->user()->can('ict_requestform_user_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.requestform.user.show', $row->id) . '"> View</a> ' : '') . '
                                ' . (auth()->user()->can('ict_requestform_user_ticket_index') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.requestform.user.ticket.index', $row->id) . '"> List Ticket</a> ' : '') . '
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

    public function ticket_index($id)
    {

        $requestform = ICTRequestForm::findOrFail($id);

        $data = [
            "title" => "Ticket User",
            "request_form_id" => $requestform->id,
        ];
        return view('backend.ict_request_form_user.ticket_index', compact('data'));
    }

    public function ticketData(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                $requestform = ICTRequestForm::findOrFail($id);
                $data = TicketICT::where('request_form_id', $requestform->id)->orderBy('created_at', 'desc')->get();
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
                            return '<label class="badge badge-dark text-white">' . $status . '</label>';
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
                            return '<label class="badge badge-danger text-white">' . $severity . '</label>';
                        } else if ($severity == 'TINGGI') {
                            return '<label class="badge badge-warning">' . $severity . '</label>';
                        } else if ($severity == 'NORMAL') {
                            return '<label class="badge badge-secondary">' . $severity . '</label>';
                        } else if ($severity == 'RENDAH') {
                            return '<label class="badge light badge-primary">' . $severity . '</label>';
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
                            if ($row->progress < 50) {
                                return '<h6>
                                        <span class="pull-end">' . $row->progress . '%</span>
                                    </h6>
                                    <div class="progress-bar bg-danger progress-animated" style="width: ' . $row->progress . '%; height:10px;" role="progressbar">
                                        <span class="sr-only">' . $row->progress . '% Complete</span>
                                    </div>';
                            } else if ($row->progress >= 50 && $row->progress < 80) {
                                return '<h6>
                                        <span class="pull-end">' . $row->progress . '%</span>
                                    </h6>
                                    <div class="progress-bar bg-warning progress-animated" style="width: ' . $row->progress . '%; height:10px;" role="progressbar">
                                        <span class="sr-only">' . $row->progress . '% Complete</span>
                                    </div>';
                            } else if ($row->progress >= 80) {
                                return '<h6>
                                        <span class="pull-end">' . $row->progress . '%</span>
                                    </h6>
                                    <div class="progress-bar bg-success progress-animated" style="width: ' . $row->progress . '%; height:10px;" role="progressbar">
                                        <span class="sr-only">' . $row->progress . '% Complete</span>
                                    </div>';
                            }
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="viewForm' . $row->id . '" action="
                                ' . csrf_field() . '
                                ' . (auth()->user()->can('ticket_ict_user_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ticket.ict.user.show', $row->id) . '"> View</a> ' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'status_id', 'ict_severity_id', 'progress'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function create()
    {
        // Generate request form number
        $requestform = new ICTRequestForm();
        $requestformNumber = $requestform->generateRequestFormNumber();
        $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();
        $employeeRequest = [];
        if ($employee) {
            $employeeRequest = MasterEmployee::where('department_hris_id', $employee->department_hris_id)->where('status_desc', 'Active')->get();
        }
        $location = [];
        if ($employee) {
            $location = LokasiKerja::where('hris_id', $employee->work_location_id)->get();
        }

        $data = [
            "title" => "Create New Request Form",
            "requestform_number" => $requestformNumber,
            "employee" => MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get(),
            "employee_request" => $employeeRequest,
            "location" => $location,
            "severity" => ICTSeverity::all(),
            "hardware" => MasterRequestFormItem::where('item_category_id', 1)->get(),
            "license" => MasterRequestFormItem::where('item_category_id', 2)->get(),
            "access" => MasterRequestFormItem::where('item_category_id', 3)->get(),
        ];
        return view('backend.ict_request_form_user.create', compact('data'));
    }


    function store(Request $request)
    {
        try {
            // Validate the uploaded files
            $this->validate($request, [
                'requestform_number' => 'required',
                'severity' => 'required',
                'creator_id' => 'required',
                'creator_name' => 'required',
                'creator_dept' => 'required',
                'require_date' => 'required',
            ]);

            $data = $request->validate([
                'hardware_request' => 'nullable|array',
                'license_request' => 'nullable|array',
                'access_request' => 'nullable|array',
            ]);

            // Generate the requestform number
            $requestform_model = new ICTRequestForm();

            $requestformNumber = $requestform_model->generateRequestFormNumber();
            $nik = auth()->user()->nik;
            $currentUser = MasterEmployee::where('nik_karyawan', $nik)->first();
            $superior1 = $requestform_model->getSuperior1();
            $superior2 = $requestform_model->getSuperior2($superior1, $currentUser) ?? null;
            $superior3 = $requestform_model->getSuperior3($superior2, $currentUser) ?? null;

            // Insert new requestform
            $get_status_waiting = [
                'status_id' => Status::where('name', 'Waiting')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $get_status_approve = [
                'status_id' => Status::where('name', 'Clarified')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $hardwarerequestString = isset($data['hardware_request']) ? implode(',', $data['hardware_request']) : null;
            $licenserequestString = isset($data['license_request']) ? implode(',', $data['license_request']) : null;
            $accessrequestString = isset($data['access_request']) ? implode(',', $data['access_request']) : null;
            $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get();

            $items = [
                "hardware" => explode(',', $hardwarerequestString),
                "license" => explode(',', $licenserequestString),
                "access" => explode(',', $accessrequestString),
            ];

            $allitems = array_merge(
                $items['hardware'] ?? [],
                $items['license'] ?? [],
                $items['access'] ?? [],
            );

            $allitems = array_filter($allitems);

            if ($nik == $superior1->nik_karyawan) {
                $requestform = ICTRequestForm::create([
                    'requestform_number' => $requestformNumber,
                    'status_id' => $get_status_waiting['status_id'],
                    'category_id' => $request->input('category'),
                    'ict_severity_id' => $request->input('severity'),
                    'creator_id' => $request->input('creator_id'),
                    'creator_name' => $request->input('creator_name'),
                    'creator_dept' => $request->input('creator_dept'),
                    'work_location' => $request->input('work_location'),
                    'job_position' => $request->input('job_position'),
                    'mobile_number' => $request->input('mobile_number'),
                    'request_for' => $request->input('request_for'),
                    'request_for_nik' => $request->input('request_other'),
                    'request_for_name' => $request->input('request_other_name'),
                    'require_date' => $request->input('require_date'),
                    'hardware_request' => $hardwarerequestString,
                    'hardware_request_detail' => $request->input('hardware_detail'),
                    'license_request' => $licenserequestString,
                    'license_request_detail' => $request->input('license_detail'),
                    'access_request' => $accessrequestString,
                    'access_request_detail' => $request->input('access_detail'),
                    'other_information' => $request->input('other_information'),
                    'status_approve_superior_1' => $get_status_approve['status_id'],
                    'approve_superior_1_by' => $superior1->nik_karyawan,
                    'approve_superior_1_name' => $superior1->nama_karyawan,

                ]);
                $requestformId = $requestform->id; // Assume you have a requestform_id in the request

                // dd($requestform);die;
                foreach ($allitems as $itemid) {

                    $items = MasterRequestFormItem::find($itemid);

                    if ($items->item_category_id == 1) {
                        $requestdetail = $requestform->hardware_request_detail;
                    } elseif ($items->item_category_id == 2) {
                        $requestdetail = $requestform->license_request_detail;
                    } elseif ($items->item_category_id == 3) {
                        $requestdetail = $requestform->access_request_detail;
                    }


                    if ($items) {
                        // Get the category name efficiently
                        $itemCategoryName = MasterRequestFormItemCategory::find($items->item_category_id)?->name;

                        // Create the request form item
                        ICTRequestFormItems::create([
                            'request_form_id' => $requestformId,
                            'item_id' => $itemid,
                            'item_name' => $items->name,
                            'item_category_id' => $items->item_category_id,
                            'item_category_name' => $itemCategoryName,
                            'request_detail' => $requestdetail,
                        ]);
                    }
                }


                // Insert to History Table
                $history_requestform = HistoryICTRequestForm::create([
                    'request_form_id' => $requestformId,
                    'subject_email' => 'Request Form Created',
                    'description' => $request->input('other_information'),
                    'status_id' => $get_status_approve['status_id'],
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                ]);

                $mail_to = [auth()->user()->email];

                if ($requestform->status_approve_superior_1 === null && isset($superior1)) {
                    $mail_to[] = $superior1->corporate_mail;
                }

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => implode(',', $mail_to),
                    'subject_mail' => '[APPROVED] ' . $requestform->requestform_number,
                    'description_mail' => $request->input('description'),
                    'mail_type' => 'new',
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                    'ticket_id' => $requestformId,
                    'status_id' => $get_status_approve['status_id'],
                    'ticket_type' => 'ict-form',
                ]);
            } else {

                if ($superior3) {
                    $requestform = ICTRequestForm::create([
                        'requestform_number' => $requestformNumber,
                        'status_id' => $get_status_waiting['status_id'],
                        'category_id' => $request->input('category'),
                        'ict_severity_id' => $request->input('severity'),
                        'creator_id' => $request->input('creator_id'),
                        'creator_name' => $request->input('creator_name'),
                        'creator_dept' => $request->input('creator_dept'),
                        'work_location' => $request->input('work_location'),
                        'job_position' => $request->input('job_position'),
                        'mobile_number' => $request->input('mobile_number'),
                        'request_for' => $request->input('request_for'),
                        'request_for_nik' => $request->input('request_other'),
                        'request_for_name' => $request->input('request_other_name'),
                        'require_date' => $request->input('require_date'),
                        'hardware_request' => $hardwarerequestString,
                        'hardware_request_detail' => $request->input('hardware_detail'),
                        'license_request' => $licenserequestString,
                        'license_request_detail' => $request->input('license_detail'),
                        'access_request' => $accessrequestString,
                        'access_request_detail' => $request->input('access_detail'),
                        'other_information' => $request->input('other_information'),
                        'status_approve_superior_1' => $get_status_waiting['status_id'],
                        'approve_superior_1_by' => $superior1->nik_karyawan,
                        'approve_superior_1_name' => $superior1->nama_karyawan,
                        'status_approve_superior_2' => $get_status_waiting['status_id'],
                        'approve_superior_2_by' => $superior2->nik_karyawan ?? null,
                        'approve_superior_2_name' => $superior2->nama_karyawan ?? null,
                        'status_approve_superior_3' => $get_status_waiting['status_id'],
                        'approve_superior_3_by' => $superior3->nik_karyawan ?? null,
                        'approve_superior_3_name' => $superior3->nama_karyawan ?? null,
                    ]);
                    $requestformId = $requestform->id; // Assume you have a requestform_id in the request
                } else if(!$superior3 && $superior2) {
                    $requestform = ICTRequestForm::create([
                        'requestform_number' => $requestformNumber,
                        'status_id' => $get_status_waiting['status_id'],
                        'category_id' => $request->input('category'),
                        'ict_severity_id' => $request->input('severity'),
                        'creator_id' => $request->input('creator_id'),
                        'creator_name' => $request->input('creator_name'),
                        'creator_dept' => $request->input('creator_dept'),
                        'work_location' => $request->input('work_location'),
                        'job_position' => $request->input('job_position'),
                        'mobile_number' => $request->input('mobile_number'),
                        'request_for' => $request->input('request_for'),
                        'request_for_nik' => $request->input('request_other'),
                        'request_for_name' => $request->input('request_other_name'),
                        'require_date' => $request->input('require_date'),
                        'hardware_request' => $hardwarerequestString,
                        'hardware_request_detail' => $request->input('hardware_detail'),
                        'license_request' => $licenserequestString,
                        'license_request_detail' => $request->input('license_detail'),
                        'access_request' => $accessrequestString,
                        'access_request_detail' => $request->input('access_detail'),
                        'other_information' => $request->input('other_information'),
                        'status_approve_superior_1' => $get_status_waiting['status_id'],
                        'approve_superior_1_by' => $superior1->nik_karyawan,
                        'approve_superior_1_name' => $superior1->nama_karyawan,
                        'status_approve_superior_2' => $get_status_waiting['status_id'],
                        'approve_superior_2_by' => $superior2->nik_karyawan ?? null,
                        'approve_superior_2_name' => $superior2->nama_karyawan ?? null,
                    ]);
                    $requestformId = $requestform->id; // Assume you have a requestform_id in the request
                } else if(!$superior2) {
                    $requestform = ICTRequestForm::create([
                        'requestform_number' => $requestformNumber,
                        'status_id' => $get_status_waiting['status_id'],
                        'category_id' => $request->input('category'),
                        'ict_severity_id' => $request->input('severity'),
                        'creator_id' => $request->input('creator_id'),
                        'creator_name' => $request->input('creator_name'),
                        'creator_dept' => $request->input('creator_dept'),
                        'work_location' => $request->input('work_location'),
                        'job_position' => $request->input('job_position'),
                        'mobile_number' => $request->input('mobile_number'),
                        'request_for' => $request->input('request_for'),
                        'request_for_nik' => $request->input('request_other'),
                        'request_for_name' => $request->input('request_other_name'),
                        'require_date' => $request->input('require_date'),
                        'hardware_request' => $hardwarerequestString,
                        'hardware_request_detail' => $request->input('hardware_detail'),
                        'license_request' => $licenserequestString,
                        'license_request_detail' => $request->input('license_detail'),
                        'access_request' => $accessrequestString,
                        'access_request_detail' => $request->input('access_detail'),
                        'other_information' => $request->input('other_information'),
                        'status_approve_superior_1' => $get_status_waiting['status_id'],
                        'approve_superior_1_by' => $superior1->nik_karyawan,
                        'approve_superior_1_name' => $superior1->nama_karyawan,
                        'status_approve_superior_2' => null,
                        'approve_superior_2_by' => null,
                        'approve_superior_2_name' => null,
                    ]);
                    $requestformId = $requestform->id; // Assume you have a requestform_id in the request
                }

                foreach ($allitems as $itemid) {

                    $items = MasterRequestFormItem::find($itemid);

                    if ($items->item_category_id == 1) {
                        $requestdetail = $requestform->hardware_request_detail;
                    } elseif ($items->item_category_id == 2) {
                        $requestdetail = $requestform->license_request_detail;
                    } elseif ($items->item_category_id == 3) {
                        $requestdetail = $requestform->access_request_detail;
                    }

                    if ($items) {
                        // Get the category name efficiently
                        $itemCategoryName = MasterRequestFormItemCategory::find($items->item_category_id)?->name;

                        // Create the request form item
                        ICTRequestFormItems::create([
                            'request_form_id' => $requestformId,
                            'item_id' => $itemid,
                            'item_name' => $items->name,
                            'item_category_id' => $items->item_category_id,
                            'item_category_name' => $itemCategoryName,
                            'request_detail' => $requestdetail,
                        ]);
                    }
                }

                // Insert to History Table
                $history_requestform = HistoryICTRequestForm::create([
                    'request_form_id' => $requestformId,
                    'subject_email' => 'Request Form Created',
                    'description' => $request->input('other_information'),
                    'status_id' => $get_status_waiting['status_id'],
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                ]);

                $mail_to = [auth()->user()->email];

                if ($superior1) {
                    $mail_to[] = $superior1->corporate_mail;
                }

                // Insert to job mail table
                $job_mailer = JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
                    'mail_to' => implode(',', $mail_to),
                    'subject_mail' => '[WAITING APPROVAL] ' . $requestform->requestform_number,
                    'description_mail' => $request->input('description'),
                    'mail_type' => 'new',
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                    'ticket_id' => $requestformId,
                    'status_id' => $get_status_waiting['status_id'],
                    'ticket_type' => 'ict-form',
                ]);
            }

            return redirect()->route('ict.requestform.user.index')
                ->with('success', 'Request Form created successfully');
        } catch (\Throwable $th) {
            return redirect()->route('ict.requestform.user.index')
                ->with('failed', $th->getMessage());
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

        $ticketICT = TicketICT::whereIn('id', $list_items->pluck('ticket_ict_id'))->get();

        $karyawan_assignments = [];
        foreach ($ticketICT as $ticket) {
            $employee = MasterEmployee::where('nik_karyawan', $ticket->assign_to)->first();
            if ($employee) {
                $karyawan_assignments[$ticket->id] = $employee->nama_karyawan;
            }
        }

        $severityitems = [];
        foreach ($ticketICT as $ticket) {
            $severity = ICTSeverity::where('id', $ticket->ict_severity_id)->first();
            if ($severity) {
                $severityitems[$ticket->id] = $severity->name;
            }
        }

        $statusitems = [];
        foreach ($ticketICT as $ticket) {
            $status = Status::where('id', $ticket->status_id)->first();
            if ($status) {
                $statusitems[$ticket->id] = $status->name;
            }
        }

        $data = [
            "title" => "Request Form User",
            "requestform" => $requestform,
            "severity" => ICTSeverity::find($requestform->ict_severity_id),
            "department" => MasterDepartment::find($requestform->creator_dept),
            "status" => Status::find($requestform->status_id),
            "history" => HistoryICTRequestForm::where('request_form_id', $requestform->id)->orderBy('id', 'desc')->get(),
            "items" => $list_items,
            "karyawan_assign" => $karyawan_assignments,
            "severity_items" => $severityitems,
            "status_items" => $statusitems,
        ];
        return view('backend.ict_request_form_user.show', compact('data'));
    }

    public function print($id)
    {
        $requestform = ICTRequestForm::find($id);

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
            "selectedHardware" => $selectedHardware,   // Pass selected hardware IDs
            "selectedLicenses" => $selectedLicenses,   // Pass selected license IDs
            "selectedAccess" => $selectedAccess,       // Pass selected access IDs
        ];

        // Generate the PDF from the view
        $pdf = PDF::loadView('backend.pdf_template.ict_request_form', $data)->setPaper('a4', 'portrait');

        // Return the generated PDF as a stream
        return $pdf->stream('ict_request_form.pdf');
    }
}
