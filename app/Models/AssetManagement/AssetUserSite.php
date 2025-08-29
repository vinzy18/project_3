<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetUserSite extends Model
{
    use HasFactory;

    protected $table = 'asset_user_site';

    protected $fillable = [
        'asset_handover_pic_id',
        'asset_id',
        'asset_number',
        'asset_name',
        'user_nik',
        'user_name',
        'user_department_id',
        'user_department',
        'user_position',
        'user_contact',
        'location',
        'pic_nik',
        'pic_name',
        'status_asset',
    ];
}
