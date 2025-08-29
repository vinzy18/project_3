<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetHandoverDetail extends Model
{
    use HasFactory;

    protected $table = 'asset_handover_details';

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
        'asset_status',
        'own_by',
        'ownership_status',
        'employee_nik',
        'deliver_by',
    ];
}
