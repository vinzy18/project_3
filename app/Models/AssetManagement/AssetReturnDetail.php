<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetReturnDetail extends Model
{
    use HasFactory;

    protected $table = 'asset_return_details';

    protected $fillable = [
        'form_id',
        'form_number',
        'asset_id',
        'asset_code',
        'asset_name',
        'asset_status',
        'attribute',
        'serial_number',
        'location',
        'returning_status',
        'employee_owner',
        'employee_nik',
        'return_by',
        'return_nik',
        'receive_by',
    ];
}
