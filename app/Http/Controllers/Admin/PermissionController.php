<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Exceptions\PermissionAlreadyExists;

class PermissionController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_permissions'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:permissions_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:permissions_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:permissions_destroy'], ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $data = [
            "title" => "Manage Permissions",
        ];
        return view('backend.permissions.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Permission::all();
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
                            <form id="deleteForm' .$row->id. '" action="' . route('permissions.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('permissions_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('permissions.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('permissions_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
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
            "title" => "Manage Permissions",
        ];
        return view('backend.permissions.create', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $this->validate($request, [
                'name' => 'required:unique:name',
            ]);

            $maxId = Permission::max('id');
            DB::statement("SELECT setval('permissions_id_seq', ($maxId))");
            $permission = Permission::create([
                'name' => $request->input('name'),
                'guard_name' => 'web',
            ]);

            // Find the role (e.g., "super admin")
            $role = Role::where('name', 'Super Admin')->first();

            // Attach the permission to the role
            if ($role) {
                $role->givePermissionTo($permission);
            }

            return redirect()->route('permissions.index')
                ->with('success', 'Permission created successfully');
        } catch (PermissionAlreadyExists $e) {
            // Handle the PermissionAlreadyExists exception
            // Display an alert error to the user
            return redirect()->back()->with('error', 'A permission with the same name already exists.');
        }
    }

    public function edit($id)
    {
        $data = [
            "title" => "Manage Permissions",
            "permission" => Permission::find($id),
        ];
        
        return view('backend.permissions.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $permission = Permission::find($id);
        $permission->name = $request->input('name');
        $permission->save();

        return redirect()->route('permissions.index')
            ->with('success', 'Permission updated successfully');
    }

    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        // Remove the permission from all roles
        $permission->roles()->detach();
        $permission->delete();
        return redirect()->route('permissions.index')
            ->with('success', 'Permission deleted successfully');
    }
}