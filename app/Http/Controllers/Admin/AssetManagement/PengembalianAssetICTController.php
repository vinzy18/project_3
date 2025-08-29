<?php

namespace App\Http\Controllers\Admin\AssetManagement;

use App\Http\Controllers\Controller;
use App\Models\AssetManagement\ApplicationEmployee;
use App\Models\AssetHandoverTemp;
use App\Models\AssetManagement\AssetHandoverDetail;
use App\Models\AssetManagement\AssetHandoverPIC;
use App\Models\AssetManagement\AssetReturnDetail;
use App\Models\AssetManagement\AssetReturnPIC;
use App\Models\AssetManagement\AssetUserSite;
use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetManagement\HandoverAsset;
use App\Models\AssetManagement\ItemAssetHandover;
use App\Models\AssetManagement\ItemAssetReturn;
use App\Models\AssetManagement\ReturnAssetForm;
use App\Models\AssetManagement\BackupDataEmployee;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\ICT\MasterItemICT;
use App\Models\ICT\MasterItemICTStock;
use App\Models\HistoryHandoverAsset;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;

use function PHPUnit\Framework\isEmpty;

class PengembalianAssetICTController extends Controller
{
    function __construct()
    {
        $this->middleware(['permission:access_pengembalian_asset_ict'], ['only' => ['index', 'indexData']]);
    }

    public function index()
    {
        $data = [
            "title" => "Asset Return (ICT)",
        ];
        return view('backend.asset_management.pengembalian_asset_ict.index', compact('data'));
    }

