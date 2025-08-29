<?php

namespace App\Http\Controllers\Admin;

use App\Models\MasterProbability;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\User;

class MasterProbabilityController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_probability'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:probability_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:probability_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:probability_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Probability",
        ];
        return view('backend.qhse.mastering.probability.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterProbability::orderBy('id', 'desc')->get();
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
                            <form id="deleteForm' .$row->id. '" action="' . route('master.probability.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('probability_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.probability.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('probability_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.probability.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('probability_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'probability'])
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
            "title" => "Probability",
            "user" => $user[0],

        ];
        return view('backend.qhse.mastering.probability.create', compact('data'));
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
        // $maxId = MasterProbability::max('id');
        // DB::statement("SELECT setval('master_probabilitys_id_seq', ($maxId))");

        $menu = MasterProbability::create($input);

        return redirect()->route('master.probability.index')
        ->with('success','Probability created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $probability = MasterProbability::find($id);
        $data = [
            "title" => "Probability",
        ];

        return view('backend.qhse.mastering.probability.show', compact('probability', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "Probability",
            "user" => $user[0]
        ];
        $probability = MasterProbability::find($id);
        return view('backend.qhse.mastering.probability.edit', compact('data', 'probability'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $probability = MasterProbability::find($id);
        $probability->update($input);

        return redirect()->route('master.probability.index')
                        ->with('success','Probability update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterProbability::where('id', $id)->delete();
        return redirect()->route('master.probability.index')
            ->with('success', 'Probability deleted successfully');
    }
}
