<?php

namespace App\Http\Controllers\Admin;

use App\Models\MasterTipePelaporan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Http\Requests\UpdateMasterTipePelaporanRequest;
use App\Models\User;

class MasterTipePelaporanController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_tipe_pelaporan'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:tipe_pelaporan_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:tipe_pelaporan_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:tipe_pelaporan_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Tipe Pelaporan",
        ];
        return view('backend.qhse.mastering.tipe_pelaporan.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterTipePelaporan::orderBy('id', 'desc')->get();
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
                            <form id="deleteForm' .$row->id. '" action="' . route('master.tipe.pelaporan.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('tipe_pelaporan_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.tipe.pelaporan.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('tipe_pelaporan_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.tipe.pelaporan.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('tipe_pelaporan_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'tipe_pelaporan'])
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
            "title" => "Tipe Pelaporan",
            "user" => $user[0],

        ];
        return view('backend.qhse.mastering.tipe_pelaporan.create', compact('data'));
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
        // $maxId = MasterTipePelaporan::max('id');
        // DB::statement("SELECT setval('master_tipe_pelaporans_id_seq', ($maxId))");

        $menu = MasterTipePelaporan::create($input);

        return redirect()->route('master.tipe.pelaporan.index')
        ->with('success','Menu created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $tipe_pelaporan = MasterTipePelaporan::find($id);
        $data = [
            "title" => "Tipe Pelaporan",
        ];

        return view('backend.qhse.mastering.tipe_pelaporan.show', compact('tipe_pelaporan', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "Tipe Pelaporan",
            "user" => $user[0]
        ];
        $tipe_pelaporan = MasterTipePelaporan::find($id);
        return view('backend.qhse.mastering.tipe_pelaporan.edit', compact('data', 'tipe_pelaporan'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $tipe_pelaporan = MasterTipePelaporan::find($id);
        $tipe_pelaporan->update($input);

        return redirect()->route('master.tipe.pelaporan.index')
                        ->with('success','Tipe Pelaporan update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterTipePelaporan::where('id', $id)->delete();
        return redirect()->route('master.tipe.pelaporan.index')
            ->with('success', 'Tipe Pelaporan deleted successfully');
    }
}
