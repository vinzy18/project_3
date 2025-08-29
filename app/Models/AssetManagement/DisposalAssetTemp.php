<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisposalAssetTemp extends Model
{
    use HasFactory;

    protected $table = 'disposal_asset_temp';

    protected $fillable = [
        'asset_name',
        'asset_id',
        'asset_number',
        'attribute',
        'manufacturer',
        'serial_number',
        'version_product',
        'asset_status',
        'asset_condition',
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
        'year_of_purchase'
    ];
}
