<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemAssetHandover extends Model
{
    use HasFactory;

    protected $table = 'item_asset_handover';

    protected $fillable = [
        'form_id',
        'form_number',
        'asset_id',
        'asset_number',
        'item_id',
        'item_code',
        'item_name',
        'item_type',
        'qty',
        'type',
        'status',
        'employee_nik',
        'created_by',
    ];
}
