<?php

namespace App\Http\Controllers\Admin;

use App\Models\MasterQualityCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\User;

class MasterQualityCategoryController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_quality_category'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:quality_category_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:quality_category_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:quality_category_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Quality Category",
        ];
        return view('backend.qhse.mastering.quality_category.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterQualityCategory::orderBy('id', 'desc')->get();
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
                            <form id="deleteForm' .$row->id. '" action="' . route('master.quality.category.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('quality_category_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.quality.category.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('quality_category_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.quality.category.edit', $row->id) . '"> Edit</a>' : '') . '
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

        $data = [
            "title" => "Quality Category",
                        "user" => $user[0],

        ];
        return view('backend.qhse.mastering.quality_category.create', compact('data'));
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
        // $maxId = MasterQualityCategory::max('id');
        // DB::statement("SELECT setval('master_quality_categorys_id_seq', ($maxId))");

        $menu = MasterQualityCategory::create($input);

        return redirect()->route('master.quality.category.index')
        ->with('success','Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $quality_category = MasterQualityCategory::find($id);
        $data = [
            "title" => "Quality Category",
        ];

        return view('backend.qhse.mastering.quality_category.show', compact('quality_category', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "Quality Category",
            "user" => $user[0]
        ];
        $quality_category = MasterQualityCategory::find($id);
        return view('backend.qhse.mastering.quality_category.edit', compact('data', 'quality_category'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $quality_category = MasterQualityCategory::find($id);
        $quality_category->update($input);

        return redirect()->route('master.quality.category.index')
                        ->with('success','Category update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterQualityCategory::where('id', $id)->delete();
        return redirect()->route('master.quality.category.index')
            ->with('success', 'Quality Category deleted successfully');
    }
}
