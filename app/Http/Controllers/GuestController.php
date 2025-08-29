<?php

namespace App\Http\Controllers;

use App\Models\AssetManagement\AssetHandoverPIC;
use App\Models\AssetManagement\AssetUserSite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;

use App\Models\AssetManagement\FixAssetsMaster;
use App\Models\AssetManagement\FixAssetMasterAcc;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\SAP\SAPProjectCode;

class GuestController extends Controller
{
    public function asset_detail($asset_number)
    {
        try {
            $decryptedAppointmentID = decrypt($asset_number);
        } catch (\Exception $e) {
            return back();
        }

        $fix_assets = FixAssetsMaster::where('fix_asset_number', $decryptedAppointmentID)->get()->first();

        $data = [
            "title" => "Asset Master Detail",
            "fix_assets" => $fix_assets,
        ];
        return view('guest.asset_detail', compact('data'));
    }
    public function asset_pic_detail($asset_number)
    {
        try {
            $decryptedAppointmentID = decrypt($asset_number);
        } catch (\Exception $e) {
            return back();
        }

        $fix_assets = FixAssetsMaster::where('fix_asset_number', $decryptedAppointmentID)->get()->first();
        $asset_handover_pic = AssetHandoverPIC::where('asset_number', $decryptedAppointmentID)->orderBy('created_at', 'desc')->get()->first();
        $pic_detail = MasterEmployee::where('nik_karyawan', $asset_handover_pic->pic_nik)->first();
        $asset_user_site = AssetUserSite::where('asset_handover_pic_id', $asset_handover_pic->id)->orderBy('id', 'desc')->first() ?? null;

        if($asset_handover_pic->project_id){
            $site_project = SAPProjectCode::find($asset_handover_pic->project_id)->PrjName ?? null;
        } else if($asset_handover_pic->work_location_id == 5){
            $site_project = "MCU Onsite";
        } else {
            $site_project = $pic_detail->lokasi_kerja;
        }

        $data = [
            "title"              => "Asset & PIC Detail",
            "fix_assets"         => $fix_assets,
            "asset_handover_pic" => $asset_handover_pic,
            "asset_user_site"    => $asset_user_site ?? null,
            "pic_detail"         => $pic_detail,
            "site_project"       => $site_project ?? null,
        ];

        return view('guest.asset_pic_detail', compact('data'));
    }

    public function search_nik(Request $request)
    {
        if ($request->ajax()) {
            $nik = $request->input('nik');
            try {
                if (!$nik) {
                    return response()->json(['message' => 'NIK cannot be empty!'], 500);
                }

                $employee = MasterEmployee::where('nik_karyawan', $nik)->first() ?? null;


                if($employee){
                    $department = MasterDepartment::where('hris_id', $employee->department_hris_id)->first()->nama_departemen;
                    $employee->department = $department;

                    $output = [
                        'message' => 'NIK Founded',
                        'data' => $employee
                    ];
                    return response()->json($output, 200);
                }

                return response()->json(['message' => 'Employee not found!'], 500);

            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error find data: ' . $th->getMessage()], 500);
            }
        }
    }

    public function save(Request $request){
        if ($request->ajax()){
            try{
                $asset_handover_pic_id = $request->input('asset_handover_pic_id');
                $asset_id = $request->input('asset_id');
                $asset_number = $request->input('asset_number');
                $asset_name = $request->input('asset_name');
                $user_nik = $request->input('user_nik');
                $user_name = $request->input('user_name');
                $user_department_id = $request->input('user_department_id');
                $user_department = $request->input('user_department');
                $user_position = $request->input('user_position');
                $user_contact = $request->input('user_contact');
                $location = $request->input('location');
                $pic_nik = $request->input('pic_nik');
                $pic_name = $request->input('pic_name');

                // dd($asset_handover_pic_id);

                $result = AssetUserSite::create([
                    "asset_handover_pic_id" => $asset_handover_pic_id,
                    "asset_id" => $asset_id,
                    "asset_number" => $asset_number,
                    "asset_name" => $asset_name,
                    "user_nik" => $user_nik,
                    "user_name" => $user_name,
                    "user_department_id" => $user_department_id,
                    "user_department" => $user_department,
                    "user_position" => $user_position,
                    "user_contact" => $user_contact,
                    "location" => $location,
                    "pic_nik" => $pic_nik,
                    "pic_name" => $pic_name,
                    "status_asset" => 'active',
                ]);

                return response()->json(["message" => "Data has been stored"], 200);

            } catch (\Throwable $th) {
                return response()->json(['message' => 'Error store data: ' . $th->getMessage()], 500);
            }
        }
    }
}
