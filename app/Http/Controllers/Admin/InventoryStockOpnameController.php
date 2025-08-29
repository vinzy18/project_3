<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

use App\Helpers\StockItemHelper;

use App\Models\StockOpnameActivity;
use App\Models\StockOpnameItem;
use App\Models\ICT\MasterItemICTStock;
use App\Models\ICT\MasterItemICT;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\SAP\SAPWarehouse;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\IOFactory;

class InventoryStockOpnameController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_inventory_stock_opname'], ['only' => ['index', 'indexData','kartu_stock']]);
        $this->middleware(['permission:inventory_stock_opname_create'], ['only' => ['store']]);
        $this->middleware(['permission:inventory_stock_opname_cancel'], ['only' => ['cancel']]);
        $this->middleware(['permission:inventory_stock_opname_approve'], ['only' => ['approve']]);
        $this->middleware(['permission:inventory_stock_opname_show'], ['only' => ['show']]);
        $this->middleware(['permission:inventory_stock_opname_add_item'], ['only' => ['add_item']]);
        $this->middleware(['permission:inventory_stock_opname_edit_item'], ['only' => ['update_item']]);
        $this->middleware(['permission:inventory_stock_opname_remove_item'], ['only' => ['delete_item']]);
        $this->middleware(['permission:export_excel_so'], ['only' => ['export_opname']]);
    }

    public function index(Request $request)
    {
        $data = [
            "title" => "Inventory Stock Opname",
            "employee" => MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first(),
        ];
        return view('backend.inventory_transfer.stock_opname.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                $data = StockOpnameActivity::where('department_id', $employee->department_hris_id)->orderBy('stock_opname_number', 'desc');
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('tgl_stockopname', function ($row) {
                        if ($row->tgl_stockopname) {
                            return Carbon::parse($row->tgl_stockopname)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y');
                        } else {
                            return null;
                        }
                    })
                    ->editColumn('tgl_posting', function ($row) {
                        if ($row->tgl_posting) {
                            return Carbon::parse($row->tgl_posting)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y');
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
                    ->editColumn('status_so', function($row) {
                        if ($row->status_so == 'draft') {
                            return '<span class="badge bg-warning span_status">Draft</span>';
                        } else if ($row->status_so == 'finished') {
                            return '<span class="badge bg-success span_status">Finished</span>';
                        } else if ($row->status_so == 'cancel') {
                            return '<span class="badge bg-danger span_status">Canceled</span>';
                        }
                    })
                    ->editColumn('so_type', function($row) {
                        if ($row->so_type == 'assets') {
                            return 'ASSET (in This System)';
                        } else if ($row->so_type == 'item') {
                            return 'ITEM (in This System)';
                        } else if ($row->so_type == 'obat/atk') {
                            return 'SAP OPNAME';
                        }
                    })
                    ->addColumn('action', function ($row) {
                        $btn = "";
                        $btn_download = "";

                        if (auth()->user()->can('export_excel_so')) {
                            $btn_download = '
                                <form action="'. route('inventory.stock.opname.export_opname') . '" method="POST">
                                    ' . csrf_field() . '
                                    <input type="hidden" name="so_id" value="'. $row->id .'">
                                    <input type="hidden" name="report_type" value="group_item">
                                    <button type="submit" class="btn btn-info btn-xs btn-square mdi mdi-microsoft-excel"></button>
                                </form>
                            ';
                        }

                        if ($row->status_so == 'draft') {
                            $btn = (auth()->user()->can('inventory_stock_opname_approve') ? '<a
                                        class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve"
                                        data-id="'.$row->id.'"
                                        data-stock_opname_number="'.$row->stock_opname_number.'" ></a> &nbsp;' : '').
                                    (auth()->user()->can('inventory_stock_opname_cancel') ? '<a
                                        class="btn btn-danger btn-xs btn-square mdi mdi-close btn_cancel"
                                        data-id="'.$row->id.'"
                                        data-stock_opname_number="'.$row->stock_opname_number.'" ></a> &nbsp;' : '');
                        }
                        return '
                                ' . (auth()->user()->can('inventory_stock_opname_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('inventory.stock.opname.show', $row->id) . '"></a> &nbsp;' : '') .
                                $btn. ' ' . $btn_download;
                    })
                    ->rawColumns(['action','status_so'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function create()
    {
        $data = [
            "title" => "Create Inventory Stock Opname",
            "department" => MasterDepartment::all(),
            "wh_sap" => SAPWarehouse::all(),
        ];
        return view('backend.inventory_transfer.stock_opname.create', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'so_number' => 'required',
                'tanggal' => 'required',
                'so_type' => 'required',
                'nama_formulir' => 'required',
                'penanggung_jawab' => 'required',
            ]);

            $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();

            if ($employee->department_hris_id == 3) {
                $cek_so = StockOpnameActivity::where('status_so', 'draft')
                                ->where('so_type', $request->so_type)
                                ->where('department_id', $employee->department_hris_id)
                                ->get();

                if ($cek_so->count() > 0) {
                    return redirect()->route('inventory.stock.opname.create')
                            ->with('error','Error Start Stock Opname: There is a draft SO with the same type of SO in this department');
                }
            }

            $opnameModel = new StockOpnameActivity();
            $data = StockOpnameActivity::create([
                'stock_opname_number' => $opnameModel->generateSONumber(),
                'tgl_stockopname' => $request->tanggal,
                'status_so' => 'draft',
                'gudang' => $employee->department_name,
                'department_id' => $employee->department_hris_id,
                'so_type' => $request->so_type,
                'nama_formulir' => $request->nama_formulir,
                'penanggung_jawab' => $request->penanggung_jawab,
                'remarks' => $request->remarks,
                'whs_code' => $request->whs_code,
                'created_by' => auth()->user()->samaccountname,
            ]);

            // Item

            if ($employee->department_hris_id == 3 && $request->so_type != 'obat/atk') {
                $detail = MasterItemICT::where('status', 'ACTIVE')
                            ->where('department_id', $employee->department_hris_id)
                            ->where('item_type', $request->so_type)
                            ->get();

                foreach ($detail as $item) {
                    StockOpnameItem::create([
                        'stock_opname_id' => $data->id,
                        'item_id' => $item->id,
                        'item_name' => $item->nama_item,
                        'qty_sistem' => StockItemHelper::checkStock($item->id, $employee->department_hris_id),
                        'qty_fisik' => 0,
                        'qty_rusak' => 0,
                        'qty_stock' => 0,
                        'qty_selisih' => 0 - StockItemHelper::checkStock($item->id, $employee->department_hris_id),
                        'gudang' => $employee->department_name,
                        'department_id' => $employee->department_hris_id,
                        'created_by' => auth()->user()->samaccountname,
                    ]);
                }
            }

            return redirect()->route('inventory.stock.opname.show', $data->id)
                    ->with('success','Stock Opname has started');
        } catch (\Throwable $th) {
            return redirect()->route('inventory.stock.opname.create')
                    ->with('error','Error Start Stock Opname: '.$th->getMessage());
        }
    }

    public function show($id)
    {
        $header_so = StockOpnameActivity::find($id);
        $data = [
            "title" => "Inventory Stock Opname",
            "header_so" => $header_so,
            "department" => MasterDepartment::all(),
            "wh_sap" => SAPWarehouse::all(),
        ];
        return view('backend.inventory_transfer.stock_opname.show', compact('data'));
    }

    public function detailItem(Request $request)
    {
        if ($request->ajax()) {
            try {
                // Fetch related data with eager loading
                $data = StockOpnameItem::select('stock_opname_items.*', 'stock_opname_activities.status_so')
                            ->join('stock_opname_activities', 'stock_opname_items.stock_opname_id', '=', 'stock_opname_activities.id')
                            ->where('stock_opname_items.stock_opname_id', $request->input('id'))
                            ->orderBy('stock_opname_items.item_name', 'ASC')
                            ->orderBy('stock_opname_items.id', 'ASC');
    
                return DataTables::of($data)
                    ->addColumn('kode_item', function ($row) {
                        return $row->masterItemICT->kode_item ?? $row->item_code;
                    })
                    ->editColumn('qty_fisik', function ($row) {
                        if ($row->status_so === 'draft') {
                            if (auth()->user()->can('inventory_stock_opname_edit_item')) {
                                return '<input type="number" name="qty_fisik" class="form-control form-control-sm input_qty_fisik text-center" min="0" data-id="' . $row->id . '" data-type="qty_fisik" placeholder="Qty Fisik" value="' . $row->qty_fisik . '">';
                            }
                        }
                        return $row->qty_fisik;
                    })
                    ->editColumn('qty_rusak', function ($row) {
                        if ($row->status_so === 'draft') {
                            if (auth()->user()->can('inventory_stock_opname_edit_item')) {
                                return '<input type="number" name="qty_rusak" class="form-control form-control-sm input_qty_rusak text-center" min="0" data-id="' . $row->id . '" data-type="qty_rusak" placeholder="Qty Rusak" value="' . $row->qty_rusak . '">';
                            }
                        }
                        return $row->qty_rusak;
                    })
                    ->editColumn('expired_date', function ($row) {
                        if ($row->status_so === 'draft') {
                            if (auth()->user()->can('inventory_stock_opname_edit_item')) {
                                return '<input type="date" name="expired_date" class="form-control form-control-sm input_exp_date text-center" data-id="' . $row->id . '" data-type="exp_date" placeholder="Exp Date" value="' . $row->expired_date . '">';
                            }
                        }
                        return $row->expired_date;
                    })
                    ->editColumn('catatan', function ($row) {
                        if ($row->status_so === 'draft') {
                            if (auth()->user()->can('inventory_stock_opname_edit_item')) {
                                return '<input type="text" name="catatan" class="form-control form-control-sm input_catatan text-center" data-id="' . $row->id . '" data-type="catatan" placeholder="Catatan" value="' . $row->catatan . '">';
                            }
                        }
                        return $row->catatan;
                    })
                    ->editColumn('rak_number', function ($row) {
                        if ($row->status_so === 'draft') {
                            if (auth()->user()->can('inventory_stock_opname_edit_item')) {
                                return '<input type="text" name="rak_number" class="form-control form-control-sm input_rak_number text-center" data-id="' . $row->id . '" data-type="rak_number" placeholder="Catatan" value="' . $row->rak_number . '">';
                            }
                        }
                        return $row->rak_number;
                    })
                    ->editColumn('rental', function ($row) {
                        if ($row->status_so === 'draft') {
                            if (auth()->user()->can('inventory_stock_opname_edit_item')) {
                                return '<select class="multi-select form-control form-control-sm select2 input_rental" name="rental" data-id="' . $row->id . '" data-type="rental">
                                            <option value="-" ' . ($row->rental == '-' ? 'selected' : '') . '>-</option>
                                            <option value="yes" ' . ($row->rental == 'yes' ? 'selected' : '') . '>Yes</option>
                                        </select>';
                            }
                        }
                        return $row->rental;
                    })
                    ->addColumn('action', function ($row) {
                        if (auth()->user()->can('inventory_stock_opname_remove_item')) {
                            return '<a class="btn btn-danger btn-xs btn-square mdi mdi-delete btn_remove" data-id="' . $row->id . '" data-item_name="' . $row->item_name . '"></a>';
                        }
                    })
                    ->rawColumns(['action', 'qty_fisik', 'qty_rusak', 'expired_date', 'catatan', 'rak_number', 'rental'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function add_item(Request $request)
    {
        if ($request->ajax()) {
            $header_id = $request->input('header_id');
            $so_type = $request->input('so_type');
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();

                if ($so_type != 'obat/atk') {
                    $id = $request->input('id');
                    $kode_item = $request->input('kode_item');
                    $item_name = $request->input('item_name');
                    $sell_uom = $request->input('sell_uom');
                    $gudang = $request->input('gudang');

                    $item_id = StockOpnameItem::where('item_id', $id)
                                ->where('stock_opname_id', $header_id)
                                ->first();

                    if ($item_id) {
                        return response()->json(['message' => 'Item already found in table'], 500);
                    } else {
                        StockOpnameItem::create([
                            'stock_opname_id' => $header_id,
                            'item_id' => $id,
                            'item_code' => $kode_item,
                            'item_name' => $item_name,
                            'satuan' => $sell_uom,
                            'qty_sistem' => StockItemHelper::checkStock($id, $employee->department_hris_id),
                            'qty_fisik' => 0,
                            'qty_rusak' => 0,
                            'qty_stock' => 0,
                            'gudang' => $gudang,
                            'department_id' => $employee->department_hris_id,
                            'created_by' => auth()->user()->samaccountname,
                        ]);
                    }
                } else {
                    $item_code_sap = $request->input('item_code_sap');
                    $item_name_sap = $request->input('item_name_sap');
                    $satuan_sap = $request->input('satuan_sap');
                    $stock_sap = $request->input('stock_sap');
                    $stock_real_sap = $request->input('stock_real_sap');
                    $selisih_sap = $request->input('selisih_sap');
                    $exp_date_sap = $request->input('exp_date_sap');
                    $no_registrasi_sap = $request->input('no_registrasi_sap');
                    $kondisi_sap = $request->input('kondisi_sap');
                    $gudang = $request->input('gudang');
                    $rak_number = $request->input('rak_number');
                    $rental = $request->input('rental');

                    $item_id = MasterItemICT::where('kode_item', $item_code_sap)
                                ->where('department_id', $employee->department_hris_id)
                                ->first()->id ?? null;

                    $qty_sistem = null;
                    if (!is_null($item_id)) {
                        $qty_sistem = StockItemHelper::checkStock($item_id, $employee->department_hris_id);
                    }

                    $sum_fisik = StockOpnameItem::where('stock_opname_id', $header_id)
                                ->where('item_code', $item_code_sap)
                                ->sum('qty_fisik');
                    $sum_rusak = StockOpnameItem::where('stock_opname_id', $header_id)
                                ->where('item_code', $item_code_sap)
                                ->sum('qty_rusak');
                    
                    $qty_selisih = $stock_sap - $stock_real_sap;
                    if ($sum_fisik != 0) {
                        $qty_selisih = $stock_sap - ((int)$sum_fisik + (int)$sum_rusak + (int)$stock_real_sap);
                    }

                    $qty_fisik = 0;
                    $qty_rusak = 0;
                    if ($kondisi_sap == 'good') {
                        $qty_fisik = $stock_real_sap;
                    } else if ($kondisi_sap == 'not') {
                        $qty_rusak = $stock_real_sap;
                        $qty_selisih = $stock_sap - ((int)$sum_fisik + (int)$sum_rusak + (int)$stock_real_sap);
                    }

                    $qty_fisik = 0;
                    $qty_rusak = 0;
                    if ($kondisi_sap == 'good') {
                        $qty_fisik = $stock_real_sap;
                    } else if ($kondisi_sap == 'not') {
                        $qty_rusak = $stock_real_sap;
                    }

                    StockOpnameItem::create([
                        'stock_opname_id' => $header_id,
                        'item_id' => $item_id,
                        'item_code' => $item_code_sap,
                        'item_name' => $item_name_sap,
                        'satuan' => $satuan_sap,
                        'qty_sap' => $stock_sap,
                        'qty_sistem' => $qty_sistem,
                        'qty_fisik' => $qty_fisik,
                        'qty_rusak' => $qty_rusak,
                        'qty_fisik' => $qty_fisik,
                        'qty_rusak' => $qty_rusak,
                        'qty_stock' => $stock_real_sap,
                        'qty_selisih' => $qty_selisih,
                        'gudang' => $gudang,
                        'expired_date' => $exp_date_sap,
                        'no_registrasi' => $no_registrasi_sap,
                        'kondisi' => $kondisi_sap,
                        'rak_number' => $rak_number,
                        'rental' => $rental,
                        'department_id' => $employee->department_hris_id,
                        'created_by' => auth()->user()->samaccountname,
                    ]);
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
            $id = (int) $request->input('id');
            $input_value = $request->input('input_value');
            $type = $request->input('type');
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
                
                $data = StockOpnameItem::find($id);
                $header = StockOpnameActivity::find($data->stock_opname_id);
                
                if ($header->so_type != 'obat/atk') {
                    $qty_selisih = $data->qty_sistem - ((int)$input_value + $data->qty_rusak);
                    $qty_selisih_rusak = $data->qty_sistem - ((int)$input_value + $data->qty_fisik);
                } else {
                    $sum_fisik = StockOpnameItem::where('stock_opname_id', $data->stock_opname_id)
                                ->where('item_code', $data->item_code)
                                ->where('id', '!=', $data->id)
                                ->sum('qty_stock');

                    $qty_selisih = $data->qty_sap - ((int) $input_value + $data->qty_rusak);
                    $qty_selisih_rusak = $data->qty_sap - ((int) $input_value + $data->qty_rusak);
                    if ($sum_fisik != 0) {
                        $qty_selisih = $data->qty_sap - (int)$sum_fisik - ((int)$input_value + $data->qty_rusak);
                        $qty_selisih_rusak = $data->qty_sap - (int)$sum_fisik - ((int)$input_value + $data->qty_fisik);
                    }
                }

                if ($type == 'qty_fisik') {
                    $data->qty_fisik = (int) $input_value;
                    $data->qty_stock = (int) $input_value + (int) $data->qty_rusak;
                    $data->qty_selisih = (int) $qty_selisih;
                } else if ($type == 'qty_rusak') {
                    $data->qty_rusak = (int) $input_value;
                    $data->qty_stock = (int) $input_value + (int) $data->qty_fisik;
                    $data->qty_selisih = (int) $qty_selisih_rusak;
                } else if ($type == 'exp_date') {
                    $data->expired_date = null;
                    if ($input_value) {
                        $data->expired_date = Carbon::parse($input_value)->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d');
                    }
                } else if ($type == 'catatan') {
                    $data->catatan = (string) $input_value;
                } else if ($type == 'rak_number') {
                    $data->rak_number = (string) $input_value;
                } else if ($type == 'rental') {
                    $data->rental = (string) $input_value;
                }
                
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
                StockOpnameItem::where('id', $id)->delete();
                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error update data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function approve(Request $request)
    {
        try {
            $transaction_date = Carbon::parse(date('Y-m-d H:i:s'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s');

            $data = StockOpnameActivity::find($request->input('id'));
            $data->status_so = 'finished';
            $data->tgl_posting = Carbon::parse(date('Y-m-d'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d');
            $data->transaction_date = $transaction_date;

            if ($data->so_type != 'obat/atk') {
                $detail = StockOpnameItem::where('stock_opname_id', $request->input('id'))->get();
                // Validasi stok
                // foreach ($detail as $item) {
                //     if ($item->qty_stock < $item->qty_sistem) {
                //         return response()->json(['error' => 'Stock not match for item: ' . $item->item_name], 500);
                //     }
                // }

                foreach ($detail as $item) {
                    MasterItemICTStock::create([
                        'activity_type' => 'Stock Opname',
                        'item_id' => $item->item_id,
                        'item_name' => $item->item_name,
                        'relation_from' => $data->gudang,
                        'relation_name' => $data->gudang,
                        'quantity' => $item->qty_stock,
                        'qty_unit' => $item->qty_stock,
                        'instock' => $item->qty_stock,
                        'outstock' => 0,
                        'qty_sistem' => $item->qty_sistem,
                        'qty_rusak' => $item->qty_rusak,
                        'catatan' => $item->catatan . ' - ' . $data->stock_opname_number,
                        'transaction_date' => $transaction_date,
                        'gudang' => $data->gudang,
                        'department_id' => $data->department_id,
                        'created_by' => auth()->user()->samaccountname,
                    ]);
                }
            } else {
                $detail = StockOpnameItem::where('stock_opname_id', $request->input('id'))->get()->toArray();

                $newArray = [];
                // foreach ($detail as $item) {
                //     // Check if item_id is not null
                //     if (!is_null($item['item_id'])) {
                //         $itemId = $item['item_id'];

                //         // Check if item_id already exists in the new array
                //         if (isset($newArray[$itemId])) {
                //             // Update the values by adding the quantities
                //             $newArray[$itemId]['quantity'] += $item['qty_stock'];
                //             $newArray[$itemId]['qty_unit'] += $item['qty_stock'];
                //             $newArray[$itemId]['instock'] += $item['qty_stock'];
                //             $newArray[$itemId]['qty_fisik'] += $item['qty_fisik'];
                //             $newArray[$itemId]['qty_stock'] += $item['qty_stock'];
                //             $newArray[$itemId]['qty_rusak'] += $item['qty_rusak'];
                //         } else {
                //             // If item_id is not found, insert a new entry in the new array
                //             $newArray[$itemId] = [
                //                 'activity_type' => 'Stock Opname',
                //                 'item_id' => $item['item_id'],
                //                 'item_name' => $item['item_name'],
                //                 'relation_from' => $data->gudang,
                //                 'relation_name' => $data->gudang,
                //                 'quantity' => $item['qty_stock'],
                //                 'qty_unit' => $item['qty_stock'],
                //                 'instock' => $item['qty_stock'],
                //                 'outstock' => 0,
                //                 'qty_sistem' => $item['qty_sistem'],
                //                 'qty_fisik' => $item['qty_fisik'],
                //                 'qty_stock' => $item['qty_stock'],
                //                 'qty_rusak' => $item['qty_rusak'],
                //                 'catatan' => $item['catatan'] . ' - ' . $data->stock_opname_number,
                //                 'transaction_date' => $transaction_date,
                //                 'gudang' => $data->gudang,
                //                 'department_id' => $data->department_id,
                //                 'created_by' => auth()->user()->samaccountname,
                //             ];
                //         }
                //     }
                // }

                // if (count($newArray) > 0) {
                //     // Use the values of $newArray and insert them one by one
                //     foreach (array_values($newArray) as $record) {
                //         MasterItemICTStock::create($record); // Create each record
                //     }
                // }
            }

            $data->save();

            return response()->json(['message' => 'Success Posting Inventory Stock Opname']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Posting Inventory Stock Opname: '.$th->getMessage()], 500);
        }
    }

    public function cancel(Request $request)
    {
        try {
            $data = StockOpnameActivity::find($request->input('id'));
            $data->status_so = 'cancel';
            $data->save();
            return response()->json(['message' => 'Success Cancel Inventory Stock Opname']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Cancel Inventory Stock Opname: '.$th->getMessage()], 500);
        }
    }

    public function search_item_sap(Request $request)
    {
        if ($request->ajax()) {
            $item_code = $request->input('params');
            $whs_code = $request->input('whs_code');

            try {
                $item_sap = $this->getItemSAP($item_code, $whs_code);

                if (count($item_sap) > 0) {
                    $arr_result = [
                        'ItemCode' => $item_sap[0]['ItemCode'],
                        'ItemName' => $item_sap[0]['ItemName'],
                        'WhsCode' => $item_sap[0]['WhsCode'],
                        'OnHand' => $item_sap[0]['OnHand'],
                        'UgpCode' => $item_sap[0]['UgpCode'],
                        'InvntryUom' => $item_sap[0]['InvntryUom'],
                    ];
                } else {
                    return response()->json(['error' => 'Item Code not found in SAP'], 500);
                }
                // dd($arr_result);

                echo json_encode($arr_result);
            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error search item from SAP: ' . $th->getMessage()], 500);
            }
        }
    }

    public function export_opname(Request $request)
    {
        $so_id = $request->input('so_id');
        $report_type = $request->input('report_type');

        if ($report_type == 'list_all') {
            $this->export_list_all_so($so_id);
        } else if ($report_type == 'group_item') {
            $this->export_group_item_so($so_id);
        }
    }

    private function export_list_all_so($so_id)
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Asset Management')
                ->setLastModifiedBy('Asset Management')
                ->setTitle('Office 2007 XLSX Stock Opname')
                ->setSubject('Office 2007 XLSX Stock Opname')
                ->setDescription('Stock Opname document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('Stock Opname result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Add some data
            $sheet->setCellValue('A1', 'SO Number')
                ->setCellValue('B1', 'Item Code')
                ->setCellValue('C1', 'Item Name')
                ->setCellValue('D1', 'In Stock')
                ->setCellValue('E1', 'Qty Fisik')
                ->setCellValue('F1', 'Qty Rusak')
                ->setCellValue('G1', 'Selisih')
                ->setCellValue('H1', 'Stock UoM')
                ->setCellValue('I1', 'Expire Date')
                ->setCellValue('J1', 'No Registrasi AKL/Batch/LOT')
                ->setCellValue('K1', 'Kondisi')
                ->setCellValue('L1', 'Rak Number')
                ->setCellValue('M1', 'Rental')
                ->setCellValue('N1', 'Created By')
                ->setCellValue('O1', 'Created Time');

            $data = StockOpnameActivity::find($so_id);
            $detail = StockOpnameItem::where('stock_opname_id', $so_id)
                        ->orderBy('item_name', 'ASC')
                        ->orderBy('id', 'ASC')
                        ->get();

            $row = 2;
            foreach ($detail as $res) {
                $created_at = Carbon::parse($res->created_at)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';

                $instock = $res->qty_sistem;
                if ($data->so_type == 'obat/atk') {
                    $instock = $res->qty_sap;
                }

                $expired_date = '';
                if (!empty($res->expired_date)) {
                    $expired_date = Carbon::parse($res->expired_date)->format('d/m/Y') ?? '';
                }

                $kondisi = '-';
                if (!empty($res->kondisi)) {
                    if ($res->kondisi == 'good') {
                        $kondisi = 'Good';
                    } elseif ($res->kondisi == 'not') {
                        $kondisi = 'Not Good';
                    }
                }

                $rental = 'No';
                if ($res->rental == 'yes') {
                    $rental = 'Yes';
                }

                $kondisi = '-';
                if (!empty($res->kondisi)) {
                    if ($res->kondisi == 'good') {
                        $kondisi = 'Good';
                    } elseif ($res->kondisi == 'not') {
                        $kondisi = 'Not Good';
                    }
                }

                $rental = 'No';
                if ($res->rental == 'yes') {
                    $rental = 'Yes';
                }

                $sheet->setCellValue('A' . $row, $data->stock_opname_number)
                    ->setCellValue('B' . $row, $res->item_code)
                    ->setCellValue('C' . $row, $res->item_name)
                    ->setCellValue('D' . $row, $instock)
                    ->setCellValue('E' . $row, $res->qty_fisik)
                    ->setCellValue('F' . $row, $res->qty_rusak)
                    ->setCellValue('G' . $row, $res->qty_selisih)
                    ->setCellValue('H' . $row, $res->satuan)
                    ->setCellValue('I' . $row, $expired_date)
                    ->setCellValue('J' . $row, $res->no_registrasi)
                    ->setCellValue('K' . $row, $kondisi)
                    ->setCellValue('L' . $row, $res->rak_number)
                    ->setCellValue('M' . $row, $rental)
                    ->setCellValue('N' . $row, $res->created_by)
                    ->setCellValue('O' . $row, $created_at);
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A1:O1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A1:O' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            $sheet->getStyle('H2:H' . ($row - 1))->getNumberFormat()->setFormatCode('DD/MM/YYYY');

            // Set auto size for columns
            foreach (range('A', 'O') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'SO - '.$data->nama_formulir.'.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            return true;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            dd($th->getMessage());
        }
    }

    private function export_group_item_so($so_id)
    {
        try {
            // Create new Spreadsheet object
            $spreadsheet = new Spreadsheet();

            // Set document properties
            $spreadsheet->getProperties()->setCreator('Asset Management')
                ->setLastModifiedBy('Asset Management')
                ->setTitle('Office 2007 XLSX Stock Opname')
                ->setSubject('Office 2007 XLSX Stock Opname')
                ->setDescription('Stock Opname document for Office 2007 XLSX, generated using PHP classes.')
                ->setKeywords('office 2007 openxml php')
                ->setCategory('Stock Opname result file');
            $sheet = $spreadsheet->getActiveSheet();

            // Add some data
            $sheet->setCellValue('A1', 'SO Number')
                ->setCellValue('B1', 'Item Code')
                ->setCellValue('C1', 'Item Name')
                ->setCellValue('D1', 'In Stock')
                ->setCellValue('E1', 'Qty Fisik')
                ->setCellValue('F1', 'Qty Rusak')
                ->setCellValue('G1', 'Selisih')
                ->setCellValue('H1', 'Stock UoM')
                ->setCellValue('I1', 'Expire Date')
                ->setCellValue('J1', 'No Registrasi AKL/Batch/LOT')
                ->setCellValue('K1', 'Kondisi');

            $data = StockOpnameActivity::find($so_id);
            $detail = StockOpnameItem::where('stock_opname_id', $so_id)
                        ->orderBy('item_name', 'ASC')
                        ->orderBy('id', 'ASC')
                        ->get()
                        ->toArray();

            $newArray = [];
            foreach ($detail as $item) {
                $id = $item['item_code'];

                // Check if item_id already exists in the new array
                if (isset($newArray[$id])) {
                    // Update the values by adding the quantities
                    // $newArray[$id]['qty_sistem'] += $item['qty_sistem'];
                    // $newArray[$id]['qty_sap'] += $item['qty_sap'];
                    $newArray[$id]['qty_fisik'] += $item['qty_fisik'];
                    $newArray[$id]['qty_rusak'] += $item['qty_rusak'];
                    $newArray[$id]['qty_selisih'] += $item['qty_selisih'];

                    if (!empty($item['expired_date'])) {
                        // If the existing expired_date is empty or the new one is earlier
                        if (empty($newArray[$id]['expired_date']) ||
                            (strtotime($item['expired_date']) < strtotime($newArray[$id]['expired_date']))) {
                            $newArray[$id]['expired_date'] = $item['expired_date'];
                        }
                    }
                } else {
                    // If item_id is not found, insert a new entry in the new array
                    $newArray[$id] = [
                        'relation_from' => $data->stock_opname_number,
                        'item_code' => $item['item_code'],
                        'item_name' => $item['item_name'],
                        'qty_sistem' => $item['qty_sistem'],
                        'qty_sap' => $item['qty_sap'],
                        'qty_rusak' => $item['qty_rusak'],
                        'qty_fisik' => $item['qty_fisik'],
                        'qty_selisih' => $item['qty_selisih'],
                        'satuan' => $item['satuan'],
                        'expired_date' => $item['expired_date'],
                        'no_registrasi' => $item['no_registrasi'],
                        'kondisi' => $item['kondisi'],
                        'created_at' => $item['created_at'],
                        'created_by' => $item['created_by'],
                    ];
                }
            }

            $row = 2;
            foreach (array_values($newArray) as $res) {
                $created_at = Carbon::parse($res['created_at'])->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y H:i:s') ?? '';

                $instock = $res['qty_sistem'];
                if ($data->so_type == 'obat/atk') {
                    $instock = $res['qty_sap'];
                }

                $selisih = $instock - ($res['qty_fisik'] + $res['qty_rusak']);

                $expired_date = '';
                if (!empty($res['expired_date'])) {
                    $expired_date = Carbon::parse($res['expired_date'])->format('d/m/Y') ?? '';
                }

                $sheet->setCellValue('A' . $row, $data['stock_opname_number'])
                    ->setCellValue('B' . $row, $res['item_code'])
                    ->setCellValue('C' . $row, $res['item_name'])
                    ->setCellValue('D' . $row, $instock)
                    ->setCellValue('E' . $row, $res['qty_fisik'])
                    ->setCellValue('F' . $row, $res['qty_rusak'])
                    ->setCellValue('G' . $row, $selisih)
                    ->setCellValue('H' . $row, $res['satuan'])
                    ->setCellValue('I' . $row, $expired_date)
                    ->setCellValue('J' . $row, $res['no_registrasi'])
                    ->setCellValue('K' . $row, $res['kondisi']);
                $row++;
            }

            // Style the header row
            $sheet->getStyle('A1:K1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '4CAF50',
                    ],
                ],
            ]);

            // Add borders to the data rows
            $sheet->getStyle('A1:K' . ($row - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]);

            $sheet->getStyle('H2:H' . ($row - 1))->getNumberFormat()->setFormatCode('DD/MM/YYYY');

            // Set auto size for columns
            foreach (range('A', 'K') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Write the file to the browser
            $writer = new Xlsx($spreadsheet);
            $fileName = 'SO - '.$data->nama_formulir.'.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            return true;
        } catch (\Throwable $th) {
            // Handle the exception here, e.g., log it or return an error message
            dd($th->getMessage());
        }
    }

    private function getItemSAP($item_code, $whs_code)
    {
        try {
            $api = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withBody(json_encode([
                "item_code" => $item_code,
                "whs_code" => $whs_code,
            ]), 'application/json')->get(
                env('API_SERVICE_URL') . '/sap/search_item_sap'
            );
            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);
            return $decode['data'];
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error search item from SAP: ' . $th->getMessage()], 500);
        }
    }
}