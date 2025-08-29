<?php

namespace App\Http\Controllers\Admin\AssetManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;
use PDF;

use App\Helpers\StockItemHelper;

use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetManagement\FixAssetMasterAcc;
use App\Models\AssetManagement\FixAssetMasterTrackingMDC;
use App\Models\AssetManagement\ConfigurationAssetDepartment;
use App\Models\AssetManagement\AssetHandoverDetail;
use App\Models\AssetManagement\AssetHandoverPIC;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\HRIS\LokasiKerja;
use App\Models\SAP\SAPProjectCode;
use App\Models\SAP\SAPWarehouse;
use App\Models\ICT\MasterItemICT;
use App\Models\ICT\MasterItemICTStock;
use App\Models\TicketMDC;
use App\Models\AssetManagement\AssetManagementAttachment;
use App\Models\DetailKalibrasiRequest;

class MasterAssetsController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_master_assets'], ['only' => ['index', 'indexData']]);
    }

    public function index()
    {
        $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->get()->first();
        $department = MasterDepartment::where('hris_id', $employee->department_hris_id)->get()->first();

        if(auth()->user()->hasRole('Financial Controller')){
            $query0 = FixAssetsMaster::select('id');
            $query1 = FixAssetsMaster::select('id');
            $query2 = FixAssetsMaster::select('id');
            $query3 = FixAssetsMaster::select('id');
        } else {
            $query0 = FixAssetsMaster::select('id');
            $query1 = FixAssetsMaster::select('id');
            $query2 = FixAssetsMaster::select('id');
            $query3 = FixAssetsMaster::select('id');

            $query0->where('asset_department_id', $employee->department_hris_id);
            $query1->where('asset_department_id', $employee->department_hris_id);
            $query2->where('asset_department_id', $employee->department_hris_id);
            $query3->where('asset_department_id', $employee->department_hris_id);
        }

        $count_all    = $query0->count('id');
        $count_available    = $query1->whereIn('asset_status', ['available'])
                                    ->count('id');
        $count_used         = $query2->whereIn('asset_status', ['used','booked','returning'])
                                    ->count('id');
        $count_disposal     = $query3->whereIn('asset_status', ['inactive','disposal','damaged'])
                                    ->count('id');

        $data = [
            "title" => "Asset Master",
            "department" => $department,
            "count_all" => $count_all,
            "count_available" => $count_available,
            "count_used" => $count_used,
            "count_disposal" => $count_disposal,
        ];
        return view('backend.asset_management.master_assets.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();

                $asset_master = FixAssetsMaster::leftJoin('fix_asset_master_acc', 'fix_assets_master.id', '=', 'fix_asset_master_acc.asset_id')
                    ->selectRaw('fix_assets_master.*, COALESCE(COUNT(fix_asset_master_acc.id), 0) AS completeness_count');

                if (!auth()->user()->hasRole('Financial Controller')) {
                    $asset_master->where('fix_assets_master.asset_department_id', $employee->department_hris_id);
                }
                $grouping_status = $request->input('status');
                if (!empty($request->input('status'))) {
                    if ($grouping_status == 'all') {
                        // $asset_master->whereNotIn('case_status', ['cancel','decline','discharge','import']);
                    } else if ($grouping_status == 'available') {
                        $asset_master->whereIn('asset_status', ['available']);
                    } else if ($grouping_status == 'used') {
                        $asset_master->whereIn('asset_status', ['used','booked','returning']);
                    } else if ($grouping_status == 'disposal') {
                        $asset_master->whereIn('asset_status', ['inactive','disposal','damaged']);
                    }
                }
                $asset_master->orderBy('fix_asset_number', 'asc');
                $asset_master->groupBy('fix_assets_master.id');

                return DataTables::of($asset_master)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('asset_status', function($row) {
                        if ($row->asset_status == 'available') {
                            return '<span class="badge bg-success">Available</span>';
                        } else if ($row->asset_status == 'used') {
                            return '<span class="badge bg-warning">Used</span>';
                        } else if ($row->asset_status == 'delivering') {
                            return '<span class="badge bg-warning">Delivering to user</span>';
                        } else if ($row->asset_status == 'returning') {
                            return '<span class="badge bg-warning">Returning Process</span>';
                        } else if ($row->asset_status == 'damaged') {
                            return '<span class="badge bg-danger">Damaged</span>';
                        }
                    })
                    ->editColumn('asset_location_name', function($row) {
                        $asset_location_name = null;
                        if ($row->asset_department_id == 16) {
                            $project_name = SAPWarehouse::where('WhsCode', $row->warehouse_code)->first();
                            $asset_location_name = $project_name->WhsName ?? null;
                        } else if ($row->asset_department_id == 3) {
                            if ($row->asset_location_id == 4) {
                                $project_name = SAPProjectCode::where('PrjCode', $row->project_code)->first();
                                $site_name = $project_name->PrjName ?? null;

                                // Hapus " - " jika $site_name null atau kosong
                                $asset_location_name = $site_name ? $site_name : $row->asset_location_name;
                            } else {
                                $asset_location_name = $row->asset_location_name;
                            }
                        }
                        return $asset_location_name;
                    })
                    ->addColumn('status_serah_terima', function($row) {
                        $status_serah_terima = null;
                        if ($row->asset_department_id == 3) {
                            $cek_handover = AssetHandoverDetail::where('asset_id', $row->id)
                                ->whereIn('ownership_status', ['WAITING', 'ACTIVE'])
                                ->first();

                            $cek_handover_pic = AssetHandoverPIC::where('asset_id', $row->id)
                                ->whereIn('ownership_status', ['WAITING', 'ACTIVE'])
                                ->first();

                                $status = '<span class="badge bg-danger">No</span>';
                            if ($cek_handover || $cek_handover_pic) {
                                $status = '<span class="badge bg-success">Yes</span>';
                            }
                            $status_serah_terima = $status;
                        }
                        return $status_serah_terima;
                    })
                    ->addColumn('no_serah_terima', function($row) {
                        $no_serah_terima = null;
                        if ($row->asset_department_id == 3) {
                            $cek_handover = AssetHandoverDetail::where('asset_id', $row->id)
                                ->whereIn('ownership_status', ['WAITING', 'ACTIVE'])
                                ->first();

                            $cek_handover_pic = AssetHandoverPIC::where('asset_id', $row->id)
                                ->whereIn('ownership_status', ['WAITING', 'ACTIVE'])
                                ->first();

                                $no_form = null;
                            if ($cek_handover) {
                                $no_form = $cek_handover->form_number ?? null;
                            } else if ($cek_handover_pic){
                                $no_form = $cek_handover_pic->form_number ?? null;
                            }
                            $no_serah_terima = $no_form;
                        }
                        return $no_serah_terima;
                    })
                    ->addColumn('user_penerima', function($row) {
                        $user_penerima = null;
                        if ($row->asset_department_id == 3) {
                            $cek_handover = AssetHandoverDetail::where('asset_id', $row->id)
                                ->whereIn('ownership_status', ['WAITING', 'ACTIVE'])
                                ->first();

                            $cek_handover_pic = AssetHandoverPIC::where('asset_id', $row->id)
                                ->whereIn('ownership_status', ['WAITING', 'ACTIVE'])
                                ->first();

                                $nama_user = null;
                            if ($cek_handover) {
                                $nama_user = $cek_handover->own_by ?? null;
                            } else if ($cek_handover_pic) {
                                $nama_user = $cek_handover_pic->pic_name ?? null;
                            }
                            $user_penerima = $nama_user;
                        }
                        return $user_penerima;
                    })
                    ->addColumn('completeness_count', function($row) {
                        $count = null;
                        if ($row->asset_department_id == 3) {
                            $cek_completeness = FixAssetMasterAcc::where('asset_id', $row->id)
                                ->count('id');
                            $count = $cek_completeness;
                        }
                        return $count;
                    })
                    ->editColumn('asset_department', function($row) {
                        return $row->asset_department_name;
                    })
                    ->editColumn('last_calibration', function($row) {
                        return Carbon::parse($row->last_calibration_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y');
                    })
                    ->addColumn('action', function ($row) {
                        return
                            (auth()->user()->can('assets_master_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('master.assets.show', $row->id) . '"></a> &nbsp;' : '') .
                            (auth()->user()->can('assets_master_edit') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-pencil btn_update" href="' . route('master.assets.edit', $row->id) . '" ></a>' : '') .
                            (auth()->user()->can('assets_master_delete') ? '<button class="btn btn-danger btn-xs btn-square mdi mdi-trash-can btn_remove" data-id="' . $row->id . '"></button>' : '');
                    })
                    ->addColumn('action2', function ($row) {
                        return '<button class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" data-id="'.$row['id'].'" data-fix_asset_number="'.$row['fix_asset_number'].'" data-fix_asset_name="'.$row['fix_asset_name'].'"></button>';
                    })
                    ->rawColumns(['action','asset_status','action2','status_serah_terima'])
                    ->filterColumn('no_serah_terima', function($query, $keyword) {
                        $query->whereHas('handoverDetails', function($q) use ($keyword) {
                            $q->whereIn('ownership_status', ['WAITING', 'ACTIVE']);
                            $q->where('form_number', 'like', "%$keyword%");
                        });
                    })
                    ->filterColumn('user_penerima', function($query, $keyword) {
                        $query->whereHas('handoverDetails', function($q) use ($keyword) {
                            $q->whereIn('ownership_status', ['WAITING', 'ACTIVE']);
                            $q->where('own_by', 'like', "%$keyword%");
                        });
                    })
                    ->filterColumn('completeness_count', function($query, $keyword) {
                        $query->whereRaw("(SELECT COALESCE(COUNT(fix_asset_master_acc.id), 0)
                            FROM fix_asset_master_acc
                            WHERE fix_asset_master_acc.asset_id = fix_assets_master.id) = ?", [$keyword]);
                    })
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function edit($id)
    {
        $fix_assets = FixAssetsMaster::find($id);
        $department = ConfigurationAssetDepartment::all();
        $project = SAPProjectCode::all();
        $warehouse = SAPWarehouse::all();
        $location = LokasiKerja::all();
        $upgrade = $this->getUpgradeAsset($fix_assets->fix_asset_number);
        $maintenance = $this->getAssetMaintenance($id);
        $callibration = $this->getAssetCallibration($id);
        $attachments = AssetManagementAttachment::where('fix_asset_id', $id)->get();

        $data = [
            "title" => "Asset Master",
            "fix_assets" => $fix_assets,
            "department" => $department,
            "project" => $project,
            "warehouse" => $warehouse,
            "location" => $location,
            "upgrade" => $this->getUpgradeAsset($fix_assets->fix_asset_number),
            "maintenace" => $this->getAssetMaintenance($id),
            "callibration"=> $this->getAssetCallibration($id),
            "attachments"  => $attachments,
        ];
        return view('backend.asset_management.master_assets.edit', compact('data'));
    }

    public function update(Request $request)
    {
        try {
            $data = FixAssetsMaster::find($request->input('id'));
            $request->validate([
                'fix_asset_number' => 'required|unique:fix_assets_master,fix_asset_number,' . $data->id,
                'fix_asset_name' => 'required',
                'manufacture_name' => 'required',
                'merk' => 'required',
                'type' => 'required',
                'asset_department_id' => 'required',
                'asset_location_id' => 'required',
                'inventory_number' => 'required',
                'serial_number' => 'required',
                'attachment.*' => 'file|mimes:jpg,gif,png|max:5120',
            ]);

            if ($request->input('hostname') || $request->input('service_tag')) {
                $asset = FixAssetsMaster::where('id', '!=', $request->input('id'))
                            ->where(function ($query) use ($request) {
                                $query->where('hostname', $request->input('hostname'))
                                    ->orWhere('service_tag', $request->input('service_tag'));
                            })
                            ->first();
                if ($asset) {
                    return redirect()->route('master.assets.edit', $request->input('id'))
                    ->with('error','Hostname or Service Tag was duplicate with Fix Asset Number : '.$asset->fix_asset_number);
                }
            }

            $sync_stock = $data->sync_stock;
            $inventory_number = $data->inventory_number;
            $item_master_old = MasterItemICT::where('kode_item', $data->inventory_number)->get()->first();

            $data->fix_asset_number = $request->input('fix_asset_number');
            $data->fix_asset_name = $request->input('fix_asset_name');
            $data->category_item_name = $request->input('category_item_name');
            $data->manufacture_name = $request->input('manufacture_name');
            $data->merk = $request->input('merk');
            $data->type = $request->input('type');
            $data->asset_department_id = $request->input('asset_department_id');
            $data->asset_department_name = ConfigurationAssetDepartment::where('department_hris_id', $request->input('asset_department_id'))->get()->first()->department_name ?? null;

            if ($request->input('asset_department_id') == 3) {
                $data->asset_location_id = $request->input('asset_location_id');
                $data->asset_location_name = LokasiKerja::where('hris_id', $request->input('asset_location_id'))->get()->first()->nama_lokasi ?? null;
            } else if ($request->input('asset_department_id') == 16) {
                $data->warehouse_code = $request->input('asset_location_id');
            }
            $data->project_code = $request->input('project_code');
            $data->serial_number = $request->input('serial_number');
            $data->inventory_number = $request->input('inventory_number');
            $data->warranty_period = $request->input('warranty_period');
            $data->warranty_start_date = $request->input('warranty_start_date');
            $data->warranty_end_date = $request->input('warranty_end_date');
            $data->calibration = $request->input('calibration');
            $data->last_calibration_date = $request->input('last_calibration_date');
            $data->next_calibration_date = $request->input('next_calibration_date');
            $data->supplier_name = $request->input('supplier_name');
            $data->model = $request->input('model');
            $data->hostname = $request->input('hostname');
            $data->processor_name = $request->input('processor_name');
            $data->ram = $request->input('ram');
            $data->os_name = $request->input('os_name');
            $data->os_version = $request->input('os_version');
            $data->purchase_date = $request->input('purchase_date');
            $data->service_tag = $request->input('service_tag');
            $data->sync_stock = 'yes';
            $data->updated_by = auth()->user()->samaccountname;

            if ($sync_stock == 'no' || $sync_stock == null) {
                $item_master = MasterItemICT::where('kode_item', $request->input('inventory_number'))->get()->first();
                MasterItemICTStock::create([
                    'activity_type' => 'Penerimaan',
                    'item_id' => $item_master->id,
                    'item_name' => $item_master->nama_item,
                    'relation_from' => 'Medical Distribution & Calibration (MDC)',
                    'relation_name' => 'MDC - NEW ASSET ['.$request->input('fix_asset_number').']',
                    'quantity' => 1,
                    'qty_unit' => 1,
                    'instock' => 1,
                    'outstock' => 0,
                    'qty_sistem' => 1,
                    'qty_rusak' => 0,
                    'catatan' => $request->input('fix_asset_number'),
                    'transaction_date' => Carbon::parse(date('Y-m-d H:i:s'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s'),
                    'gudang' => ConfigurationAssetDepartment::where('department_hris_id', $request->input('asset_department_id'))->get()->first()->department_name ?? null,
                    'department_id' => $request->input('asset_department_id'),
                    'asset_id' => $request->input('id'),
                    'created_by' => auth()->user()->samaccountname,
                ]);
            } else if ($sync_stock == 'yes' && $inventory_number != $request->input('inventory_number')) {
                $item_master = MasterItemICT::where('kode_item', $request->input('inventory_number'))->get()->first();
                MasterItemICTStock::where('item_id', $item_master_old->id)->where('asset_id', $request->input('id'))->update([
                    'item_id' => $item_master->id,
                    'item_name' => $item_master->nama_item,
                    'created_by' => auth()->user()->samaccountname,
                ]);
            }

             // Upload Attachment file
             $uploadedFiles = $request->file('attachment');

             $assetId = $request->input('id'); // Assume you have a ticket_id in the request

            // Process each file
            if ($uploadedFiles != null) {
                 foreach ($uploadedFiles as $file) {
                    //  dd($file->path());
                     // Convert file to base64
                     $base64String = base64_encode(file_get_contents($file->path()));

                     // Get the file extension
                     $extension = $file->getClientOriginalExtension();

                     // Save to the TiketMDCAttachment model
                     AssetManagementAttachment::create([
                         'fix_asset_id' => $assetId,
                         'attachment_img' => $base64String,
                         'attachment_ext' => $extension,
                     ]);
                 }
            }

            $data->save();
            return redirect()->route('master.assets.edit', $request->input('id'))
                    ->with('success','Success Update Asset Master');
        } catch (\Exception $e) {
            return redirect()->route('master.assets.edit', $request->input('id'))
                    ->with('error','Error Update Asset Master: '.$e->getMessage());
        }
    }

    public function removeMasterAsset(Request $request)
    {
         if ($request->ajax()) {
            $master_id = $request->input('id');
            try {
                FixAssetsMaster::where('id', $master_id)->delete();
                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error remove data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function show($id)
    {
        $fix_assets = FixAssetsMaster::find($id);
        $department = ConfigurationAssetDepartment::all();
        $project = SAPProjectCode::all();
        $location = LokasiKerja::all();
        $upgrade = $this->getUpgradeAsset($fix_assets->fix_asset_number);
        $maintenance = $this->getAssetMaintenance($id);
        $callibration = $this->getAssetCallibration($id);
        $attachments = AssetManagementAttachment::where('fix_asset_id', $id)->get();
        $data = [
            "title" => "Asset Master",
            "fix_assets" => $fix_assets,
            "department" => $department,
            "project" => $project,
            "location" => $location,
            "upgrade" => $this->getUpgradeAsset($fix_assets->fix_asset_number),
            "maintenace" => $this->getAssetMaintenance($id),
            "callibration" => $this->getAssetCallibration($id),
            "attachments"  => $attachments,
        ];
        return view('backend.asset_management.master_assets.show', compact('data'));
    }

    public function findLANSweeper(Request $request)
    {
        if ($request->ajax()) {
            $service_tag = $request->input('service_tag');
            $hostname = strtoupper($request->input('hostname'));
            try {
                $api = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->withBody(json_encode([
                    "serial_number" => $service_tag,
                    "hostname" => $hostname,
                ]), 'application/json')->get(
                    env('API_SERVICE_URL') . '/lansweeper/get_asset_attribute'
                );
                $contents = $api->getBody()->getContents();
                $decode = json_decode($contents, true);

                if ($decode['data'][0]['hostname'] || $decode['data'][0]['serial_number']) {
                    $asset = FixAssetsMaster::where('hostname', $decode['data'][0]['hostname'])
                                ->orWhere('service_tag', $decode['data'][0]['serial_number'])
                                ->first();
                    if ($asset) {
                        return response()->json(['message' => 'Hostname or Service Tag was duplicate with Fix Asset Number : '.$asset->fix_asset_number], 500);
                    }
                }

                $data = array(
                    "asset_id" => $decode['data'][0]['asset_id'],
                    "manufacture" => $decode['data'][0]['manufacture'],
                    "model" => $decode['data'][0]['model'],
                    "serial_number" => $decode['data'][0]['serial_number'],
                    "hostname" => $decode['data'][0]['hostname'],
                    "processor_name" => $decode['data'][0]['processor_name'],
                    "ram" => $decode['data'][0]['ram'],
                    "os_name" => $decode['data'][0]['os_name'],
                    "os_version" => $decode['data'][0]['os_version'],
                    "purchase_date" => Carbon::parse($decode['data'][0]['purchase_date'])->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d'),
                    "warranty_date" => Carbon::parse($decode['data'][0]['warranty_date'])->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d')
                );

                $output = [
                    'message' => 'Data found in LAN Sweeper',
                    'data' => $data
                ];

                return response()->json($output, 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error find data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function sendDataToSAP(Request $request){
        if ($request->ajax()) {
            $fix_asset_number = $request->input('fix_asset_number');
            $serial_number = $request->input('serial_number');
            $inventory_number = $request->input('inventory_number');
            try {
                $api = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->withBody(json_encode([
                    "asset_no" => $fix_asset_number,
                    "serial_number" => $serial_number,
                    "inventory_number" => $inventory_number,
                ]), 'application/json')->post(
                    env('API_SERVICE_URL') . '/sap/update_inv_sn_asset'
                );
                $contents = $api->getBody()->getContents();
                $decode = json_decode($contents, true);

                return response()->json($decode, 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error find data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function accData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = FixAssetMasterAcc::where('asset_id', $request->input('asset_id'))->orderBy('id', 'asc');
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->addColumn('item_code', function($row) {
                        return MasterItemICT::where('id', $row->item_id)->first()->kode_item ?? null;
                    })
                    ->addColumn('item_name', function($row) {
                        return MasterItemICT::where('id', $row->item_id)->first()->nama_item ?? null;
                    })
                    ->editColumn('qty', function ($row) {
                        $disabled = '';
                        if ($row->sync_stock == 'yes') {
                            $disabled = 'disabled';
                        }
                        return '<input type="number" name="qty" class="form-control form-control-sm input_qty text-center" min="1" data-id="'.$row->id.'" placeholder="Qty" value="'.$row->qty.'" '.$disabled.'>';
                    })
                    ->addColumn('qty_show', function($row) {
                        return $row->qty;
                    })
                    ->editColumn('sync_stock', function ($row) {
                        $item_name = MasterItemICT::where('id', $row->item_id)->first()->nama_item ?? null;
                        $checked = '';
                        if ($row->sync_stock == 'yes') {
                            $checked = 'checked="checked"';
                        }
                        return '<center>
                                    <div class="form-check custom-checkbox mb-3 pl-5 checkbox-info justify-content-center">
                                        <input type="checkbox" class="form-check-input text-center check_sync" style="border: 1px solid #3c65f5"  id="customCheckBox7" data-id="'.$row->id.'" data-item_name="'.$item_name.'" data-sync_stock="'.$row->sync_stock.'" '.$checked.' disabled>
                                    </div>
                                <center>';
                    })
                    ->addColumn('action', function ($row) {
                        return
                            (auth()->user()->can('assets_master_edit') ? '<a
                                    class="btn btn-danger btn-xs btn-square mdi mdi-delete btn_remove"
                                    data-id="'.$row->id.'" ></a> &nbsp;' : '');
                    })
                    ->rawColumns(['action','qty','sync_stock'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function addAcc(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search_found = FixAssetMasterAcc::where('asset_id', $request->input('asset_id'))
                                    ->where('item_id', $request->input('item_id'))
                                    ->first();
                if ($search_found) {
                    return response()->json(['message' => 'Accesories already added in table'], 500);
                }

                FixAssetMasterAcc::create([
                    'asset_id' => $request->input('asset_id'),
                    'item_id' => $request->input('item_id'),
                    "qty" => 1,
                    "sync_stock" => 'no',
                ]);
                return response()->json(['message' => 'Success Add Accesories'], 201);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error add item: ' . $th->getMessage()], 500);
            }
        }
    }

    public function updateAcc(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            $type_update = $request->input('type_update');
            $qty = $request->input('qty');
            $checked = $request->input('checked');
            try {
                $data = FixAssetMasterAcc::find($id);
                if ($type_update == 'qty') {
                    $data->qty = $qty;
                    $data->save();
                }
                return response()->json(['success' => 'Data updated successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error update data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function removeAcc(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            try {
                FixAssetMasterAcc::where('id', $id)->delete();
                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error remove data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function printQrcode($id)
    {
        $fix_assets = FixAssetsMaster::find($id);
        try {
            $baseUrl = config('app.url');
            $assetDetailUrl = $baseUrl . '/asset/detail/' . encrypt($fix_assets->fix_asset_number);
            // dd($assetDetailUrl);die();
            $api = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withBody(json_encode([
                "link_details" => $assetDetailUrl,
                "asset_number" => $fix_assets->fix_asset_number,
            ]), 'application/json')->post(
                env('API_SERVICE_URL') . '/helpdesk/generate_qr_asset_no'
            );

            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);

            // Check if the API response is successful
            if ($api->successful() && isset($decode['data'])) {
                $qrCode = $decode['data'];

                // Generate PDF with QR code
                $pdf = PDF::loadView('backend.asset_management.master_assets.show_qr_code', [
                    'qrCode' => $qrCode,
                    'assetNumber' => $fix_assets->fix_asset_number
                ])->setPaper([0, 0, 141.73, 113.38], 'portrait');

                // Return PDF as a response
                return $pdf->stream('QRCode_' . $fix_assets->fix_asset_number . '.pdf');
            } else {
                return redirect()->route('master.assets.edit', $fix_assets->id)
                        ->with('error', 'Error generating QR code.');
            }
        } catch (\Throwable $th) {
            return redirect()->route('master.assets.edit', $fix_assets->id)
                    ->with('error', 'Error generating QR code: '.$th->getMessage());
        }
    }

    public function trackingMDCData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = FixAssetMasterTrackingMDC::where('asset_id', $request->input('asset_id'))->orderBy('id', 'asc');
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('type', function($row) {
                        if ($row->type == 'in') {
                            return '<span class="badge bg-success">In</span>';
                        } else if ($row->type == 'out') {
                            return '<span class="badge bg-danger">Out</span>';
                        } else if ($row->type == 'transfer') {
                            return '<span class="badge bg-secondary">Transfer</span>';
                        }
                    })
                    ->editColumn('doc_date', function ($row) {
                        if ($row->doc_date) {
                            return Carbon::parse($row->doc_date)->setTimezone(env('APP_TIMEZONE'))->format('d/m/Y');
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('from_warehouse', function ($row) {
                        return '['. $row->from_whs . '] <br>'. $row->from_whsname;
                    })
                    ->addColumn('to_warehouse', function ($row) {
                        return '['. $row->to_whs . '] <br>'. $row->to_whsname;
                    })
                    ->addColumn('action', function ($row) {
                        return
                            (auth()->user()->can('assets_master_edit') ? '<a
                                    class="btn btn-danger btn-xs btn-square mdi mdi-delete btn_remove"
                                    data-id="'.$row->id.'" data-itr_number="'.$row->itr_number.'" ></a> &nbsp;' : '');
                    })
                    ->rawColumns(['action', 'type', 'from_warehouse', 'to_warehouse'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function searchITRSAP(Request $request)
    {
        if ($request->ajax()) {
            $itr_number = $request->input('itr_number');
            $inventory_number = $request->input('inventory_number');
            $asset_id = $request->input('asset_id');

            if (empty($inventory_number)) {
                return response()->json(['message' => 'Please input Inventory No. first!'], 500);
            }

            try {
                $api = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->withBody(json_encode([
                    "itr_number" => intval($itr_number),
                    "item_code" => $inventory_number,
                ]), 'application/json')->get(
                    env('API_SERVICE_URL') . '/sap/get_itr_detail'
                );
                $contents = $api->getBody()->getContents();
                $decode = json_decode($contents, true);

                if (count($decode['data']) < 1) {
                    return response()->json(['message' => 'Tracking data was not found in SAP with Inventory Transfer Number '.$itr_number], 500);
                }

                $tracking = FixAssetMasterTrackingMDC::where('asset_id', $asset_id)
                                ->where('itr_number', $decode['data'][0]['itr_number'])
                                ->first();
                if ($tracking) {
                    return response()->json(['message' => 'ITR Number was duplicate in this asset'], 500);
                }

                $fix_assets = FixAssetsMaster::find($asset_id);

                $warehouse_code = '';
                $asset_status = '';
                $asset_condition = '';
                $type = '';
                if ($decode['data'][0]['from_whs'] == 'JKMP0001' && $decode['data'][0]['to_whs'] != 'JKMP0001') {
                    $type = 'out';
                    $warehouse_code = $decode['data'][0]['to_whs'];
                    $asset_status = 'used';
                    $asset_condition = $fix_assets->asset_condition;
                } else if ($decode['data'][0]['to_whs'] == 'JKMP0001' && $decode['data'][0]['from_whs'] != 'JKMP0001') {
                    $type = 'in';
                    $warehouse_code = $decode['data'][0]['to_whs'];
                    $asset_status = 'available';
                    $asset_condition = 'ex: '. $decode['data'][0]['from_whsname'];
                } else {
                    $type = 'transfer';
                    $warehouse_code = $decode['data'][0]['to_whs'];
                    $asset_status = 'used';
                    $asset_condition = 'ex: '. $decode['data'][0]['from_whsname'];
                }

                $data = array(
                    "doc_entry" => $decode['data'][0]['doc_entry'],
                    "itr_number" => $decode['data'][0]['itr_number'],
                    "doc_date" => date('Y-m-d', strtotime($decode['data'][0]['doc_date'])),
                    "posting_date" => date('Y-m-d', strtotime($decode['data'][0]['posting_date'])),
                    "bp_code" => $decode['data'][0]['bp_code'],
                    "bp_name" => $decode['data'][0]['bp_name'],
                    "site_code" => $decode['data'][0]['site_code'],
                    "site_name" => $decode['data'][0]['site_name'],
                    "item_code" => $decode['data'][0]['item_code'],
                    "item_name" => $decode['data'][0]['item_name'],
                    "from_whs" => $decode['data'][0]['from_whs'],
                    "from_whsname" => $decode['data'][0]['from_whsname'],
                    "to_whs" => $decode['data'][0]['to_whs'],
                    "to_whsname" => $decode['data'][0]['to_whsname'],
                    "remarks" => $decode['data'][0]['remarks'],
                    "type" => $type,
                    "asset_id" => $asset_id,
                );

                FixAssetMasterTrackingMDC::create($data);

                //Update Lokasi Asset
                $fix_assets->warehouse_code = $warehouse_code;
                $fix_assets->asset_status = $asset_status;
                $fix_assets->asset_condition = $asset_condition;
                $fix_assets->save();

                $label_status = '';
                $label_condition = '';
                if ($asset_status == 'used') {
                    $label_status = '<span class="badge bg-warning">Used</span>';
                } elseif ($asset_status == 'available') {
                    $label_status = '<span class="badge bg-success">Available</span>';
                } elseif ($asset_status == 'destroy'){
                    $label_status = '<span class="badge bg-danger">Destroyed</span>';
                }

                if ($asset_condition == 'new') {
                    $label_condition = '<span class="badge bg-success">New</span>';
                } elseif ($asset_condition == 'destroy') {
                    $label_condition = '<span class="badge bg-danger">Destroyed</span>';
                } elseif ($asset_condition == 'sold'){
                    $label_condition = '<span class="badge bg-danger">Sold</span>';
                } else {
                    $label_condition = '<span class="badge bg-warning">'.$asset_condition.'</span>';
                }

                $output = [
                    'message' => 'Success adding Inventory Tracking Data',
                    'lokasi' => $warehouse_code,
                    'label_status' => $label_status,
                    'label_condition' => $label_condition,
                ];

                return response()->json($output, 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error find data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function removeTrackingMDC(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            try {
                FixAssetMasterTrackingMDC::where('id', $id)->delete();
                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error remove data: ' . $th->getMessage()], 500);
            }
        }
    }

    private function getUpgradeAsset($asset_id)
    {
        try {
            $get_upgrade = MasterItemICTStock::join('master_item_ict as mii', 'master_item_ict_stock.item_id', '=', 'mii.id')
                            ->where('master_item_ict_stock.relation_from' , 'ASSET')
                            ->where('master_item_ict_stock.activity_type', '!=', 'Stock Opname')
                            ->where('master_item_ict_stock.relation_name' , $asset_id)
                            ->orderBy('master_item_ict_stock.id', 'ASC')
                            ->get();

            $arr_result = array();
            foreach ($get_upgrade as $row){
                $type = '';
                if ($row['activity_type'] == 'Penerimaan') {
                    $type = 'Downgrade';
                    $qty = intval($row['instock']);
                } elseif ($row['activity_type'] == 'Pengeluaran') {
                    $type = 'Upgrade';
                    $qty = intval($row['outstock']);
                }
                $arr_result[] = array(
                    'type'   	        => $type,
                    'kode_item'   	    => $row['kode_item'],
                    'item_name'   	    => $row['nama_item'],
                    'qty'   	        => $qty,
                    'transaction_date'  => Carbon::parse($row['transaction_date'])->format('d/m/Y H:i'),
                );
            }

            return $arr_result;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    private function getAssetMaintenance($asset_id)
    {
        $maintenance_group =['1', '6'];
        try {
            $get_upgrade = TicketMDC::join('status as st', 'ticket_mdc.status_id', '=', 'st.id')
                            ->join('category as cate', 'ticket_mdc.category_id', '=', 'cate.id')
                            ->join('master_severities as seve', 'ticket_mdc.severity_id', '=', 'seve.id')
                            ->where('ticket_mdc.id_alat' , $asset_id)
                            ->whereIn('ticket_mdc.category_id', $maintenance_group)
                            ->orderBy('ticket_mdc.created_at', 'DESC')
                            ->select('ticket_mdc.*', 'st.name as status_ticket', 'seve.name as severities', 'cate.name as category_name')
                            ->get();

            $arr_result = array();
            foreach ($get_upgrade as $row){
                // dd($get_upgrade);
                $act= '';
                if ($row['status_ticket'] == 'Closed' || $row['status_ticket'] == 'Resolve') {
                    $act =  '<a class="btn btn-info btn-xs btn-square mdi mdi-printer" target="_blank" href="' . route('mdc.ticket.employee.print', $row->id) . '"> Print</a>';
                }
                $pdf_url = $row->pdf_attachment ? $row->pdf_attachment : '';
                $arr_result[] = array(
                    'act'               => $act,
                    'status_ticket'   	=> $row['status_ticket'],
                    'ticket_number'   	=> $row['ticket_number'],
                    'category_name'     => $row['category_name'],
                    'alat'   	        => $row['alat'],
                    'subject'   	    => $row['subject'],
                    'description'       => $row['description'],
                    'created_at'        => Carbon::parse($row['created_at'])->format('d/m/Y H:i'),
                    'severities'        => $row['severities'],
                    'requestor_name'    => $row['requestor_name'],
                    'pdf_url'           => $pdf_url,  // Tambahkan URL atau base64 PDF
                );
            }

            return $arr_result;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    private function getAssetCallibration($asset_id)
    {
        $maintenance_group =['3'];
        try {
            $get_upgrade = TicketMDC::leftJoin('detail_kalibrasi_request', 'ticket_mdc.id', '=', 'detail_kalibrasi_request.ticket_id')
                ->join('status as st', 'ticket_mdc.status_id', '=', 'st.id')
                ->join('category as cate', 'ticket_mdc.category_id', '=', 'cate.id')
                ->join('master_severities as seve', 'ticket_mdc.severity_id', '=', 'seve.id')
                ->where(function($query) use ($asset_id) {
                    $query->where('ticket_mdc.id_alat', $asset_id)
                        ->orWhere('detail_kalibrasi_request.id_alat', $asset_id);
                })
                ->whereIn('ticket_mdc.category_id', $maintenance_group)
                ->orderBy('ticket_mdc.created_at', 'DESC')
                ->select(
                    'ticket_mdc.*',
                    'st.name as status_ticket',
                    'seve.name as severities',
                    'cate.name as category_name',
                    'detail_kalibrasi_request.id as kalibrasi_id',
                    'detail_kalibrasi_request.id_alat as kalibrasi_id_alat',
                    'detail_kalibrasi_request.attecment_alat as attecement_alat_detail',
                    'detail_kalibrasi_request.nama_vendor as nama_vendor',
                    'detail_kalibrasi_request.hasil_kalibrasi as hasil_kalibrasi'
                )
                ->get();

            $arr_result = array();
            foreach ($get_upgrade as $row){
                // dd($get_upgrade);
                $act= '';
                if ($row['status_ticket'] == 'Closed' || $row['status_ticket'] == 'Resolve') {
                    $act =  '<a class="btn btn-info btn-xs btn-square mdi mdi-printer" target="_blank" href="' . route('mdc.ticket.employee.print', $row->id) . '"> Print</a>';
                }
                $pdf_url = $row->pdf_attachment ? $row->pdf_attachment : $row->attecement_alat_detail;
                $pdf_url_ba = $row->attecment_bap ? $row->attecment_bap : '';
                $arr_result[] = array(
                    'act'               => $act,
                    'status_ticket'   	=> $row['status_ticket'],
                    'ticket_number'   	=> $row['ticket_number'],
                    'category_name'     => $row['category_name'],
                    'certificate_no'    => $row['certificate_no'],
                    'alat'   	        => $row['alat'],
                    'subject'   	    => $row['subject'],
                    'description'       => $row['description'],
                    'created_at'        => Carbon::parse($row['created_at'])->format('d/m/Y H:i'),
                    'severities'        => $row['severities'],
                    'requestor_name'    => $row['requestor_name'],
                    'nama_vendor'       => $row['nama_vendor'],
                    'hasil_kalibrasi'   => $row['hasil_kalibrasi'],
                    'pdf_url'           => $pdf_url,
                    'pdf_url_ba'        => $pdf_url_ba,  // Tambahkan URL atau base64 PDF
                );
            }

            return $arr_result;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function removeImageItems(Request $request)
    {

        if ($request->ajax()) {
            $id = $request->input('id');
            try {
                AssetManagementAttachment::where('id', $id)->delete();
                return response()->json(['success' => 'Data removed successfully'], 200);
            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error remove data: ' . $th->getMessage()], 500);
            }
        }
    }
}
