<?php

namespace App\Http\Controllers\Admin\ICT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

use App\Helpers\StockItemHelper;

use App\Models\InventoryTransferHeader;
use App\Models\InventoryTransferDetail;
use App\Models\InventoryTransferItemTemp;
use App\Models\ICT\MasterItemICTStock;
use App\Models\ICT\MasterItemICT;
use App\Models\AssetManagement\ConfigurationAssetDepartment;
use App\Models\HRIS\MasterEmployee;

class InventoryTransferPengeluaranController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_inventory_transfer_pengeluaran_ict'], ['only' => ['index', 'indexData','kartu_stock']]);
        $this->middleware(['permission:inventory_transfer_pengeluaran_ict_create'], ['only' => ['store']]);
        $this->middleware(['permission:inventory_transfer_pengeluaran_ict_cancel'], ['only' => ['cancel']]);
        $this->middleware(['permission:inventory_transfer_pengeluaran_ict_approve'], ['only' => ['approve']]);
    }

    public function index(Request $request)
    {
        $data = [
            "title" => "Inventory Transfer Pengeluaran",
            "employee" => MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first(),
        ];
        return view('backend.inventory_transfer.pengeluaran.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $data = InventoryTransferHeader::where('department_id', $employee->department_hris_id)->where('operation', 'out')->orderBy('no_transfer', 'desc')->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('tanggal', function ($row) {
                        if ($row->tanggal) {
                            return Carbon::parse($row->tanggal)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y');
                        } else {
                            return null;
                        }
                    })
                    ->editColumn('relation_from', function ($row) {
                        if ($row->relation_from != 'ASSET' || $row->relation_from != 'LAINNYA') {
                            return $row->relation_from;
                        } else {
                            return $row->relation_from . '['. $row->relation_from_text .']';
                        }
                    })
                    ->editColumn('status', function($row) {
                        if ($row->status == 'draft') {
                            return '<span class="badge bg-warning">Draft</span>';
                        } else if ($row->status == 'approve') {
                            return '<span class="badge bg-success">Approved</span>';
                        } else if ($row->status == 'cancel') {
                            return '<span class="badge bg-danger">Canceled</span>';
                        }
                    })
                    ->addColumn('action', function ($row) {
                        $btn = "";
                        if ($row->status == 'draft') {
                            $btn = (auth()->user()->can('inventory_transfer_pengeluaran_ict_approve') ? '<a 
                                        class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve"
                                        data-id="'.$row->id.'"
                                        data-no_transfer="'.$row->no_transfer.'" ></a> &nbsp;' : '').
                                    (auth()->user()->can('inventory_transfer_pengeluaran_ict_cancel') ? '<a 
                                        class="btn btn-danger btn-xs btn-square mdi mdi-close btn_cancel"
                                        data-id="'.$row->id.'"
                                        data-no_transfer="'.$row->no_transfer.'" ></a> &nbsp;' : '');
                        }
                        return '
                                ' . (auth()->user()->can('access_inventory_transfer_pengeluaran_ict') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.transfer.pengeluaran.show', $row->id) . '"></a> &nbsp;' : '') . 
                                $btn;
                    })
                    ->rawColumns(['action','status'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function create()
    {
        $department = ConfigurationAssetDepartment::all();
        $data = [
            "title" => "Create Pengeluaran Inventory Transfer",
            "department" => $department,
        ];
        return view('backend.inventory_transfer.pengeluaran.create', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'no_transfer' => 'required',
                'tanggal' => 'required',
                'relation_from' => 'required',
            ]);

            $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();

            $transferModel = new InventoryTransferHeader();

            $data = InventoryTransferHeader::create([
                'no_transfer' => $transferModel->generateTransferNumber('out'),
                'tanggal' => $request->tanggal,
                'relation_from' => $employee->department_name,
                'relation_to' => $request->relation_to,
                'relation_to_text' => $request->relation_to_text,
                'catatan' => $request->catatan,
                'operation' => 'out',
                'status' => 'draft',
                'gudang' => $employee->department_name,
                'department_id' => $employee->department_hris_id,
                'created_by' => auth()->user()->samaccountname,	
            ]);

            $detail = InventoryTransferItemTemp::where('created_by', auth()->user()->samaccountname)
                            ->where('operation', 'out')
                            ->where('department_id', $employee->department_hris_id)
                            ->get();
            foreach ($detail as $item) {
                InventoryTransferDetail::create([
                    'header_id' => $data->id,
                    'item_id' => $item->item_id,
                    'item_name' => $item->item_name,
                    'qty' => $item->qty,
                    'gudang' => $item->gudang,
                    'department_id' => $item->department_id,
                    'created_by' => auth()->user()->samaccountname,
                ]);
            }
            InventoryTransferItemTemp::where('created_by', auth()->user()->samaccountname)
                            ->where('operation', 'out')
                            ->where('department_id', $employee->department_hris_id)
                            ->delete();
            return redirect()->route('ict.transfer.pengeluaran.index')
                    ->with('success','Success Create Inventory Transfer Pengeluaran');
        } catch (\Exception $e) {
            return redirect()->route('ict.transfer.pengeluaran.create')
                    ->with('error','Error Create Inventory Transfer Pengeluaran: '.$e->getMessage());
        }
    }

    public function detailItem(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = InventoryTransferDetail::where('header_id', $request->input('id'))->get();
                return DataTables::of($data)
                    ->addColumn('kode_item', function ($row) {
                        $kode_item = MasterItemICT::where('id', $row->item_id)->first()->kode_item;
                        return $kode_item;
                    })
                    ->editColumn('qty', function ($row) {
                        $header_transfer = InventoryTransferHeader::find($row->header_id);
                        if ($header_transfer->status == 'draft') {
                            return '<input type="number" name="qty" class="form-control form-control-sm input_qty text-center" min="1" data-id="'.$row->id.'" placeholder="Qty" value="'.$row->qty.'">';
                        } else {
                            return $row->qty;
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return (auth()->user()->can('inventory_transfer_pengeluaran_ict_create') ? '<a 
                                    class="btn btn-danger btn-xs btn-square mdi mdi-delete btn_remove"
                                    data-id="'.$row->id.'"
                                    data-item_name="'.$row->item_name.'" ></a> &nbsp;' : '');
                    })
                    ->rawColumns(['action','qty'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function show($id)
    {
        $header_transfer = InventoryTransferHeader::find($id);
        $department = ConfigurationAssetDepartment::all();
        $data = [
            "title" => "Inventory Transfer Pengeluaran",
            "header_transfer" => $header_transfer,
            "department" => $department,
        ];
        return view('backend.inventory_transfer.pengeluaran.show', compact('data'));
    }

    public function cancel(Request $request)
    {
        try {
            $data = InventoryTransferHeader::find($request->input('id'));
            $data->status = 'cancel';
            $data->save();
            return response()->json(['message' => 'Success Cancel Inventory Transfer Pengeluaran']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Cancel Inventory Transfer Pengeluaran: '.$th->getMessage()], 500);
        }
    }

    public function approve(Request $request)
    {
        try {
            $data = InventoryTransferHeader::find($request->input('id'));
            $data->status = 'approve';

            $activity_type = "";
            $relation_name = "";
            if ($data->operation == 'in') {
                $activity_type = "Penerimaan";
            } else if ($data->operation == 'out') {
                $activity_type = "Pengeluaran";
            }

            if ($data->relation_to == 'ASSET' || $data->relation_to == 'LAINNYA') {
                $relation_name = $data->relation_to_text;
            } else {
                $relation_name = $data->relation_to;
            }

            $detail = InventoryTransferDetail::where('header_id', $request->input('id'))->get();

            // Validasi stok
            foreach ($detail as $item) {
                $cek_stok = StockItemHelper::checkStock($item->item_id, $data->department_id);
                if ($cek_stok < $item->qty) {
                    return response()->json(['error' => 'Stock item not enough for item: ' . $item->item_name], 500);
                }
            }

            foreach ($detail as $item) {
                $quantity = 0;
                $qty_unit = 0;
                $instock = 0;
                $outstock = 0;
                $qty_sistem = 0;
                $qty_rusak = 0;

                if ($data->operation == 'in') {
                    $quantity = $item->qty;
                    $qty_unit = $item->qty;
                    $instock = $item->qty;
                    $qty_sistem = $item->qty;
                } else {
                    $quantity = -$item->qty;
                    $qty_unit = $item->qty;
                    $outstock = $item->qty;
                    $qty_sistem = $item->qty;
                }
                
                MasterItemICTStock::create([
                    'activity_type' => $activity_type,
                    'item_id' => $item->item_id,
                    'item_name' => $item->item_name,
                    'relation_from' => $data->relation_to,
                    'relation_name' => $relation_name,
                    'quantity' => $quantity,
                    'qty_unit' => $qty_unit,
                    'instock' => $instock,
                    'outstock' => $outstock,
                    'qty_sistem' => $qty_sistem,
                    'qty_rusak' => $qty_rusak,
                    'catatan' => $data->no_transfer,
                    'transaction_date' => Carbon::parse(date('Y-m-d H:i:s'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s'),
                    'gudang' => $data->gudang,
                    'department_id' => $data->department_id,
                    'created_by' => auth()->user()->samaccountname,
                ]);
            }
            
            $data->save();
            return response()->json(['message' => 'Success Approve Inventory Transfer Pengeluaran']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Approve Inventory Transfer Pengeluaran: '.$th->getMessage()], 500);
        }
    }

    public function add_item(Request $request)
    {
        if ($request->ajax()) {
            $header_id = $request->input('header_id');
            $id = $request->input('id');
            $item_name = $request->input('item_name');
            $gudang = $request->input('gudang');
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                
                $item_id = InventoryTransferDetail::where('item_id', $id)
                                ->where('header_id', $header_id)
                                ->first();

                $cek_stok = StockItemHelper::checkStock($id, $employee->department_hris_id);

                if ($item_id) {
                    if ($cek_stok >= ($item_id->qty + 1)) {
                        $item_id->qty += 1;
                        $item_id->save();
                    } else {
                        $item_id->qty = $item_id->qty;
                        $item_id->save();
                        return response()->json(['message' => 'Stock item not enough'], 500);
                    }
                } else {
                    if ($cek_stok > 0) {
                        $data = new InventoryTransferDetail();
                        $data->header_id = $header_id;
                        $data->item_id = $id;
                        $data->item_name = $item_name;
                        $data->qty = 1;
                        $data->created_by = auth()->user()->samaccountname;
                        $data->gudang = $gudang;
                        $data->department_id = $employee->department_hris_id;
                        $data->save();
                    } else {
                        return response()->json(['message' => 'Stock item not enough'], 500);
                    }
                }
                return response()->json(['success' => 'Data stored successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error store data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function update_item(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            $qty = $request->input('qty');
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();

                $data = InventoryTransferDetail::find($id);
                $cek_stok = StockItemHelper::checkStock($data->item_id, $employee->department_hris_id);
                
                if ($cek_stok >= $qty) {
                    $data->qty = $qty;
                    $data->save();
                } else {
                    $data->qty = $data->qty;
                    $data->save();
                    return response()->json(['message' => 'Stock item not enough'], 500);
                }
                
                return response()->json(['success' => 'Data updated successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error update data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function delete_item(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            try {
                InventoryTransferDetail::where('id', $id)->delete();
                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error update data: ' . $th->getMessage()], 500);
            }
        }
    }
}