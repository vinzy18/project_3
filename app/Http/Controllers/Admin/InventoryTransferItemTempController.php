<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

use App\Helpers\StockItemHelper;

use App\Models\ICT\MasterItemICT;
use App\Models\ICT\MasterItemICTStock;
use App\Models\InventoryTransferItemTemp;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;

class InventoryTransferItemTempController extends Controller
{
    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $data = InventoryTransferItemTemp::where('created_by', auth()->user()->samaccountname)
                            ->where('operation', $request->input('operation'))
                            ->where('department_id', $employee->department_hris_id)
                            ->orderBy('item_name', 'asc')
                            ->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('kode_item', function ($row) {
                        $kode_item = MasterItemICT::where('id', $row->item_id)->first()->kode_item;
                        return $kode_item;
                    })
                    ->editColumn('qty', function ($row) {
                        return '<input type="number" name="qty" class="form-control form-control-sm input_qty text-center" min="1" data-id="'.$row->id.'" placeholder="Qty" value="'.$row->qty.'">';
                    })
                    ->addColumn('action', function ($row) {
                        return (auth()->user()->can('inventory_transfer_penerimaan_ict_create') ? '<a 
                                    class="btn btn-danger btn-xs btn-square mdi mdi-delete btn_remove"
                                    data-id="'.$row->id.'"
                                    data-item_name="'.$row->item_name.'" ></a> &nbsp;' : '');
                    })
                    ->rawColumns(['action','qty'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function search_item(Request $request)
	{
		if ($request->ajax()) {
			$params = strtoupper($request->input('params'));
			$gudang = $request->input('gudang');
			$item_type = $request->input('item_type');
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $params = '%' . $params . '%'; // Adding wildcards to the search term
                if ($item_type) {
                    $data_asset = MasterItemICT::where('department_id', $employee->department_hris_id)
                                ->where('status', 'ACTIVE')
                                ->where(function($query) use ($params) {
                                    $query->whereRaw('LOWER(kode_item) ILIKE ?', [$params])
                                        ->orWhereRaw('LOWER(nama_item) ILIKE ?', [$params]);
                                })
                                ->where('item_type', $item_type)
                                ->orderBy('nama_item', 'ASC')
                                ->get();
                } else {
                    $data_asset = MasterItemICT::where('department_id', $employee->department_hris_id)
                                ->where('status', 'ACTIVE')
                                ->where(function($query) use ($params) {
                                    $query->whereRaw('LOWER(kode_item) ILIKE ?', [$params])
                                        ->orWhereRaw('LOWER(nama_item) ILIKE ?', [$params]);
                                })
                                ->orderBy('nama_item', 'ASC')
                                ->get();
                }
                
                $arr_result = array();
                foreach ($data_asset as $row){
                    $arr_result[] = array(
                        'action'   	        => '<button class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" data-id="'.$row['id'].'" data-kode_item="'.$row['kode_item'].'" data-item_name="'.$row['nama_item'].'" data-sell_uom="'.$row['sell_uom'].'"></button>' ,
                        'action2'   	        => '<button class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add2" data-id="'.$row['id'].'" data-kode_item="'.$row['kode_item'].'" data-item_name="'.$row['nama_item'].'"></button>' ,
                        'alat_id'   	    => $row['id'],
                        'kode_item'   	    => $row['kode_item'],
                        'item_name'   	    => $row['nama_item'],
                        'sell_uom'   	    => $row['sell_uom'],
                        'min_max_stock'   	=> $row['min_stock'] . ' / ' . $row['max_stock'],
                        'stock'   	        => StockItemHelper::checkStock($row['id'], $employee->department_hris_id),
                    );
                }
                // dd($arr_result);
                
                echo json_encode($arr_result);
            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error search item: ' . $th->getMessage()], 500);
            }
        }
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            $item_name = $request->input('item_name');
            $gudang = $request->input('gudang');
            $operation = $request->input('operation');
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $item_id = InventoryTransferItemTemp::where('created_by', auth()->user()->samaccountname)
                                ->where('operation', $operation)
                                ->where('department_id', $employee->department_hris_id)
                                ->where('item_id', $id)
                                ->first();
                
                $cek_stok = StockItemHelper::checkStock($id, $employee->department_hris_id);

                if ($item_id) {
                    if ($operation == 'out') {
                        if ($cek_stok >= ($item_id->qty + 1)) {
                            $item_id->qty += 1;
                            $item_id->save();
                        } else {
                            $item_id->qty = $item_id->qty;
                            $item_id->save();
                            return response()->json(['message' => 'Stock item not enough'], 500);
                        }
                    } else {
                        $item_id->qty += 1;
                        $item_id->save();
                    }
                } else {
                    if ($operation == 'out') {
                        if ($cek_stok > 0) {
                            $data = new InventoryTransferItemTemp();
                            $data->item_id = $id;
                            $data->item_name = $item_name;
                            $data->qty = 1;
                            $data->created_by = auth()->user()->samaccountname;
                            $data->operation = $operation;
                            $data->gudang = $employee->department_name;
                            $data->department_id = $employee->department_hris_id;
                            $data->save();
                        } else {
                            return response()->json(['message' => 'Stock item not enough'], 500);
                        }
                    } else {
                        $data = new InventoryTransferItemTemp();
                        $data->item_id = $id;
                        $data->item_name = $item_name;
                        $data->qty = 1;
                        $data->created_by = auth()->user()->samaccountname;
                        $data->operation = $operation;
                        $data->gudang = $employee->department_name;
                        $data->department_id = $employee->department_hris_id;
                        $data->save();
                    }
                }
                return response()->json(['success' => 'Data stored successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error store data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function update(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            $qty = $request->input('qty');
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();

                $data = InventoryTransferItemTemp::find($id);
                $cek_stok = StockItemHelper::checkStock($data->item_id, $employee->department_hris_id);

                if ($data->operation == 'out') {
                    if ($cek_stok >= $qty) {
                        $data->qty = $qty;
                        $data->save();
                    } else {
                        $data->qty = $data->qty;
                        $data->save();
                        return response()->json(['message' => 'Stock item not enough'], 500);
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

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            try {
                InventoryTransferItemTemp::where('id', $id)->delete();
                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error update data: ' . $th->getMessage()], 500);
            }
        }
    }
}