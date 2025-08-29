<?php

namespace App\Models\ICT;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItemICT extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_item_ict';

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'kode_item',
        'nama_item',
        'item_group',
        'purc_uom',
        'sell_uom',
        'min_stock',
        'max_stock',
        'stock',
        'item_type',
        'status',
        'gudang',
        'department_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function stocks()
    {
        return $this->hasMany(MasterItemICTStock::class);
    }
    
    public function generateItemCodeICT($department_id)
    {   
        $first_code = 'XX-';
        if ($department_id == 16) {
            $first_code = '88-';
        } else if ($department_id == 3) {
            $first_code = '99-';
        } 
        $last_kode_item = self::where('kode_item', 'like', $first_code.'%')->orderBy('kode_item', 'desc')->first(); 

        if ($last_kode_item) {
            // Get the last sequence number and increment it
            $lastSequenceNumber = (int) substr($last_kode_item->kode_item, -6); 
            $item_code = $first_code . str_pad($lastSequenceNumber + 1, 6, '0', STR_PAD_LEFT); 
        } else {
            // No tickets for the current month, start with 000001 
            $item_code = $first_code . '000001'; 
        }
        return $item_code;
    }
}