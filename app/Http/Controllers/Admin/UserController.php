<?php

namespace App\Http\Controllers\Admin;
    
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use DataTables;
use Carbon\Carbon;

use App\Rules\SamaccountnameRule;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_users'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:users_show'], ['only' => ['show']]);
        $this->middleware(['permission:users_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:users_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:users_destroy'], ['only' => ['destroy']]);
    }
    
    public function index(Request $request)
    {
        $data = [
            "title" => "Manage Users",
        ];
        return view('backend.users.index',compact('data'));
    }
    
    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = User::all();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('roles', function ($row) {
                        $roles = $row->roles->pluck('name')->map(function ($role) {
                            return '<span class="badge badge-info badge-sm badge-square">' . Str::title($role) . '</span>';
                        })->implode(' ');
                
                        return $roles;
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
                            <form id="deleteForm' .$row->id. '" action="' . route('users.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('users_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('users.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('users_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('users.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('users_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'roles'])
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
            "title" => "Manage Users",
        ];
        $roles = Role::pluck('name','name')->all();
        return view('backend.users.create',compact('data', 'roles'));
    }
    

    public function store(Request $request)
    {
        // dd($request);
        $this->validate($request, [
            'samaccountname' => ['required', new SamaccountnameRule],
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);
        
        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
        
        $maxId = User::max('id');
        DB::statement("SELECT setval('users_id_seq', ($maxId))");
        $user = User::create($input);
        $user->assignRole($request->input('roles'));
    
        return redirect()->route('users.index')
                        ->with('success','User created successfully');
    }
    
    public function show($id)
    {
        $data = [
            "title" => "Manage Users",
        ];
        $user = User::find($id);
        return view('backend.users.show',compact('user', 'data'));
    }
    
    public function edit($id)
    {
        $data = [
            "title" => "Manage Users",
        ];
        $user = User::find($id);
        $roles = Role::pluck('name','name')->all();
        $userRole = $user->roles->pluck('name','name')->all();
    
        return view('backend.users.edit',compact('user','roles','userRole', 'data'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'samaccountname' => ['required', new SamaccountnameRule],
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'password' => 'same:confirm-password',
            'roles' => 'required'
        ]);
    
        $input = $request->all();
        if(!empty($input['password'])){ 
            $input['password'] = Hash::make($input['password']);
        }else{
            $input = Arr::except($input,array('password'));    
        }
    
        $user = User::find($id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id',$id)->delete();
    
        $user->assignRole($request->input('roles'));
    
        return redirect()->route('users.index')
                        ->with('success','User updated successfully');
    }
    
    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->route('users.index')
                        ->with('success','User deleted successfully');
    }
}