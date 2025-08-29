<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ICTTicketResource;
use App\Http\Resources\RequestFormResource;
use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use App\Models\ICTRequestForm;
use App\Models\TicketICT;
use Illuminate\Http\Request;
use App\Models\ICTRequestFormItems;
use App\Models\MasterRequestFormItem;
use App\Models\MasterRequestFormItemCategory;

class ICTRequestFormAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request_form = ICTRequestForm::get();
        $request_key = $request->input('key');
        $key = env('API_KEY');

        if($request_key && $request_key == $key){
            return ICTTicketResource::collection($request_form);
        }

        return response()->json(['msg' => 'Unauthorized'], 401);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            // Generate the requestform number
            $requestform_model = new ICTRequestForm();
            $requestformNumber = $requestform_model->generateRequestFormNumber();
            $nik_requestor = $request->input('nik_requestor');
            $currentUser = MasterEmployee::where('nik_karyawan', $nik_requestor)->first();
            $department = MasterDepartment::where('hris_id', $currentUser->department_hris_id)->first();
            $key = env('API_KEY');
            $request_key = $request->input('key');
            $superior1 = null;
            $superior2 = null;

            // Superior
            if($request_key && $request_key == $key){
                if ($currentUser) {
                    if($currentUser->hris_id === $department->senior_head_department_id || $currentUser->hris_id === $department->head_department_id){
                        $superior1 = $currentUser;
                    } else {
                        $superior1 = MasterEmployee::where('hris_id', $currentUser->superior_hris_id)->first() ?? null;

                        if(!$superior1){
                            $superior1 = MasterEmployee::where('hris_id', $department->head_department_id)->first() ?? null;
                        } else {
                            if($superior1->hris_id != $department->head_department_id && $superior1->hris_id != $department->senior_head_department_id){
                                $superior2 = MasterEmployee::where('hris_id', $superior1->superior_hris_id)->first() ?? null;
                            }
                        }
                    }

                } else {
                    return response()->json(['status' => 'Unsuccessful', 'msg' => 'Requestor not found'], 400);
                }

                // New Employee
                $nik_new_emp = $request->input('nik_new_emp');
                $name_new_emp = $request->input('name_new_emp');
                $dept_new_emp = $request->input('dept_new_emp');
                $position_new_emp = $request->input('position_new_emp');
                $loc_new_emp = $request->input('loc_new_emp');
                $phone_new_emp = $request->input('phone_new_emp');
                $mobile_new_emp = $request->input('mobile_new_emp');
                $request_for = 'new employee';
                $accessrequestString = '17,23';
                $access_request_detail = 'Active Directory and E-Learning';
                if($nik_new_emp){
                    $other_information = 'NIK: '.$nik_new_emp.
                                            '   Full Name: '.$name_new_emp.
                                            '   Department: '.MasterDepartment::where('hris_id', $dept_new_emp)->first()->nama_departemen.     #get nama_departemen berdasarkan id departemen yang diinput
                                            '   Position: '.$position_new_emp.
                                            '   Location: '.$loc_new_emp.
                                            '   Phone Number: '.$phone_new_emp.
                                            '   Mobile Number: '.$mobile_new_emp;
                } else {
                    return response()->json(['status' => 'Unsuccessful', 'msg' => 'New Employee not found'], 400);
                }

                if($superior2){
                    $requestform = ICTRequestForm::create([
                        'requestform_number' => $requestformNumber,
                        'status_id' => 1,
                        'category_id' => 2,
                        'ict_severity_id' => 2,
                        'creator_id' => $nik_requestor,
                        'creator_name' => $currentUser->nama_karyawan,
                        'creator_dept' => MasterDepartment::where('hris_id', $currentUser->department_hris_id)->first()->hris_id,
                        // 'work_location' => $request->input('work_location'),
                        // 'job_position' => $request->input('job_position'),
                        // 'mobile_number' => $request->input('mobile_number'),
                        'request_for' => $request_for,
                        'request_for_nik' => $nik_new_emp,
                        'require_date' => now(),
                        'access_request' => $accessrequestString,
                        'access_request_detail' => $access_request_detail,
                        'other_information' => $other_information,
                        'status_approve_superior_1' => 5,
                        'approve_superior_1_by' => $superior1->nik_karyawan,
                        'status_approve_superior_2' => 5,
                        'approve_superior_2_by' => $superior2->nik_karyawan,
                    ]);
                } else {
                    $requestform = ICTRequestForm::create([
                        'requestform_number' => $requestformNumber,
                        'status_id' => 1,
                        'category_id' => 2,
                        'ict_severity_id' => 2,
                        'creator_id' => $nik_requestor,
                        'creator_name' => $currentUser->nama_karyawan,
                        'creator_dept' => MasterDepartment::where('hris_id', $currentUser->department_hris_id)->first()->hris_id,
                        // 'work_location' => $request->input('work_location'),
                        // 'job_position' => $request->input('job_position'),
                        // 'mobile_number' => $request->input('mobile_number'),
                        'request_for' => $request_for,
                        'request_for_nik' => $nik_new_emp,
                        'require_date' => now(),
                        'access_request' => $accessrequestString,
                        'access_request_detail' => $access_request_detail,
                        'other_information' => $other_information,
                        'status_approve_superior_1' => 5,
                        'approve_superior_1_by' => $superior1->nik_karyawan,
                    ]);
                }
                $items = [
                    "access" => explode(',', $accessrequestString),
                ];

                $allitems = array_merge(
                    $items['access'] ?? [], #merge semua item request jadi satu
                );

                $allitems = array_filter($allitems); #filter kalau ada item yang kosong

                foreach ($allitems as $itemid) {

                    $items = MasterRequestFormItem::find($itemid); #search item id dari table master_request_form_item

                    #input detail keterangan based on kategori item
                    if($items->item_category_id == 1){
                        $requestdetail = $requestform->hardware_request_detail;
                    } elseif ($items->item_category_id == 2){
                        $requestdetail = $requestform->license_request_detail;
                    } elseif ($items->item_category_id == 3){
                        $requestdetail = $requestform->access_request_detail;
                    }

                    if ($items) {
                        $itemCategoryName = MasterRequestFormItemCategory::find($items->item_category_id)?->name;  #get item category

                        #input item request & detail keterangan item request ke table ict_request_form_items
                        ICTRequestFormItems::create([
                            'request_form_id' => $requestform->id,
                            'item_id' => $itemid,
                            'item_name' => $items->name,
                            'item_category_id' => $items->item_category_id,
                            'item_category_name' => $itemCategoryName,
                            'request_detail' => $requestdetail,
                        ]);
                    }
                }
            } else {
                return response()->json(['status' => 'Unsuccessful', 'msg' => 'Unauthorized'], 401);
            }

            return response()->json(['status' => 'Successful', 'msg' => 'Data has been stored', 'data' => $requestform]);
        } catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $nik_requestor = $request->input('nik_requestor');
        $nik_new_emp = $request->input('nik_new_emp');
        $request_key = $request->input('key');
        $key = env('API_KEY');
        try {

            $request_form = ICTRequestForm::where('creator_id', $nik_requestor)->where('request_for_nik', $nik_new_emp)->orderBy('id','asc')->first() ?? null;

            if($request_key && $request_key == $key){
                if(!$request_form){
                    return response()->json(['msg' => 'Data Not Found'], 400);
                }

                $ict_ticket = TicketICT::where('request_form_id', $request_form->id)
                                ->leftJoin('master_employees','master_employees.nik_karyawan', '=', 'ticket_ict.assign_to')
                                ->select('ticket_ict.*', 'master_employees.nama_karyawan as ict_emp_assigned', 'master_employees.mobile_number as ict_contact', 'master_employees.corporate_mail as ict_email', 'master_employees.position as ict_position')
                                ->get() ?? null;

                $dataReqForm = new RequestFormResource($request_form);
                $dataIctTicket = ICTTicketResource::collection($ict_ticket) ?? null;

                if($ict_ticket->isEmpty()){
                    return $dataReqForm;
                }

                return ["req_form" => $dataReqForm, "ict_ticket" => $dataIctTicket];
            } else {
                return response()->json(['msg' => 'Unauthorized'], 401);
            }
        } catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
