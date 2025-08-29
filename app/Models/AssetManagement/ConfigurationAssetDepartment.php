<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfigurationAssetDepartment extends Model
{
    use HasFactory;

    protected $table = 'configuration_asset_departments';
    protected $fillable = ['department_hris_id', 'department_name'];
}