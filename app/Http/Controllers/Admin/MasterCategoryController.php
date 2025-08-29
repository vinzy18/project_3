<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Carbon\Carbon;

use App\Models\Category;

class MasterCategoryController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_mdc_master_category'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:mdc_master_category_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:mdc_master_category_show'], ['only' => ['show']]);
        $this->middleware(['permission:mdc_master_category_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:mdc_master_category_destroy'], ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $data = [
            "title" => "Master Category",
        ];
        return view('backend.master_category.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Category::orderBy('created_at', 'asc')->get();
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
                            <form id="deleteForm' .$row->id. '" action="' . route('mdc.master.category.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('mdc_master_category_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('mdc.master.category.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('mdc_master_category_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('mdc.master.category.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('mdc_master_category_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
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
            "title" => "Create Category",
        ];
        return view('backend.master_category.create', compact('data'));
    }

    public function store(Request $request) {
        try {
            $this->validate($request, [
                'name' => 'required',
            ]);
            
            $maxId = Category::max('id');
            DB::statement("SELECT setval('category_id_seq', ($maxId))");
            Category::create(['name' => $request->input('name')]);

            return redirect()->route('mdc.master.category.index')
                        ->with('success','Category created successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.category.index')
                    ->with('error','Error Create Category: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        $category = Category::find($id);
        $data = [
            "title" => "Master Category",
            "category" =>  $category,
        ];
        return view('backend.master_category.show', compact('data'));
    }
    
    public function edit($id)
    {
        $data = [
            "title" => "Edit category",
            "category" => Category::find($id),
        ];
        return view('backend.master_category.edit', compact('data'));
    }

    public function update(Request $request, $id) {
        try {
            $this->validate($request, [
                'name' => 'required',
            ]);
            
            $category = Category::find($id);
            $category->name = $request->input('name');
            $category->save();
    
            return redirect()->route('mdc.master.category.index')
                        ->with('success','Category updated successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.category.index')
                    ->with('error','Error Update Category: '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::table("category")->where('id', $id)->delete();
            return redirect()->route('mdc.master.category.index')
                    ->with('success', 'Category deleted successfully');
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('mdc.master.category.index')
                    ->with('error','Error Delete Category: '.$e->getMessage());
        }
    }
}