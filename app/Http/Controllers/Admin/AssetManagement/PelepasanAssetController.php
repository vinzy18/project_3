<?php

namespace App\Http\Controllers\Admin\AssetManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use App\Models\AssetManagement\DisposalAsset;
use App\Models\HRIS\MasterEmployee;
use App\Models\HRIS\MasterDepartment;
use App\Models\AssetManagement\DisposalAssetDetail;
use App\Models\AssetManagement\DisposalAssetTemp;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetManagement\HistoryDisposalAsset;
use App\Models\AssetManagement\MasterFixAssetApproval;
use App\Models\ICT\MasterItemICT;
use App\Models\ICT\MasterItemICTStock;
use Carbon\Carbon;
use PDF;

class PelepasanAssetController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_pelepasan_asset'], ['only' => ['index', 'indexData']]);
        // $this->middleware(['permission:pelepasan_asset_show'], ['only' => ['show']]);
        // $this->middleware(['permission:pelepasan_asset_create'], ['only' => ['create', 'store']]);
        // $this->middleware(['permission:pelepasan_asset_destroy'], ['only' => ['destroy']]);
        // $this->middleware(['permission:pelepasan_asset_edit'], ['only' => ['edit', 'update']]);
    }

    public function index()
    {
        $data = [
            "title" => "Disposal Asset",
        ];
        return view('backend.asset_management.pelepasan_asset.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                // Fetch the current authenticated user's details
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();
                if (!$employee) {
                    return response()->json(['message' => 'Employee not found'], 404);
                }


                // Default data fetch for the logged-in user's disposals
                $nik = auth()->user()->nik;

                // var_dump($nik);die;
                $data = DisposalAsset::where('created_by', $nik)
                    ->orderBy('created_at', 'desc')
                    ->get();

                $currentUser = MasterEmployee::where('nik_karyawan', $nik)->first();

                // // Check if the user is the head of the department
                // Check if the current user has a superior (superior_hris_id)
                // if ($currentUser && $currentUser->superior_hris_id) {
                // Find the superior based on the superior_hris_id
                $isSuperiorOfDepartment = MasterEmployee::where('hris_id', $currentUser->superior_hris_id)->first();

                // If a superior is found, return their nik_karyawan
                if ($isSuperiorOfDepartment) {
                    $isSuperiorOfDepartment = $employee->hris_id === $employee->superior_hris_id;
                } else {
                    // If the user is not the head, get only the disposal assets created by the user
                    $data = DisposalAsset::orderBy('created_at', 'desc')->get();
                }

                // }
                // // // Execute the query and get the results
                // if ($isSuperiorOfDepartment) {
                //     // If the user is the head, get all disposal assets from their department
                //     $data = DisposalAsset::where('department_id', $employee->department_id)
                //         ->orderBy('id', 'desc')
                //         ->get();
                // } else {
                //     // If the user is not the head, get only the disposal assets created by the user
                //     $data = DisposalAsset::orderBy('created_at', 'desc')->get();
                // }

                // // var_dump($employee->nik_karyawan);
                // // die;

                // $nik = auth()->user()->nik;
                // Retrieve the logged-in user's department_hris_id
                $department_id = MasterEmployee::where('nik_karyawan', $nik)->first()->department_hris_id;

                // Determine if the logged-in user is in department 11
                $isInDepartment12 =  $department_id == 12; //12 means Accounting and Tax

                // Apply the filter if the user is in department 12
                if ($isInDepartment12) {
                    $data = DisposalAsset::where('state', 2)->orderBy('created_at', 'desc')->get();
                }

                $isInDepartment19 =  $department_id == 19; //19 means Finance Control

                // Apply the filter if the user is in department 19
                if ($isInDepartment19) {
                    $data = DisposalAsset::whereIn('state', [3, 5, 7, 8])
                        ->orderBy('created_at', 'desc')
                        ->get();
                }

                // // Assume $nik is the NIK of the logged-in user
                // $nik = auth()->user()->nik;

                // // Query to fetch all records with the specified conditions
                $isDirectorByLevel = MasterFixAssetApproval::where('type_approval', 'Disposal Asset')
                    ->where('approval_level', 3)
                    ->orderBy('approval_level') // Order by 'level' column
                    ->get();

                foreach ($isDirectorByLevel as $record) {
                    // Trim both values to remove extra whitespace
                    if (trim($record->approval_nik) === trim($nik)) {
                        $data = DisposalAsset::where('state', 5)->orderBy('created_at', 'desc')->get();
                    }
                }

                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('action', function ($row) use ($isInDepartment12) {
                        $btn_print = '';
                        $btn_approve = '';
                        $btn_confirm = '';

                        // // Check if all disposal_asset_details for the current disposal_id have book_value filled
                        $allDetailsFilled = DisposalAssetDetail::where('disposal_id', $row->id)
                            ->whereNull('book_value') // Find any row where book_value is NULL
                            ->doesntExist(); // Returns true if all rows have a book_value

                        if ($allDetailsFilled) {
                            // If all details have book_value, change state of the DisposalAsset
                            $disposalAsset = DisposalAsset::find($row->id);
                        }

                        if ($isInDepartment12 && $allDetailsFilled) {
                            $btn_confirm = '<a class="btn btn-success btn-xs btn-square mdi mdi-check" href="javascript:void(0);" onclick="saveBookValue(' . $row->id . ')">Confirm</a>';
                        }
                        // Uncomment and adjust this section if you need the print button
                        // if ($status == 'Closed') {
                        //     $btn_print = '<a class="btn btn-info btn-xs btn-square mdi mdi-printer" target="_blank" href="' . route('mdc.ticket.employee.print', $row->id) . '"> Print</a>';
                        // }

                        // Set the "Approve" button if the user is the head of the department
                        // if ($isSuperiorOfDepartment) {
                        //     if ($row->state == '1') {
                        //         $btn_approve = '<a class="btn btn-success btn-xs btn-square mdi mdi-check" href="' . route('pelepasan.asset.approve_disposal', $row->id) . '"> Approve</a>';
                        //     }
                        // }

                        return '
                            <form id="deleteForm' . $row->id . '" action="' . route('mdc.ticket.employee.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete(' . $row->id . ')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('pelepasan.asset.show_disposal', $row->id) . '"> View</a> ' .
                            $btn_print .
                            ' ' . $btn_approve . '
                            ' . $btn_confirm . '
                            </form>';
                    })
                    ->addColumn('disposal_no', function ($row) {
                        $disposalAsset = DisposalAsset::where('id', $row->id)->first();
                        return $disposalAsset ? $disposalAsset->disposal_no : 'N/A';
                    })
                    ->addColumn('state', function ($row) {
                        // Perform the query to join disposal_assets and disposal_asset_status
                        $disposalAsset = DisposalAsset::from('disposal_assets as da')
                            ->select('das.name as status_name') // Only select the necessary field
                            ->leftJoin('disposal_asset_status as das', 'da.state', '=', 'das.id')
                            ->where('da.id', $row->id)
                            ->first();

                        if ($disposalAsset->state == 1) {
                            return '<span class="badge badge-pill" style="background: #6c757d; color: #fff;">Assign</span>';
                        } elseif ($disposalAsset->state == 2) {
                            return '<span class="badge badge-pill" style="background: #6c757d; color: #fff;">Assign</span>';
                        } elseif ($disposalAsset->state == 2) {
                            return '<span class="badge badge-pill" style="background: #6c757d; color: #fff;">Assign</span>';
                        }

                        // Return the status_name if available, otherwise return '-'
                        return $disposalAsset ? $disposalAsset->status_name : '-';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function create()
    {
        $data = [
            "title" => "Disposal Asset",
        ];

        $fixAssetMaster = FixAssetsMaster::select(['id', 'fix_asset_number', 'fix_asset_name', 'purchase_date', 'asset_condition'])->get()->toArray();

        return view('backend.asset_management.pelepasan_asset.create', compact('data', 'fixAssetMaster'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                // 'disposal_asset' => 'required',
                // 'year_of_purchase' => 'required',
                // 'asset_condition' => 'required',
            ]);

            $header = DisposalAsset::create([
                'disposal_no' => $this->generateDisposalAssetNumber(),
                'disposal_asset' => $request->input('disposal_asset'),
                'state' => 1,
                'approved_1' => $request->input('approved_1'),
                'approved_2' => $request->input('approved_2'),
                'approved_3' => $request->input('approved_3'),
                'created_by' => $request->input('created_by'),
                'created_date' => now(),
                'created_by' => auth()->user()->nik,
                'user_id' => auth()->user()->id,
            ]);

            // Assuming you already have the $header or $disposal_id
            foreach ($request->input('assets') as $key => $asset) {
                // Initialize base64 string as null
                $base64String = null;

                // Check if a file is uploaded for this specific asset
                if ($request->hasFile("assets.{$key}.photo_asset")) {
                    $file = $request->file("assets.{$key}.photo_asset");

                    // Convert the file to base64 string
                    $base64String = base64_encode(file_get_contents($file->path()));
                }

                // Create a new record for each asset
                $detail = DisposalAssetDetail::create([
                    'disposal_id' => $header->id, // Assuming $header contains the disposal record
                    'description' => $asset['description'],
                    'asset_id' => $asset['asset_id'],
                    'year_of_purchase' => $asset['year_of_purchase'],
                    'asset_condition' => $asset['asset_condition'],
                    'photo_asset' => $base64String, // Store base64 string of the image
                    'created_by' => auth()->user()->id,
                    'created_date' => now(),
                ]);
            }

            // Loop through the assets array and insert each one into the database
            HistoryDisposalAsset::create([
                'disposal_id'           => $header->id,
                'disposal_detail_id'    => $detail->id,
                'approved_1'            => $header->approved_1,
                'approved_2'            => $header->approved_2,
                'approved_3'            => $header->approved_3,
                'last_state'            => $header->state,
                'subject'               => 'Disposal Asset Created',
                'created_date'          => now(),
                'updated_at'            => now(),
                'user_id'               => auth()->user()->id,
            ]);

            return redirect()->route('pelepasan.asset.index', $header->id)
                ->with('success', 'Success Create Disposal Asset');
        } catch (\Throwable $th) {
            return redirect()->route('pelepasan.asset.create')
                ->with('error', 'Error Create Disposal Asset: ' . $th->getMessage());
        }
    }

    function generateDisposalAssetNumber()
    {
        $table = "disposal_assets"; // Use plural form as per Laravel convention
        $field = "disposal_no";
        $today = date('Y');

        $kode = $today;

        // Execute raw SQL query to retrieve the last record's kode from the database
        $result = DB::table($table)
            ->select($field)
            ->where($field, 'LIKE', $kode . '%')
            ->orderBy($field, 'DESC')
            ->first();

        if ($result) {
            $lastKode = $result->$field;
            $noUrut = (int) substr($lastKode, -6);
            $noUrut++;
        } else {
            $noUrut = 1;
        }

        return $kode . sprintf('%06d', $noUrut);
    }

    public function delete(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            try {
                DisposalAsset::where('id', $id)->delete();
                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error update data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function update(Request $request)
    {
        if ($request->ajax()) {
            $request->validate([
                'book_value' => 'required|string|max:1000',
            ]);

            $id = $request->input('id');

            // var_dump($id);die;
            $book_value = $request->input('book_value');

            // var_dump($book_value, $id);die;

            try {
                // Find the detail record
                $data = DisposalAssetDetail::where('id', $id)->first();

                if ($data) {
                    // Update book value for the detail
                    $data->book_value = $book_value;
                    $data->save();

                    // Retrieve the associated DisposalAsset ID
                    $disposalAssetId = $data->disposal_id;

                    // // Check if all disposal_asset_details for the current disposal_id have book_value filled
                    // $allDetailsFilled = DisposalAssetDetail::where('disposal_id', $disposalAssetId)
                    //     ->whereNull('book_value') // Find any row where book_value is NULL
                    //     ->doesntExist(); // Returns true if all rows have a book_value

                    // if ($allDetailsFilled) {
                    //     // If all details have book_value, change state of the DisposalAsset
                    //     $disposalAsset = DisposalAsset::find($disposalAssetId);

                    //     if ($disposalAsset) {
                    //         $disposalAsset->state = 3; // Update state to 3
                    //         $disposalAsset->save();
                    //     }
                    // }

                    // Create a history record
                    HistoryDisposalAsset::create([
                        'disposal_id'           => $disposalAssetId,
                        'disposal_detail_id'    => $id,
                        'last_state'            => $data->state,
                        'subject'               => 'Book value has been filled',
                        'created_date'          => now(),
                        'updated_at'            => now(),
                        'user_id'               => auth()->user()->id,
                    ]);

                    return response()->json(['success' => 'Data updated successfully'], 200);
                } else {
                    return response()->json(['message' => 'Data not found'], 404);
                }
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error updating data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function confirmAccounting(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');

            try {
                // Find the detail record
                $data = DisposalAsset::where('id', $id)->first();

                if ($data) {
                    // Update book value for the detail
                    $data->state = 3;
                    $data->save();

                    // Retrieve the associated DisposalAsset ID
                    $disposalAssetId = $data->disposal_id;

                    // Create a history record
                    HistoryDisposalAsset::create([
                        'disposal_id'           => $disposalAssetId,
                        'disposal_detail_id'    => $id,
                        'last_state'            => $data->state,
                        'subject'               => 'Book value has been filled',
                        'created_date'          => now(),
                        'updated_at'            => now(),
                        'user_id'               => auth()->user()->id,
                    ]);

                    return response()->json(['success' => 'Data updated successfully'], 200);
                } else {
                    return response()->json(['message' => 'Data not found'], 404);
                }
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error updating data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function show($id)
    {
        $disposalAsset = DisposalAsset::find($id);

        // $disposalAssetDetails = DisposalAssetDetail::where('disposal_id', $disposalAsset->id)->get();

        // Fetch the current authenticated user's details
        $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();
        if (!$employee) {
            return response()->json(['message' => 'Employee not found'], 404);
        }

        // Fetch the department associated with the employee
        $department = MasterEmployee::where('superior_hris_id', $employee->superior_hris_id)->first();
        if (!$department) {
            return response()->json(['message' => 'Department not found'], 404);
        }

        // Check if the user is the head of the department
        $isSuperiorOfDepartment = $department->hris_id  === $employee->superior_hris_id; // Assuming 'head_employee_id' is the field indicating the head of the department

        if ($isSuperiorOfDepartment) {
            // If the user is the head, get all disposal assets from their department
            $data = DisposalAsset::where('department_id', $employee->department_id)
                ->orderBy('id', 'desc')
                ->get();
        } else {
            // If the user is not the head, get only the disposal assets created by the user
            $data = DisposalAsset::orderBy('created_at', 'desc')->get();
        }

        $nik = auth()->user()->nik;

        // Retrieve the logged-in user's department_hris_id
        $department_id = MasterEmployee::where('nik_karyawan', $nik)->first()->department_hris_id;

        // Determine if the logged-in user is in department 11
        $isInDepartment12 =  $department_id == 12; //12 means Accounting and Tax

        // Apply the filter if the user is in department 12
        if ($isInDepartment12) {
            $data = DisposalAsset::where('state', 2)->orderBy('created_at', 'desc')->get();
        }

        $isInDepartment19 =  $department_id == 19; //19 means Finance Control

        // Apply the filter if the user is in department 19
        if ($isInDepartment19) {
            $data = DisposalAsset::where('state', 3)->orderBy('created_at', 'desc')->get();
        }

        // Query to fetch all records with the specified conditions
        $isDirectorByLevel = MasterFixAssetApproval::where('type_approval', 'Disposal Asset')
            ->where('approval_level', 3)
            ->orderBy('approval_level') // Order by 'level' column
            ->get();

        $record = null; // Declare the variable before the loop
        foreach ($isDirectorByLevel as $record) {
            // Trim both values to remove extra whitespace
            if (trim($record->approval_nik) === trim($nik)) {
                $data = DisposalAsset::where('state', 5)->orderBy('created_at', 'desc')->get();
            }
        }

        $disposalAssetDetails = DisposalAssetDetail::from('disposal_asset_details')
            ->select('disposal_asset_details.*', 'fix_assets_master.fix_asset_name as asset_name', 'fix_assets_master.purchase_date as year_purchase')
            ->leftJoin('fix_assets_master', 'disposal_asset_details.asset_id', '=', 'fix_assets_master.id')
            ->where('disposal_asset_details.disposal_id', $disposalAsset->id)
            ->get();

        $disposalAssetHistory = HistoryDisposalAsset::from('history_ticket_disposal_assets')
            ->select('history_ticket_disposal_assets.*', 'disposal_asset_status.*')
            ->leftJoin('disposal_asset_status', 'history_ticket_disposal_assets.last_state', '=', 'disposal_asset_status.id')
            ->where('disposal_id', $disposalAsset->id)->orderBy('history_ticket_disposal_assets.id', 'desc')->get() ?? null;

        $disposalAssets = DisposalAsset::from('disposal_assets as da')
            ->select('da.*', 'das.name as status_name') // Select all fields from 'disposal_assets' and the 'status_name' from the joined table
            ->leftJoin('disposal_asset_status as das', 'da.state', '=', 'das.id')
            ->where('da.id', $disposalAsset->id)
            ->first();

        $data = [
            "title" => "Disposal Asset Detail",
            "disposal_asset"        => $disposalAssets,
            "employee"              => $employee,
            "disposal_detail"       => $disposalAssetDetails,
            "history_disposal"      => $disposalAssetHistory,
            "is_head"               => $isSuperiorOfDepartment,
            "is_accounting"         => $isInDepartment12,
            "is_financial_control"  => $isInDepartment19,
            "is_director"           => $record
        ];

        return view('backend.asset_management.pelepasan_asset.show', compact('data', 'isSuperiorOfDepartment', 'isInDepartment12', 'isInDepartment19', 'record', 'employee'));
    }

    public function approve($id)
    {
        // Find the specific disposal asset by its ID
        $disposalAsset = DisposalAsset::find($id);

        // Check if the disposal asset exists
        if (!$disposalAsset) {
            return redirect()->route('pelepasan.asset.index')->with('error', 'Disposal asset not found.');
        }

        // Prepare the update data
        $data = [
            'state' => 2, // Assuming state 2 means "approved Superior 1"
        ];

        HistoryDisposalAsset::create([
            'disposal_id'           => $disposalAsset->id,
            'last_state'            => $disposalAsset->state,
            'subject'               => 'Disposal Asset Approved',
            'created_date'          => now(),
            'updated_at'            => now(),
            'user_id'               => auth()->user()->id,
        ]);


        // Update the disposal asset
        $disposalAsset->update($data);

        // Redirect back to the index page with a success message
        return redirect()->route('pelepasan.asset.index')->with('success', 'Disposal asset has been updated.');
    }

    public function sold($id)
    {
        // Fetch the DisposalAssetDetail using the provided ID
        $disposalAssetDetail = DisposalAssetDetail::find($id);

        // Check if the disposal asset detail exists
        if (!$disposalAssetDetail) {
            return redirect()->route('pelepasan.asset.index')->with('error', 'Disposal asset not found.');
        }

        // Join with fix_assets_master to get asset details
        $assetId = DisposalAssetDetail::leftJoin('fix_assets_master', 'disposal_asset_details.asset_id', '=', 'fix_assets_master.id')
            ->where('disposal_asset_details.asset_id', $disposalAssetDetail->asset_id)
            ->select('disposal_asset_details.*', 'fix_assets_master.*') // Select the columns you need
            ->first();

        // Get the disposal asset ID
        $disposalAssetId = $disposalAssetDetail->disposal_id;

        // Fetch all disposal asset details related to this disposal asset
        $disposalAssetDetailGet = DisposalAssetDetail::where('disposal_id', $disposalAssetId)->get();

        // Prepare the update data for the disposal asset detail
        $data = [
            'status_disposal' => 1, // Assuming state 1 means "Sold"
        ];

        // Create a history record
        HistoryDisposalAsset::create([
            'disposal_id' => $disposalAssetId,
            'disposal_detail_id' => $disposalAssetDetail->id,
            'subject' => $assetId->fix_asset_name . ' has been sold',
            'created_date' => now(),
            'updated_at' => now(),
            'user_id' => auth()->user()->id,
        ]);

        // Update the disposal asset detail
        $disposalAssetDetail->update($data);

        // Prepare the update data for the disposal asset
        $disposalAssetData = [
            'state' => 5, // Assuming state 5 means fully processed
        ];

        // Check if all status_disposal values are filled (i.e., not null)
        $allFilled = DisposalAssetDetail::where('disposal_id', $disposalAssetId)
            ->whereNull('status_disposal')
            ->doesntExist(); // Check if no records have null status_disposal

        // Only update the disposal asset state if all status_disposal fields are filled
        if ($allFilled) {
            // Fetch the DisposalAsset model
            $disposalAssetUpdate = DisposalAsset::find($disposalAssetId);

            // Ensure the model was found before attempting to update
            if ($disposalAssetUpdate) {
                $disposalAssetUpdate->update($disposalAssetData);
            }
        }

        // Redirect back to the index page with a success message
        return redirect()->route('pelepasan.asset.show_disposal', ['id' => $disposalAssetId])->with('success', 'Disposal asset has been updated.');
    }

    public function destroy($id)
    {
        // Fetch the DisposalAssetDetail using the provided ID
        $disposalAssetDetail = DisposalAssetDetail::find($id);

        // Check if the disposal asset detail exists
        if (!$disposalAssetDetail) {
            return redirect()->route('pelepasan.asset.index')->with('error', 'Disposal asset not found.');
        }

        // Join with fix_assets_master to get asset details
        $assetId = DisposalAssetDetail::leftJoin('fix_assets_master', 'disposal_asset_details.asset_id', '=', 'fix_assets_master.id')
            ->where('disposal_asset_details.asset_id', $disposalAssetDetail->asset_id)
            ->select('disposal_asset_details.*', 'fix_assets_master.*') // Select the columns you need
            ->first();

        // Get the disposal asset ID
        $disposalAssetId = $disposalAssetDetail->disposal_id;

        $disposalAssetDetailGet = DisposalAssetDetail::where('disposal_id', $disposalAssetId)->get();

        // Prepare the update data for the disposal asset detail
        $data = [
            'status_disposal' => 2, // Assuming state 1 means "Destroy"
        ];

        // Prepare the update data for the disposal asset

        // Create a history record
        HistoryDisposalAsset::create([
            'disposal_id' => $disposalAssetId,
            'disposal_detail_id' => $disposalAssetDetail->id,
            'subject' => $assetId->fix_asset_name . ' has been destroy',
            'created_date' => now(),
            'updated_at' => now(),
            'user_id' => auth()->user()->id,
        ]);

        // Update the disposal asset detail
        $disposalAssetDetail->update($data);

        // Prepare the update data for the disposal asset
        $disposalAssetData = [
            'state' => 5, // Assuming state 5 means fully processed
        ];

        // Check if all status_disposal values are filled (i.e., not null)
        $allFilled = DisposalAssetDetail::where('disposal_id', $disposalAssetId)
            ->whereNull('status_disposal')
            ->doesntExist(); // Check if no records have null status_disposal

        // Only update the disposal asset state if all status_disposal fields are filled
        if ($allFilled) {
            // Fetch the DisposalAsset model
            $disposalAssetUpdate = DisposalAsset::find($disposalAssetId);

            // Ensure the model was found before attempting to update
            if ($disposalAssetUpdate) {
                $disposalAssetUpdate->update($disposalAssetData);
            }
        }

        // Redirect back to the index page with a success message
        return redirect()->route('pelepasan.asset.show_disposal', ['id' => $disposalAssetId])->with('success', 'Disposal asset has been updated.');
    }

    public function approveDirector($id)
    {
        // Find the specific disposal asset by its ID
        $disposalAsset       = DisposalAsset::find($id);
        $disposalAssetDetail = DisposalAssetDetail::where('disposal_id', $disposalAsset->id)->get();

        $user = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();

        // foreach ($disposalAssetDetail as $detail) {
        //     $stockChecked = FixAssetsMaster::where('id', $detail->asset_id)->select('id', 'inventory_number')->get();
        // }

        // foreach ($stockChecked as $stock) {
        //     $masterItem = MasterItemICT::where('kode_item', $stock->inventory_number)->get();
        // }

        // Check if the disposal asset exists
        if (!$disposalAsset) {
            return redirect()->route('pelepasan.asset.index')->with('error', 'Disposal asset not found.');
        }

        // Assume $nik is the NIK of the logged-in user
        $nik = auth()->user()->nik;

        // Query to fetch all approval records for level 1 (3 users)
        $isDirectorByLevel = MasterFixAssetApproval::where('type_approval', 'Disposal Asset')
            ->where('approval_level', 3)
            ->get();

        // Initialize an array to track approval status
        $approvalUpdates = [];
        $approvalField = null;

        // Determine which field to update (approved_1, approved_2, approved_3)
        foreach ($isDirectorByLevel as $index => $record) {
            if (trim($record->approval_nik) === trim($nik)) {
                // Map approval level to the correct field
                switch ($index) {
                    case 0:
                        $approvalField = 'approved_1';
                        break;
                    case 1:
                        $approvalField = 'approved_2';
                        break;
                    case 2:
                        $approvalField = 'approved_3';
                        break;
                }
                break;
            }
        }

        // If the current user is one of the directors
        if ($approvalField) {
            // Update the approval field for the current user
            $approvalUpdates[$approvalField] = 1;

            // Update the approval field in the disposal asset
            $disposalAsset->update($approvalUpdates);

            // Create a history record for the approval
            HistoryDisposalAsset::create([
                'disposal_id' => $disposalAsset->id,
                'last_state' => $disposalAsset->state,
                'subject' => 'Disposal Asset approved ',
                'created_date' => now(),
                'updated_at' => now(),
                'user_id' => auth()->user()->id,
            ]);

            // Check if all three approvals (approved_1, approved_2, approved_3) are done
            $disposalAssetReloaded = DisposalAsset::find($id); // Reload to get fresh data
            $suratPerintahSoldNumber = $this->generateSuratPerintahSoldNumber();
            $suratPerintahDestroyNumber = $this->generateSuratPerintahDestroyNumber();

            if (
                $disposalAssetReloaded->approved_1 == 1 &&
                $disposalAssetReloaded->approved_2 == 1 &&
                $disposalAssetReloaded->approved_3 == 1
            ) {
                // All 3 directors have approved, update the state to 7
                $disposalAsset->update(
                    [
                        'state' => 7,
                        'surat_perintah_penjualan_released' => now(), // Set to current date and time
                        'surat_perintah_pemusnahan_released' => now()
                    ]
                );

                foreach ($disposalAssetDetail as $detail) {
                    try {
                        // Fetch the existing detail record from the databasedisposalAssetDetail
                        if ($detail->status_disposal == 1) {
                            // Update surat_perintah_sold_number with a new value
                            $detail->update([
                                'surat_perintah_sold_number' => $this->generateSuratPerintahSoldNumber(),
                            ]);
                        } elseif ($detail->status_disposal == 2) {
                            // Update surat_perintah_destroy_number with a new value
                            $detail->update([
                                'surat_perintah_destroy_number' => $this->generateSuratPerintahDestroyNumber(),
                            ]);
                        }
                    } catch (\Exception $e) {
                        dd($e->getMessage()); // or log the error
                    }
                }

                return redirect()->route('pelepasan.asset.index')->with('success', 'Disposal asset has been fully approved by all directors and the state has been updated.');
            }

            foreach ($disposalAssetDetail as $detail) {
                $quantity = 0;
                $qty_unit = 0;
                $instock = 0;
                $outstock = 0;
                $qty_sistem = 0;
                $qty_rusak = 0;

                if ($detail->status_disposal == 1) {
                    $quantity = -$detail->qty;
                    $qty_unit = $detail->qty;
                    $outstock = $detail->qty;
                    $qty_sistem = $detail->qty;

                    MasterItemICTStock::create([
                        'activity_type'     => 'Disposal Asset',
                        // 'item_id'           => $detail->asset_id,
                        'item_name'         => $detail->fix_asset_name,
                        'relation_from'     => 'Disposal Asset',
                        'relation_name'     => 'Disposal Asset | SOLD',
                        'quantity'          => $quantity,
                        'qty_unit'          => $qty_unit,
                        'instock'           => $instock,
                        'outstock'          => $outstock,
                        'qty_sistem'        => $qty_sistem,
                        'qty_rusak'         => $qty_rusak,
                        'catatan'           => $detail->fix_asset_name,
                        'transaction_date'  => Carbon::parse(date('Y-m-d H:i:s'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s'),
                        'gudang'            => 'ICT',
                        'department_id'     => $user->department_hris_id,
                        'created_by'        => auth()->user()->samaccountname,
                        'asset_id'          => $detail->asset_id
                    ]);
                } else {
                    $quantity = -$detail->qty;
                    $qty_unit = $detail->qty;
                    $outstock = $detail->qty;
                    $qty_sistem = $detail->qty;

                    MasterItemICTStock::create([
                        'activity_type'     => 'Disposal Asset',
                        // 'item_id'           => $detail->asset_id,
                        'item_name'         => $detail->fix_asset_name,
                        'relation_from'     => 'Disposal Asset',
                        'relation_name'     => 'Disposal Asset | DESTROY',
                        'quantity'          => $quantity,
                        'qty_unit'          => $qty_unit,
                        'instock'           => $instock,
                        'outstock'          => $outstock,
                        'qty_sistem'        => $qty_sistem,
                        'qty_rusak'         => $qty_rusak,
                        'catatan'           => $detail->fix_asset_name,
                        'transaction_date'  => Carbon::parse(date('Y-m-d H:i:s'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s'),
                        'gudang'            => 'ICT',
                        'department_id'     => $user->department_hris_id,
                        'created_by'        => auth()->user()->samaccountname,
                        'asset_id'          => $detail->asset_id
                    ]);
                }
            }

            return redirect()->route('pelepasan.asset.index')->with('success', 'Your approval has been recorded. Waiting for other directors.');
        } else {
            return redirect()->route('pelepasan.asset.index')->with('error', 'You are not authorized to approve this disposal asset.');
        }
    }

    public function rejectDirector(Request $request, $id)
    {
        // Validate the remarks input
        // $request->validate([
        //     'reject_remarks' => 'required|string|max:1000',
        // ]);

        // Find the specific disposal asset by its ID
        $disposalAsset = DisposalAsset::find($id);

        // Check if the disposal asset exists
        if (!$disposalAsset) {
            return redirect()->route('pelepasan.asset.index')->with('error', 'Disposal asset not found.');
        }

        // Assume $nik is the NIK of the logged-in user
        $nik = auth()->user()->nik;

        // Query to fetch all approval records for level 1 (3 users)
        $isDirectorByLevel = MasterFixAssetApproval::where('type_approval', 'Disposal Asset')
            ->where('approval_level', 1)
            ->get();

        // Initialize an array to track approval status
        $approvalUpdates = [];
        $approvalField = null;

        // Determine which field to update (approved_1, approved_2, approved_3)
        foreach ($isDirectorByLevel as $index => $record) {
            if (trim($record->approval_nik) === trim($nik)) {
                // Map approval level to the correct field
                switch ($index) {
                    case 0:
                        $approvalField = 'approved_1';
                        break;
                    case 1:
                        $approvalField = 'approved_2';
                        break;
                    case 2:
                        $approvalField = 'approved_3';
                        break;
                }
                break;
            }
        }

        // If the current user is one of the directors
        if ($approvalField) {
            // Check if the request contains reject remarks (user is rejecting)
            if ($request->filled('reject_remarks')) {
                // Update the disposal asset with the rejection reason
                $disposalAsset->update([
                    $approvalField => 0,  // Mark as rejected
                    'reject_remarks' => $request->input('reject_remarks'),
                    'state' => 3,  // Set the state back to 3 upon rejection
                ]);

                // Create a history record for the rejection
                HistoryDisposalAsset::create([
                    'disposal_id' => $disposalAsset->id,
                    'last_state' => $disposalAsset->state,
                    'subject' => 'Disposal Asset rejected',
                    'reject_remarks' => $request->input('reject_remarks'),
                    'created_date' => now(),
                    'updated_at' => now(),
                    'user_id' => auth()->user()->id,
                ]);

                return redirect()->route('pelepasan.asset.index')->with('error', 'Disposal asset has been rejected, and the state has been reverted back to 3.');
            } else {
                // Approve the asset
                $approvalUpdates[$approvalField] = 1;

                // Update the approval field in the disposal asset
                $disposalAsset->update($approvalUpdates);

                // Create a history record for the approval
                HistoryDisposalAsset::create([
                    'disposal_id' => $disposalAsset->id,
                    'last_state' => $disposalAsset->state,
                    'subject' => 'Disposal Asset approved',
                    'created_date' => now(),
                    'updated_at' => now(),
                    'user_id' => auth()->user()->id,
                ]);

                // Check if all three approvals (approved_1, approved_2, approved_3) are done
                $disposalAssetReloaded = DisposalAsset::find($id); // Reload to get fresh data
                if (
                    $disposalAssetReloaded->approved_1 == 1 &&
                    $disposalAssetReloaded->approved_2 == 1 &&
                    $disposalAssetReloaded->approved_3 == 1
                ) {
                    // All 3 directors have approved, update the state to 7
                    $disposalAsset->update(['state' => 7]);

                    return redirect()->route('pelepasan.asset.index')->with('success', 'Disposal asset has been fully approved by all directors and the state has been updated.');
                }

                return redirect()->route('pelepasan.asset.index')->with('success', 'Your approval has been recorded. Waiting for other directors.');
            }
        } else {
            return redirect()->route('pelepasan.asset.index')->with('error', 'You are not authorized to approve this disposal asset.');
        }
    }

    public function removeDetail($id)
    {
        // Find the DisposalAssetDetail record by its ID
        $disposalAssetDetail = DisposalAssetDetail::find($id);

        if ($disposalAssetDetail) {
            // Remove the record
            $disposalAssetDetail->delete();

            // Redirect with success
            return redirect()->route('pelepasan.asset.show_disposal', $disposalAssetDetail->disposal_id)
                ->with('success', 'Disposal Asset Detail removed successfully');
        } else {
            // Redirect with error
            return redirect()->route('pelepasan.asset.show_disposal')
                ->with('error', 'Disposal Asset Detail not found.');
        }
    }

    public function printSuratPerintahSold($id)
    {
        // Retrieve the disposal asset detail
        $disposalAssetDetail = DisposalAssetDetail::where('status_disposal', 1)
            ->leftJoin('disposal_assets', 'disposal_asset_details.disposal_id', '=', 'disposal_assets.id')
            ->leftJoin('master_employees', DB::raw('CAST(disposal_assets.created_by AS VARCHAR)'), '=', 'master_employees.nik_karyawan') // Cast created_by to VARCHAR
            ->find($id);

        $releaseDate = \Carbon\Carbon::parse($disposalAssetDetail->surat_perintah_penjualan_released);
        $twoMonthLater = $releaseDate->addMonths(2)->format('d F Y'); // Format it as desired

        // Retrieve the financial control user
        $userFinancialControl = MasterEmployee::where('department_hris_id', 19)->first();

        // Generate the Surat Perintah Sold Number
        $suratPerintahSoldNumber = $this->generateSuratPerintahSoldNumber();

        try {
            if ($disposalAssetDetail) {
                $disposalAssetDetail->surat_perintah_sold_number = $suratPerintahSoldNumber;
                $disposalAssetDetail->save();
            }
            DB::commit(); // Commit the transaction
        } catch (\Exception $e) {
            DB::rollback(); // Rollback if any exception occurs
            Log::error('Failed to save DisposalAssetDetail: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to save Disposal Asset Detail'], 500);
        }

        // Prepare data for the view (PDF)
        $data = [
            "disposal_detail"       => $disposalAssetDetail,
            "financial_control"     => $userFinancialControl,
            "surat_perintah_number" => $suratPerintahSoldNumber,
            "two_month_later"       => $twoMonthLater
        ];

        // Generate the PDF using loadView, and set the paper size and orientation
        $pdf = PDF::loadView('backend.asset_management.pelepasan_asset_pdf.show_surat_perintah_sold', $data)
            ->setPaper('a4', 'portrait');

        // Return the generated PDF for download or display in browser
        return $pdf->stream('surat_perintah_penjualan.pdf');
    }

    public function printSuratPerintahDestroy($id)
    {
        // Retrieve the disposal asset detail
        $disposalAssetDetail = DisposalAssetDetail::where('status_disposal', 2)
            ->leftJoin('disposal_assets', 'disposal_asset_details.disposal_id', '=', 'disposal_assets.id')
            ->leftJoin('master_employees', DB::raw('CAST(disposal_assets.created_by AS VARCHAR)'), '=', 'master_employees.nik_karyawan') // Cast created_by to VARCHAR
            ->find($id);

        $releaseDate = \Carbon\Carbon::parse($disposalAssetDetail->surat_perintah_pemusnahan_released);
        $oneMonthLater = $releaseDate->addMonth()->format('d F Y'); // Format it as desired

        // Retrieve the financial control user
        $userFinancialControl = MasterEmployee::where('department_hris_id', 19)->first();

        // Generate the Surat Perintah Sold Number
        $suratPerintahDestroyNumber = $this->generateSuratPerintahDestroyNumber();

        try {
            if ($disposalAssetDetail) {
                $disposalAssetDetail->surat_perintah_destroy_number = $suratPerintahDestroyNumber;
                $disposalAssetDetail->save();
            }
            DB::commit(); // Commit the transaction
        } catch (\Exception $e) {
            DB::rollback(); // Rollback if any exception occurs
            Log::error('Failed to save DisposalAssetDetail: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to save Disposal Asset Detail'], 500);
        }

        // Prepare data for the view (PDF)
        $data = [
            "disposal_detail"       => $disposalAssetDetail,
            "financial_control"     => $userFinancialControl,
            "surat_perintah_number" => $suratPerintahDestroyNumber,
            "one_more_later"        => $oneMonthLater
        ];

        // Generate the PDF using loadView, and set the paper size and orientation
        $pdf = PDF::loadView('backend.asset_management.pelepasan_asset_pdf.show_surat_perintah_destroy', $data)
            ->setPaper('a4', 'portrait');

        // Return the generated PDF for download or display in browser
        return $pdf->stream('surat_perintah_pemusnahan.pdf');
    }

    function generateSuratPerintahDestroyNumber()
    {
        $table = "disposal_assets"; // Use plural form as per Laravel convention
        $field = "disposal_no";
        $today = date('Y');
        $month = date('m'); // Get the current month

        // Construct the prefix
        $prefix = 'SP-MS/KBM/' . $month . '/' . $today;

        // Execute raw SQL query to retrieve the last record's disposal_no from the database
        $result = DB::table($table)
            ->select($field)
            ->where($field, 'LIKE', '%' . $prefix)
            ->orderBy($field, 'DESC')
            ->first();

        if ($result) {
            $lastKode = $result->$field;
            // Extract the number before the prefix to get the order number
            $noUrut = (int) substr($lastKode, 0, strpos($lastKode, '/'));
            $noUrut++;
        } else {
            $noUrut = 1; // Start from 1 if no records found
        }

        // Return the formatted disposal number
        return sprintf('%03d', $noUrut) . '/' . $prefix; // XXX is padded to 3 digits
    }

    function generateSuratPerintahSoldNumber()
    {
        $table = "disposal_assets"; // Use plural form as per Laravel convention
        $field = "disposal_no";
        $today = date('Y');
        $month = date('m'); // Get the current month

        // Construct the prefix
        $prefix = 'SP-JL/KBM/' . $month . '/' . $today;

        // Execute raw SQL query to retrieve the last record's disposal_no from the database
        $result = DB::table($table)
            ->select($field)
            ->where($field, 'LIKE', '%' . $prefix)
            ->orderBy($field, 'DESC')
            ->first();

        if ($result) {
            $lastKode = $result->$field;
            // Extract the number before the prefix to get the order number
            $noUrut = (int) substr($lastKode, 0, strpos($lastKode, '/'));
            $noUrut++;
        } else {
            $noUrut = 1; // Start from 1 if no records found
        }

        // Return the formatted disposal number
        return sprintf('%03d', $noUrut) . '/' . $prefix; // XXX is padded to 3 digits
    }

    public function confirmSuratPerintah($id)
    {
        // Find the specific disposal asset by its ID
        $disposalAsset = DisposalAsset::find($id);

        // Check if the disposal asset exists
        if (!$disposalAsset) {
            return redirect()->route('pelepasan.asset.index')->with('error', 'Disposal asset not found.');
        }

        // Prepare the update data
        $data = [
            'state' => 8, // Surat Perintah released
        ];

        HistoryDisposalAsset::create([
            'disposal_id'           => $disposalAsset->id,
            'last_state'            => $disposalAsset->state,
            'subject'               => 'Surat Perintah has been Released',
            'created_date'          => now(),
            'updated_at'            => now(),
            'user_id'               => auth()->user()->id,
        ]);


        // Update the disposal asset
        $disposalAsset->update($data);

        // Redirect back to the index page with a success message
        return redirect()->route('pelepasan.asset.index')->with('success', 'Disposal asset has been updated.');
    }

    public function confirmBeritaAcara($id)
    {
        // Find the specific disposal asset by its ID
        $disposalAsset = DisposalAsset::find($id);

        // Check if the disposal asset exists
        if (!$disposalAsset) {
            return redirect()->route('pelepasan.asset.index')->with('error', 'Disposal asset not found.');
        }

        // Prepare the update data
        $data = [
            'state' => 9, // Disposal Complete
        ];

        HistoryDisposalAsset::create([
            'disposal_id'           => $disposalAsset->id,
            'last_state'            => $disposalAsset->state,
            'subject'               => 'Disposal Asset is done',
            'created_date'          => now(),
            'updated_at'            => now(),
            'user_id'               => auth()->user()->id,
        ]);


        // Update the disposal asset
        $disposalAsset->update($data);

        // Redirect back to the index page with a success message
        return redirect()->route('pelepasan.asset.index')->with('success', 'Disposal asset has been updated.');
    }

    public function printBeritaAcaraSold($id)
    {
        $disposalAssetDetail = DisposalAssetDetail::where('disposal_asset_details.id', $id)
            ->leftJoin('disposal_assets', 'disposal_asset_details.disposal_id', '=', 'disposal_assets.id')
            ->leftJoin('master_employees', DB::raw('CAST(disposal_assets.created_by AS VARCHAR)'), '=', 'master_employees.nik_karyawan') // Cast created_by to VARCHAR
            ->leftJoin('fix_assets_master', 'disposal_asset_details.asset_id', '=', 'fix_assets_master.id') // Cast created_by to VARCHAR
            ->get();

        $userFinancialControl = MasterEmployee::where('department_hris_id', 19)->first();

        $beritaAcaraSoldNumber = $this->generateBeritaAcaraSoldNumber();

        $data = [
            "disposal_detail"       => $disposalAssetDetail,
            "financial_control"     => $userFinancialControl,
            "berita_acara_number"   => $beritaAcaraSoldNumber
        ];

        $pdf = PDF::loadView('backend.asset_management.pelepasan_asset_pdf.show_berita_acara_sold', $data)
            ->setPaper('a4', 'portrait');

        // Return the generated PDF for download or display in browser
        return $pdf->stream('berita_acara_penjualan.pdf');
    }

    function generateBeritaAcaraSoldNumber()
    {
        $table = "disposal_assets"; // Use plural form as per Laravel convention
        $field = "disposal_no";
        $today = date('Y');
        $month = date('m'); // Get the current month

        // Construct the prefix
        $prefix = 'BA-JL/KBM/' . $month . '/' . $today;

        // Execute raw SQL query to retrieve the last record's disposal_no from the database
        $result = DB::table($table)
            ->select($field)
            ->where($field, 'LIKE', '%' . $prefix)
            ->orderBy($field, 'DESC')
            ->first();

        if ($result) {
            $lastKode = $result->$field;
            // Extract the number before the prefix to get the order number
            $noUrut = (int) substr($lastKode, 0, strpos($lastKode, '/'));
            $noUrut++;
        } else {
            $noUrut = 1; // Start from 1 if no records found
        }

        // Return the formatted disposal number
        return sprintf('%03d', $noUrut) . '/' . $prefix; // XXX is padded to 3 digits
    }

    public function printBeritaAcaraDestroy($id)
    {
        $disposalAssetDetail = DisposalAssetDetail::where('disposal_asset_details.id', $id)
            ->leftJoin('disposal_assets', 'disposal_asset_details.disposal_id', '=', 'disposal_assets.id')
            ->leftJoin('master_employees', DB::raw('CAST(disposal_assets.created_by AS VARCHAR)'), '=', 'master_employees.nik_karyawan') // Cast created_by to VARCHAR
            ->leftJoin('fix_assets_master', 'disposal_asset_details.asset_id', '=', 'fix_assets_master.id') // Left join with fix_assets_master
            ->get();

        $userFinancialControl = MasterEmployee::where('department_hris_id', 19)->first();

        // Generate the Surat Perintah Sold number
        $beritaAcaraDestroyNumber = $this->generateBeritaAcaraDestroyNumber();

        $data = [
            "disposal_detail"       => $disposalAssetDetail,
            "financial_control"     => $userFinancialControl,
            "berita_acara_number"   => $beritaAcaraDestroyNumber
        ];

        $pdf = PDF::loadView('backend.asset_management.pelepasan_asset_pdf.show_berita_acara_destroy', $data)
            ->setPaper('a4', 'portrait');

        // Return the generated PDF for download or display in browser
        return $pdf->stream('berita_acara_pemusnahan.pdf');
    }

    function generateBeritaAcaraDestroyNumber()
    {
        $table = "disposal_assets"; // Use plural form as per Laravel convention
        $field = "disposal_no";
        $today = date('Y');
        $month = date('m'); // Get the current month

        // Construct the prefix
        $prefix = 'BA-MS/KBM/' . $month . '/' . $today;

        // Execute raw SQL query to retrieve the last record's disposal_no from the database
        $result = DB::table($table)
            ->select($field)
            ->where($field, 'LIKE', '%' . $prefix)
            ->orderBy($field, 'DESC')
            ->first();

        if ($result) {
            $lastKode = $result->$field;
            // Extract the number before the prefix to get the order number
            $noUrut = (int) substr($lastKode, 0, strpos($lastKode, '/'));
            $noUrut++;
        } else {
            $noUrut = 1; // Start from 1 if no records found
        }

        // Return the formatted disposal number
        return sprintf('%03d', $noUrut) . '/' . $prefix; // XXX is padded to 3 digits
    }

    public function search_asset(Request $request)
    {
        if ($request->ajax()) {
            $params = strtoupper($request->input('params'));
            try {

                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $params = '%' . $params . '%'; // Adding wildcards to the search term
                $data_asset = FixAssetsMaster::where('asset_department_id', $employee->department_hris_id)
                    ->where('asset_status', 'available')
                    ->where(function ($query) use ($params) {
                        $query->whereRaw('LOWER(fix_asset_number) ILIKE ?', [$params])
                            ->orWhereRaw('LOWER(fix_asset_name) ILIKE ?', [$params])
                            ->orWhereRaw('LOWER(category_item_name) ILIKE ?', [$params]);
                    })
                    ->orderBy('fix_asset_name', 'ASC')
                    ->get();
                $asset_temp = DisposalAssetTemp::get()->pluck('asset_id')->toArray();

                $arr_result = array();
                foreach ($data_asset as $row) {
                    if (!in_array($row['id'], $asset_temp)) {
                        $arr_result[] = array(
                            'action'                => '<button class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" data-id="' . $row['id'] . '" data-item_name="' . $row['fix_asset_name'] . '"></button>',
                            'id'                    => $row['id'],
                            'asset_number'          => $row['fix_asset_number'],
                            'asset_name'            => $row['fix_asset_name'],
                            'category_item'         => $row['category_item_name'],
                            'asset_status'          => '<span class="badge badge-pill badge-success">' . $row['asset_status'] . '</span>',
                            // 'min_max_stock'   	=> $row['min_stock'] . ' / ' . $row['max_stock'],
                        );
                    }
                }
                // dd($arr_result);

                echo json_encode($arr_result);
            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error search item: ' . $th->getMessage()], 500);
            }
        }
    }
}
