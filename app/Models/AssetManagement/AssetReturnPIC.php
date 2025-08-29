<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetReturnPIC extends Model
{
    use HasFactory;

    protected $table = 'asset_return_pic';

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
        'returning_status',
        'return_by',
        'return_nik',
        'receive_by',
    ];
}
