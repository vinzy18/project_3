<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\StockItemHelper;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Models\AssetHandoverTemp;
use App\Models\AssetManagement\AssetHandoverDetail;
use App\Models\AssetManagement\AssetHandoverPIC;
use App\Models\AssetManagement\FixAssetMasterAcc;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetManagement\HandoverAsset;
use App\Models\AssetManagement\ItemAssetHandover;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\ICT\MasterItemICT;
use App\Models\InventoryTransferItemTemp;
use Illuminate\Support\Facades\DB;

class AssetHandoverTempController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $operation = $request->input('operation');
                $emp_nik = $request->input('emp_nik');
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $data_deliver = AssetHandoverTemp::where('created_by', auth()->user()->samaccountname)
                            ->where('operation', $operation)
                            ->orderBy('item_name', 'asc')
                            ->get();
                $data_returning = AssetHandoverTemp::where('created_by', auth()->user()->samaccountname)
                                ->where('operation', $operation)
                                ->where('employee_nik', $emp_nik)
                                ->orderBy('item_name', 'asc')
                                ->get();

                if($operation == 'deliver'){
                    return DataTables::of($data_deliver)
                        ->addColumn('no', function ($row) {
                            static $increment = 0;
                            $increment++;
                            return $increment;
                        })
                        ->addColumn('kode_asset', function ($row) {
                            $kode_asset = FixAssetsMaster::where('id', $row->asset_id)->first()->fix_asset_number ?? '';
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
                            if($row->type == 'item'){
                                return '<input type="number" name="qty" class="form-control form-control-sm input_qty text-center" min="1" data-id="'.$row->id.'" placeholder="Qty" value="'.$row->qty.'">';
                            }
                            return '<input type="number" name="qty" class="form-control form-control-sm input_qty text-center" min="1" data-id="'.$row->id.'" placeholder="Qty" value="'.$row->qty.'" readonly>';
                        })
                        ->addColumn('action', function ($row) {
                            return (auth()->user()->can('inventory_transfer_penerimaan_ict_create') ? '<a
                                        class="btn btn-danger btn-xs btn-square mdi mdi-delete btn_remove"
                                        data-id="'.$row->id.'"
                                        data-item_name="'.$row->item_name.'"
                                        data-asset_id="'.$row->asset_id.'" ></a> &nbsp;' : '');
                        })
                        ->rawColumns(['action','qty'])
                        ->make(true);
                } else {
                    return DataTables::of($data_returning)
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
                            if($row->type == 'item'){
                                return '<input type="number" name="qty" class="form-control form-control-sm input_qty text-center" min="1" data-id="'.$row->id.'" placeholder="Qty" value="'.$row->qty.'">';
                            }
                            return '<input type="number" name="qty" class="form-control form-control-sm input_qty text-center" min="1" data-id="'.$row->id.'" placeholder="Qty" value="'.$row->qty.'" readonly>';
                        })
                        ->addColumn('action', function ($row) {
                            return (auth()->user()->can('inventory_transfer_penerimaan_ict_create') ? '<a
                                        class="btn btn-danger btn-xs btn-square mdi mdi-delete btn_remove"
                                        data-id="'.$row->id.'"
                                        data-item_name="'.$row->item_name.'"
                                        data-asset_id="'.$row->asset_id.'" ></a> &nbsp;' : '');
                        })
                        ->rawColumns(['action','qty'])
                        ->make(true);
                }
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->ajax()) {
            // $id = $request->input('id');
            // $item_name = $request->input('item_name');
            $type = $request->input('type');
            $operation = $request->input('operation');
            $asset_id = $request->input('id');
            $item_id = $request->input('item_id');
            $employee_id = $request->input('employee_id');
            $employee_nik = $request->input('employee_nik');
            $asset_request = $request->input('asset_request');

            try {
                $stored_asset = AssetHandoverDetail::where('deliver_by', auth()->user()->samaccountname)
                                ->where('asset_id', $asset_id)
                                ->where('ownership_status', 'ACTIVE')
                                ->first();
                $stored_item = AssetHandoverTemp::where('created_by', auth()->user()->samaccountname)
                                ->where('item_id', $item_id)
                                ->where('operation', 'deliver')
                                ->where('type', 'item')
                                ->first();
                $asset_temp = AssetHandoverTemp::where('created_by', auth()->user()->samaccountname)
                                ->where('asset_id', $asset_id)
                                ->first();
                $asset = FixAssetsMaster::where('id', $asset_id)->first(); // nanti tinggal filter aja di assethandovertemp yang typenya tuh addon bukan asset
                $items_asset = FixAssetMasterAcc::where('asset_id', $asset_id)->get();

                // dd($items_asset);
                if ($operation == 'deliver') {
                    if($type == 'asset'){

                        if($stored_asset){
                            return response()->json(['message' => 'Asset has been used'], 500);
                        }

                        foreach($items_asset as $item){

                            $cek_stok = StockItemHelper::checkStock($item->item_id, MasterDepartment::where('nama_departemen', 'ICT')->first()->hris_id);

                            $master_items = MasterItemICT::where('id', $item->item_id)->first();

                            if (!$asset_temp) {
                                if ($asset->asset_status == 'available') {
                                    $data = new AssetHandoverTemp();
                                    $data->asset_number = $asset->fix_asset_number;
                                    $data->asset_name = $asset->fix_asset_name;
                                    $data->asset_id = $asset_id;
                                    $data->attribute = $asset->hostname;
                                    $data->manufacturer = $asset->manufacture_name;
                                    $data->serial_number = $asset->serial_number;
                                    $data->version_product = $asset->version_product;
                                    $data->asset_status = $asset->asset_status;
                                    $data->employee_id = $employee_id;
                                    $data->employee_nik = $employee_nik;
                                    $data->department_id = $asset->department_id;
                                    $data->project = $asset->project;
                                    $data->asset_location_name = $asset->asset_location_name;
                                    $data->item_name = $master_items->nama_item;
                                    $data->item_id = $master_items->id;
                                    $data->category_item_name = $asset->category_item_name;
                                    $data->qty = 1;
                                    $data->type = $master_items->item_type;
                                    $data->operation = $operation;
                                    $data->created_by = auth()->user()->samaccountname;
                                    $data->save();
                                    if($data->type == 'assets'){
                                        $temp_asset_data = $data;
                                    }
                                } else {
                                    return response()->json(['message' => 'Asset is not available'], 500);
                                }
                            } else {
                                return response()->json(['message' => 'Asset already added'], 500);
                            }
                        }

                        return json_encode(['success' => 'Data stored successfully', 'data' => $temp_asset_data], 200);

                    } else if($type == 'item'){


                        $master_item = MasterItemICT::where('id', $item_id)->first();

                        $cek_stok = StockItemHelper::checkStock($item_id, MasterDepartment::where('nama_departemen', 'ICT')->first()->hris_id);

                        if($stored_item){
                            if ($cek_stok >= ($stored_item->qty + 1)) {
                                $stored_item->qty += 1;
                                $stored_item->save();
                            } else {
                                $stored_item->qty = $stored_item->qty;
                                $stored_item->save();
                                return response()->json(['message' => 'Stock item not enough'], 500);
                            }
                        } else {
                            $data = new AssetHandoverTemp();
                            $data->employee_id = $employee_id;
                            $data->employee_nik = $employee_nik;
                            $data->item_name = $master_item->nama_item;
                            $data->item_id = $master_item->id;
                            $data->qty = 1;
                            $data->type = $master_item->item_type;
                            $data->operation = $operation;
                            $data->created_by = auth()->user()->samaccountname;
                            $data->save();
                        }


                    } else {
                        return response()->json(['message' => 'Asset/Items not found'], 404);
                    }
                } else {

                    $emp_nik = $request->input('emp_nik');
                    $asset_input = $request->input('asset_id');
                    $selected_emp = MasterEmployee::where('nik_karyawan', $emp_nik)->first();
                    $dept = MasterEmployee::where('nik_karyawan', $emp_nik)->first()->department_hris_id;
                    $manager_id = MasterDepartment::where('hris_id', $dept)->first()->head_department_id;
                    $manager_dept = MasterEmployee::where('hris_id', $manager_id)->first();
                    $check_temp = AssetHandoverTemp::where('employee_nik', $emp_nik)->where('asset_id', $asset_input)->first();
                    $form_handover = HandoverAsset::where('nik', $emp_nik)->get();
                    $assets_handover = AssetHandoverDetail::where('employee_nik', $emp_nik)->where('ownership_status', 'ACTIVE')->get();
                    $assets_pic = AssetHandoverPIC::where('pic_nik', $emp_nik)->where('ownership_status', 'ACTIVE')->get();
                    $items_handover = ItemAssetHandover::where('employee_nik', $emp_nik)->where('status', 'ACTIVE')->get();
                    $employee = array();
                    $result = array();

                    $employee[] = array(
                        'id'   	            => $selected_emp->id,
                        'nama_karyawan'   	=> $selected_emp->nama_karyawan,
                        'nik'   	        => $selected_emp->nik_karyawan,
                        'department'   	    => $selected_emp->department_name,
                        'lokasi_kerja'   	=> $selected_emp->lokasi_kerja,
                        'position'   	    => $selected_emp->position,
                    );

                    if(!$check_temp){
                        if(!$asset_input){
                            if($asset_request == 'personal'){
                                foreach($assets_handover as $inserted_asset){
                                    foreach($items_handover as $item){
                                        if($inserted_asset->asset_code == $item->asset_number && $item->item_type == 'assets'){
                                            $result[] = array(
                                                'asset_name' => $inserted_asset->asset_name,
                                                'asset_id' => $inserted_asset->asset_id,
                                                'asset_code' => $inserted_asset->asset_code,
                                                'attribute' => $inserted_asset->attribute,
                                                'manufacturer' => $inserted_asset->manufacture_name,
                                                'serial_number' => $inserted_asset->serial_number,
                                                'version_product' => $inserted_asset->version_product,
                                                'asset_status' => $inserted_asset->asset_status,
                                                'asset_location_name' => $inserted_asset->asset_location_name,
                                                'employee_nik' => $emp_nik,
                                                'item_name' => $item->item_name,
                                                'item_id' => $item->item_id,
                                                'qty' => $item->qty,
                                                'operation' => $operation,
                                                'reveive_date' => Carbon::parse($inserted_asset->created_date)->setTimezone(env('APP_TIMEZONE'))->format('j F Y'),
                                                'created_by' => auth()->user()->samaccountname,
                                                'asset_request' => 'Personal'
                                            );
                                        }
                                        // else if ($inserted_asset->asset_code == $item->asset_number && $item->status != 'ACTIVE') {
                                        //     return response()->json(['message' => 'Item is not active'], 400);
                                        // }
                                    }
                                }
                            } else {
                                foreach($assets_pic as $inserted_asset_pic){
                                    foreach($items_handover as $item_pic){
                                        if($inserted_asset_pic->asset_number == $item_pic->asset_number && $item_pic->item_type == 'assets'){
                                            $result[] = array(
                                                'asset_name' => $inserted_asset_pic->asset_name,
                                                'asset_id' => $inserted_asset_pic->asset_id,
                                                'asset_code' => $inserted_asset_pic->asset_number,
                                                'asset_location_name' => $inserted_asset_pic->location,
                                                'employee_nik' => $emp_nik,
                                                'item_name' => $item_pic->item_name,
                                                'item_id' => $item_pic->item_id,
                                                'qty' => $item_pic->qty,
                                                'operation' => $operation,
                                                'reveive_date' => Carbon::parse($inserted_asset_pic->created_date)->setTimezone(env('APP_TIMEZONE'))->format('j F Y'),
                                                'created_by' => auth()->user()->samaccountname,
                                                'asset_request' => 'PIC'
                                            );
                                        }
                                        // else if ($inserted_asset->asset_code == $item->asset_number && $item->status != 'ACTIVE') {
                                        //     return response()->json(['message' => 'Item is not active'], 400);
                                        // }
                                    }
                                }
                            }
                        } else {
                            if($asset_request == 'personal'){
                                $add_asset = AssetHandoverDetail::where('employee_nik', $emp_nik)
                                    ->where('asset_id', $asset_input)
                                    ->where('ownership_status', 'ACTIVE')
                                    ->first();
                                $add_item = ItemAssetHandover::where('employee_nik', $emp_nik)
                                    ->where('asset_number', $add_asset->asset_code)
                                    ->where('status', 'ACTIVE')
                                    ->get();
                            } else {
                                $add_asset = AssetHandoverPIC::where('pic_nik', $emp_nik)
                                    ->where('asset_id', $asset_input)
                                    ->where('ownership_status', 'ACTIVE')
                                    ->first();
                                $add_item = ItemAssetHandover::where('employee_nik', $emp_nik)
                                    ->where('asset_number', $add_asset->asset_number)
                                    ->where('status', 'ACTIVE')
                                    ->get();
                            }

                            foreach($add_item as $item){
                                $data = new AssetHandoverTemp();
                                $data->asset_name = $add_asset->asset_name;
                                $data->asset_id = $add_asset->asset_id;
                                $data->attribute = $add_asset->attribute;
                                $data->manufacturer = $add_asset->manufacture_name;
                                $data->serial_number = $add_asset->serial_number;
                                $data->version_product = $add_asset->version_product;
                                $data->asset_status = $add_asset->asset_status;
                                $data->asset_location_name = $add_asset->location;
                                $data->employee_nik = $emp_nik;
                                $data->item_name = $item->item_name;
                                $data->item_id = $item->item_id;
                                $data->qty = $item->qty;
                                $data->type = $item->item_type;
                                $data->operation = $operation;
                                $data->created_by = auth()->user()->samaccountname;
                                $data->save();
                                $result[] = array($data);
                            }
                        }
                        return json_encode(['success' => 'Data stored successfully', 'data' => $result, 'employee' => $employee, 'manager' => $manager_dept], 200);
                    } else {
                        return response()->json(['success' => 'Data stored successfully', 'data' => $check_temp, 'employee' => $employee, 'manager' => $manager_dept], 200);
                    }
                }

                return response()->json(['success' => 'Data stored successfully', 'data' => $stored_asset], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error store data: ' . $th->getMessage()], 500);
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(AssetHandoverTemp $assetHandoverTemp)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetHandoverTemp $assetHandoverTemp)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            $qty = $request->input('qty');
            try {
                $data = AssetHandoverTemp::find($id);
                $cek_stok = StockItemHelper::checkStock($data->item_id, MasterDepartment::where('nama_departemen', 'ICT')->first()->hris_id);

                if ($data->operation == 'deliver') {
                    if ($cek_stok >= $qty) {
                        $data->qty = $qty;
                        $data->save();
                    } else {
                        $data->qty = $data->qty;
                        $data->save();
                        return response()->json(['message' => 'Stock item is not enough'], 500);
                    }
                } else {
                    $data->qty = $qty;
                    $data->save();
                }
                return response()->json(['success' => 'Data updated successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error update data: ' . $th->getMessage()], 500);
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            try {
                $asset = AssetHandoverTemp::where('id', $id)->first();
                if($asset->type == 'assets'){
                    AssetHandoverTemp::where('asset_id', $asset->asset_id)->delete();
                } else {
                    AssetHandoverTemp::where('id', $id)->delete();
                }
                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error update data: ' . $th->getMessage()], 500);
            }
        }
    }
}
