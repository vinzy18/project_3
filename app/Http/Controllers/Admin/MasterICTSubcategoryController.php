<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ICTCategory;
use Illuminate\Http\Request;
use App\Models\ICTSubcategory;
use App\Models\User;
use DataTables;

class MasterICTSubcategoryController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ict_subcategory_master'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:access_ict_subcategory_master_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:access_ict_subcategory_master_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:access_ict_subcategory_master_delete'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Subcategory",
        ];
        return view('backend.master_ict_subcategory.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = ICTSubcategory::orderBy('id', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('category_id', function ($row) {
                        return ICTCategory::where('id', $row->category_id)->first()->name;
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
                            <form id="deleteForm' .$row->id. '" action="' . route('ict.subcategory.master.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('access_ict_subcategory_master_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.subcategory.master.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_subcategory_master_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('ict.subcategory.master.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_subcategory_master_edit') ? '<a class="btn ' . $statusClass . ' btn-xs btn-square toggle-status" data-id="' . $row->id . '" href="javascript:void(0);">' . $statusText . '</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_subcategory_master_delete') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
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
            "title" => "Subcategory",
            "user" => $user[0],
            "category" => ICTCategory::all(),

        ];
        return view('backend.master_ict_subcategory.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
        ]);


        $input = $request->all();
        // $maxId = ICTSubcategory::max('id');
        // DB::statement("SELECT setval('master_subcategorys_id_seq', ($maxId))");

        $menu = ICTSubcategory::create($input);

        return redirect()->route('ict.subcategory.master.index')
        ->with('success','Subcategory created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $subcategory = ICTSubcategory::find($id);
        $category = ICTCategory::where('id', $subcategory->category_id)->first();
        $data = [
            "title" => "Subcategory",
        ];

        return view('backend.master_ict_subcategory.show', compact('category', 'subcategory', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();
        $subcategory = ICTSubcategory::find($id);
        $category = ICTCategory::where('id', $subcategory->category_id)->first();

        $data = [
            "title" => "Subcategory",
            "user" => $user[0],
            "category" => ICTCategory::all(),
        ];
        $subcategory = ICTSubcategory::find($id);
        return view('backend.master_ict_subcategory.edit', compact('data', 'subcategory', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
        ]);

        $input = $request->all();
        $subcategory = ICTSubcategory::find($id);
        $subcategory->update($input);

        return redirect()->route('ict.subcategory.master.index')
                        ->with('success','Subcategory update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        ICTSubcategory::where('id', $id)->delete();
        return redirect()->route('ict.subcategory.master.index')
            ->with('success', 'Subcategory deleted successfully');
    }

    public function toggleactive($id)
    {
        $item = ICTSubcategory::findOrFail($id);
        $item->active = !$item->active; // Toggle the active status
        $item->save();

        return response()->json([
            'success' => true,
            'new_status' => $item->active
        ]);
    }
}
