<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterFixAssetApproval extends Model
{
    use HasFactory;

    protected $table = 'fix_asset_approval_masters';
    protected $fillable = [
        'type_approval',
        'approval_level',
        'approval_nik',
        'created_at',
        'updated_at',
        'name'
    ];
}
