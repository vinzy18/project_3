<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetManagementAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'fix_asset_id',
        'attachment_img',
        'attachment_ext',
    ];

    protected $table = 'asset_management_attachment';
}
