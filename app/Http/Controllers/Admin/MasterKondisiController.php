<?php

namespace App\Http\Controllers\Admin;

use App\Models\MasterKondisi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\User;

class MasterKondisiController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_kondisi'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:kondisi_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:kondisi_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:kondisi_destroy'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "HSE Kondisi",
        ];
        return view('backend.qhse.mastering.kondisi.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterKondisi::orderBy('id', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('name', function ($row) {
                        return $row->kondisi;
                    })
                    ->addColumn('created_by', function ($row) {
                        return $row->created_by;
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('master.kondisi.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('kondisi_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.kondisi.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('kondisi_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.kondisi.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('kondisi_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'kondisi'])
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
            "title" => "HSE Kondisi",
            "user" => $user[0],

        ];
        return view('backend.qhse.mastering.kondisi.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'kondisi' => 'required',
        ]);


        $input = $request->all();
        // $maxId = MasterKondisi::max('id');
        // DB::statement("SELECT setval('master_kondisis_id_seq', ($maxId))");

        $menu = MasterKondisi::create($input);

        return redirect()->route('master.kondisi.index')
        ->with('success','Menu created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $kondisi = MasterKondisi::find($id);
        $data = [
            "title" => "HSE Kondisi",
        ];

        return view('backend.qhse.mastering.kondisi.show', compact('kondisi', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "HSE Kondisi",
            "user" => $user[0]
        ];
        $kondisi = MasterKondisi::find($id);
        return view('backend.qhse.mastering.kondisi.edit', compact('data', 'kondisi'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $input = $request->all();
        $kondisi = MasterKondisi::find($id);
        $kondisi->update($input);

        return redirect()->route('master.kondisi.index')
                        ->with('success','Kondisi update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterKondisi::where('id', $id)->delete();
        return redirect()->route('master.kondisi.index')
            ->with('success', 'HSE Kondisi deleted successfully');
    }
}
