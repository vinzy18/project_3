<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTransferItemTemp extends Model
{
    use HasFactory;

    protected $table = 'inventory_transfer_item_temp';

    protected $fillable = [
        'operation',
        'item_id',
        'item_name',
        'qty',
        'gudang',
        'department_id',
        'created_by',
    ];
}