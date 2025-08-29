<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTransferDetail extends Model
{
    use HasFactory;

    protected $table = 'inventory_transfer_details';

    protected $fillable = [
        'header_id', 'item_id', 'item_name', 'qty', 'created_by', 'gudang', 'department_id'
    ];

}