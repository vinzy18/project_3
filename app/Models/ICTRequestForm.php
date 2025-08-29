<?php

namespace App\Models;

use App\Models\HRIS\MasterDepartment;
use App\Models\HRIS\MasterEmployee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ICTRequestForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'requestform_number',
        'ticket_ict_id',
        'status_id',
        'ict_severity_id',
        'creator_id',
        'creator_name',
        'creator_dept',
        'work_location',
        'job_position',
        'mobile_number',
        'require_date',
        'request_for',
        'hardware_request',
        'hardware_request_detail',
        'license_request',
        'license_request_detail',
        'access_request',
        'access_request_detail',
        'other_information',
        'status_approve_superior_1',
        'approve_superior_1_by',
        'approve_superior_1_name',
        'approve_superior_1_date',
        'status_approve_superior_2',
        'approve_superior_2_by',
        'approve_superior_2_name',
        'approve_superior_2_date',
        'status_approve_superior_3',
        'approve_superior_3_by',
        'approve_superior_3_name',
        'approve_superior_3_date',
        'request_for_nik',
        'assigned_items',
        'rejected_items',
        'request_for_name'
    ];

    protected $table = 'ict_request_form';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($requestform) {
            $requestform->requestform_number = $requestform->generateRequestFormNumber();
        });
    }

    public function generateRequestFormNumber()
    {
        $currentMonth = now()->format('Y/m'); // e.g., 202405 for May 2024
        $lastRequestNum = self::where('requestform_number', 'like', 'REQ/ICT/'.$currentMonth . '%')->orderBy('requestform_number', 'desc')->first();

        if ($lastRequestNum) {
            // Get the last sequence number and increment it
            $lastSequenceNumber = (int) substr($lastRequestNum->requestform_number, -5);
            $requestform_number = 'REQ/ICT/'.$currentMonth . str_pad($lastSequenceNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            // No tickets for the current month, start with 00001
            $requestform_number = 'REQ/ICT/'.$currentMonth . '00001';
        }
        return $requestform_number;
    }

    public function getSuperior1()
    {
        $nik = auth()->user()->nik;
        $currentUser = MasterEmployee::where('nik_karyawan', $nik)->first();
        $department = MasterDepartment::where('hris_id', $currentUser->department_hris_id)->first();

            if ($currentUser && in_array($currentUser->position, ['Marketing Manager', 'Sales Manager', 'Key Account Manager'])) {
                return $currentUser;
            }

            if ($currentUser) {
                if($currentUser->hris_id === $department->senior_head_department_id || $currentUser->hris_id === $department->head_department_id){
                    $superior1 = $currentUser;
                } else {
                    $superior1 = MasterEmployee::where('hris_id', $currentUser->superior_hris_id)->first() ?? null;

                    if(!$superior1){
                        $superior1 = MasterEmployee::where('hris_id', $department->head_department_id)->first() ?? null;
                    }
                }
            }
        return $superior1;
    }

    public function getSuperior2($superior1, $currentUser)
    {
        $department = MasterDepartment::where('hris_id', $currentUser->department_hris_id)->first();

        // logic approval sales
        if ($superior1 && in_array($superior1->position, ['Marketing Manager', 'Sales Manager', 'Key Account Manager'])) {
            return null;
        }

        // If superior1 is null, return null for superior2
        if ($superior1) {
            if($superior1->hris_id == $department->head_department_id || $superior1->hris_id == $department->senior_head_department_id){
                $superior2 = null;
            } else {
                if($superior1->superior_hris_id === null){
                    $superior2 = MasterEmployee::where('hris_id', $department->head_department_id)->first() ?? null;
                } else {
                    $superior2 = MasterEmployee::where('hris_id', $superior1->superior_hris_id)->first() ?? null;
                }
            }
        }

        
        return $superior2;
    }

    public function getSuperior3($superior2, $currentUser)
    {
        $department = MasterDepartment::where('hris_id', $currentUser->department_hris_id)->first();

        // logic approval sales
        if ($superior2 && in_array($superior2->position, ['Marketing Manager', 'Sales Manager', 'Key Account Manager'])) {
            return null;
        }

        // If superior1 is null, return null for superior2
        if ($superior2) {
            if($superior2->hris_id != $department->head_department_id && $superior2->hris_id != $department->senior_head_department_id){
                $superior3 = MasterEmployee::where('hris_id', $superior2->superior_hris_id)->first() ?? null;
            } else {
                $superior3 = null;
            }
        } else {
            $superior3 = null;
        }

        
        return $superior3;
    }

    public function tickets()
    {
        return $this->hasMany(TicketICT::class, 'request_form_id');
    }
}
