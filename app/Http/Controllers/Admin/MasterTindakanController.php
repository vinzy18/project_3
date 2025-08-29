<?php

namespace App\Http\Controllers\Admin;

use App\Models\MasterTindakan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\User;

class MasterTindakanController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_tindakan'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:tindakan_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:tindakan_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:tindakan_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "HSE Tindakan",
        ];
        return view('backend.qhse.mastering.tindakan.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterTindakan::orderBy('id', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('name', function ($row) {
                        return $row->tindakan;
                    })
                    ->addColumn('created_by', function ($row) {
                        return $row->created_by;
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('master.tindakan.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('tindakan_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.tindakan.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('tindakan_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.tindakan.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('tindakan_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'tindakan'])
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
            "title" => "HSE Tindakan",
            "user" => $user[0],

        ];
        return view('backend.qhse.mastering.tindakan.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'tindakan' => 'required',
        ]);


        $input = $request->all();
        // $maxId = MasterTindakan::max('id');
        // DB::statement("SELECT setval('master_tindakans_id_seq', ($maxId))");

        $menu = MasterTindakan::create($input);

        return redirect()->route('master.tindakan.index')
        ->with('success','Tindakan created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $tindakan = MasterTindakan::find($id);
        $data = [
            "title" => "HSE Tindakan",
        ];

        return view('backend.qhse.mastering.tindakan.show', compact('tindakan', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "HSE Tindakan",
            "user" => $user[0]
        ];
        $tindakan = MasterTindakan::find($id);
        return view('backend.qhse.mastering.tindakan.edit', compact('data', 'tindakan'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $tindakan = MasterTindakan::find($id);
        $tindakan->update($input);

        return redirect()->route('master.tindakan.index')
                        ->with('success','Tindakan update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterTindakan::where('id', $id)->delete();
        return redirect()->route('master.tindakan.index')
            ->with('success', 'HSE Tindakan deleted successfully');
    }
}
