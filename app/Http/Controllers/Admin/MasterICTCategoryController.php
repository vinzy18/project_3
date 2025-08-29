<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterRequestFormItemCategory;
use Illuminate\Http\Request;
use App\Models\ICTCategory;
use App\Models\User;
use DataTables;

class MasterICTCategoryController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ict_category_master'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:access_ict_category_master_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:access_ict_category_master_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:access_ict_category_master_delete'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "ICT Category",
        ];
        return view('backend.master_ict_category.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = ICTCategory::orderBy('id', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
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
                            <form id="deleteForm' .$row->id. '" action="' . route('ict.category.master.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('access_ict_category_master_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.category.master.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_category_master_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('ict.category.master.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_category_master_edit') ? '<a class="btn ' . $statusClass . ' btn-xs btn-square toggle-status" data-id="' . $row->id . '" href="javascript:void(0);">' . $statusText . '</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_category_master_delete') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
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
            "title" => "ICT Category",
            "user" => $user[0],

        ];
        return view('backend.master_ict_category.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);


        $input = $request->all();
        

        $category = ICTCategory::create($input);

        return redirect()->route('ict.category.master.index')
        ->with('success','Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $category = ICTCategory::find($id);
        $data = [
            "title" => "Category",
        ];

        return view('backend.master_ict_category.show', compact('category', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "category",
            "user" => $user[0]
        ];
        $category = ICTCategory::find($id);
        return view('backend.master_ict_category.edit', compact('data', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $category = ICTCategory::find($id);
        $category->update($input);

        return redirect()->route('ict.category.master.index')
                        ->with('success','Category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        ICTCategory::where('id', $id)->delete();
        return redirect()->route('ict.category.master.index')
            ->with('success', 'Category deleted successfully');
    }

    public function toggleactive($id)
    {
        $item = ICTCategory::findOrFail($id);
        $item->active = !$item->active; // Toggle the active status
        $item->save();

        return response()->json([
            'success' => true,
            'new_status' => $item->active
        ]);
    }
}
