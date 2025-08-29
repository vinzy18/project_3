<?php

namespace App\Http\Controllers\Admin\ICT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

use App\Models\InventoryTransferHeader;
use App\Models\InventoryTransferDetail;
use App\Models\InventoryTransferItemTemp;
use App\Models\ICT\MasterItemICTStock;
use App\Models\ICT\MasterItemICT;
use App\Models\AssetManagement\ConfigurationAssetDepartment;
use App\Models\HRIS\MasterEmployee;

class InventoryTransferPenerimaanController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_inventory_transfer_penerimaan_ict'], ['only' => ['index', 'indexData','kartu_stock']]);
        $this->middleware(['permission:inventory_transfer_penerimaan_ict_create'], ['only' => ['store']]);
        $this->middleware(['permission:inventory_transfer_penerimaan_ict_cancel'], ['only' => ['cancel']]);
        $this->middleware(['permission:inventory_transfer_penerimaan_ict_approve'], ['only' => ['approve']]);
    }

    public function index(Request $request)
    {
        $data = [
            "title" => "Inventory Transfer Penerimaan",
            "employee" => MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first(),
        ];
        return view('backend.inventory_transfer.penerimaan.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $data = InventoryTransferHeader::where('department_id', $employee->department_hris_id)->where('operation', 'in')->orderBy('no_transfer', 'desc')->get();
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
                            $btn = (auth()->user()->can('inventory_transfer_penerimaan_ict_approve') ? '<a 
                                        class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve"
                                        data-id="'.$row->id.'"
                                        data-no_transfer="'.$row->no_transfer.'" ></a> &nbsp;' : '').
                                    (auth()->user()->can('inventory_transfer_penerimaan_ict_cancel') ? '<a 
                                        class="btn btn-danger btn-xs btn-square mdi mdi-close btn_cancel"
                                        data-id="'.$row->id.'"
                                        data-no_transfer="'.$row->no_transfer.'" ></a> &nbsp;' : '');
                        }
                        return '
                                ' . (auth()->user()->can('access_inventory_transfer_penerimaan_ict') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.transfer.penerimaan.show', $row->id) . '"></a> &nbsp;' : '') . 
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
            "title" => "Create Receiving Inventory Transfer",
            "department" => $department,
        ];
        return view('backend.inventory_transfer.penerimaan.create', compact('data'));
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
                'no_transfer' => $transferModel->generateTransferNumber('in'),
                'tanggal' => $request->tanggal,
                'relation_from' => $request->relation_from,
                'relation_from_text' => $request->relation_from_text,
                'relation_to' => $employee->department_name,
                'catatan' => $request->catatan,
                'operation' => 'in',
                'status' => 'draft',
                'gudang' => $employee->department_name,
                'department_id' => $employee->department_hris_id,
                'created_by' => auth()->user()->samaccountname,	
            ]);

            $detail = InventoryTransferItemTemp::where('created_by', auth()->user()->samaccountname)
                            ->where('operation', 'in')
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
                            ->where('operation', 'in')
                            ->where('department_id', $employee->department_hris_id)
                            ->delete();
            return redirect()->route('ict.transfer.penerimaan.index')
                    ->with('success','Success Create Inventory Transfer Penerimaan');
        } catch (\Exception $e) {
            return redirect()->route('ict.transfer.penerimaan.create')
                    ->with('error','Error Create Inventory Transfer Penerimaan: '.$e->getMessage());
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
                        return (auth()->user()->can('inventory_transfer_penerimaan_ict_create') ? '<a 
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
            "title" => "Inventory Transfer Penerimaan",
            "header_transfer" => $header_transfer,
            "department" => $department,
        ];
        return view('backend.inventory_transfer.penerimaan.show', compact('data'));
    }

    public function cancel(Request $request)
    {
        try {
            $data = InventoryTransferHeader::find($request->input('id'));
            $data->status = 'cancel';
            $data->save();
            return response()->json(['message' => 'Success Cancel Inventory Transfer Penerimaan']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Cancel Inventory Transfer Penerimaan: '.$th->getMessage()], 500);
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

            if ($data->relation_from == 'ASSET' || $data->relation_from == 'LAINNYA') {
                $relation_name = $data->relation_from_text;
            } else {
                $relation_name = $data->relation_from;
            }

            $detail = InventoryTransferDetail::where('header_id', $request->input('id'))->get();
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
                    'relation_from' => $data->relation_from,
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
            return response()->json(['message' => 'Success Approve Inventory Transfer Penerimaan']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Approve Inventory Transfer Penerimaan: '.$th->getMessage()], 500);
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

                if ($item_id) {
                    $item_id->qty += 1;
                    $item_id->save();
                } else {
                    $data = new InventoryTransferDetail();
                    $data->header_id = $header_id;
                    $data->item_id = $id;
                    $data->item_name = $item_name;
                    $data->qty = 1;
                    $data->created_by = auth()->user()->samaccountname;
                    $data->gudang = $gudang;
                    $data->department_id = $employee->department_hris_id;
                    $data->save();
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
                $data = InventoryTransferDetail::find($id);
                $data->qty = $qty;
                $data->save();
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