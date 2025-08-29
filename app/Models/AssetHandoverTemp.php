<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetHandoverTemp extends Model
{
    use HasFactory;

    protected $table = 'asset_handover_temp';

    protected $fillable = [
        'form_number',
        'asset_name',
        'asset_number',
        'attribute',
        'manufacturer',
        'serial_number',
        'version_product',
        'asset_status',
        'department_id',
        'project',
        'asset_location_name',
        'date_asset',
        'item_name',
        'item_code',
        'item_id',
        'qty',
        'type',
        'category_item_name',
    ];
}
