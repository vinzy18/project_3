<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class HandoverAsset extends Model
{
    use HasFactory;

    protected $table = 'handover_assets';

    protected $fillable = [
        'form_number',
        'user_id',
        'nik',
        'username',
        'fullname',
        'attribute',
        'manufacturer',
        'serial_number',
        'version_product',
        'action_type',
        'request_type',
        'asset_status',
        'department',
        'project',
        'location_id',
        'deliver_by',
        'deliverer_id',
        'deliverer_sign',
        'receive_by',
        'receiver_id',
        'receiver_sign',
        'acknowledge',
        'acknowledge_id',
        'acknowledge_sign',
        'manager_dept',
        'manager_dept_id',
        'manager_dept_sign',
        'created_by',
        'updated_by',
    ];

    public function generateFormNumber($operation)
    {
        $currentMonth = now()->format('m.Y/'); // e.g., 202405 for May 2024
        $operation = $operation == 'deliver' ? 'DLV': 'RTN';
        $lastTicket = self::where('form_number', 'like', 'MP-STA/'.$operation.'/'.$currentMonth . '%')->orderBy('form_number', 'desc')->first();

        if ($lastTicket) {
            // Get the last sequence number and increment it
            $lastSequenceNumber = (int) substr($lastTicket->form_number, -5);
            $form_number = 'MP-STA/'.$operation.'/'.$currentMonth . str_pad($lastSequenceNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            // No tickets for the current month, start with 00001
            $form_number = 'MP-STA/'.$operation.'/'.$currentMonth . '00001';
        }
        return $form_number;
    }
}
