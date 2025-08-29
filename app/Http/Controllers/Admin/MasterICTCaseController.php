<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ICTCategory;
use App\Models\ICTSubcategory;
use Illuminate\Http\Request;
use App\Models\ICTCases;
use App\Models\User;
use DataTables;

class MasterICTCaseController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ict_case_master'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:access_ict_case_master_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:access_ict_case_master_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:access_ict_case_master_delete'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Case",
        ];
        return view('backend.master_ict_case.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = ICTCases::orderBy('id', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('category_id', function ($row) {
                        return ICTCategory::where('id',$row->category_id)->first()->name;
                    })
                    ->addColumn('subcategory_id', function ($row) {
                        return ICTSubcategory::where('id', $row->subcategory_id)->first()->name;
                    })
                    ->addColumn('name', function ($row) {
                        return $row->name;
                    })
                    ->addColumn('active', function ($row) {
                        if($row->active == true){
                            return 'Active';
                        } else {
                            return 'Disabled';
                        }
                    })
                    ->addColumn('created_by', function ($row) {
                        return $row->created_by;
                    })
                    ->addColumn('action', function ($row) {
                        $statusClass = $row->active ? 'btn-success' : 'btn-danger';
                        $statusText = $row->active ? 'Disable' : 'Enable';
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('ict.case.master.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('access_ict_case_master_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.case.master.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_case_master_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('ict.case.master.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_case_master_edit') ? '<a class="btn ' . $statusClass . ' btn-xs btn-square toggle-status" data-id="' . $row->id . '" href="javascript:void(0);">' . $statusText . '</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_case_master_delete') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action'])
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

        $data = [
            "title" => "Case",
            "user" => $user[0],
            "category" => ICTCategory::all(),
            "subcategory" => ICTSubcategory::all(),

        ];
        return view('backend.master_ict_case.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
            'subcategory_id' => 'required',
        ]);


        $input = $request->all();
        // $maxId = ICTCases::max('id');
        // DB::statement("SELECT setval('master_cases_id_seq', ($maxId))");

        $menu = ICTCases::create($input);

        return redirect()->route('ict.case.master.index')
        ->with('success','Case created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $case = ICTCases::find($id);
        $category = ICTCategory::where('id', $case->category_id)->first();
        $subcategory = ICTSubcategory::where('id', $case->subcategory_id)->first();
        $data = [
            "title" => "Case",
        ];

        return view('backend.master_ict_case.show', compact('case','category','subcategory', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();
        $case = ICTCases::find($id);
        $category = ICTCategory::where('id', $case->category_id)->first();
        $subcategory = ICTSubcategory::where('id', $case->subcategory_id)->first();

        $data = [
            "title" => "Case",
            "user" => $user[0],
            "category" => ICTCategory::all(),
            "subcategory" => ICTSubcategory::all(),
        ];
        $case = ICTCases::find($id);
        return view('backend.master_ict_case.edit', compact('data', 'case', 'category', 'subcategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
            'subcategory_id' => 'required',
        ]);

        $input = $request->all();
        $case = ICTCases::find($id);
        $case->update($input);

        return redirect()->route('ict.case.master.index')
                        ->with('success','Case update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        ICTCases::where('id', $id)->delete();
        return redirect()->route('ict.case.master.index')
            ->with('success', 'Case deleted successfully');
    }
    public function toggleactive($id)
    {
        $item = ICTCases::findOrFail($id);
        $item->active = !$item->active; // Toggle the active status
        $item->save();

        return response()->json([
            'success' => true,
            'new_status' => $item->active
        ]);
    }
}
