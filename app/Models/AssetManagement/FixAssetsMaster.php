<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FixAssetsMaster extends Model
{
    use HasFactory;

    protected $table = 'fix_assets_master';
    protected $fillable = [
        'fix_asset_number',
        'fix_asset_name',
        'category_item_id',
        'category_item_name',
        'item_manufacture_id',
        'manufacture_name',
        'merk',
        'type',
        'asset_department_id',
        'asset_department_name',
        'asset_location_id',
        'asset_location_name',
        'asset_status',
        'asset_condition',
        'serial_number',
        'inventory_number',
        'warranty_period',
        'warranty_start_date',
        'warranty_end_date',
        'calibration',
        'last_calibration_date',
        'next_calibration_date',
        'supplier_name',
        'mr_id',
        'mr_number',
        'receive_id',
        'model',
        'hostname',
        'processor_name',
        'ram',
        'os_name',
        'os_version',
        'purchase_date',
        'project_code',
        'service_tag',
        'sync_stock',
        'warehouse_code',
        'created_by',
        'updated_by',
    ];

    public function handoverDetails() {
        return $this->hasMany(AssetHandoverDetail::class, 'asset_id', 'id');
    }
    public function CompletenessDetail() {
        return $this->hasMany(FixAssetMasterAcc::class, 'asset_id', 'id');
    }
}