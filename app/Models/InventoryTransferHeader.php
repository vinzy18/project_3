<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTransferHeader extends Model
{
    use HasFactory;
    
    protected $table = 'inventory_transfer_header';

    protected $fillable = [
        'no_transfer', 
        'tanggal',
        'relation_from', 
        'relation_from_text',
        'relation_to', 
        'relation_to_text',
        'operation', 
        'catatan', 
        'status',
        'gudang', 
        'department_id', 
        'created_by'
    ];

    public function generateTransferNumber($operation)
    {
        $currentMonth = now()->format('m.Y/'); // e.g., 202405 for May 2024
        $operation = $operation == 'in' ? 'RCV' : 'OUT';
        $lastTicket = self::where('no_transfer', 'like', 'MP/'.$operation.'/'.$currentMonth . '%')->orderBy('no_transfer', 'desc')->first();

        if ($lastTicket) {
            // Get the last sequence number and increment it
            $lastSequenceNumber = (int) substr($lastTicket->no_transfer, -5);
            $no_transfer = 'MP/'.$operation.'/'.$currentMonth . str_pad($lastSequenceNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            // No tickets for the current month, start with 00001
            $no_transfer = 'MP/'.$operation.'/'.$currentMonth . '00001';
        }
        return $no_transfer;
    }
}