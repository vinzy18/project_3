<?php

namespace App\Http\Controllers\Admin\ICT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

use App\Helpers\StockItemHelper;

use App\Models\ICT\MasterItemICT;
use App\Models\ICT\MasterItemICTStock;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\SAP\SAPItemGroup;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetManagement\FixAssetMasterAcc;
use App\Models\AssetManagement\ConfigurationAssetDepartment;

class MasterItemICTController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_master_item_ict'], ['only' => ['index', 'indexData','kartu_stock']]);
        $this->middleware(['permission:master_item_ict_create'], ['only' => ['store']]);
        $this->middleware(['permission:master_item_ict_update'], ['only' => ['store']]);
        $this->middleware(['permission:master_item_ict_destroy'], ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $item_groups = SAPItemGroup::whereNotIn('ItmsGrpCod', [114, 121, 101])->get();
        $data = [
            "title" => "Manage Item Master",
            "item_groups" => $item_groups,
        ];
        return view('backend.master_item_ict.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $data = MasterItemICT::where('department_id', $employee->department_hris_id)->orderBy('nama_item', 'asc');
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('min_max_stock', function ($row) {
                        return $row->min_stock . ' / ' . $row->max_stock;
                    })
                    ->editColumn('stock', function ($row) {
                        return StockItemHelper::checkStock($row->id, $row->department_id);
                    })
                    ->editColumn('status', function($row) {
                        if ($row->status == 'ACTIVE') {
                            return '<span class="badge bg-success">Active</span>';
                        } else {
                            return '<span class="badge bg-danger">Inactive</span>';
                        }
                    })
                    ->addColumn('action', function ($row) {
                        $btn = '';
                        if ($row->item_type == 'assets') {
                            $btn = (auth()->user()->can('access_master_item_ict') ? '<a
                                    class="btn btn-info btn-xs btn-square mdi mdi-view-list btn_assets"
                                    title="View Fix Asset List"
                                    data-id="'.$row->id.'"
                                    data-kode_item="'.$row->kode_item.'"
                                    data-department_id="'.$row->department_id.'"
                                    data-nama_item="'.$row->nama_item.'" ></a>'. 
                                    '<a
                                    class="btn btn-dark btn-xs btn-square mdi mdi-source-branch-sync btn_generate"
                                    title="Generate Fix Asset Master"
                                    data-id="'.$row->id.'"
                                    data-kode_item="'.$row->kode_item.'"
                                    data-department_id="'.$row->department_id.'"
                                    data-nama_item="'.$row->nama_item.'" ></a>' : '');
                        }
                        return '
                            <form id="deleteForm' .$row->id. '" action="' . route('ict.item.master.destroy', $row->id) . '" method="POST" onsubmit="return confirmDelete('.$row->id.')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') .
                                $btn . '
                                ' . (auth()->user()->can('master_item_ict_update') ? '<a
                                        class="btn btn-success btn-xs btn-square mdi mdi-pencil btn_update"
                                        title="Edit Item Master"
                                        data-id="'.$row->id.'"
                                        data-kode_item="'.$row->kode_item.'"
                                        data-nama_item="'.$row->nama_item.'"
                                        data-item_group="'.$row->item_group.'"
                                        data-purc_uom="'.$row->purc_uom.'"
                                        data-sell_uom="'.$row->sell_uom.'"
                                        data-min_stock="'.$row->min_stock.'"
                                        data-max_stock="'.$row->max_stock.'"
                                        data-item_type="'.$row->item_type.'"
                                        data-status="'.$row->status.'" ></a>' : '') . '
                                ' . (auth()->user()->can('master_item_ict_destroy') ? '<button type="submit" class="btn btn-danger btn-xs btn-square mdi mdi-delete"></button>' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action','status'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function store(Request $request)
    {
        try {
            if ($request->ajax()) {

                if (!empty($request->input('id'))) {
                    $data = MasterItemICT::find($request->input('id'));
                    $this->validate($request, [
                        'nama_item' => 'required|unique:master_item_ict,nama_item,' . $data->id,
                        'item_group' => 'required',
                        // 'purc_uom' => 'required',
                        // 'sell_uom' => 'required',
                        // 'min_stock' => 'required',
                        // 'max_stock' => 'required',
                        'item_type' => 'required',
                        'status' => 'required',
                    ]);

                    $data->kode_item = $request->input('kode_item');
                    $data->nama_item = strtoupper($request->input('nama_item'));
                    $data->item_group = strtoupper($request->input('item_group'));
                    // $data->purc_uom = strtoupper($request->input('purc_uom'));
                    // $data->sell_uom = strtoupper($request->input('sell_uom'));
                    // $data->min_stock = $request->input('min_stock');
                    // $data->max_stock = $request->input('max_stock');
                    $data->item_type = $request->input('item_type');
                    $data->status = $request->input('status');
                    $data->updated_by = auth()->user()->samaccountname;
                    $data->save();
                } else {
                    $this->validate($request, [
                        'nama_item' => 'required|unique:master_item_ict,nama_item',
                        'item_group' => 'required',
                        // 'purc_uom' => 'required',
                        // 'sell_uom' => 'required',
                        // 'min_stock' => 'required',
                        // 'max_stock' => 'required',
                        'item_type' => 'required',
                        'status' => 'required',
                    ]);
                    // Generate the ticket number
                    $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();

                    if ($request->input('kode_item')) {
                        $item_code = $request->input('kode_item');
                    } else {
                        $item = new MasterItemICT();
                        $item_code = $item->generateItemCodeICT($employee->department_hris_id);
                    }

                    $data = MasterItemICT::create([
                        'kode_item' => $item_code,
                        'nama_item' => strtoupper($request->input('nama_item')),
                        'item_group' => strtoupper($request->input('item_group')),
                        // 'purc_uom' => strtoupper($request->input('purc_uom')),
                        // 'sell_uom' => strtoupper($request->input('sell_uom')),
                        // 'min_stock' => $request->input('min_stock'),
                        // 'max_stock' => $request->input('max_stock'),
                        'item_type' => $request->input('item_type'),
                        'status' => $request->input('status'),
                        'gudang' => $employee->department_name,
                        'department_id' => $employee->department_hris_id,
                        'created_by' => auth()->user()->samaccountname,
                    ]);
                }
                if ($data) {
                    return response()->json(['success' => 'Data saved successfully'], 200);
                } else {
                    return response()->json(['message' => 'Data failed to save'], 500);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error Save Item Master: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $data = MasterItemICT::find($id);
            if ($data->status == 'ACTIVE') {
                return redirect()->route('ict.item.master.index')
                        ->with('error','Item Master was active, please inactive first');
            } else {
                $data->deleted_by = auth()->user()->samaccountname;
                $data->save();
                MasterItemICT::where('id', $id)->delete();
                return redirect()->route('ict.item.master.index')
                        ->with('success', 'Item Master deleted successfully');
            }
        } catch (\Exception $e) {
            // Log or handle the error
            return redirect()->route('ict.item.master.index')
                    ->with('error','Error Delete Item Master: '.$e->getMessage());
        }
    }

    public function kartu_stock(Request $request)
    {
        if ($request->ajax()) {
            try {
                $item = MasterItemICT::find($request->input('id'));
                $data = MasterItemICTStock::where('item_id', $request->input('id'))
                            ->where('department_id', $item->department_id)
                            ->orderBy('id', 'ASC')
                            ->get();
                $arr_result = array();
                $last_stock = 0;
                foreach ($data as $row){
                    if ($row->activity_type == 'Stock Opname') {
                        $saldo = $row->instock;
                    } else if ($row->activity_type == 'Penerimaan') {
                        $saldo = $last_stock + $row->instock;
                    } else if ($row->activity_type == 'Pengeluaran') {
                        $saldo = $last_stock - $row->outstock;
                    }
                    $arr_result[] = array(
                        'tanggal'   	    => Carbon::parse($row->transaction_date)->format('d/m/Y'),
                        'relasi'   	        => $row->relation_name,
                        'keterangan'   	    => $row->activity_type,
                        'qty'   	        => $row->quantity,
                        'in'   	            => $row->instock,
                        'out'   	        => $row->outstock,
                        'saldo'   	        => $saldo,
                        'created_by'   	    => $row->created_by,
                    );
                    $last_stock = $saldo;
                }
                return response()->json(['success' => 'Data kartu stock successfully', 'data' => $arr_result], 200);
            } catch (\Exception $e) {
                return response()->json(['message' => 'Error Get Kartu Stock: ' . $e->getMessage()], 500);
            }
        }
    }

    public function viewAssets(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = FixAssetsMaster::where('inventory_number', $request->input('kode_item'))
                            ->where('asset_department_id', $request->input('department_id'))
                            ->orderBy('fix_asset_number', 'ASC')
                            ->get();
                $arr_result = array();
                foreach ($data as $row){
                    $status = '';
                    if ($row->asset_status == 'available') {
                        $status = '<span class="badge bg-success">Available</span>';
                    } else if ($row->asset_status == 'used') {
                        $status = '<span class="badge bg-warning">Used</span>';
                    } else if ($row->asset_status == 'damaged') {
                        $status = '<span class="badge bg-danger">Damaged</span>';
                    }
                    $arr_result[] = array(
                        'fix_asset_number'      => $row->fix_asset_number,
                        'fix_asset_name'   	    => $row->fix_asset_name,
                        'category_item_name'   	=> $row->category_item_name,
                        'serial_number'   	    => $row->serial_number,
                        'asset_location_name'   => $row->asset_location_name,
                        'asset_status'   	    => $status,
                        'asset_condition'   	=> $row->asset_condition,
                    );
                }
                return response()->json(['success' => 'Data Asset', 'data' => $arr_result], 200);
            } catch (\Exception $e) {
                return response()->json(['message' => 'Error Get Asset Data: ' . $e->getMessage()], 500);
            }
        }
    }

    public function generateFixAsset(Request $request)
    {
        if ($request->ajax()) {
            try {
                $kode_item = $request->input('kode_item');
                $nama_item = $request->input('nama_item');
                $department_id = $request->input('department_id');
                $jumlah_asset = $request->input('jumlah_asset');

                if ($jumlah_asset < 1) {
                    return response()->json(['message' => 'Jumlah Asset tidak boleh kurang dari 1'], 500);
                }
                $this->validate($request, [
                    'item_id' => 'required',
                    'jumlah_asset' => 'required|numeric|min:1',
                ]);

                $item = MasterItemICT::find($request->input('item_id'));
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();

                $arr_result = array();
                for ($i = 0; $i < $jumlah_asset; $i++) {

                    $fix_asset_number = $this->generateFixAssetNumber($item->department_id);

                    $data = FixAssetsMaster::create([
                        'fix_asset_number' => $fix_asset_number,
                        'fix_asset_name' => $item->nama_item,
                        'asset_department_id' => $item->department_id,
                        'asset_department_name' => $item->gudang,
                        'inventory_number' => $item->kode_item,
                        'asset_status' => 'available',
                        'asset_condition' => 'good',
                        'sync_stock' => 'yes',
                        'created_by' => auth()->user()->samaccountname,
                        'created_at' => Carbon::parse(date('Y-m-d H:i:s'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s'),
                    ]);

                    FixAssetMasterAcc::create([
                        'asset_id' => $data->id,
                        'item_id' => $item->id,
                        "qty" => 1,
                        "sync_stock" => 'no',
                    ]);

                    MasterItemICTStock::create([
                        'activity_type' => 'Penerimaan',
                        'item_id' => $item->id,
                        'item_name' => $item->nama_item,
                        'relation_from' => 'Medical Distribution & Calibration (MDC)',
                        'relation_name' => 'MDC - GENERATE NEW ASSET ['.$fix_asset_number.']',
                        'quantity' => 1,
                        'qty_unit' => 1,
                        'instock' => 1,
                        'outstock' => 0,
                        'qty_sistem' => 1,
                        'qty_rusak' => 0,
                        'catatan' => $fix_asset_number,
                        'transaction_date' => Carbon::parse(date('Y-m-d H:i:s'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s'),
                        'gudang' => $item->gudang ?? null,
                        'department_id' => $item->department_id,
                        'asset_id' => $data->id,
                        'created_by' => auth()->user()->samaccountname,
                    ]);
                }

                return response()->json(['message' => 'Fix Asset generated successfully', 200]);
            } catch (\Exception $e) {
                return response()->json(['message' => 'Error Generate Fix Asset Data: ' . $e->getMessage()], 500);
            }
        }
    }

    protected function generateFixAssetNumber($department_id)
    {
        $first_code = 'FA-';
        if ($department_id == 16) {
            $first_code = 'FA-88-';
        } else if ($department_id == 3) {
            $first_code = 'FA-99-';
        } 
        $last_kode_item = FixAssetsMaster::where('fix_asset_number', 'like', $first_code.'%')->orderBy('fix_asset_number', 'desc')->first(); 

        if ($last_kode_item) {
            // Get the last sequence number and increment it
            $lastSequenceNumber = (int) substr($last_kode_item->fix_asset_number, -6); 
            $item_code = $first_code . str_pad($lastSequenceNumber + 1, 6, '0', STR_PAD_LEFT); 
        } else {
            // No tickets for the current month, start with 000001 
            $item_code = $first_code . '000001'; 
        }
        return $item_code;
    }
}