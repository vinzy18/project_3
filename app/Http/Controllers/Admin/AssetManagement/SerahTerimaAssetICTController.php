<?php

namespace App\Http\Controllers\Admin\AssetManagement;

use App\Helpers\StockItemHelper;
use App\Http\Controllers\Controller;
use App\Models\AssetManagement\AssetHandoverDetail;
use App\Models\AssetManagement\AssetUserSite;
use App\Models\AssetHandoverTemp;
use App\Models\AssetManagement\AssetHandoverPIC;
use App\Models\AssetManagement\AssetReturnDetail;
use App\Models\AssetManagement\AssetReturnPIC;
use App\Models\AssetManagement\FixAssetMasterAcc;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetManagement\HandoverAsset;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\ICT\MasterItemICT;
use App\Models\AssetManagement\ItemAssetHandover;
use App\Models\AssetManagement\ItemAssetReturn;
use App\Models\HistoryHandoverAsset;
use App\Models\HRIS\LokasiKerja;
use App\Models\ICT\MasterItemICTStock;
use App\Models\RRFReference;
use App\Models\SAP\SAPProjectCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;
use PDF;

class SerahTerimaAssetICTController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_penyerahan_asset_ict'], ['only' => ['index', 'indexData']]);
    }

    public function index()
    {
        $data = [
            "title" => "Deliver Asset (ICT)",
        ];
        return view('backend.asset_management.penyerahan_asset_ict.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = AssetHandoverDetail::leftJoin('fix_assets_master', 'fix_assets_master.fix_asset_number' , '=', 'asset_handover_details.asset_code')
                                        ->select('asset_handover_details.*', 'fix_assets_master.hostname', 'fix_assets_master.service_tag')
                                        ->whereNotExists(function ($query) {
                                            $query->select(DB::raw(1))
                                                ->from('asset_return_details as ard')
                                                ->whereRaw('ard.asset_handover_detail_id = asset_handover_details.id');
                                        })
                                        ->orderByRaw("CASE
                                        WHEN ownership_status = 'WAITING FOR APPROVAL' THEN 1
                                        WHEN ownership_status = 'MANAGER APPROVED' THEN 2
                                        WHEN ownership_status = 'WAITING' THEN 3
                                        WHEN ownership_status = 'RETURNING' THEN 4
                                        WHEN ownership_status = 'ACTIVE' THEN 5
                                        WHEN ownership_status = 'RETURNED' THEN 6
                                        ELSE 7
                                    END, id")->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('asset_code', function ($row) {
                        return $row->asset_code;
                    })
                    ->editColumn('asset_name', function ($row) {
                        return $row->asset_name;
                    })
                    ->editColumn('hostname', function($row) {
                        return $row->attribute;
                    })
                    ->editColumn('form_number', function($row) {
                        return $row->form_number;
                    })
                    ->editColumn('location', function($row) {
                        return $row->location;
                    })
                    ->editColumn('employee', function($row) {
                        return $row->own_by;
                    })
                    ->editColumn('status', function($row) {
                        $returning_status = AssetReturnDetail::where('asset_code', $row->asset_code)->where('employee_nik', $row->employee_nik)->where('asset_handover_detail_id', $row->id)->first() ?? null;
                        $status = $returning_status ? $returning_status->returning_status : $row->ownership_status;

                        if($status == 'ACTIVE'){
                            return '<span class="badge light badge-success">'.$status.'</span>';
                        }else if($status == 'DEACTIVED' || $status == 'RETURNED'){
                            return '<span class="badge light badge-danger">RETURNED</span>';
                        }
                        return '<span class="badge light badge-warning">'.$status.'</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $btn = "";
                        $sign = HandoverAsset::where('id', $row->form_id)->first();
                        if ($sign->acknowledge_sign != 'done' && $sign->deliverer_sign == 'done' && $sign->receiver_sign == 'done') {
                            $btn = (auth()->user()->can('penyerahan_asset_ict_approve') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve" data-form="'.$sign->form_number.'" data-id="'.$row->form_id.'"> Approve</a> &nbsp;' : '');
                        }
                        return '
                                ' . (auth()->user()->can('access_penyerahan_asset_ict') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('penyerahan.asset.ict.show', $row->id) . '"></a> &nbsp;' : '') .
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

    public function indexPicData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = HandoverAsset::leftJoin('asset_handover_pic', 'handover_assets.id', '=', 'asset_handover_pic.form_id')
                        ->leftJoin('fix_assets_master', 'fix_assets_master.fix_asset_number' , '=', 'asset_handover_pic.asset_number')
                        ->select('handover_assets.*', 'asset_handover_pic.*', 'asset_handover_pic.id AS id', 'fix_assets_master.hostname', 'fix_assets_master.service_tag')
                        ->where('handover_assets.action_type', 'deliver')
                        ->where('handover_assets.request_type', 'pic')
                        ->whereNotExists(function ($query) {
                            $query->select(DB::raw(1))
                                ->from('asset_return_pic as arp')
                                ->whereRaw('arp.asset_handover_pic_id = asset_handover_pic.id');
                        })
                        ->orderByRaw("CASE
                                WHEN ownership_status = 'WAITING FOR APPROVAL' THEN 1
                                    WHEN ownership_status = 'MANAGER APPROVED' THEN 2
                                    WHEN ownership_status = 'WAITING' THEN 3
                                    WHEN ownership_status = 'RETURNING' THEN 4
                                    WHEN ownership_status = 'ACTIVE' THEN 5
                                    WHEN ownership_status = 'RETURNED' THEN 6
                                ELSE 7
                            END, asset_handover_pic.id")
                        ->get();
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('form_number', function($row) {
                        return $row->form_number;
                    })
                    ->editColumn('asset_code', function ($row) {
                        return $row->asset_number;
                    })
                    ->editColumn('asset_name', function ($row) {
                        return $row->asset_name;
                    })
                    ->editColumn('location', function($row) {
                        return $row->location;
                    })
                    ->editColumn('employee', function($row) {
                        return $row->pic_name;
                    })
                    ->editColumn('status', function($row) {
                        $returning_status = AssetReturnPIC::where('asset_number', $row->asset_number)->where('pic_nik', $row->pic_nik)->where('asset_handover_pic_id', $row->id)->first() ?? null;
                        $status = $returning_status ? $returning_status->returning_status : $row->ownership_status;

                        if($status == 'ACTIVE'){
                            return '<span class="badge light badge-success">'.$status.'</span>';
                        }else if($status == 'DEACTIVED' || $status == 'RETURNED'){
                            return '<span class="badge light badge-danger">RETURNED</span>';
                        }
                        return '<span class="badge light badge-warning">'.$status.'</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $sign = HandoverAsset::where('id', $row->form_id)->first();
                        $btn = "";
                        $btnGenerate = '<a href="' . route('penyerahan.asset.ict.pic.print_qrcode', [$sign->id, $row->asset_id]) . '" class="badge badge-pill badge-success mdi mdi-qrcode btn_generate m-1" target="_blank" data-id="'.$sign->id.'" data-asset_id="'.$row->asset_id.'" > Generate QR</a> &nbsp;';
                        if ($sign->acknowledge_sign != 'done' && $sign->deliverer_sign == 'done' && $sign->receiver_sign == 'done') {
                            $btn = (auth()->user()->can('penyerahan_asset_ict_approve') ? '<a class="badge badge-pill badge-success mdi mdi-check btn_approve m-1" data-form="'.$sign->form_number.'" data-id="'.$row->form_id.'"> Approve</a> &nbsp;' : '');
                        }
                        return `
                                ` . (auth()->user()->can('access_penyerahan_asset_ict') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('penyerahan.asset.ict.pic.show', $row->id) . '"></a> &nbsp;' . $btnGenerate . $btn : '');
                    })
                    ->rawColumns(['action','status'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function create(Request $request)
    {
        $data = [
            "title" => "Deliver Asset (ICT)",
            "department" => MasterDepartment::all(),
            "lastest_asset" => AssetHandoverTemp::where('created_by', auth()->user()->samaccountname)
                                                ->where('type', 'assets')
                                                ->where('operation', 'deliver')
                                                ->get(),
            "employee" => MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first(),
            "site_project" => SAPProjectCode::get(),
            "clinic_location" => LokasiKerja::where('hris_id', '!=', 1)->get(),
            "rrf_reference" => RRFReference::get()
        ];
        return view('backend.asset_management.penyerahan_asset_ict.create', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'form_number' => 'required',
            ]);

            $receiver = MasterEmployee::where('nik_karyawan', $request->input('nik'))->first();
            $ict_emp = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();
            $asset_temp = AssetHandoverTemp::where('created_by', auth()->user()->samaccountname)->get();

            $handoverAssetModel = new HandoverAsset();

            $formNumber = $handoverAssetModel->generateFormNumber('deliver');

            $handoverAsset = HandoverAsset::create([
                'form_number' => $formNumber,
                // 'user_id' => $request->input('employee_id'),
                'nik' => $request->input('nik'),
                'fullname' => $request->input('fullname'),
                'action_type' => 'deliver',
                'request_type' => $request->input('request_for'),
                'deliver_by' => $ict_emp->nama_karyawan,
                'deliverer_id' => $ict_emp->id,
                'deliverer_sign' => 'done',
                'receive_by' => $receiver->nama_karyawan,
                'receiver_id' => $receiver->id,
                'created_by' => auth()->user()->samaccountname,
            ]);

            $assetIds = $request->input('asset_id');
            $assetNames = $request->input('asset_name');
            $assetNumbers = $request->input('asset_number');
            $attributes = $request->input('attribute');
            $serialNumbers = $request->input('serial_number');
            $locations = $request->input('location');
            $assetStatuses = $request->input('asset_status');
            $request_for = $request->input('request_for');
            $location = null;

            if($request->input('loc_type') == 'site'){
                $site_id = SAPProjectCode::find($request->input('site_project'));
                $location = $site_id->PrjName;
            } else if($request->input('loc_type') == 'clinic'){
                $clinic_id = LokasiKerja::find($request->input('clinic_loc'));
                $location = $clinic_id->nama_lokasi;
            }

            // Loop through each asset and save to database
            foreach ($assetNames as $key => $value) {

                $fix_asset = FixAssetsMaster::where('id', $assetIds[$key])->first();
                if($request_for == 'personal'){
                    // Create new record for each asset in asset_details table
                    $assetDetail = new AssetHandoverDetail(); // Assuming you have a model named AssetDetail
                    $assetDetail->form_id = $handoverAsset->id;
                    $assetDetail->form_number = $formNumber;
                    $assetDetail->asset_id = $assetIds[$key];
                    $assetDetail->asset_code = $assetNumbers[$key];
                    $assetDetail->asset_name = $value;
                    $assetDetail->attribute = $attributes[$key];
                    $assetDetail->serial_number = $serialNumbers[$key];
                    $assetDetail->location = $locations[$key];
                    $assetDetail->asset_status = $assetStatuses[$key];
                    $assetDetail->own_by = $request->input('fullname');
                    $assetDetail->ownership_status = 'WAITING';
                    $assetDetail->employee_nik = $request->input('employee_nik');
                    $assetDetail->deliver_by = auth()->user()->samaccountname;
                    // Save the asset detail
                    $assetDetail->save();
                } else {
                    $assetPic = new AssetHandoverPIC();
                    $assetPic->form_id = $handoverAsset->id;
                    $assetPic->form_number = $formNumber;
                    $assetPic->pic_name = $receiver->nama_karyawan;
                    $assetPic->pic_nik = $receiver->nik_karyawan;
                    $assetPic->asset_name = $value;
                    $assetPic->asset_number = $assetNumbers[$key];
                    $assetPic->asset_id = $assetIds[$key];
                    $assetPic->location = $location;
                    $assetPic->work_location_id = $clinic_id->id ?? null;
                    $assetPic->project_id = $site_id->id ?? null;
                    $assetPic->ownership_status = 'WAITING';
                    $assetPic->deliver_by = $ict_emp->nama_karyawan;
                    $assetPic->deliverer_id = $ict_emp->id;
                    $assetPic->save();
                }

                $fix_asset->asset_status = 'delivering';
                $fix_asset->save();
            }

            foreach ($asset_temp as $i => $data){
                $master_item = MasterItemICT::where('id', $data->item_id)->first();
                ItemAssetHandover::create([
                    'form_id' => $handoverAsset->id,
                    'form_number' => $formNumber,
                    'asset_number' => $data->asset_number,
                    'asset_id' => $data->asset_id,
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

            AssetHandoverTemp::truncate();

            HistoryHandoverAsset::create([
                'form_id' => $handoverAsset->id,
                'action_user' => 'initiate',
                'subject' => 'Handover has been initiated',
                'description' =>  'Form Number: ' . $formNumber,
                'status' => $assetDetail->ownership_status ?? $assetPic->ownership_status,
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->name,
            ]);

            return redirect()->route('penyerahan.asset.ict.index')
                    ->with('success','Success Create Handover Form');
        } catch (\Throwable $th) {
            return redirect()->route('penyerahan.asset.ict.create')
                    ->with('error','Error Create Handover Form: '.$th->getMessage());
        }
    }

    public function show($id)
    {
        $asset_handover = AssetHandoverDetail::find($id);
        $form_handover = HandoverAsset::find($asset_handover->form_id);
        $item_handover = ItemAssetHandover::where('form_id', $form_handover->id)->get();
        $asset_master = FixAssetsMaster::find($asset_handover->asset_id);
        $asset_return = AssetReturnDetail::where('asset_id', $asset_handover->asset_id)->where('employee_nik', $asset_handover->employee_nik)->first() ?? null;
        $history_handover = HistoryHandoverAsset::where('form_id', $form_handover->id)->get();
        $form_return = array();
        if($asset_return){
            $form_return = HandoverAsset::find($asset_return->form_id) ?? null;
        }

        // $item_return = ItemAssetReturn::where('item_id', $asset_handover->asset_id)->where('employee_nik', $asset_handover->employee_nik)->get() ?? null;
        $data = [
            "title" => "Asset Handover",
            "form_handover" => $form_handover,
            "form_return" => $form_return,
            "asset_handover" => $asset_handover,
            "item_handover" => $item_handover,
            "asset_master" => $asset_master,
            "asset_return" => $asset_return,
            "history_handover" => $history_handover,
        ];
        return view('backend.asset_management.penyerahan_asset_ict.show', compact('data'));
    }

    public function showPic($id)
    {
        $asset_handover = AssetHandoverPIC::find($id);
        $form_handover = HandoverAsset::find($asset_handover->form_id);
        $item_handover = ItemAssetHandover::where('form_id', $form_handover->id)->get();
        $asset_master = FixAssetsMaster::find($asset_handover->asset_id);
        $asset_return = AssetReturnPIC::where('asset_id', $asset_handover->asset_id)->where('pic_nik', $asset_handover->pic_nik)->first() ?? null;
        $history_owner = AssetUserSite::where('asset_handover_pic_id', $asset_handover->id)->orderBy('created_at', 'desc')->get();
        $history_handover = HistoryHandoverAsset::where('form_id', $form_handover->id)->get();
        $form_return = array();
        if($asset_return){
            $form_return = HandoverAsset::find($asset_return->form_id) ?? null;
        }

        $reset_user = false;

        foreach($history_owner as $dt){
            if($dt->form_id && $dt->form_id == $asset_return->form_id && $dt->status_asset == 'active'){
                $reset_user = true;
                break;
            } else {
                $reset_user = false;
            }
        }


        // $item_return = ItemAssetReturn::where('item_id', $asset_handover->asset_id)->where('employee_nik', $asset_handover->employee_nik)->get() ?? null;
        $data = [
            "title" => "Asset Handover PIC",
            "form_handover" => $form_handover,
            "form_return" => $form_return,
            "asset_handover" => $asset_handover,
            "item_handover" => $item_handover,
            "asset_master" => $asset_master,
            "asset_return" => $asset_return,
            "history_owner" => $history_owner,
            "reset_user" => $reset_user,
            "history_handover" => $history_handover,
        ];
        return view('backend.asset_management.penyerahan_asset_ict.show_pic', compact('data'));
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
                            ->whereNotNull('hostname')
                            ->where(function($query) use ($params) {
                                $query->whereRaw('LOWER(fix_asset_number) ILIKE ?', [$params])
                                    ->orWhereRaw('LOWER(fix_asset_name) ILIKE ?', [$params])
                                    ->orWhereRaw('LOWER(category_item_name) ILIKE ?', [$params])
                                    ->orWhereRaw('LOWER(hostname) ILIKE ?', [$params]);
                            })
                            ->orderBy('fix_asset_name', 'ASC')
                            ->get();
                $asset_temp = AssetHandoverTemp::get()->pluck('asset_id')->toArray();

                $arr_result = array();
                foreach ($data_asset as $row){
                    if (!in_array($row['id'], $asset_temp)){
                        $arr_result[] = array(
                            'action'   	        => '<button class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" data-id="'.$row['id'].'" data-item_name="'.$row['fix_asset_name'].'"></button>' ,
                            'id'   	            => $row['id'],
                            'asset_number'   	=> $row['fix_asset_number'],
                            'asset_name'   	    => $row['fix_asset_name'],
                            'category_item'   	=> $row['category_item_name'],
                            'hostname'   	    => $row['hostname'],
                            'asset_status'   	=> '<span class="badge badge-pill badge-success">'.$row['asset_status'].'</span>',
                            // 'min_max_stock'   	=> $row['min_stock'] . ' / ' . $row['max_stock'],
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

    public function search_employee(Request $request)
	{
		if ($request->ajax()) {
            $emp_id = $request->input('emp_id');
			$params = strtoupper($request->input('params'));
            try {
                $params = '%' . $params . '%'; // Adding wildcards to the search term
                $data_employee = MasterEmployee::where('status', '!=', 3)
                            ->where(function($query) use ($params) {
                                $query->whereRaw('LOWER(nama_karyawan) ILIKE ?', [$params])
                                    ->orWhereRaw('LOWER(nik_karyawan) ILIKE ?', [$params])
                                    ->orWhereRaw('LOWER(department_name) ILIKE ?', [$params])
                                    ->orWhereRaw('LOWER(position) ILIKE ?', [$params]);
                            })
                            ->orderBy('nama_karyawan', 'ASC')
                            ->get();
                $selected_emp = MasterEmployee::where('id', $emp_id)->first();
                $asset_temp = AssetHandoverTemp::where('created_by', auth()->user()->samaccountname)
                            ->where('employee_id', $emp_id)
                            ->orderBy('item_name', 'asc')
                            ->get();

                $arr_result = array();
                if($emp_id){
                    $arr_result[] = array(
                        'id'   	            => $selected_emp->id,
                        'nama_karyawan'   	=> $selected_emp->nama_karyawan,
                        'nik'   	        => $selected_emp->nik_karyawan,
                        'department'   	    => $selected_emp->department_name,
                        'lokasi_kerja'   	=> $selected_emp->lokasi_kerja,
                        'position'   	    => $selected_emp->position,
                        'work_location_id'  => $selected_emp->work_location_id,
                        'department_hris_id'=> $selected_emp->department_hris_id,
                    );
                } else {
                    foreach ($data_employee as $row){
                            $arr_result[] = array(
                                'action'   	        => '<button class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" data-id="'.$row['id'].'" data-nik="'.$row['nik_karyawan'].'" data-nama_karyawan="'.$row['nama_karyawan'].'"></button>' ,
                                'id'   	            => $row['id'],
                                'nama_karyawan'   	=> $row['nama_karyawan'],
                                'nik'   	        => $row['nik_karyawan'],
                                'department'   	    => $row['department_name'],
                                'lokasi_kerja'   	=> $row['lokasi_kerja'],
                                'position'   	    => $row['position'],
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

    public function approve(Request $request)
    {
        try {
            $user_type = $request->input('user_type');
            $data = HandoverAsset::find($request->input('id'));
            $data_asset = AssetHandoverDetail::where('form_id', $data->id)->get();
            $data_asset_pic = AssetHandoverPIC::where('form_id', $data->id)->get();
            $data_item = ItemAssetHandover::where('form_id', $data->id)->get();
            $user = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();

            if($user_type == 'superior'){
                $data->acknowledge = $user->nama_karyawan;
                $data->acknowledge_id = $user->id;
                $data->acknowledge_sign = 'done';
                $data->updated_by = auth()->user()->samaccountname;
                HistoryHandoverAsset::create([
                    'form_id' => $data->id,
                    'action_user' => 'ict_approve',
                    'subject' => 'Handover has been approved',
                    'description' => 'Asset has been delivered',
                    'status' => 'ACTIVE',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->name,
                ]);
            } else {
                $data->receive_by = $user->nama_karyawan;
                $data->receiver_id = $user->id;
                $data->receiver_sign = 'done';
                $data->updated_by = auth()->user()->samaccountname;
                HistoryHandoverAsset::create([
                    'form_id' => $data->id,
                    'action_user' => 'agree',
                    'subject' => 'Handover has been agreed',
                    'description' => 'Form Number: ' . $data->form_number,
                    'status' => 'WAITING FOR APPROVAL ICT',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->name,
                ]);
            }

            if($data->acknowledge_sign == 'done' && $data->receiver_sign == 'done' && $data->deliverer_sign == 'done'){
                if($data_asset->isNotEmpty()){
                    foreach($data_asset as $asset){
                        $asset->ownership_status = 'ACTIVE';
                        $asset->save();

                        $fix_asset = FixAssetsMaster::find($asset->asset_id);
                        $fix_asset->asset_status = 'used';
                        $fix_asset->save();
                    }
                } else {
                    foreach($data_asset_pic as $asset_pic){
                        $asset_pic->ownership_status = 'ACTIVE';
                        $asset_pic->save();

                        $fix_asset = FixAssetsMaster::find($asset_pic->asset_id);
                        $fix_asset->asset_status = 'used';
                        $fix_asset->save();
                    }
                }

                foreach($data_item as $item){
                    $quantity = 0;
                    $qty_unit = 0;
                    $instock = 0;
                    $outstock = 0;
                    $qty_sistem = 0;
                    $qty_rusak = 0;

                    if ($data->operation == 'return') {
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

                    if($item->item_type == 'assets'){
                        MasterItemICTStock::create([
                            'activity_type' => 'Pengeluaran',
                            'item_id' => $item->item_id,
                            'item_name' => $item->item_name,
                            'relation_from' => 'Handover Asset',
                            'relation_name' => 'Assigned Asset to '.$data->receive_by,
                            'quantity' => $quantity,
                            'qty_unit' => $qty_unit,
                            'instock' => $instock,
                            'outstock' => $outstock,
                            'qty_sistem' => $qty_sistem,
                            'qty_rusak' => $qty_rusak,
                            'catatan' => $data->form_number,
                            'transaction_date' => Carbon::parse(date('Y-m-d H:i:s'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s'),
                            'gudang' => 'ICT',
                            'department_id' => $user->department_hris_id,
                            'created_by' => auth()->user()->samaccountname,
                            'asset_id' => $item->asset_id,
                        ]);
                    } else {
                        MasterItemICTStock::create([
                            'activity_type' => 'Pengeluaran',
                            'item_id' => $item->item_id,
                            'item_name' => $item->item_name,
                            'relation_from' => 'Handover Asset',
                            'relation_name' => 'Assigned Asset to '.$data->receive_by,
                            'quantity' => $quantity,
                            'qty_unit' => $qty_unit,
                            'instock' => $instock,
                            'outstock' => $outstock,
                            'qty_sistem' => $qty_sistem,
                            'qty_rusak' => $qty_rusak,
                            'catatan' => $data->form_number,
                            'transaction_date' => Carbon::parse(date('Y-m-d H:i:s'))->setTimezone(env('APP_TIMEZONE'))->format('Y-m-d H:i:s'),
                            'gudang' => 'ICT',
                            'department_id' => $user->department_hris_id,
                            'created_by' => auth()->user()->samaccountname,
                        ]);
                    }

                    $item->status = 'ACTIVE';
                    $item->save();
                }
            } else {
                if($user_type == 'superior'){
                    if($data_asset->isNotEmpty()){
                        foreach($data_asset as $asset){
                            $asset->ownership_status = 'ACKNOWLEDGED - WAITING';
                            $asset->save();
                        }
                    } else {
                        foreach($data_asset_pic as $asset_pic){
                            $asset_pic->ownership_status = 'ACKNOWLEDGED - WAITING';
                            $asset_pic->save();
                        }
                    }
                    foreach($data_item as $item){
                        $item->status = 'ACKNOWLEDGED - WAITING';
                        $item->save();
                    }
                } else {
                    if($data_asset->isNotEmpty()){
                        foreach($data_asset as $asset){
                            $asset->ownership_status = 'WAITING FOR APPROVAL';
                            $asset->save();
                        }
                    } else {
                        foreach($data_asset_pic as $asset_pic){
                            $asset_pic->ownership_status = 'WAITING FOR APPROVAL';
                            $asset_pic->save();
                        }
                    }
                    foreach($data_item as $item){
                        $item->status = 'WAITING FOR APPROVAL';
                        $item->save();
                    }
                }
            }

            $data->save();
            return response()->json(['message' => 'Asset already approved!']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Approve Asset Handover: '.$th->getMessage()], 500);
        }
    }

    public function printPicQrCode($form_id, $asset_id)
    {
        $handover_asset = AssetHandoverPIC::where('form_id', $form_id)->where('asset_id', $asset_id)->first();
        try {
            $baseUrl = config('app.url');
            $assetDetailUrl = $baseUrl . '/asset/pic/detail/' . encrypt($handover_asset->asset_number);
            // dd($assetDetailUrl);die();
            $api = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withBody(json_encode([
                "link_details" => $assetDetailUrl,
                "asset_number" => $handover_asset->asset_number,
                "location" => $handover_asset->location,
            ]), 'application/json')->post(
                env('API_SERVICE_URL') . '/helpdesk/generate_qr_asset_pic'
            );

            $contents = $api->getBody()->getContents();
            $decode = json_decode($contents, true);

            // Check if the API response is successful
            if ($api->successful() && isset($decode['data'])) {
                $qrCode = $decode['data'];

                // Generate PDF with QR code
                $pdf = PDF::loadView('backend.asset_management.penyerahan_asset_ict.pic_qr_code', [
                    'qrCode' => $qrCode,
                    'assetNumber' => $handover_asset->asset_number,
                    'location' => $handover_asset->location,
                ])->setPaper([0, 0, 170, 113], 'portrait');

                // Return PDF as a response
                return $pdf->stream('QRCode_' . $handover_asset->asset_number . '.pdf');
            } else {
                return redirect()->route('penyerahan.asset.ict.index')
                        ->with('error', 'Error generating QR code.');
            }
        } catch (\Throwable $th) {
            return redirect()->route('penyerahan.asset.ict.index')
                    ->with('error', 'Error generating QR code: '.$th->getMessage());
        }
    }

    public function deactiveAssetUser(Request $request)
    {
        if ($request->ajax()){
            try {

                $handover_pic_id = $request->input('handover_pic_id');


                $update = AssetUserSite::where('asset_handover_pic_id', $handover_pic_id)
                                        ->update(['status_asset' => 'deactive']);

                return response()->json(['message' => 'Asset has been deactived']);

            } catch (\Throwable $th) {
                return response()->json(['error' => 'Error Approve Asset Handover: '.$th->getMessage()], 500);
            }
        }
    }
}
