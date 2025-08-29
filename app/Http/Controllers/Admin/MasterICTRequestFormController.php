<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterRequestFormItemCategory;
use Illuminate\Http\Request;
use App\Models\MasterRequestFormItem;
use App\Models\User;
use DataTables;


class MasterICTRequestFormController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_ict_requestform_master'], ['only' => ['index', 'indexData']]);
        $this->middleware(['permission:access_ict_requestform_master_create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:access_ict_requestform_master_edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:access_ict_requestform_master_delete'], ['only' => ['destroy']]);
    }


    public function index()
    {
        $data = [
            "title" => "Request Form Items",
        ];
        return view('backend.master_ict_requestform.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = MasterRequestFormItem::orderBy('id', 'asc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('item_category_id', function ($row) {
                        return MasterRequestFormItemCategory::where('id', $row->item_category_id)->first()->name;
                    })
                    ->addColumn('name', function ($row) {
                        return $row->name;
                    })
                    ->addColumn('active', function ($row) {
                        if($row->active == true){
                            return 'Active';
                        } else {
                            return 'Disabled';
                        }
                    })
                    ->addColumn('action', function ($row) {
                        $statusClass = $row->active ? 'btn-success' : 'btn-danger';
                        $statusText = $row->active ? 'Disable' : 'Enable';
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('ict.requestform.master.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                ' . (auth()->user()->can('access_ict_requestform_master_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.requestform.master.show', $row->id) . '"> View</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_requestform_master_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil" href="' . route('ict.requestform.master.edit', $row->id) . '"> Edit</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_requestform_master_edit') ? '<a class="btn ' . $statusClass . ' btn-xs btn-square toggle-status" data-id="' . $row->id . '" href="javascript:void(0);">' . $statusText . '</a>' : '') . '
                                ' . (auth()->user()->can('access_ict_requestform_master_delete') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"> Delete</button>' : '') . '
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

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();

        $data = [
            "title" => "Request Form Items",
            "user" => $user[0],
            "item_category" => MasterRequestFormItemCategory::all(),

        ];
        return view('backend.master_ict_requestform.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'item_category_id' => 'required',
        ]);


        $input = $request->all();
        // $maxId = MasterRequestFormItem::max('id');
        // DB::statement("SELECT setval('master_Request Form Itemss_id_seq', ($maxId))");

        $menu = MasterRequestFormItem::create($input);

        return redirect()->route('ict.requestform.master.index')
        ->with('success','Request Form Items created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $requestform_items = MasterRequestFormItem::find($id);
        $data = [
            "title" => "Request Form Items",
        ];

        return view('backend.master_ict_requestform.show', compact('requestform_items', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $userid = auth()->user()->id;
        $user = User::where('id', $userid)->get();
        $requestform_items = MasterRequestFormItem::find($id);
        $category = MasterRequestFormItemCategory::where('id', $requestform_items->item_category_id)->first();

        $data = [
            "title" => "Request Form Items",
            "user" => $user[0],
            "item_category" => MasterRequestFormItemCategory::all(),
        ];
        $requestform_items = MasterRequestFormItem::find($id);
        return view('backend.master_ict_requestform.edit', compact('data', 'requestform_items', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    function update(Request $request, $id) {
        $this->validate($request, [
            'name' => 'required',
            'item_category_id' => 'required',
        ]);

        $input = $request->all();
        $requestform_items = MasterRequestFormItem::find($id);
        $requestform_items->update($input);

        return redirect()->route('ict.requestform.master.index')
                        ->with('success','Request Form Items update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        MasterRequestFormItem::where('id', $id)->delete();
        return redirect()->route('ict.requestform.master.index')
            ->with('success', 'Request Form Items deleted successfully');
    }

    public function toggleactive($id)
    {
        $item = MasterRequestFormItem::findOrFail($id);
        $item->active = !$item->active; // Toggle the active status
        $item->save();

        return response()->json([
            'success' => true,
            'new_status' => $item->active
        ]);
    }
}
