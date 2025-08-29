<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetManagement\AssetHandoverDetail;
use App\Models\AssetManagement\AssetReturnDetail;
use App\Models\AssetManagement\AssetReturnPIC;
use App\Models\AssetManagement\HandoverAsset;
use App\Models\AssetManagement\AssetUserSite;
use App\Models\HRIS\MasterDepartment;
use Illuminate\Http\Request;
use DataTables;

use App\Models\User;
use App\Models\HRIS\MasterEmployee;
use App\Models\TicketMDC;

class ProfilesController extends Controller
{
    public function index()
    {
        $allEmp = MasterEmployee::get();
        $manager = array();
        $employee = MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first();
        $manager_id = MasterDepartment::where('hris_id', $employee->department_hris_id)->first()->head_department_id;

        // foreach($allEmp as $emp){
        //     if($emp->superior_hris_id != null && !in_array($emp->superior_hris_id, $superior)){
        //         array_push($superior, $emp->superior_hris_id);
        //     }
        // }

        $data = [
            "title" => "Profile",
            "user" => User::find(auth()->user()->id),
            "employee" => MasterEmployee::where('nik_karyawan', auth()->user()->nik)->first(),
            "ticket_all" => TicketMDC::where('from', auth()->user()->nik)->whereNotIn('status_id', [11, 12])->count(),
            "ticket_close" => TicketMDC::where([['from', auth()->user()->nik],['status_id', '7']])->count(),
            "manager" => $manager_id,
        ];
        return view('profile.show', compact('data'));
    }

    public function assetData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $emp_nik = auth()->user()->nik;
                $data = AssetHandoverDetail::where('employee_nik', $emp_nik)
                        ->orderByRaw("CASE
                                WHEN ownership_status = 'WAITING' THEN 1
                                WHEN ownership_status = 'RETURNING' THEN 2
                                WHEN ownership_status = 'WAITING FOR APPROVAL' THEN 3
                                WHEN ownership_status = 'MANAGER APPROVED' THEN 4
                                WHEN ownership_status = 'ACTIVE' THEN 5
                                WHEN ownership_status = 'RETURNED' THEN 6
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
                        $returning_status = AssetReturnDetail::where('asset_code', $row->asset_code)->where('employee_nik', $row->employee_nik)->where('asset_handover_detail_id', $row->id)->first() ?? null;
                        $receiving_status = HandoverAsset::where('id', $row->form_id)->first() ?? null;

                        if ($returning_status != null) {
                            $form_return = HandoverAsset::where('id', $returning_status->form_id)->first();
                            if($form_return->deliverer_sign != 'done'){
                                $btn = (auth()->user()->can('pengembalian_asset_ict_return') ? '<a
                                            class="btn btn-success btn-xs btn-square mdi mdi-check btn_return"
                                            data-id="'.$form_return->id.'"
                                            data-asset_user="'.$returning_status->id.'"> Fill Form</a> &nbsp;' : '');
                            }
                        } else if ($receiving_status->receiver_sign != 'done') {
                            $btn = (auth()->user()->can('penyerahan_asset_ict_receive') ? '<a
                                        class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve" data-form="'.$receiving_status->form_number.'"
                                        data-id="'.$row->form_id.'"> Agree</a>' : '');
                        }
                        return (auth()->user()->can('penyerahan_asset_ict_receive') ?
                        ($returning_status ? ('<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('pengembalian.asset.ict.show', $returning_status->id) . '">Details</a>') : ('<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('penyerahan.asset.ict.show', $row->id). '">Details</a>')): ''). $btn;
                    })
                    ->rawColumns(['action','status'])
                    ->make(true);
            } catch (\Exception $e) {
                // Log or handle the error
                return response()->json(['message' => 'Error rendering DataTable: ' . $e->getMessage()], 500);
            }
        }
    }

    public function picData(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = HandoverAsset::leftJoin('asset_handover_pic', 'handover_assets.id', '=', 'asset_handover_pic.form_id')
                        ->select('handover_assets.*', 'asset_handover_pic.*')
                        ->where('handover_assets.request_type', 'pic')
                        ->where('asset_handover_pic.pic_nik', auth()->user()->nik)
                        ->orderByRaw("CASE
                                WHEN ownership_status = 'WAITING' THEN 1
                                WHEN ownership_status = 'RETURNING' THEN 2
                                WHEN ownership_status = 'WAITING FOR APPROVAL' THEN 3
                                WHEN ownership_status = 'MANAGER APPROVED' THEN 4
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
                        $btn = "";
                        $returning_status = AssetReturnPIC::where('asset_number', $row->asset_number)->where('pic_nik', $row->pic_nik)->where('asset_handover_pic_id', $row->id)->first() ?? null;
                        $receiving_status = HandoverAsset::where('id', $row->form_id)->first() ?? null;

                        if($returning_status){
                            $asset_user_site = AssetUserSite::where('form_id', $returning_status->form_id)->get() ?? null;
                        }

                        $reset_user = true;

                        if ($returning_status != null) {
                            $form_return = HandoverAsset::where('id', $returning_status->form_id)->first();

                            if ($asset_user_site){
                                foreach ($asset_user_site as $dt) {
                                    if($dt->status_asset == 'active') {
                                        $reset_user = false;
                                        break;
                                    }
                                }
                            }

                            if($form_return->deliverer_sign != 'done' && $reset_user == true){
                                $btn = (auth()->user()->can('pengembalian_asset_ict_return') ? '<a
                                            class="btn btn-success btn-xs btn-square mdi mdi-check btn_return"
                                            data-id="'.$form_return->id.'"
                                            data-asset_user="'.$returning_status->id.'"> Fill Form</a> &nbsp;' : '');
                            }
                        } else if ($receiving_status->receiver_sign != 'done') {
                            $btn = (auth()->user()->can('penyerahan_asset_ict_receive') ? '<a
                                        class="btn btn-success btn-xs btn-square mdi mdi-check btn_approve_pic" data-form="'.$receiving_status->form_number.'"
                                        data-id="'.$row->form_id.'"> Agree</a> &nbsp;' : '');
                        }
                        return
                        $returning_status ? '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('pengembalian.asset.ict.pic.show', $returning_status->id) . '">Details</a>' .
                                $btn : '<a class="btn btn-secondary btn-xs btn-square mdi mdi-format-list-bulleted" href="' . route('penyerahan.asset.ict.pic.show', $row->id) . '">Details</a>' .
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

}
