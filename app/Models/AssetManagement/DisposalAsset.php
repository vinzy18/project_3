<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisposalAsset extends Model
{
    use HasFactory;

    protected $table = 'disposal_assets';
    protected $fillable = [
        'disposal_no',
        'disposal_asset',
        'state',
        'approved_1',
        'approved_2',
        'approved_3',
        'created_by',
        'created_date',
        'user_id',
        'surat_perintah_penjualan_released',
        'surat_perintah_pemusnahan_released'
    ];
}