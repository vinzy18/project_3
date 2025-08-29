<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryICTRequestForm;
use App\Models\HistoryTicketICT;
use App\Models\ICTCases;
use App\Models\ICTCategory;
use App\Models\ICTSubcategory;
use Illuminate\Http\Request;
use App\Models\ICTRequestForm;
use App\Models\TicketICT;
use App\Models\ICTSeverity;
use App\Models\Status;
use DataTables;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\HRIS\LokasiKerja;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Ticket;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\JobMailer;
use DateTime;
use App\Models\ICTRequestFormItems;
use App\Models\MasterRequestFormItem;
use PDF;

class ICTRequestFormManagerController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ict_requestform_manager'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:ict_requestform_manager_show'], ['only' => ['show']]);
        $this->middleware(['permission:ict_requestform_manager_show_modal'], ['only' => ['showModal']]);
        $this->middleware(['permission:ict_requestform_manager_assign'], ['only' => ['assign']]);
    }

    public function index()
    {
        $data = [
            "title" => "ICT Request Form Manager",
        ];
        return view('backend.ict_request_form_manager.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $requestform_manager = auth()->user();
                $data = ICTRequestForm::select('ict_request_form.*', 'status.name as status_name')
                ->leftJoin('status', 'ict_request_form.status_id', '=', 'status.id')
                ->selectRaw("
                    CASE status.name
                        WHEN 'Waiting' THEN 1
                        WHEN 'Transfer' THEN 2
                        WHEN 'Request Change to Development' THEN 3
                        WHEN 'Clarified' THEN 4
                        WHEN 'Assign' THEN 5
                        WHEN 'Re-Open' THEN 6
                        WHEN 'On Progress' THEN 7
                        WHEN 'Clarify' THEN 8
                        WHEN 'Hold' THEN 9
                        WHEN 'Resolve' THEN 10
                        WHEN 'Closed' THEN 11
                        WHEN 'Rejected' THEN 12
                        ELSE 13
                    END as status_order
                ")
                ->where(function ($query) {
                    $query->where('ict_request_form.status_approve_superior_1', 5)
                        ->where(function ($subQuery) {
                            $subQuery->where('ict_request_form.status_approve_superior_2', 5)
                                ->orWhereNull('ict_request_form.status_approve_superior_2');
                        })
                        ->where(function ($subQuery) {
                            $subQuery->where('ict_request_form.status_approve_superior_3', 5)
                                ->orWhereNull('ict_request_form.status_approve_superior_3'); // If there's no superior 3, ignore this condition
                        });
                })
                ->orderBy('status_order', 'asc')
                ->orderBy('created_at', 'desc')
                ->orderBy('requestform_number', 'desc')
                ->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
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
                        } else {
                            return '';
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
                    ->addColumn('dept_name', function ($row) {
                        $department = MasterDepartment::where('hris_id', $row->creator_dept)->first()->nama_departemen;
                        return $department;
                    })
                    ->editColumn('creator_id', function ($row) {
                        if (!empty($row->creator_id)) {
                            $nama_karyawan_from = MasterEmployee::where('nik_karyawan', $row->creator_id)->first()->nama_karyawan;
                            return $nama_karyawan_from;
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('item_request', function ($row) {
                        $checkedItems = [
                            'hardware_req' => explode(',', $row->hardware_request),
                            'license_req' => explode(',', $row->license_request),
                            'access_req' => explode(',', $row->access_request),
                        ];

                        $allItems = array_merge($checkedItems['hardware_req'], $checkedItems['license_req'], $checkedItems['access_req']);

                        // Return the concatenated string of items or null if none exist
                        return !empty($allItems) ? implode(', ', $allItems) : null;
                    })
                    ->editColumn('created_at', function ($row) {
                        if ($row->created_at) {
                            return Carbon::parse($row->created_at)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i');
                        } else {
                            return null;
                        }
                    })
                    ->editColumn('require_date', function ($row) {
                        if (!empty($row->require_date)) {
                            return Carbon::parse($row->require_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y');
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="viewForm' . $row->id . '" action="
                                ' . csrf_field() . '
                                ' . (auth()->user()->can('ict_requestform_manager_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.requestform.manager.show', $row->id) . '"> View</a> ' : '') . '
                                <a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.requestform.manager.print', $row->id) . '"> Print</a>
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


        $allItems = array_filter($allItems);

        // Remove null or empty values from the merged array
        $items = ICTRequestFormItems::whereIn('item_id', $allItems)
            ->where('request_form_id', $requestform->id)
            ->whereNull('item_status') // Filter items with a null status
            ->get();

        // Prepare item names
        $itemNames = $items->pluck('item_name', 'item_id')->toArray();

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
            "title" => "Request Form Manager",
            "requestform" => $requestform,
            "severity" => ICTSeverity::find($requestform->ict_severity_id),
            "severity_assign" => ICTSeverity::all(),
            "subcategory" => ICTSubcategory::all(),
            "case" => ICTCases::all(),
            "department" => MasterDepartment::find($requestform->creator_dept),
            "employee_ict" => MasterEmployee::where('department_hris_id', 3)->where('status_desc', 'Active')->get(),
            "status" => Status::find($requestform->status_id),
            "history" => HistoryICTRequestForm::where('request_form_id', $requestform->id)->orderBy('id', 'desc')->get(),
            "items" => $itemNames,
            "list_items" => $list_items,
            "karyawan_assign" => $karyawan_assignments,
            "severity_items" => $severityitems,
            "status_items" => $statusitems,
        ];

        //dd($list_items, $karyawan_assignments);
        return view('backend.ict_request_form_manager.show', compact('data'));
    }

    public function show_modal($id)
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

        $itemNames = [];
        foreach ($allItems as $itemId) {
            $item = ICTRequestFormItems::where('item_id', $itemId)->where('request_form_id', $requestform->id)->first();
            if ($item && $item->item_status === null) {
                $itemNames[$itemId] = $item->item_name;
            }
        }

        $data = [
            "title" => "Request Form Assign",
            "severity" => ICTSeverity::find($requestform->ict_severity_id),
            "severity_assign" => ICTSeverity::all(),
            "requestform" => $requestform,
            "employee_ict" => MasterEmployee::where('department_hris_id', 3)->where('status_desc', 'Active')->get(),
            "items" => $itemNames,
        ];
        return response()->json($data);
    }
    public function assign(Request $request, $id)
    {
        // Validasi data
        $validatedData = $request->except('_token'); // Exclude the CSRF token and unrelated fields

        // Validate fields
        $this->validate($request, [
            // '*.manager_action' => 'required|string',
            // '*.assignTo' => 'nullable|integer',
            // '*.case' => 'required|string',
            // '*.severity' => 'required|string',
            // '*.category' => 'required|string',
            // '*.subcategory' => 'required|string',
            // '*.description' => 'nullable|string',
        ]);

        // Assign Ticket
        $get_status = [
            'status_id' => Status::where('name', 'Assign')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        $get_status_progress = [
            'status_id' => Status::where('name', 'On Progress')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        //get user assign
        $ticket_manager = auth()->user();
        // Temukan ticket berdasarkan ID
        $ticket = TicketICT::find($id);

        $requestform = ICTRequestForm::find($id);

        $data = $request->validate([
            'hardware_req' => 'nullable|array',
            'license_req' => 'nullable|array',
            'access_req' => 'nullable|array',
        ]);

        $checkedItems = [
            'hardware_req' => is_array($requestform->hardware_request) ? implode(',', $requestform->hardware_request) : $requestform->hardware_request,
            'license_req' => is_array($requestform->license_request) ? implode(',', $requestform->license_request) : $requestform->license_request,
            'access_req' => is_array($requestform->access_request) ? implode(',', $requestform->access_request) : $requestform->access_request,
        ];

        $ticketIds = [];

        $items = $request->input('item_request');

        foreach ($items as $itemId) {
            $severity = $request->input('severity_' . $itemId);
            $assignTo = $request->input('assignTo_' . $itemId);

            if (!$severity || !$assignTo) {
                continue;
            }

            $get_severity = ICTSeverity::find($severity);
            $get_severity_resolving = $get_severity->resolve_time;

            // Retrieve the item from the database
            $item = ICTRequestFormItems::where('item_id', $itemId)->where('request_form_id', $requestform->id)->first();

            if (!$item) {
                continue;
            }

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

            $newticket = $item->item_category_name === 'Hardware';

            if (!$newticket) {
                // Check for existing ticket with same severity and assignTo
                $existingTicket = TicketICT::where('request_form_id', $requestform->id)
                    ->where('ict_severity_id', $severity)
                    ->where('assign_to', $assignTo)
                    ->where('status_id', Status::where('name', 'Assign')->value('id'))
                    ->whereDoesntHave('items', function ($query) {
                        $query->where('item_category_name', 'Hardware');
                    })
                    ->first();

                if ($existingTicket) {
                    // Assign item to existing ticket
                    $item->ticket_ict_id = $existingTicket->id;
                    $item->item_status = 'Assigned';
                    $item->save();

                    // Update ticket subject
                    $existingTicket->subject .= ", {$item->item_name}";
                    $existingTicket->save();

                    $ticketIds[] = $existingTicket->id;
                    continue;
                }

                $newticket = true; // No existing ticket found
            }

            if ($newticket) {
                // Create new ticket
                $ticket = new TicketICT();
                $ticket->request_form_id = $requestform->id;
                $ticket->ticket_number = $ticket->generateTicketNumber();
                $ticket->category_id = ICTCategory::where('name', 'Request')->value('id');
                $ticket->subcategory_id = ICTSubcategory::where('name', 'ICT Request Form')->value('id');
                $ticket->ict_severity_id = $severity;
                $ticket->status_id = Status::where('name', 'Assign')->value('id');
                $ticket->creator_id = $requestform->creator_id;
                $ticket->creator_name = $requestform->creator_name;
                $ticket->creator_dept = $requestform->creator_dept;
                $ticket->assign_to = $assignTo;
                $ticket->subject = "Request: {$item->item_name}";
                $ticket->description = $requestform->other_information;
                $ticket->assign_time = now();
                $ticket->assign_by = auth()->user()->nik;
                $ticket->start_time = $get_severity_start_time;
                $ticket->end_time = $get_severity_end_time;
                $ticket->progress = 0;
                $ticket->ticket_type = 'Non Development';
                $ticket->save();

                // Assign item to new ticket
                $item->ticket_ict_id = $ticket->id;
                $item->item_status = 'Assigned';
                $item->save();

                $ticketIds[] = $ticket->id;

                // Log history and send notification
                HistoryTicketICT::create([
                    'ticket_id' => $ticket->id,
                    'subject_ticket' => 'Ticket Assigned',
                    'description' => $request->input("deskripsiManager_$itemId"),
                    'status_id' => $ticket->status_id,
                    'creator_id' => auth()->user()->id,
                    'creator_name' => auth()->user()->samaccountname,
                ]);

                JobMailer::create([
                    'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk@example.com'),
                    'subject_mail' => "[Assign] {$ticket->ticket_number}",
                    'description_mail' => $request->input("deskripsiManager_$itemId"),
                    'mail_type' => 'assign',
                    'mail_to' => implode(';', [
                        User::where('nik', $ticket->creator_id)->value('email'),
                        User::where('nik', $ticket->assign_to)->value('email'),
                    ]),
                    'creator_id' => auth()->user()->id,
                    'ticket_id' => $ticket->id,
                    'ticket_type' => 'ict',
                ]);
            }
        }

        $requestform->status_id = $get_status_progress['status_id'];
        $requestform->save();

        $response = [
            'success' => true,
            'message' => 'Request Form Assign successfully',
            'ticket_ids' => $ticketIds,
        ];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ict.requestform.manager.show', $requestform->id)
                ->with('success', 'Request Form Assign successfully');
        }
    }

    public function reject(Request $request, $id)
    {
        $requestform = ICTRequestForm::find($id);

        // Get the ID of the 'Rejected' status
        $get_status = [
            'status_id' => Status::where('name', 'Rejected')->first()->id ?? null,
        ];

        // Get the list of item IDs that are to be rejected
        $items = $request->input('item_request', []);

        foreach ($items as $itemId) {
            $item = ICTRequestFormItems::where('item_id', $itemId)
                ->where('request_form_id', $requestform->id)
                ->first();

            if ($item) {
                $item->item_status = 'Rejected';
                $item->save();
            }
        }

        // Check if all items in the request are rejected
        $totalItems = ICTRequestFormItems::where('request_form_id', $requestform->id)->count();
        $rejectedItems = ICTRequestFormItems::where('request_form_id', $requestform->id)
            ->where('item_status', 'Rejected')
            ->count();

            if ($rejectedItems > 0 && $rejectedItems === $totalItems) {
                $requestform->status_id = $get_status['status_id'];
                $requestform->save();
            }
        

        // Insert to job mail table
        $job_mailer = JobMailer::create([
            'mail_from' => env('MAIL_FROM_ADDRESS', 'helpdesk3@medikaplaza.com'),
            'mail_to' => User::where('nik', $requestform->creator_id)->first()->email,
            'cc_to' => auth()->user()->email,
            'subject_mail' => 'Request Form was Rejected' . $requestform->requestform_number,
            'description_mail' => $request->input('deskripsiManagerReject'),
            'mail_type' => 'reject',
            'user_id' => auth()->user()->id,
            'user_name' => auth()->user()->samaccountname,
            'ticket_id' => $requestform->id,
            // 'status_id' => $get_status_cancel['status_id'],
            'ticket_type' => 'ict-form',
        ]);

        // Prepare response based on whether the rejection was successful
        $response = [
            'success' => true,
            'message' => 'Request Form Rejected successfully',
        ];

        // Return response depending on the request type
        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('ict.requestform.manager.show', $requestform->id)
                ->with('success', 'Request Form Rejected successfully');
        }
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