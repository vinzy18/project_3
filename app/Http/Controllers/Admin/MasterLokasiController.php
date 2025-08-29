<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\Lokasi;
use App\Models\DynamicRoute;
use Spatie\Permission\Models\Permission;

class MasterLokasiController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_mdc_master_lokasi'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:mdc_master_lokasi_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:mdc_master_lokasi_show'], ['only' => ['show']]);
        $this->middleware(['permission:mdc_master_lokasi_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:mdc_master_lokasi_destroy'], ['only' => ['destroy']]);
    }

    public function index()
    {
        $data = [
            "title" => "Master Location",
        ];
        return view('backend.master_lokasi.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Lokasi::orderBy('created_at', 'asc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('created_at', function ($row) {
                        if ($row->created_at) {
                            return Carbon::parse($row->created_at)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i');
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('mdc.master.location.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('mdc_master_lokasi_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('mdc.master.location.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('mdc_master_lokasi_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('mdc.master.location.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('mdc_master_lokasi_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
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

    public function create()
    {
        $data = [
            "title" => "Create Location",
        ];
        return view('backend.master_lokasi.create', compact('data'));
    }

    public function store(Request $request) {
        try {
            $this->validate($request, [
                'name' => 'required',
            ]);
            
            $maxId = Lokasi::max('id');
            DB::statement("SELECT setval('lokasi_id_seq', ($maxId))");
            Lokasi::create(['name' => $request->input('name')]);

            return redirect()->route('mdc.master.location.index')
                        ->with('success','Location created successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.location.index')
                    ->with('error','Error Create Location: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        $lokasi = Lokasi::find($id);
        $data = [
            "title" => "Master Location",
            "lokasi" =>  $lokasi,
        ];
        return view('backend.master_lokasi.show', compact('data'));
    }
    
    public function edit($id)
    {
        $data = [
            "title" => "Edit lokasi",
            "lokasi" => Lokasi::find($id),
        ];
        return view('backend.master_lokasi.edit', compact('data'));
    }

    public function update(Request $request, $id) {
        try {
            $this->validate($request, [
                'name' => 'required',
            ]);
            
            $lokasi = Lokasi::find($id);
            $lokasi->name = $request->input('name');
            $lokasi->save();
    
            return redirect()->route('mdc.master.location.index')
                        ->with('success','Location updated successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.location.index')
                    ->with('error','Error Update Location: '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::table("lokasi")->where('id', $id)->delete();
            return redirect()->route('mdc.master.location.index')
                    ->with('success', 'Location deleted successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.location.index')
                    ->with('error','Error Delete Location: '.$e->getMessage());
        }
    }
}