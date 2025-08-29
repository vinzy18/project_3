<?php

namespace App\Http\Controllers\Admin\AssetManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetManagement\MasterFixAssetApproval;
use App\Models\HRIS\MasterEmployee;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;

class MasterFixAssetApprovalController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_quality_category'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:quality_category_create'], ['only' => ['create', 'store']]);
        // $this->middleware(['permission:quality_category_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:quality_category_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Fix Asset Approval Mastering",
        ];
        return view('backend.master_fix_asset_approval.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterFixAssetApproval::orderBy('id', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('type_approval', function ($row) {
                        return $row->type_approval;
                    })
                    ->addColumn('approval_level', function ($row) {
                        return $row->approval_level;
                    })
                    ->addColumn('approval_nik', function ($row) {
                        return $row->approval_nik;
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' . $row->id . '" action="' . route('master.fix.asset.approval.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete(' . $row->id . ')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('quality_category_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.fix.asset.approval.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('quality_category_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.fix.asset.approval.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('quality_category_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'quality_category'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $getEmployee = MasterEmployee::select(['id', 'hris_id', 'nama_karyawan', 'nik_karyawan'])
            ->where('status', 1)
            ->get();

        $data = [
            "title"             => "Fix Asset Master Approval",
            "user"              => $user[0],
            "list_employee"     => $getEmployee

        ];
        return view('backend.master_fix_asset_approval.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Retrieve the type of approval
        $typeApproval = $request->input('type_approval');

        // Retrieve all approval levels and employee NIKs from the request
        $approvalLevels = $request->input('approval_levels');
        $approvalNiks = $request->input('approval_niks');

        // Check if both arrays have the same length
        if (count($approvalLevels) !== count($approvalNiks)) {
            return redirect()->back()->with('error', 'Mismatch between approval levels and employee lists.');
        }

        // Save each approval level entry with the specified type of approval
        foreach ($approvalLevels as $index => $level) {
            $nik = $approvalNiks[$index];

            // Assuming you have a way to retrieve the employee name from the NIK, you might need to adjust this based on your application logic
            $employee = MasterEmployee::where('nik_karyawan', $nik)->first();

            if (!$employee) {
                continue; // Skip if the employee is not found
            }

            MasterFixAssetApproval::create([
                'type_approval' => $typeApproval,
                'approval_level' => $level, // Level 1, Level 2, etc.
                'approval_nik' => $nik, // NIK of the employee
                'name' => $employee->nama_karyawan, // Employee name
            ]);
        }

        return redirect()->route('master.fix.asset.approval.index')
            ->with('success', 'Master Approval created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $fixassetmaster = MasterFixAssetApproval::find($id);
        $data = [
            "title" => "Fix Asset Master Approval",
        ];

        return view('backend.master_fix_asset_approval.show', compact('fixassetmaster', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $getEmployee = MasterEmployee::select(['id', 'hris_id', 'nama_karyawan', 'nik_karyawan'])
            ->where('status', 1)
            ->get();

        $data = [
            "title" => "Fix Asset Master Approval",
            "user" => $user[0],
            "list_employee"     => $getEmployee
        ];

        $master_approval = MasterFixAssetApproval::find($id);
        // var_dump($master_approval);die;

        return view('backend.master_fix_asset_approval.edit', compact('data', 'master_approval'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Find the master approval record
        $master_approval = MasterFixAssetApproval::find($id);

        if ($master_approval) {
            // Update the record directly using save()
            $master_approval->fill($request->all());

            $master_approval->save();

            // Redirect with success message
            return redirect()->route('master.fix.asset.approval.index')
                ->with('success', 'Master Fix Asset Approval updated successfully.');
        } else {
            // Redirect with error if the record doesn't exist
            return redirect()->route('master.fix.asset.approval.index')
                ->with('error', 'Master Fix Asset Approval not found.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterFixAssetApproval::where('id', $id)->delete();
        return redirect()->route('master.fix.asset.approval.index')
            ->with('success', 'Fix Asset Master Approval Category deleted successfully');
    }
}
