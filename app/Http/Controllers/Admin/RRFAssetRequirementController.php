<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HRIS\LokasiKerja;
use App\Models\MasterAsset;
use Illuminate\Http\Request;
use App\Models\RRFReference;
use DataTables;
use App\Models\HRIS\MasterDepartment;
use App\Models\Status;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetHandoverTemp;
use App\Models\AssetManagement\AssetHandoverDetail;
use App\Models\AssetManagement\FixAssetMasterAcc;
use App\Models\AssetManagement\HandoverAsset;
use App\Models\AssetManagement\ItemAssetHandover;
use App\Models\HRIS\MasterEmployee;
use App\Models\ICT\MasterItemICT;
use Illuminate\Support\Facades\DB;

class RRFAssetRequirementController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            "title" => "RRF Asset Requirement",
        ];
        return view('backend.rrf_asset_requirement.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $rrf_user = auth()->user();
                $data = RRFReference::select('rrf_references.*', 'status.name as status_name')
            ->leftJoin('status', 'rrf_references.status', '=', 'status.id')
            ->selectRaw("
                CASE status.name
                    WHEN 'Waiting' THEN 1
                    WHEN 'On Progress' THEN 2
                    WHEN 'Ready to Deliver' THEN 3
                    WHEN 'Closed' THEN 4
                    ELSE 5
                END as status_order
            ")
            ->orderBy('status_order', 'asc')
            ->orderBy('require_date', 'asc')
            ->orderByRaw("CAST(SPLIT_PART(reference_code, '/', 2) AS INTEGER) asc");
                    
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('dept_id', function ($row) {
                        if (!empty($row->dept_id)) {
                            $dept = MasterDepartment::where('hris_id', $row->dept_id)->first()->nama_departemen;
                            return $dept;
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('rrf_status', function ($row) {
                        // Fetch rrf_status from HRIS_DB
                        $statusname = DB::connection('hris_db')->table('rrf_master_status')
                        ->leftJoin('rrf_master', 'rrf_master_status.id', '=', 'rrf_master.status_rrf')
                        ->where('rrf_master.id', $row->rrf_id)
                        ->select('name_rrf_status')
                        ->first()->name_rrf_status ?? null;
    
                        if ($statusname == 'Waiting Approval - Manager') {
                            return '<label class="badge badge-danger text-white">'. "REQ" .'</label>';
                        } else if ($statusname == 'Waiting Agreed - Director') {
                            return '<label class="badge badge-success">'. "ACK" .'</label>';
                        } else if ($statusname == 'Waiting Approval - President Director') {
                            return '<label class="badge badge-secondary">'. "AGR" .'</label>';
                        }else if ($statusname == 'Waiting Acknowledge - HCBS') {
                            return '<label class="badge badge-warning">'. "APP" .'</label>';
                        }else if ($statusname == 'Recruitment Proccess') {
                            return '<label class="badge light badge-primary">'. "RP" .'</label>';
                        }else if ($statusname == 'Hired') {
                            return '<label class="badge light badge-primary">'. "h/ND" .'</label>';
                        }else if ($statusname == 'Cancel') {
                            return '<label class="badge light badge-primary">'. "Cancelled" .'</label>';
                        } else {
                            return '';
                        };
                    })
                    ->addColumn('recruitment_reason', function ($row) {
                        // Fetch rrf_status from HRIS_DB
                        $reason = DB::connection('hris_db')->table('rrf_reason')
                        ->leftJoin('rrf_master', 'rrf_reason.id', '=', DB::raw('CAST(rrf_master.reason_to_recruit AS INTEGER)'))
                        ->where('rrf_master.id', $row->rrf_id)
                        ->select('name_rrf_reason')
                        ->first()->name_rrf_reason ?? "-";
    
                        return $reason ?? null;
                    })
                    ->addColumn('status', function ($row) {
                        if (!$row->status) {
                            return '';
                        }
                        $status = Status::where('id', $row->status)->first()->name;
                        if ($status == 'Cancel') {
                            return '<label class="badge badge-danger text-white">'. $status .'</label>';
                        } else if ($status == 'Closed') {
                            return '<label class="badge badge-success">'. $status .'</label>';
                        } else if ($status == 'Ready to Deliver') {
                            return '<label class="badge badge-secondary">'. $status .'</label>';
                        }else if ($status == 'On Progress') {
                            return '<label class="badge badge-warning">'. $status .'</label>';
                        }else if ($status == 'Waiting') {
                            return '<label class="badge light badge-primary">'. $status .'</label>';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '
                            <form id="viewForm' .$row->id. '" action="
                                ' . csrf_field() . '
                                ' . (auth()->user()->can('rrf_asset_requirement_show') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('rrf.asset.requirement.show', $row->id) . '"> View</a> ' : '') . '
                            </form>';
                    })
                    ->rawColumns(['action', 'status', 'rrf_status'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['error' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function store_asset(Request $request, $id)
    {
        $rrf = RRFReference::find($id);

        // Update RRF reference with asset details
        $rrf->asset_id = $request->input('asset_id');
        $rrf->asset_number = $request->input('asset_number');

        if($rrf->deliver_type == 'Purchase Request'){
            $rrf->deliver_type = 'Purchased';
        }

        // Save the RRF reference
        $rrf->save();

        // Find the associated asset
        $asset = FixAssetsMaster::find($rrf->asset_id);

        if ($asset) {
            // Check if the asset has associated items
            $items = FixAssetMasterAcc::where('asset_id', $asset->id)->get();

            if ($items->isEmpty()) {
                return response()->json(['message' => 'Please input items to the asset first.'], 400);  // Return error if no items
            }

            // Update asset status to 'booked'
            $asset->asset_status = 'booked';
            $asset->save();
        }

        return response()->json(['success' => true, 'data' => $rrf]);
    }

    public function delete_asset(Request $request, $id)
    {
        $rrf = RRFReference::find($id);

        $asset = FixAssetsMaster::find($rrf->asset_id);

        if($asset){
            $asset->asset_status = 'available';
            $asset->save();
        }

        $rrf->asset_id = null;
        $rrf->asset_number = null;
        $rrf->save();

        return response()->json(['success' => true, 'data' => $rrf]);
    }

    public function update(Request $request, $id)
    {
        $rrf = RRFReference::find($id);

        // $rrf->asset_id = $request->input('asset_id');
        $get_status_waiting = [
            'status_id' => Status::where('name', 'Waiting')->first()->id ?? null,
            // Add other permissions here if needed
        ];
        if (is_null($rrf->asset_number)){
            $rrf->status = $get_status_waiting['status_id'];
            $rrf->deliver_type = null;
        }
        $rrf->save();

        return response()->json(['success' => true, 'data' => $rrf]);
    }

    public function search_asset(Request $request)
	{
		if ($request->ajax()) {
			$params = strtoupper($request->input('params'));
            try {

                $ict = MasterDepartment::where('hris_id', 3)->first();
                $params = '%' . $params . '%'; // Adding wildcards to the search term
                $data_asset = FixAssetsMaster::where('asset_department_id', $ict->hris_id)
                            ->where('asset_status', 'available')
                            ->where('category_item_id', 1)
                            ->where(function($query) use ($params) {
                                $query->whereRaw('LOWER(fix_asset_number) ILIKE ?', [$params])
                                    ->orWhereRaw('LOWER(fix_asset_name) ILIKE ?', [$params])
                                    ->orWhereRaw('LOWER(category_item_name) ILIKE ?', [$params]);
                            })
                            ->orderBy('fix_asset_name', 'ASC')
                            ->get();
                $asset_temp = AssetHandoverTemp::get()->pluck('asset_id')->toArray();

                $arr_result = array();
                foreach ($data_asset as $row){
                    if (!in_array($row['id'], $asset_temp)){
                        $arr_result[] = array(
                            'action'   	        => '<button class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" data-id="'.$row['id'].'" data-asset_number="'.$row['fix_asset_number'].'"></button>' ,
                            'id'   	            => $row['id'],
                            'asset_number'   	=> $row['fix_asset_number'],
                            'asset_name'   	    => $row['fix_asset_name'],
                            'category_item'   	=> $row['category_item_name'],
                            'asset_status'   	=> '<span class="badge badge-pill badge-success">'.$row['asset_status'].'</span>',
                            'hostname'   	    => strtoupper($row['hostname']),
                        );
                    }
                }
                // dd($arr_result);

                echo json_encode($arr_result);
            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error search item: ' . $th->getMessage()], 500);
            }
        }
    }

    public function show($id)
    {
        $rrf = RRFReference::find($id);
        if($rrf->asset_id){
            $asset = FixAssetsMaster::find($rrf->asset_id) ?? null;
            $item_asset = FixAssetMasterAcc::where('asset_id', $asset->id)
            ->get()
            ->map(function ($item) {
                // Fetch the item name from MasterItemICT
                $item->nama_item = MasterItemICT::where('id', $item->item_id)->value('nama_item') ?? 'Unknown Item';
                return $item;
            });
        }
        
        //dd($item_asset);

        $data = [
            "title" => "RRF Aset",
            "rrf" => $rrf,
            "asset" => $asset ?? null,
            "item_asset" => $item_asset ?? null,
            "status" => Status::find($rrf->status),
            "new_emp" => MasterEmployee::where('department_hris_id', $rrf->dept_id)->where('status', [1, 3])->get(),
            "dept" => MasterDepartment::where('hris_id', $rrf->dept_id)->first(),
            "location" => LokasiKerja::where('hris_id', $rrf->loc_id)->first(),
        ];
        return view('backend.rrf_asset_requirement.show', compact('data'));
    }

    

    public function process(Request $request, $id)
    {
        $rrf = RRFReference::find($id);

        $this->validate($request, [
            'deliver_type' => 'required',
        ]);

        $get_status = [
            'status_id' => Status::where('name', 'On Progress')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        if (!$rrf) {
            return response()->json(['success' => false, 'message' => 'Request not found'], 404);
        } else {
            $rrf->status = $get_status['status_id'];
            $rrf->deliver_type = $request->input('deliver_type');
            $rrf->save();
        }

        $response = ['success' => true, 'message' => 'Request processed', 'request_id' => $rrf->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('rrf.asset.requirement.show', $rrf->id)->with('success', 'Request processed');
        }
    }

    public function edit($id)
    {
        $rrf = RRFReference::find($id);
        if($rrf->asset_id){
            $asset = FixAssetsMaster::find($rrf->asset_id) ?? null;
        }

        $data = [
            "title" => "RRF Aset",
            "rrf" => $rrf,
            "asset" => $asset ?? null,
            "status" => Status::find($rrf->status),
            "new_emp" => MasterEmployee::where('department_hris_id', $rrf->dept_id)->where('status', [1, 3])->get(),
            "dept" => MasterDepartment::where('hris_id', $rrf->dept_id)->first(),
            "location" => LokasiKerja::where('hris_id', $rrf->loc_id)->first(),
        ];
        return view('backend.rrf_asset_requirement.show', compact('data'));
    }

    public function ready_deliver(Request $request, $id)
    {
        $rrf = RRFReference::find($id);

        $get_status = [
            'status_id' => Status::where('name', 'Ready to Deliver')->first()->id ?? null,
            // Add other permissions here if needed
        ];

        if (!$rrf) {
            return response()->json(['success' => false, 'message' => 'Request not found'], 404);
        } else {
            $rrf->status = $get_status['status_id'];
            $rrf->save();
        }

        $response = ['success' => true, 'message' => 'Request is ready to deliver', 'request_id' => $rrf->id];

        if ($request->ajax()) {
            return response()->json($response);
        } else {
            return redirect()->route('rrf.asset.requirement.show', $rrf->id)->with('success', 'Request is ready to deliver');
        }
    }

    public function done(Request $request, $id)
    {
        try {
            $rrf = RRFReference::find($id);
            $receiver = MasterEmployee::where('nik_karyawan', $request->input('nik'))->first();
            $ict_emp = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();
            $asset = FixAssetsMaster::find($request->input('asset_id'));
            $location = LokasiKerja::where('hris_id', $rrf->loc_id)->first()->nama_lokasi ?? null;

            $get_status = [
                'status_id' => Status::where('name', 'Closed')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            if (!$rrf) {
                return response()->json(['success' => false, 'message' => 'Request not found'], 404);
            } else {

                $handoverAssetModel = new HandoverAsset();
                $formNumber = $handoverAssetModel->generateFormNumber('deliver');

                $handoverAsset = HandoverAsset::create([
                    'form_number' => $formNumber,
                    // 'user_id' => $request->input('employee_id'),
                    'nik' => $receiver->nik_karyawan,
                    'fullname' => $receiver->nama_karyawan,
                    'action_type' => 'deliver',
                    'request_type' => $request->input('request_for'),
                    'deliver_by' => $ict_emp->nama_karyawan,
                    'deliverer_id' => $ict_emp->id,
                    'deliverer_sign' => 'done',
                    'receive_by' => $receiver->nama_karyawan,
                    'receiver_id' => $receiver->id,
                    'created_by' => auth()->user()->samaccountname,
                ]);

                $assetDetail = new AssetHandoverDetail();

                $assetDetail->form_id = $handoverAsset->id;
                $assetDetail->form_number = $formNumber;
                $assetDetail->asset_id = $asset->id;
                $assetDetail->asset_code = $asset->fix_asset_number;
                $assetDetail->asset_name = $asset->fix_asset_name;
                $assetDetail->attribute = $asset->hostname;
                $assetDetail->serial_number = $asset->serial_number;
                $assetDetail->location = $location;
                $assetDetail->asset_status = $asset->asset_condition;
                $assetDetail->own_by = $receiver->nama_karyawan;
                $assetDetail->ownership_status = 'WAITING';
                $assetDetail->employee_nik = $request->input('nik');
                $assetDetail->deliver_by = auth()->user()->samaccountname;
                // Save the asset detail
                $assetDetail->save();

                $asset->asset_status = 'used';
                $asset->save();

                $asset_items = FixAssetMasterAcc::where('asset_id', $asset->id)->get();

                foreach($asset_items as $data){
                    $master_item = MasterItemICT::find($data->item_id);

                    ItemAssetHandover::create([
                        'form_id' => $handoverAsset->id,
                        'form_number' => $formNumber,
                        'asset_number' => $asset->fix_asset_number,
                        'asset_id' => $asset->id,
                        'item_id' => $master_item->id,
                        'item_code' => $master_item->kode_item,
                        'item_name' => $master_item->nama_item,
                        'item_type' => $master_item->item_type,
                        'qty' => $data->qty,
                        'status' => 'WAITING',
                        'employee_nik' => $receiver->nik_karyawan,
                        'created_by' => auth()->user()->samaccountname,
                    ]);
                }

                $rrf->status = $get_status['status_id'];
                $rrf->save();

                AssetHandoverTemp::truncate();

            }

            return response()->json(['success' => true, 'message' => 'Data has been updated'], 200);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th], 400);
        }


        // $response = ['success' => true, 'message' => 'Request is delivered', 'request_id' => $rrf->id];

        // if ($request->ajax()) {
        //     return response()->json($response);
        // } else {
        //     return redirect()->route('rrf.asset.requirement.show', $rrf->id)->with('success', 'Request is ready to delivered');
        // }
    }
}
