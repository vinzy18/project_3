<?php

namespace App\Http\Controllers\Admin;

use App\Models\MasterQualitySpecific;
use App\Http\Controllers\Controller;
use App\Models\MasterQualityCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\User;

class MasterQualitySpecificController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_quality_specific'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:quality_specific_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:quality_specific_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:quality_specific_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Quality Specific",
        ];
        return view('backend.qhse.mastering.quality_specific.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterQualitySpecific::with('quality_category')
                                            ->orderBy('id', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('name', function ($row) {
                        return $row->name;
                    })
                    ->addColumn('quality_category', function ($row) {
                        return $row->quality_category->name;
                    })
                    ->addColumn('created_by', function ($row) {
                        return $row->created_by;
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('master.quality.specific.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('quality_specific_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.quality.specific.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('quality_specific_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.quality.specific.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('quality_specific_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'quality_specific'])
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
        $quality_category = MasterQualityCategory::get();

        $data = [
            "title" => "Quality Specific",
            "user" => $user[0],
        ];
        return view('backend.qhse.mastering.quality_specific.create', compact('data', 'quality_category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'quality_category_id' => 'required',
        ]);


        $input = $request->all();
        $maxId = MasterQualitySpecific::max('id');
        DB::statement("SELECT setval('master_quality_specifics_id_seq', ($maxId))");

        $menu = MasterQualitySpecific::create($input);

        return redirect()->route('master.quality.specific.index')
        ->with('success','Specific created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $quality_specific = MasterQualitySpecific::find($id);
        $quality_category = MasterQualityCategory::find($quality_specific->quality_category->id);
        $data = [
            "title" => "Quality Specific",
        ];

        return view('backend.qhse.mastering.quality_specific.show', compact('quality_specific', 'quality_category', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();
        $quality_category_list = MasterQualityCategory::get();

        $data = [
            "title" => "Quality Specific",
            "user" => $user[0]
        ];
        $quality_specific = MasterQualitySpecific::find($id);
        $quality_category = MasterQualityCategory::find($quality_specific->quality_category_id);
        return view('backend.qhse.mastering.quality_specific.edit', compact('data', 'quality_specific', 'quality_category', 'quality_category_list'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
            'quality_category_id' => 'required',
        ]);

        $input = $request->all();
        $quality_specific = MasterQualitySpecific::find($id);
        $quality_specific->update($input);

        return redirect()->route('master.quality.specific.index')
                        ->with('success','Specific update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterQualitySpecific::where('id', $id)->delete();
        return redirect()->route('master.quality.specific.index')
            ->with('success', 'Quality Specific deleted successfully');
    }
}
