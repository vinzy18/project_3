<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FixAssetMasterTrackingMDC extends Model
{
    use HasFactory;

    protected $fillable = [
        'doc_entry',
        'itr_number',
        'doc_date',
        'posting_date',
        'bp_code',
        'bp_name',
        'site_code',
        'site_name',
        'item_code',
        'item_name',
        'from_whs',
        'from_whsname',
        'to_whs',
        'to_whsname',
        'type',
        'asset_id',
        'remarks',
    ];

    protected $table = 'fix_asset_master_tracking_mdc';
}