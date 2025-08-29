<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanAssetMRDetail extends Model
{
    use HasFactory;
    
    protected $table = 'penerimaan_asset_detail';
    protected $fillable = [
        'header_id', 
        'detail_id', 
        'mr_id', 
        'mr_number', 
        'description', 
        'fix_asset_number', 
        'fix_asset_name', 
        'category_item_id', 
        'category_item_name', 
        'item_manufacture_id', 
        'manufacture_name', 
        'qty_item', 
        'uom', 
        'project_id', 
        'project_code', 
        'project_name',
        'date_required',
        'asset_department_id',
        'asset_department_name',
    ];
}