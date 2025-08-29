<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetHandoverPIC extends Model
{
    use HasFactory;

    protected $table = 'asset_handover_pic';

    protected $fillable = [
        'form_id',
        'form_number',
        'pic_name',
        'pic_nik',
        'asset_name',
        'asset_number',
        'asset_id',
        'location',
        'work_location_id',
        'project_id',
        'ownership_status',
        'asset_status',
        'deliver_by',
        'deliverer_id',
    ];
}
