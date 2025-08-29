<?php

namespace App\Http\Controllers\Admin;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Exceptions\RoleAlreadyExists;

class RoleController extends Controller
{

    function __construct()
    {
        $this->middleware(['permission:access_roles'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:roles_show'], ['only' => ['show']]);
        $this->middleware(['permission:roles_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:roles_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:roles_destroy'], ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $data = [
            "title" => "Manage Roles",
        ];
        return view('backend.roles.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Role::all();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('permission_count', function ($role) {
                        return $role->permissions()->count();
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
                            <form id="deleteForm' .$row->id. '" action="' . route('roles.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('roles_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('roles.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('roles_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('roles.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('roles_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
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
            "title" => "Manage Roles",
            "permission" => Permission::get(),
        ];
        return view('backend.roles.create', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $this->validate($request, [
                'name' => 'required|unique:roles,name',
                'permission' => 'required',
            ]);

            $maxId = Role::max('id');
            DB::statement("SELECT setval('roles_id_seq', ($maxId))");
            $role = Role::create([
                'name' => $request->input('name'),
                'guard_name' => 'web',
            ]);
            $role->syncPermissions($request->input('permission'));

            return redirect()->route('roles.index')
                ->with('success', 'Role created successfully');
        } catch (RoleAlreadyExists $e) {
            // Handle the PermissionAlreadyExists exception
            // Display an alert error to the user
            return redirect()->back()->with('error', 'A role with the same name already exists.');
        }
    }

    public function show($id)
    {
        $data = [
            "title" => "Manage Roles",
        ];
        $role = Role::find($id);
        $rolePermissions = Permission::join("role_has_permissions", "role_has_permissions.permission_id", "=", "permissions.id")
            ->where("role_has_permissions.role_id", $id)
            ->get();

        return view('backend.roles.show', compact('role', 'rolePermissions', 'data'));
    }

    public function edit($id)
    {
        $data = [
            "title" => "Manage Roles",
        ];
        $role = Role::find($id);
        $permission = Permission::get();
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id", $id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();

        return view('backend.roles.edit', compact('role', 'permission', 'rolePermissions', 'data'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required',
        ]);

        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();

        $role->syncPermissions($request->input('permission'));

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully');
    }

    public function destroy($id)
    {
        DB::table("roles")->where('id', $id)->delete();
        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully');
    }
}