<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisposalAssetDetail extends Model
{
    use HasFactory;

    protected $table = 'disposal_asset_details';

    protected $fillable = [
        'disposal_id',
        'description',
        'asset_id',
        'year_of_purchase',
        'book_value',
        'status_disposal',
        'asset_condition',
        'photo_asset',
        'created_by',
        'created_date',
        'reject_remarks',
        'surat_perintah_sold_number',
        'surat_perintah_destroy_number',
        'berita_acara_sold_number',
        'berita_acara_destroy_number'
    ];
}