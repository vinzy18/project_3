<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpnameActivity extends Model
{
    use HasFactory;

    protected $table = 'stock_opname_activities';

    protected $fillable = [
        'stock_opname_number',
        'gudang',
        'tgl_stockopname',
        'tgl_posting',
        'status_so',
        'transaction_date',
        'department_id',
        'so_type',
        'nama_formulir',
        'penanggung_jawab',
        'remarks',
        'whs_code',
        'created_by'
    ];

    public function generateSONumber()
    {
        $currentMonth = now()->format('m.Y/'); // e.g., 202405 for May 2024
        $lastTicket = self::where('stock_opname_number', 'like', 'MP-SO/'.$currentMonth . '%')->orderBy('stock_opname_number', 'desc')->first();

        if ($lastTicket) {
            // Get the last sequence number and increment it
            $lastSequenceNumber = (int) substr($lastTicket->stock_opname_number, -5);
            $stock_opname_number = 'MP-SO/'.$currentMonth . str_pad($lastSequenceNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            // No tickets for the current month, start with 00001
            $stock_opname_number = 'MP-SO/'.$currentMonth . '00001';
        }
        return $stock_opname_number;
    }
}