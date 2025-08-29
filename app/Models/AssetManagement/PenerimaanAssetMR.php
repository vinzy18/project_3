<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanAssetMR extends Model
{
    use HasFactory;

    protected $table = 'penerimaan_asset_header';
    
    protected $fillable = [
        'receive_number', 
        'mr_id', 
        'mr_number', 
        'mr_date', 
        'mr_type', 
        'fix_asset_id', 
        'requester', 
        'requester_id', 
        'requester_name', 
        'purchase_type', 
        'department_request_id', 
        'department_request_name', 
        'branch', 
        'item_service_type', 
        'item_class_id', 
        'item_class_name', 
        'description', 
        'asset_department_id', 
        'asset_department_name', 
        'status', 
        'receive_date',
        'created_by',
        'updated_by',
    ];

    public function generateReceiveNumber()
    {
        $currentMonth = now()->format('m.Y/'); // e.g., 202405 for May 2024
        $operation = 'RCV';
        $lastTicket = self::where('receive_number', 'like', 'MP-MDC/'.$operation.'/'.$currentMonth . '%')->orderBy('receive_number', 'desc')->first();

        if ($lastTicket) {
            // Get the last sequence number and increment it
            $lastSequenceNumber = (int) substr($lastTicket->receive_number, -5);
            $receive_number = 'MP-MDC/'.$operation.'/'.$currentMonth . str_pad($lastSequenceNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            // No tickets for the current month, start with 00001
            $receive_number = 'MP-MDC/'.$operation.'/'.$currentMonth . '00001';
        }
        return $receive_number;
    }
}