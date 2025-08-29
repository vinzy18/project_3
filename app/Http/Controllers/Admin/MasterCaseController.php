<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\CaseModel;
use App\Models\Category;

class MasterCaseController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_mdc_master_case'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:mdc_master_case_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:mdc_master_case_show'], ['only' => ['show']]);
        $this->middleware(['permission:mdc_master_case_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:mdc_master_case_destroy'], ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $data = [
            "title" => "Master Case",
        ];
        return view('backend.master_case.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = CaseModel::orderBy('created_at', 'asc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('category_id', function ($row) {
                        if (!empty($row->category_id)) {
                            $category = Category::where('id', $row->category_id)->first()->name;
                            return $category;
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
                            <form id="deleteForm' .$row->id. '" action="' . route('mdc.master.case.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('mdc_master_case_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('mdc.master.case.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('mdc_master_case_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('mdc.master.case.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('mdc_master_case_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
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

    public function create()
    {
        $data = [
            "title" => "Create Case",
            "category" => Category::get(),
        ];
        return view('backend.master_case.create', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $this->validate($request, [
                'name' => 'required|unique:case,name',
                'category_id' => 'required',
            ]);

            $maxId = CaseModel::max('id');
            DB::statement("SELECT setval('case_id_seq', ($maxId))");
            CaseModel::create([
                'name' => $request->input('name'),
                'category_id' => $request->input('category_id'),
            ]);

            return redirect()->route('mdc.master.case.index')
                        ->with('success','Case created successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.case.index')
                    ->with('error','Error Create Case: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        $case = CaseModel::find($id);
        $data = [
            "title" => "Create Case",
            "case" => $case,
            "category" => Category::where('id', $case->category_id)->first()->name,
        ];

        return view('backend.master_case.show', compact('data'));
    }

    public function edit($id)
    {
        $case = CaseModel::find($id);
        $data = [
            "title" => "Create Case",
            "case" => $case,
            "category" => Category::all(),
        ];

        return view('backend.master_case.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        try {
            $this->validate($request, [
                'name' => 'required',
                'category_id' => 'required',
            ]);

            $role = CaseModel::find($id);
            $role->name = $request->input('name');
            $role->category_id = $request->input('category_id');
            $role->save();

            return redirect()->route('mdc.master.case.index')
                        ->with('success','Case updated successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.case.index')
                    ->with('error','Error Update Case: '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::table("case")->where('id', $id)->delete();
            return redirect()->route('mdc.master.case.index')
                    ->with('success', 'Case deleted successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.case.index')
                    ->with('error','Error Delete Case: '.$e->getMessage());
        }
    }
}