    public function indexData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = AssetReturnDetail::leftJoin('fix_assets_master', 'fix_assets_master.fix_asset_number' , '=', 'asset_return_details.asset_code')
                            ->select('asset_return_details.*', 'fix_assets_master.hostname', 'fix_assets_master.service_tag')
                            ->orderByRaw("CASE
                            WHEN returning_status = 'MANAGER APPROVED' THEN 1
                            WHEN returning_status = 'RETURNING' THEN 2
                            WHEN returning_status = 'WAITING FOR APPROVAL' THEN 3
                            WHEN returning_status = 'WAITING' THEN 4
                            WHEN returning_status = 'RETURNED' THEN 5
                            WHEN returning_status = 'ACTIVE' THEN 6
                        ELSE 7
                    END, id")
                ->get();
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
                        return $row->employee_owner;
                    })
                    ->editColumn('status', function($row) {
                        $status = $row->returning_status;

                        if($status == 'ACTIVE'){
                            return '<span class="badge light badge-success">'.$status.'</span>';
                        }else if($status == 'DEACTIVED' || $status == 'RETURNED'){
                            return '<span class="badge light badge-danger">RETURNED</span>';
                        }
                        return '<span class="badge light badge-warning">'.$status.'</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $btn = "";
                        $acknowledge_sign = HandoverAsset::where('id', $row->form_id)->first();
                        if ($acknowledge_sign->acknowledge_sign != 'done' && $acknowledge_sign->deliverer_sign == 'done' && $acknowledge_sign->manager_dept_sign == 'done') {
                            $btn = (auth()->user()->can('pengembalian_asset_ict_approve') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve" data-id="'.$row->form_id.'"> Approve</a> &nbsp;' : '');
                        }
                        return '
                                ' . (auth()->user()->can('access_pengembalian_asset_ict') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('pengembalian.asset.ict.show', $row->id) . '"></a> &nbsp;' : '') .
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
                $data = HandoverAsset::leftJoin('asset_return_pic', 'handover_assets.id', '=', 'asset_return_pic.form_id')
                        ->leftJoin('fix_assets_master', 'fix_assets_master.fix_asset_number' , '=', 'asset_return_pic.asset_number')
                        ->select('handover_assets.*', 'asset_return_pic.*', 'asset_return_pic.id AS id', 'fix_assets_master.hostname', 'fix_assets_master.service_tag')
                        ->where('handover_assets.action_type', 'return')
                        ->where('handover_assets.request_type', 'pic')
                        ->orderByRaw("CASE
                                    WHEN returning_status = 'MANAGER APPROVED' THEN 1
                                    WHEN returning_status = 'RETURNING' THEN 2
                                    WHEN returning_status = 'WAITING FOR APPROVAL' THEN 3
                                    WHEN returning_status = 'WAITING' THEN 4
                                    WHEN returning_status = 'RETURNED' THEN 5
                                    WHEN returning_status = 'ACTIVE' THEN 6
                                ELSE 7
                            END, asset_return_pic.id")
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
                        $returning_status = AssetReturnPIC::where('asset_number', $row->asset_number)->where('pic_nik', $row->pic_nik)->first() ?? null;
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
                        $acknowledge_sign = HandoverAsset::where('id', $row->form_id)->first() ?? null;
                        // dd($row);
                        if ($acknowledge_sign->acknowledge_sign != 'done' && $acknowledge_sign->deliverer_sign == 'done' && $acknowledge_sign->manager_dept_sign == 'done') {
                            $btn = (auth()->user()->can('pengembalian_asset_ict_approve') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve" data-id="'.$row->form_id.'"> Approve</a> &nbsp;' : '');
                        }
                        return '
                                ' . (auth()->user()->can('access_pengembalian_asset_ict') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('pengembalian.asset.ict.pic.show', $row->id) . '"></a> &nbsp;' : '') .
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

    public function create(Request $request)
    {
        $data = [
            "title" => "Returning Asset (ICT)",
            "department" => MasterDepartment::all(),
            "lastest_asset" => AssetHandoverTemp::where('created_by', auth()->user()->samaccountname)
                                                ->where('type', 'assets')
                                                ->where('operation', 'return')
                                                ->get(),
        ];
        return view('backend.asset_management.pengembalian_asset_ict.create', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'form_number' => 'required',
            ]);


            $asset_request = $request->input('asset_request');
            $emp_owner = MasterEmployee::where('nik_karyawan', $request->input('nik'))->first();
            $department = MasterDepartment::where('hris_id', $emp_owner->department_hris_id)->first();
            $returner = MasterEmployee::where('nik_karyawan', $request->input('return_by'))->first();
            $ict_emp = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();

            if($emp_owner->hris_id == $department->senior_head_department_id || $emp_owner->hris_id == $department->head_department_id){
                $manager_dept = $emp_owner->nama_karyawan;
                $manager_dept_id = $emp_owner->hris_id;
                $manager_dept_sign = 'done';
            } else {
                $manager_dept = $department->head_department_name;
                $manager_dept_id = $department->head_department_id;
                $manager_dept_sign = null;
            }

            $superior = MasterEmployee::where('hris_id', $ict_emp->superior_hris_id)->first();
            // dd($superior->nama_karyawan);

            $handoverAssetModel = new HandoverAsset();

            $formNumber = $handoverAssetModel->generateFormNumber('return');

            $handoverAsset = HandoverAsset::create([
                'form_number' => $formNumber,
                // 'user_id' => $request->input('employee_id'),
                'nik' => $request->input('nik'),
                'fullname' => $request->input('fullname'),
                'action_type' => 'return',
                'receive_by' => $ict_emp->nama_karyawan,
                'receiver_id' => $ict_emp->id,
                'receiver_sign' => 'done',
                'deliver_by' => $returner->nama_karyawan,
                'deliverer_id' => $returner->id,
                'manager_dept' => $manager_dept,
                'manager_dept_id' => $manager_dept_id,
                'manager_dept_sign' => $manager_dept_sign,
                'created_by' => auth()->user()->samaccountname,
                'updated_by' => auth()->user()->samaccountname,
                'request_type' => $asset_request
            ]);

            $asset_return = AssetHandoverTemp::where('operation', 'returning')
                            ->where('employee_nik', $emp_owner->nik_karyawan)
                            ->where('type', 'assets')
                            ->get();
            $item_return = AssetHandoverTemp::where('operation', 'returning')
                            ->where('employee_nik', $emp_owner->nik_karyawan)
                            ->get();
            // $returned_asset = AssetReturnDetail::get();
            // $returned_asset_pic = AssetReturnPIC::get();

            // Loop through each asset and save to database
            foreach ($asset_return as $key => $value) {
                // Create new record for each asset in asset_details table
                $fix_asset = FixAssetsMaster::where('id', $value->asset_id)->first();
                $owned_asset = AssetHandoverDetail::where('asset_id', $value->asset_id)->where('employee_nik', $emp_owner->nik_karyawan)->orderBy('created_at', 'desc')->first();
                $pic_asset = AssetHandoverPIC::where('asset_id', $value->asset_id)->where('pic_nik', $emp_owner->nik_karyawan)->orderBy('created_at', 'desc')->first();
                $owned_item = ItemAssetHandover::where('asset_id', $value->asset_id)->where('employee_nik', $emp_owner->nik_karyawan)->get();

                if ($asset_request == 'personal'){
                    $assetDetail = new AssetReturnDetail();
                    $assetDetail->form_id = $handoverAsset->id;
                    $assetDetail->form_number = $formNumber;
                    $assetDetail->asset_handover_detail_id = $owned_asset->id;
                    $assetDetail->asset_id = $value->asset_id;
                    $assetDetail->asset_code = $fix_asset->fix_asset_number;
                    $assetDetail->asset_name = $value->asset_name;
                    $assetDetail->asset_status = $value->asset_status;
                    $assetDetail->attribute = $value->attribute;
                    $assetDetail->serial_number = $value->serial_number;
                    $assetDetail->location = $value->asset_location_name;
                    $assetDetail->returning_status = 'RETURNING';
                    $assetDetail->employee_owner = $emp_owner->nama_karyawan;
                    $assetDetail->employee_nik = $emp_owner->nik_karyawan;
                    $assetDetail->return_by = $returner->nama_karyawan;
                    $assetDetail->return_nik = $returner->nik_karyawan;
                    $assetDetail->receive_by = auth()->user()->samaccountname;
                    // Save the asset detail
                    $assetDetail->save();

                    $owned_asset->ownership_status = 'RETURNING';
                    $owned_asset->save();
                } else {
                    $assetDetailPic = new AssetReturnPIC(); // Assuming you have a model named AssetDetail
                    $assetDetailPic->form_id = $handoverAsset->id;
                    $assetDetailPic->form_number = $formNumber;
                    $assetDetailPic->asset_handover_pic_id = $pic_asset->id;
                    $assetDetailPic->pic_name = $emp_owner->nama_karyawan;
                    $assetDetailPic->pic_nik = $emp_owner->nik_karyawan;
                    $assetDetailPic->asset_id = $value->asset_id;
                    $assetDetailPic->asset_number = $fix_asset->fix_asset_number;
                    $assetDetailPic->asset_name = $value->asset_name;
                    $assetDetailPic->location = $value->asset_location_name;
                    $assetDetailPic->work_location_id = $pic_asset->work_location_id ?? null;
                    $assetDetailPic->project_id = $pic_asset->project_id ?? null;
                    $assetDetailPic->returning_status = 'RETURNING';
                    $assetDetailPic->return_by = $returner->nama_karyawan;
                    $assetDetailPic->return_nik = $returner->nik_karyawan;
                    $assetDetailPic->receive_by = auth()->user()->samaccountname;
                    // Save the asset detail
                    $assetDetailPic->save();

                    $pic_asset->ownership_status = 'RETURNING';
                    $pic_asset->save();

                    AssetUserSite::where('asset_handover_pic_id', $pic_asset->id)->update(["form_id" => $handoverAsset->id]);

                }

                $fix_asset->asset_status = 'returning';
                $fix_asset->save();


                // if($returned_asset){
                //     foreach($returned_asset as $returned){
                //         if($returned->asset_code != $fix_asset->fix_asset_number){
                //             $assetDetail->save();

                //             $fix_asset->asset_status = 'returning';
                //             $fix_asset->save();

                //             $owned_asset->ownership_status = 'RETURNING';
                //             $owned_asset->save();
                //         }
                //     }
                // } else {
                //     $assetDetail->save();

                //     $fix_asset->asset_status = 'returning';
                //     $fix_asset->save();

                //     $owned_asset->ownership_status = 'RETURNING';
                //     $owned_asset->save();
                // }

                foreach($owned_item as $item){
                    $item->status = 'RETURNING';
                    $item->save();
                }
            }

            foreach ($item_return as $i => $data){
                $master_item = MasterItemICT::where('id', $data->item_id)->first();
                $fix_asset = FixAssetsMaster::where('id', $data->asset_id)->first();
                ItemAssetReturn::create([
                    'form_id' => $handoverAsset->id,
                    'form_number' => $formNumber,
                    'asset_id' => $fix_asset->id,
                    'asset_number' => $fix_asset->fix_asset_number,
                    'item_id' => $master_item->id,
                    'item_code' => $master_item->kode_item,
                    'item_name' => $master_item->nama_item,
                    'item_type' => $master_item->item_type,
                    'qty' => $data->qty,
                    'status' => 'RETURNING',
                    'employee_nik' => $emp_owner->nik_karyawan,
                    'created_by' => auth()->user()->samaccountname,
                ]);
            }


            AssetHandoverTemp::truncate();

            HistoryHandoverAsset::create([
                'form_id' => $handoverAsset->id,
                'action_user' => 'initiate',
                'subject' => 'Returning Asset has been initiated',
                'description' =>  'Form Number: ' . $formNumber,
                'status' => $assetDetail->returning_status ?? $assetDetailPic->returning_status,
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->name,
            ]);

            return redirect()->route('pengembalian.asset.ict.index')
                    ->with('success','Success Create Returning Form');
        } catch (\Throwable $th) {
            return redirect()->route('pengembalian.asset.ict.create')
                    ->with('error','Error Create Returning Form: '.$th->getMessage());
        }
    }

    public function show($id)
    {
        $asset_return = AssetReturnDetail::find($id);
        $form_return = HandoverAsset::find($asset_return->form_id);
        $item_return = ItemAssetReturn::where('form_id', $form_return->id)->get();
        $asset_master = FixAssetsMaster::find($asset_return->asset_id);
        $asset_handover = AssetHandoverDetail::where('asset_id', $asset_return->asset_id)->where('employee_nik', $asset_return->employee_nik)->first() ?? null;
        $form_handover = HandoverAsset::find($asset_handover->form_id);
        $return_form_user = ReturnAssetForm::where('form_id', $form_return->id)->first() ?? null;
        $history_handover = HistoryHandoverAsset::where('form_id', $form_return->id)->get();

        if($return_form_user){
            $app_backup = ApplicationEmployee::where('return_form_id', $return_form_user->id)->get() ?? null;
            $data_backup = BackupDataEmployee::where('return_form_id', $return_form_user->id)->get() ?? null;
        }
        // dd($item_return);
        // $item_return = ItemAssetReturn::where('item_id', $asset_handover->asset_id)->where('employee_nik', $asset_handover->employee_nik)->get() ?? null;
        $data = [
            "title" => "Asset Return",
            "form_handover" => $form_handover,
            "form_return" => $form_return,
            "asset_handover" => $asset_handover,
            "item_return" => $item_return,
            "asset_master" => $asset_master,
            "asset_return" => $asset_return,
            "app_backup" => $app_backup ?? null,
            "data_backup" => $data_backup ?? null,
            "history_handover" => $history_handover,
        ];
        return view('backend.asset_management.pengembalian_asset_ict.show', compact('data'));
    }

    public function showPic($id)
    {
        $asset_return = AssetReturnPIC::find($id);
        $form_return = HandoverAsset::find($asset_return->form_id);
        $item_return = ItemAssetReturn::where('form_id', $form_return->id)->get();
        $asset_master = FixAssetsMaster::find($asset_return->asset_id);
        $asset_handover = AssetHandoverPIC::where('asset_id', $asset_return->asset_id)->where('pic_nik', $asset_return->pic_nik)->first() ?? null;
        $form_handover = HandoverAsset::find($asset_handover->form_id);
        $return_form_user = ReturnAssetForm::where('form_id', $form_return->id)->first() ?? null;
        $history_owner = AssetUserSite::where('asset_handover_pic_id', $asset_handover->id)->orderBy('created_at', 'desc')->get();
        $history_handover = HistoryHandoverAsset::where('form_id', $form_return->id)->get();

        if($return_form_user){
            $app_backup = ApplicationEmployee::where('return_form_id', $return_form_user->id)->get() ?? null;
            $data_backup = BackupDataEmployee::where('return_form_id', $return_form_user->id)->get() ?? null;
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

        // dd($item_return);
        // $item_return = ItemAssetReturn::where('item_id', $asset_handover->asset_id)->where('employee_nik', $asset_handover->employee_nik)->get() ?? null;
        $data = [
            "title" => "Asset Return",
            "form_handover" => $form_handover,
            "form_return" => $form_return,
            "asset_handover" => $asset_handover,
            "item_return" => $item_return,
            "asset_master" => $asset_master,
            "asset_return" => $asset_return,
            "app_backup" => $app_backup ?? null,
            "data_backup" => $data_backup ?? null,
            "history_owner" => $history_owner,
            "reset_user" => $reset_user,
            "history_handover" => $history_handover,
        ];
        return view('backend.asset_management.pengembalian_asset_ict.show_pic', compact('data'));
    }

    public function assetIndex(Request $request)
    {
        if ($request->ajax()) {
            try {
                $emp_nik = $request->input('emp_nik');
                $asset_request = $request->input('asset_request');
                if($asset_request == 'personal'){
                    $data = AssetHandoverDetail::where('employee_nik', $emp_nik)->where('ownership_status', 'ACTIVE')->get();
                } else {
                    $data = AssetHandoverPIC::where('pic_nik', $emp_nik)->where('ownership_status', 'ACTIVE')->get();
                }
                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('asset_code', function ($row) {
                        if($row->asset_code == null){
                            return $row->asset_number;
                        }
                        return $row->asset_code;
                    })
                    ->editColumn('asset_name', function ($row) {
                        return $row->asset_name;
                    })
                    ->editColumn('form_number', function($row) {
                        return $row->form_number;
                    })
                    ->editColumn('location', function($row) {
                        return $row->location;
                    })
                    ->editColumn('hostname', function($row) {
                        return $row->attribute;
                    })
                    ->editColumn('serial_number', function($row) {
                        return $row->serial_number;
                    })
                    ->editColumn('received_date', function($row) {
                        return Carbon::parse($row->created_date)->setTimezone(env('APP_TIMEZONE'))->format('j F Y');
                    })
                    ->editColumn('checklist', function($row) {
                        $check_asset = AssetHandoverTemp::where('asset_id', $row->asset_id)->where('operation', 'returning')->first();
                        $btn = '';
                        if(!$check_asset){
                            $btn = '<button type="button" class="btn btn-primary btn-xs btn-square mdi mdi-plus btn_add" data-asset_id="'.$row['asset_id'].'"></button>';
                            return $btn;
                        }
                        return $btn;
                    })
                    ->addColumn('action', function ($row) {
                        $btn = "";
                        // if ($row->status == 'draft') {
                        //     $btn = (auth()->user()->can('inventory_transfer_penerimaan_ict_approve') ? '<a
                        //                 class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve"
                        //                 data-id="'.$row->id.'"
                        //                 data-no_transfer="'.$row->no_transfer.'" ></a> &nbsp;' : '').
                        //             (auth()->user()->can('inventory_transfer_penerimaan_ict_cancel') ? '<a
                        //                 class="btn btn-danger btn-xs btn-square mdi mdi-close btn_cancel"
                        //                 data-id="'.$row->id.'"
                        //                 data-no_transfer="'.$row->no_transfer.'" ></a> &nbsp;' : '');
                        // }
                        return '
                                ' . (auth()->user()->can('access_inventory_transfer_penerimaan_ict') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.transfer.penerimaan.show', $row->id) . '"></a> &nbsp;' : '') .
                                $btn;
                    })
                    ->rawColumns(['action','status','checklist'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function approvalManagerData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();
                // $data = AssetHandoverDetail::where('employee_nik', $emp_nik)->where('ownership_status', 'ACTIVE')->get();

                $data = DB::table('handover_assets as ha')
                            ->leftJoin('asset_return_details as ard', 'ha.id', '=', 'ard.form_id')
                            ->leftJoin('asset_return_pic as arp', 'ha.id', '=', 'arp.form_id')
                            ->select('ha.*', 'ard.asset_name', 'ard.asset_code', 'ard.form_id', 'arp.asset_name as asset_name_pic', 'arp.asset_number as asset_number_pic', 'arp.form_id as asset_form_id_pic', 'ard.asset_handover_detail_id as asset_handover_detail_id', 'arp.asset_handover_pic_id as asset_handover_pic_id')
                            ->where('ha.manager_dept_id', $employee->hris_id)
                            ->orderByRaw("CASE
                                        WHEN ard.returning_status = 'WAITING FOR APPROVAL' THEN 1
                                        WHEN arp.returning_status = 'WAITING FOR APPROVAL' THEN 2
                                        WHEN ard.returning_status = 'MANAGER APPROVED' THEN 3
                                        WHEN arp.returning_status = 'MANAGER APPROVED' THEN 4
                                        WHEN ard.returning_status = 'RETURNING' THEN 5
                                        WHEN arp.returning_status = 'RETURNING' THEN 6
                                    ELSE 7
                                END, ard.id")
                            ->orderBy('created_at', 'desc')
                            ->get();
                // dd($data);

                return DataTables::of($data)
                    ->addColumn('no', function ($row) {
                        static $increment = 0;
                        $increment++;
                        return $increment;
                    })
                    ->editColumn('emp_name', function ($row) {
                        return $row->deliver_by;
                    })
                    ->editColumn('asset_name', function ($row) {
                        return $row->asset_name ? $row->asset_name : $row->asset_name_pic;
                    })
                    ->editColumn('status', function($row) {

                        if($row->asset_code){
                            $asset_handover = AssetHandoverDetail::find($row->asset_handover_detail_id);
                            $returning_status = AssetReturnDetail::where('asset_handover_detail_id', $asset_handover->id)->first() ?? null;
                        } else {
                            $asset_handover = AssetHandoverPIC::find($row->asset_handover_pic_id);
                            $returning_status = AssetReturnPIC::where('asset_handover_pic_id', $asset_handover->id)->first() ?? null;
                        }
                        $status = $returning_status ? $returning_status->returning_status : '-';

                        if($status == 'ACTIVE'){
                            return '<span class="badge light badge-success">'.$status.'</span>';
                        }else if($status == 'DEACTIVED' || $status == 'RETURNED'){
                            return '<span class="badge light badge-danger">RETURNED</span>';
                        }
                        return '<span class="badge light badge-warning">'.$status.'</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $btn = "";
                        if (($row->deliverer_sign == 'done' && $row->manager_dept_sign != 'done') && $row->acknowledge_sign != 'done') {
                            $btn = (auth()->user()->can('pengembalian_asset_ict_approve') ? '<a class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve" data-form="'.$row->form_number.'" data-id="'.$row->id.'"> Approve</a> &nbsp;' : '');
                        }
                        return '
                                ' . (auth()->user()->can('access_pengembalian_asset_ict') ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('ict.transfer.penerimaan.show', $row->id) . '"></a> &nbsp;' : '') .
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

    public function approve(Request $request)
    {
        try {
            $user_type = $request->input('user_type');
            $data = HandoverAsset::find($request->input('id'));
            $return_asset = AssetReturnDetail::where('form_id', $data->id)->get();
            $return_asset_pic = AssetReturnPIC::where('form_id', $data->id)->get();
            $return_item = ItemAssetReturn::where('form_id', $data->id)->get();
            $user = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();

            // dd($return_asset->employee_nik);

            if($user_type == 'superior'){
                $data->acknowledge = $user->nama_karyawan;
                $data->acknowledge_id = $user->id;
                $data->acknowledge_sign = 'done';
                $data->updated_by = auth()->user()->samaccountname;
                HistoryHandoverAsset::create([
                    'form_id' => $data->id,
                    'action_user' => 'ict_approve',
                    'subject' => 'Returning Asset has been approved',
                    'description' => 'Asset has been returned',
                    'status' => 'RETURNED',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->name,
                ]);
            } else if($user_type == 'manager'){
                $data->manager_dept_sign = 'done';
                $data->updated_by = auth()->user()->samaccountname;
                HistoryHandoverAsset::create([
                    'form_id' => $data->id,
                    'action_user' => 'manager_approve',
                    'subject' => 'Returning Asset has been approved',
                    'description' => 'Form Number: ' . $data->form_number,
                    'status' => 'WAITING FOR APPROVAL ICT',
                    'user_id' => auth()->user()->id,
                    'user_name' => auth()->user()->name,
                ]);
            }
            $data->save();

            if($data->acknowledge_sign == 'done' && $data->receiver_sign == 'done' && $data->deliverer_sign == 'done' && $data->manager_dept_sign == 'done'){

                if($return_asset->isNotEmpty()){
                    foreach($return_asset as $return){
                        $fix_asset = FixAssetsMaster::where('fix_asset_number', $return->asset_code)->first();

                        $return->returning_status = 'RETURNED';
                        $return->save();
                        $current_asset = AssetHandoverDetail::where('asset_id', $return->asset_id)->where('employee_nik', $return->employee_nik)->get();
                        foreach($current_asset as $current){
                            $current->ownership_status = 'DEACTIVED';
                            $current->save();
                        }

                        $emp_owner = MasterEmployee::where('nik_karyawan', $return->employee_nik)->first();

                        $fix_asset->asset_status = 'available';
                        $fix_asset->asset_condition = 'Ex Asset: '. $emp_owner->nama_karyawan;
                        $fix_asset->save();
                    }
                } else {
                    foreach($return_asset_pic as $return_pic){
                        $fix_asset = FixAssetsMaster::where('fix_asset_number', $return_pic->asset_number)->first();

                        $return_pic->returning_status = 'RETURNED';
                        $return_pic->save();
                        $current_asset = AssetHandoverPIC::where('asset_id', $return_pic->asset_id)->where('pic_nik', $return_pic->pic_nik)->get();
                        foreach($current_asset as $current){
                            $current->ownership_status = 'DEACTIVED';
                            $current->save();
                        }

                        $emp_owner = MasterEmployee::where('nik_karyawan', $return_pic->pic_nik)->first();

                        $fix_asset->asset_status = 'available';
                        $fix_asset->asset_condition = 'Ex PIC Asset: '. $emp_owner->nama_karyawan;
                        $fix_asset->save();
                    }
                }

                foreach($return_item as $item){
                    $quantity = 0;
                    $qty_unit = 0;
                    $instock = 0;
                    $outstock = 0;
                    $qty_sistem = 0;
                    $qty_rusak = 0;

                    if ($data->action_type == 'return') {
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
                            'activity_type' => 'Penerimaan',
                            'item_id' => $item->item_id,
                            'item_name' => $item->item_name,
                            'relation_from' => 'Return Asset',
                            'relation_name' => 'Asset return [User: '.$data->deliver_by.']',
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
                            'activity_type' => 'Penerimaan',
                            'item_id' => $item->item_id,
                            'item_name' => $item->item_name,
                            'relation_from' => 'Return Item',
                            'relation_name' => 'Item return [User: '.$data->deliver_by.']',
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

                    $item->status = 'RETURNED';
                    $item->save();

                    $current_item = ItemAssetHandover::where('asset_number', $item->asset_number)->where('employee_nik', $item->employee_nik)->get();
                    foreach($current_item as $crnt){
                        $crnt->status = 'DEACTIVED';
                        $crnt->save();
                    }
                }

            } else {
                if($user_type == 'superior'){
                    if($return_asset->isNotEmpty()){
                        foreach($return_asset as $asset){
                            $asset->returning_status = 'ACKNOWLEDGED - WAITING';
                            $asset->save();
                        }
                    } else {
                        foreach($return_asset_pic as $asset_pic){
                            $asset_pic->returning_status = 'ACKNOWLEDGED - WAITING';
                            $asset_pic->save();
                        }
                    }
                    foreach($return_item as $item){
                        $item->status = 'ACKNOWLEDGED - WAITING';
                        $item->save();
                    }
                } else if($user_type == 'manager'){
                    if($return_asset->isNotEmpty()){
                        foreach($return_asset as $asset){
                            $asset->returning_status = 'MANAGER APPROVED';
                            $asset->save();
                        }
                    } else {
                        foreach($return_asset_pic as $asset_pic){
                            $asset_pic->returning_status = 'MANAGER APPROVED';
                            $asset_pic->save();
                        }
                    }
                    foreach($return_item as $item){
                        $item->status = 'MANAGER APPROVED';
                        $item->save();
                    }
                } else {
                    if($return_asset->isNotEmpty()){
                        foreach($return_asset as $asset){
                            $asset->returning_status = 'WAITING FOR APPROVAL';
                            $asset->save();
                        }
                    } else {
                        foreach($return_asset_pic as $asset_pic){
                            $asset_pic->returning_status = 'WAITING FOR APPROVAL';
                            $asset_pic->save();
                        }
                    }
                    foreach($return_item as $item){
                        $item->status = 'WAITING FOR APPROVAL';
                        $item->save();

                        $current_item = ItemAssetHandover::where('asset_number', $item->asset_number)->where('employee_nik', $item->employee_nik)->get();
                        foreach($current_item as $crnt){
                            $crnt->status = 'WAITING FOR APPROVAL';
                            $crnt->save();
                        }
                    }
                }
            }

            return response()->json(['message' => 'Asset already approved!']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Approve Asset Return: '.$th->getMessage()], 500);
        }
    }

    public function approvalManager(Request $request)
    {
        try {
            $data = HandoverAsset::find($request->input('id'));
            $return_asset = AssetReturnDetail::where('form_id', $data->id)->get();
            $return_item = ItemAssetReturn::where('form_id', $data->id)->get();
            $user = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();

            // dd($return_asset);

            $data->manager_dept_sign = 'done';
            $data->updated_by = auth()->user()->samaccountname;
            $data->save();

            HistoryHandoverAsset::create([
                'form_id' => $data->id,
                'action_user' => 'manager_approve',
                'subject' => 'Returning Asset has been approved',
                'description' => 'Form Number: ' . $data->form_number,
                'status' => 'WAITING FOR APPROVAL ICT',
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->name,
            ]);

            if($data->acknowledge_sign == 'done' && $data->receiver_sign == 'done' && $data->deliverer_sign == 'done'){


                foreach($return_asset as $return){
                    $fix_asset = FixAssetsMaster::where('fix_asset_number', $return->asset_code)->first();

                    $return->returning_status = 'RETURNED';
                    $return->save();
                    $current_asset = AssetHandoverDetail::where('asset_id', $return->asset_id)->where('employee_nik', $return->employee_nik)->get();
                    foreach($current_asset as $current){
                        $current->ownership_status = 'DEACTIVED';
                        $current->save();
                    }

                    $fix_asset->asset_status = 'available';
                    $fix_asset->save();
                }

                foreach($return_item as $item){
                    $quantity = 0;
                    $qty_unit = 0;
                    $instock = 0;
                    $outstock = 0;
                    $qty_sistem = 0;
                    $qty_rusak = 0;

                    if ($data->action_type == 'return') {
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
                        'activity_type' => 'Penerimaan',
                        'item_id' => $item->item_id,
                        'item_name' => $item->item_name,
                        'relation_from' => 'Return Asset',
                        'relation_name' => 'Asset return [User: '.$data->deliver_by.']',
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

                    $item->status = 'RETURNED';
                    $item->save();

                    $current_item = ItemAssetReturn::where('asset_number', $item->asset_code)->where('employee_nik', $item->employee_nik)->get();
                    foreach($current_item as $crnt){
                        $crnt->status = 'DEACTIVED';
                        $crnt->save();
                    }
                }

            } else {
                if($user_type == 'superior'){
                    foreach($return_asset as $asset){
                        $asset->returning_status = 'ACKNOWLEDGED - WAITING';
                        $asset->save();
                    }
                    foreach($return_item as $item){
                        $item->status = 'ACKNOWLEDGED - WAITING';
                        $item->save();
                    }
                } else {
                    foreach($return_asset as $asset){
                        $asset->returning_status = 'WAITING FOR APPROVAL';
                        $asset->save();
                    }
                    foreach($return_item as $item){
                        $item->status = 'WAITING FOR APPROVAL';
                        $item->save();

                        $current_item = ItemAssetHandover::where('asset_number', $item->asset_number)->where('employee_nik', $item->employee_nik)->get();
                        foreach($current_item as $crnt){
                            $crnt->status = 'WAITING FOR APPROVAL';
                            $crnt->save();
                        }
                    }
                }
            }

            return response()->json(['message' => 'Asset already approved!']);
        } catch (\Throwable $th) {
            return response()->json(['error' => 'Error Approve Asset Return: '.$th->getMessage()], 500);
        }
    }

    public function return_form(Request $request)
    {
        try {
            $request->validate([
                'asset_user_id' => 'required',
            ]);

            $user = User::where('nik', auth()->user()->nik)->first();
            $emp = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();
            $emp_dept = MasterDepartment::where('hris_id', $emp->department_hris_id)->first();

            $return_form = ReturnAssetForm::create([
                'asset_user_id' => $request->input('asset_user_id'),
                'form_id'       => $request->input('form_id'),
                'isReturned'    => $request->input('isReturned'),
                'assetReceived' => $request->input('asset_received'),
                'isFile'        => $request->input('isFile'),
                'isConsequence' => $request->input('isConsequence'),
                'employee_nik'  => auth()->user()->nik,
                'employee_name' => $emp->nama_karyawan,
                'user_id'       => $user->id,
            ]);

            $file_name = $request->input('file_name');
            $file_loc = $request->input('file_loc');
            $start_period = $request->input('start_period');
            $end_period = $request->input('end_period');
            $file_size = $request->input('file_size');
            $description = $request->input('description');

            if(!empty($file_name)){
                foreach($file_name as $i => $file){
                    if($file){
                        BackupDataEmployee::create([
                            'return_form_id' => $return_form->id,
                            'file_name'      => $file,
                            'file_loc'       => $file_loc[$i] ?? null,
                            'start_period'   => $start_period[$i] ?? null,
                            'end_period'     => $end_period[$i] ?? null,
                            'file_size'      => $file_size[$i] ?? null,
                            'description'    => $description[$i] ?? null,
                            'employee_nik'   => auth()->user()->nik,
                            'employee_name'  => $emp->nama_karyawan,
                            'user_id'        => $user->id,
                        ]);
                    }
                }
            }

            $app_name = $request->input('app_name');
            $username = $request->input('username');
            $password = $request->input('password');

            if(!empty($app_name)){
                foreach($app_name as $idx => $app){
                    if($app){
                        ApplicationEmployee::create([
                            'return_form_id' => $return_form->id,
                            'app_name'       => $app,
                            'username'       => $username[$idx] ?? null,
                            'password'       => $password[$idx] ?? null,
                            'employee_nik'   => auth()->user()->nik,
                            'employee_name'  => $emp->nama_karyawan,
                            'user_id'        => $user->id,
                        ]);
                    }
                }
            }

            $data = HandoverAsset::find($request->input('form_id'));
            $return_asset = AssetReturnDetail::where('form_id', $data->id)->get() ?? null;
            $return_asset_pic = AssetReturnPIC::where('form_id', $data->id)->get() ?? null;
            $return_item = ItemAssetReturn::where('form_id', $data->id)->get();

            $data->deliver_by = $emp->nama_karyawan;
            $data->deliverer_id = $emp->id;
            $data->deliverer_sign = 'done';
            $data->save();

            if($return_asset->isNotEmpty()){
                foreach($return_asset as $asset){
                    $asset->returning_status = 'WAITING FOR APPROVAL';
                    $asset->save();
                }
            } else {
                foreach($return_asset_pic as $asset_pic){
                    $asset_pic->returning_status = 'WAITING FOR APPROVAL';
                    $asset_pic->save();
                }
            }
            foreach($return_item as $item){
                $item->status = 'WAITING FOR APPROVAL';
                $item->save();

                $current_item = ItemAssetHandover::where('asset_number', $item->asset_number)->where('employee_nik', $item->employee_nik)->get();
                foreach($current_item as $crnt){
                    $crnt->status = 'WAITING FOR APPROVAL';
                    $crnt->save();
                }
            }

            if($emp->hris_id == $emp_dept->head_department_id){
                $history_status = 'WAITING FOR ICT APPROVAL';
            } else {
                $history_status = 'WAITING FOR MANAGER ' . $emp_dept->nama_department . ' DEPARTMENT APPROVAL';
            }

            HistoryHandoverAsset::create([
                'form_id' => $data->id,
                'action_user' => 'agree',
                'subject' => 'Returning Form has been submited',
                'description' => 'Form Number: ' . $data->form_number,
                'status' => $history_status,
                'user_id' => auth()->user()->id,
                'user_name' => auth()->user()->name,
            ]);

            return redirect()->route('profile.view')
                    ->with('success','Thankyou for filling Form Return');
        } catch (\Throwable $th) {
            return redirect()->route('profile.view')
                    ->with('error','Error Submit Form Return: '.$th->getMessage());
        }
    }
}
