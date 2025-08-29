<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpnameItem extends Model
{
    use HasFactory;

    protected $table = 'stock_opname_items';

    protected $fillable = [
        'stock_opname_id',
        'item_id',
        'item_name',
        'qty_sistem',
        'qty_fisik',
        'qty_rusak',
        'qty_stock',
        'qty_selisih',
        'catatan',
        'expired_date',
        'gudang',
        'department_id',
        'item_code',
        'qty_sap',
        'no_registrasi',
        'kondisi',
        'satuan',
        'rak_number',
        'rental',
        'created_by'
    ];

    /**
     * Relationship with StockOpnameActivity
     */
    public function stockOpnameActivity()
    {
        return $this->belongsTo(StockOpnameActivity::class, 'stock_opname_id', 'id');
    }
}