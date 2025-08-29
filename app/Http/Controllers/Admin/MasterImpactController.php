<?php

namespace App\Http\Controllers\Admin;

use App\Models\MasterImpact;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\User;

class MasterImpactController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_impact'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:impact_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:impact_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:impact_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Impact",
        ];
        return view('backend.qhse.mastering.impact.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterImpact::orderBy('id', 'desc')->get();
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
                            <form id="deleteForm' .$row->id. '" action="' . route('master.impact.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('impact_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.impact.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('impact_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.impact.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('impact_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'impact'])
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
            "title" => "Impact",
                        "user" => $user[0],

        ];
        return view('backend.qhse.mastering.impact.create', compact('data'));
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
        // $maxId = MasterImpact::max('id');
        // DB::statement("SELECT setval('master_impacts_id_seq', ($maxId))");

        $menu = MasterImpact::create($input);

        return redirect()->route('master.impact.index')
        ->with('success','Impact created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $impact = MasterImpact::find($id);
        $data = [
            "title" => "Impact",
        ];

        return view('backend.qhse.mastering.impact.show', compact('impact', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "Impact",
            "user" => $user[0]
        ];
        $impact = MasterImpact::find($id);
        return view('backend.qhse.mastering.impact.edit', compact('data', 'impact'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $impact = MasterImpact::find($id);
        $impact->update($input);

        return redirect()->route('master.impact.index')
                        ->with('success','Impact update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterImpact::where('id', $id)->delete();
        return redirect()->route('master.impact.index')
            ->with('success', 'Impact deleted successfully');
    }
}
