<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FixAssetMasterAcc extends Model
{
    use HasFactory;

    protected $table = 'fix_asset_master_acc';
    protected $fillable = ['asset_id', 'item_id', 'qty', 'sync_stock'];
}