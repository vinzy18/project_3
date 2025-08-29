<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnAssetForm extends Model
{
    use HasFactory;

    protected $table = 'return_asset_form';

    protected $fillable = [
        'asset_user_id',
        'asset_id',
        'form_id',
        'isReturned',
        'assetReceived',
        'isFile',
        'isConsequence',
        'employee_nik',
        'employee_name',
        'user_id',
    ];
}
