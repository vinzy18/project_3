<?php

namespace App\Http\Controllers\Admin;

use App\Models\MasterHseCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\User;

class MasterHseCategoryController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_hse_category'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:hse_category_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:hse_category_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:hse_category_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "HSE Category",
        ];
        return view('backend.qhse.mastering.hse_category.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterHseCategory::orderBy('id', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('name', function ($row) {
                        return $row->name;
                    })
                    ->addColumn('created_by', function ($row) {
                        return $row->created_by;
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('master.hse.category.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('hse_category_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.hse.category.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('hse_category_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.hse.category.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('hse_category_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'hse_category'])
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
            "title" => "HSE Category",
            "user" => $user[0],
        ];
        return view('backend.qhse.mastering.hse_category.create', compact('data'));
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
        // $maxId = MasterHseCategory::max('id');
        // DB::statement("SELECT setval('master_hse_categorys_id_seq', ($maxId))");

        $menu = MasterHseCategory::create($input);

        return redirect()->route('master.hse.category.index')
        ->with('success','Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $hse_category = MasterHseCategory::find($id);
        $data = [
            "title" => "HSE Category",
        ];

        return view('backend.qhse.mastering.hse_category.show', compact('hse_category', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "HSE Category",
            "user" => $user[0],
        ];
        $hse_category = MasterHseCategory::find($id);
        return view('backend.qhse.mastering.hse_category.edit', compact('data', 'hse_category'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $hse_category = MasterHseCategory::find($id);
        $hse_category->update($input);

        return redirect()->route('master.hse.category.index')
                        ->with('success','Category update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterHseCategory::where('id', $id)->delete();
        return redirect()->route('master.hse.category.index')
            ->with('success', 'HSE Category deleted successfully');
    }
}
