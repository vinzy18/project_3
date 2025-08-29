<?php

namespace App\Models\ICT;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterItemICTStock extends Model
{
    use HasFactory;

    protected $table = 'master_item_ict_stock';

    protected $fillable = [
        'activity_type',
        'item_id',
        'item_name',
        'relation_from',
        'relation_name',
        'quantity',
        'qty_unit',
        'instock',
        'outstock',
        'qty_sistem',
        'qty_rusak',
        'catatan',
        'transaction_date',
        'gudang',
        'department_id',
        'created_by',
        'asset_id'
    ];

    public function item()
    {
        return $this->belongsTo(MasterItemICT::class, 'item_id');
    }
}