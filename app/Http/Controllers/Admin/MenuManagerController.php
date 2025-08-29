<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\MenuManager;
use App\Models\DynamicRoute;
use Spatie\Permission\Models\Permission;

class MenuManagerController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_menu_management'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:menu_management_show'], ['only' => ['show']]);
        $this->middleware(['permission:menu_management_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:menu_management_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:menu_management_destroy'], ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $data = [
            "title" => "Menu Manager",
        ];
        return view('backend.menu_manager.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MenuManager::orderBy('menu_id', 'asc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('nama_menu', function ($row) {
                        if ($row->tipe_menu == 'HEAD') {
                            $nama_menu = $row->name;
                        } else if ($row->tipe_menu == 'SUBMENU'){
                            $nama_menu = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;". $row->name;
                        } else if ($row->tipe_menu == 'SUBMENU2'){
                            $nama_menu = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;". $row->name;
                        } else {
                            $nama_menu = NULL;
                        }
                        return $nama_menu;
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('menu.manager.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('menu_management_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('menu.manager.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('menu_management_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('menu.manager.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('menu_management_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'nama_menu'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function show($id)
    {
        $menu = MenuManager::find($id);
        $parent_menu = NULL;
        if ($menu->tipe_menu == 'SUBMENU' || $menu->tipe_menu == 'SUBMENU2') {
            $parent_menu = MenuManager::find($menu->parent_menu_id);
        }

        $data = [
            "title" => "Menu Manager",
            "menu" =>  $menu,
            "parent_menu" =>  $parent_menu,
            "permissions" => Permission::find($menu->permission_id),
        ];
        return view('backend.menu_manager.show', compact('data'));
    }

    public function create()
    {
        $data = [
            "title" => "Menu Manager",
            "permissions" => Permission::where('name', 'ilike', 'can\_%')->orWhere('name', 'ilike', 'access\_%')->get(),
            "menu" => DynamicRoute::all(),
        ];
        return view('backend.menu_manager.create', compact('data'));
    }
    
    function store(Request $request) {
        $this->validate($request, [
            'name' => 'required',
            'tipe_menu' => 'required',
            'menu_id' => 'required',
            'permission_id' => 'required'
        ]);
        
        $input = $request->all();
        $maxId = MenuManager::max('id');
        DB::statement("SELECT setval('menu_managers_id_seq', ($maxId))");
        
        $menu = MenuManager::create($input);
        
        return redirect()->route('menu.manager.index')
        ->with('success','Menu created successfully');
    }
    
    public function edit($id)
    {
        $data = [
            "title" => "Menu Manager",
            "menu" => DynamicRoute::all(),
            "permissions" => Permission::where('name', 'ilike', 'can\_%')->orWhere('name', 'ilike', 'access\_%')->get()
        ];
        $menu = MenuManager::find($id);
        return view('backend.menu_manager.edit', compact('data', 'menu'));
    }

    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
            'tipe_menu' => 'required',
            'menu_id' => 'required',
            'permission_id' => 'required'
        ]);
        
        $input = $request->all();
        $menu = MenuManager::find($id);
        $menu->update($input);

        return redirect()->route('menu.manager.index')
                        ->with('success','Menu updated successfully');
    }

    public function destroy($id)
    {
        DB::table("menu_managers")->where('id', $id)->delete();
        return redirect()->route('menu.manager.index')
            ->with('success', 'Menu deleted successfully');
    }

    function getParentMenu(Request $request) 
    {
        $tipe_menu = $request->input('tipe_menu');

        if ($tipe_menu == 'SUBMENU') {
            $parent_menu = MenuManager::where('tipe_menu', 'HEAD')->orderBy('menu_id', 'ASC')->get();
        } else if ($tipe_menu == 'SUBMENU2') {
            $parent_menu = MenuManager::where('tipe_menu', 'SUBMENU')->orderBy('menu_id', 'ASC')->get();
        }

        $data = [
            "parent_menu" => $parent_menu,
        ];
        echo json_encode($data);
    }

    public function getLastMenuID(Request $request)
    {
        $menu = MenuManager::where('parent_menu_id', $request->input('parent_menu_id'))->orWhere('id', $request->input('parent_menu_id'))->orderBy('menu_id', 'DESC')->first();
        
        echo json_encode($menu->menu_id);
    }
}