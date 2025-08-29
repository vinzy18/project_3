<?php

namespace App\Http\Controllers\Admin;

use App\Models\MasterRiskLevel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\User;

class MasterRiskLevelController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_risk_level'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:risk_level_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:risk_level_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:risk_level_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Risk Level",
        ];
        return view('backend.qhse.mastering.risk_level.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterRiskLevel::orderBy('id', 'desc')->get();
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
                            <form id="deleteForm' .$row->id. '" action="' . route('master.risk.level.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('risk_level_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.risk.level.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('risk_level_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.risk.level.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('risk_level_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'risk_level'])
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
            "title" => "Risk Level",
                        "user" => $user[0],

        ];
        return view('backend.qhse.mastering.risk_level.create', compact('data'));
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
        // $maxId = MasterRiskLevel::max('id');
        // DB::statement("SELECT setval('master_risk_levels_id_seq', ($maxId))");

        $menu = MasterRiskLevel::create($input);

        return redirect()->route('master.risk.level.index')
        ->with('success','Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $risk_level = MasterRiskLevel::find($id);
        $data = [
            "title" => "Risk Level",
        ];

        return view('backend.qhse.mastering.risk_level.show', compact('risk_level', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "Risk Level",
            "user" => $user[0]
        ];
        $risk_level = MasterRiskLevel::find($id);
        return view('backend.qhse.mastering.risk_level.edit', compact('data', 'risk_level'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $risk_level = MasterRiskLevel::find($id);
        $risk_level->update($input);

        return redirect()->route('master.risk.level.index')
                        ->with('success','Category update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterRiskLevel::where('id', $id)->delete();
        return redirect()->route('master.risk.level.index')
            ->with('success', 'Risk Level deleted successfully');
    }
}
