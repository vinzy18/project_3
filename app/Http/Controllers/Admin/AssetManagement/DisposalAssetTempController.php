<?php

namespace App\Http\Controllers\Admin\AssetManagement;

use App\Http\Controllers\Controller;
use App\Models\AssetManagement\DisposalAssetTemp;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetManagement\FixAssetMasterAcc;
use App\Models\ICT\MasterItemICT;
use App\Models\HRIS\MasterEmployee;

class DisposalAssetTempController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $data_deliver = DisposalAssetTemp::where('created_by', auth()->user()->samaccountname)
                    ->orderBy('item_name', 'asc')
                    ->get();

                return DataTables::of($data_deliver)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('kode_asset', function ($row) {
                        $kode_asset = FixAssetsMaster::where('id', $row->asset_id)->first()->fix_asset_number;
                        return $kode_asset;
                    })
                    ->addColumn('kode_item', function ($row) {
                        $kode_item = MasterItemICT::where('id', $row->item_id)->first()->kode_item;
                        return $kode_item;
                    })
                    ->addColumn('nama_item', function ($row) {
                        $nama_item = MasterItemICT::where('id', $row->item_id)->first()->nama_item;
                        return $nama_item;
                    })
                    ->addColumn('item_type', function ($row) {
                        $item_type = MasterItemICT::where('id', $row->item_id)->first()->item_type;
                        return $item_type;
                    })
                    ->editColumn('qty', function ($row) {
                        if ($row->type == 'item') {
                            return '<input type="number" name="qty" class="form-control form-control-sm input_qty text-center" min="1" data-id="' . $row->id . '" placeholder="Qty" value="' . $row->qty . '">';
                        }
                        return '<input type="number" name="qty" class="form-control form-control-sm input_qty text-center" min="1" data-id="' . $row->id . '" placeholder="Qty" value="' . $row->qty . '" readonly>';
                    })
                    ->addColumn('action', function ($row) {
                        return ('<a
                                        class="btn btn-danger btn-xs btn-square mdi mdi-delete btn_remove"
                                        data-id="' . $row->id . '"
                                        data-item_name="' . $row->item_name . '"
                                        data-asset_id="' . $row->asset_id . '" ></a> &nbsp;');
                    })
                    ->rawColumns(['action', 'qty'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->ajax()) {
            $asset_id = $request->input('id');
            $item_id = $request->input('item_id');

            try {
                $asset = FixAssetsMaster::where('id', $asset_id)->first();
                $items_asset = FixAssetMasterAcc::where('asset_id', $asset_id)->get();

                // Create a new DisposalAssetTemp record
                $data = new DisposalAssetTemp();
                $data->asset_number = $asset->fix_asset_number;
                $data->asset_name = $asset->fix_asset_name;
                $data->asset_id = $asset_id;
                $data->asset_condition = $asset->asset_condition;
                $data->attribute = $asset->hostname;
                $data->manufacturer = $asset->manufacture_name;
                $data->serial_number = $asset->serial_number;
                $data->version_product = $asset->version_product;
                $data->asset_status = $asset->asset_status;
                $data->project = $asset->project;
                $data->asset_location_name = $asset->asset_location_name;
                // $data->item_name = $master_items->nama_item;
                // $data->item_id = $master_items->id;
                $data->category_item_name = $asset->category_item_name;
                $data->year_of_purchase = $asset->purchase_date ?? "-";
                $data->qty = 1;
                // $data->type = $master_items->item_type;
                $data->created_by = auth()->user()->samaccountname;
                $data->save();

                // Return success response for each iteration
                return json_encode(['success' => 'Data stored successfully', 'data' => $data], 200);

                // Final response if all items were processed successfully
                return response()->json(['success' => 'All data stored successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error storing data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function search_asset(Request $request)
    {
        if ($request->ajax()) {
            $params = strtoupper($request->input('params'));
            try {

                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $params = '%' . $params . '%'; // Adding wildcards to the search term
                $data_asset = FixAssetsMaster::where('asset_department_id', $employee->department_hris_id)
                    ->where('asset_status', 'available')
                    ->where(function ($query) use ($params) {
                        $query->whereRaw('LOWER(fix_asset_number) ILIKE ?', [$params])
                            ->orWhereRaw('LOWER(fix_asset_name) ILIKE ?', [$params])
                            ->orWhereRaw('LOWER(category_item_name) ILIKE ?', [$params]);
                    })
                    ->orderBy('fix_asset_name', 'ASC')
                    ->get();
                $asset_temp = DisposalAssetTemp::get()->pluck('asset_id')->toArray();

                $arr_result = array();
                foreach ($data_asset as $row) {
                    if (!in_array($row['id'], $asset_temp)) {
                        $arr_result[] = array(
                            'action'                => '<button class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" data-id="' . $row['id'] . '" data-item_name="' . $row['fix_asset_name'] . '"></button>',
                            'id'                    => $row['id'],
                            'asset_number'          => $row['fix_asset_number'],
                            'asset_name'            => $row['fix_asset_name'],
                            'category_item'         => $row['category_item_name'],
                            'asset_status'          => '<span class="badge badge-pill badge-success">' . $row['asset_status'] . '</span>',
                        );
                    }
                }

                echo json_encode($arr_result);
            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error search item: ' . $th->getMessage()], 500);
            }
        }
    }
}
