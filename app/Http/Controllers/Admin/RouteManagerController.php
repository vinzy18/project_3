<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\DynamicRoute;
use Spatie\Permission\Models\Permission;

class RouteManagerController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_route_manager'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:route_manager_show'], ['only' => ['show']]);
        $this->middleware(['permission:route_manager_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:route_manager_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:route_manager_destroy'], ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $data = [
            "title" => "Route Manager",
        ];
        return view('backend.route_manager.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = DynamicRoute::orderBy('id', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('method_label', function ($row) {
                        if ($row->method == 'get') {
                            return '<label class="label label-success text-white">' .$row->method. '</label>';
                        } else if ($row->method == 'post') {
                            return '<label class="label label-warning text-white">' .$row->method. '</label>';

                        } else if ($row->method == 'put') {
                            return '<label class="label label-primary text-white">' .$row->method. '</label>';
                        } else if ($row->method == 'patch') {
                            return '<label class="label label-info text-white">' .$row->method. '</label>';

                        } else if ($row->method == 'delete') {
                            return '<label class="label label-danger text-white">' .$row->method. '</label>';
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('route.manager.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('route_manager_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('route.manager.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('route_manager_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('route.manager.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('route_manager_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action' , 'method_label'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function show($id)
    {
        $route = DynamicRoute::find($id);
        $data = [
            "title" => "Route Manager",
            "route" =>  $route,
        ];
        return view('backend.route_manager.show', compact('data'));
    }

    public function create()
    {
        $data = [
            "title" => "Route Manager"
        ];
        return view('backend.route_manager.create', compact('data'));
    }

    function store(Request $request) {
        $this->validate($request, [
            'name' => 'required',
            'method' => 'required',
            'url' => 'required',
            'controller' => 'required',
            'action' => 'required'
        ]);
        
        $input = $request->all();
        $maxId = DynamicRoute::max('id');
        DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId))");

        $route = DynamicRoute::create($input);

        return redirect()->route('route.manager.index')
                        ->with('success','Route created successfully');
    }

    public function edit($id)
    {
        $data = [
            "title" => "Route Manager",
        ];
        $route = DynamicRoute::find($id);
        return view('backend.route_manager.edit', compact('data', 'route'));
    }

    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
            'method' => 'required',
            'url' => 'required',
            'controller' => 'required',
            'action' => 'required'
        ]);
        
        $input = $request->all();
        $menu = DynamicRoute::find($id);
        $menu->update($input);

        return redirect()->route('route.manager.index')
                        ->with('success','Route update successfully');
    }

    public function destroy($id)
    {
        DynamicRoute::where('id', $id)->delete();
        return redirect()->route('route.manager.index')
            ->with('success', 'Route deleted successfully');
    }
}