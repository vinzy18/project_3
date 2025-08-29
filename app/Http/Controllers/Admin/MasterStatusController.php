<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Datatables;
use Carbon\Carbon;

use App\Models\Status;
use App\Models\DynamicRoute;
use Spatie\Permission\Models\Permission;

class MasterStatusController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_master_status'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:master_status_show'], ['only' => ['show']]);
        $this->middleware(['permission:master_status_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:master_status_destroy'], ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $data = [
            "title" => "Master Status",
        ];
        return view('backend.master_status.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Status::orderBy('created_at', 'asc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('master.status.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('master_status_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.status.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('master_status_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('master.status.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('master_status_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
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

    public function show($id)
    {
        $status = Status::find($id);
        $data = [
            "title" => "Master Status",
            "status" =>  $status,
        ];
        return view('backend.master_status.show', compact('data'));
    }
    
    public function edit($id)
    {
        $data = [
            "title" => "Edit status",
            "status" => Status::all(),
        ];
        $status = Status::find($id);
        return view('backend.master_status.edit', compact('data'));
    }

    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
        ]);
        
        $input = $request->all();
        $status = Status::find($id);
        $status->update($input);

        return redirect()->route('master.status.index')
                        ->with('success','status updated successfully');
    }

    public function destroy($id)
    {
        DB::table("status")->where('id', $id)->delete();
        return redirect()->route('master.status.index')
            ->with('success', 'status deleted successfully');
    }
}
