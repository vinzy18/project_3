<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hoc extends Model
{
    use HasFactory;

    protected $guarded = [
        '_token',
        'id'
        // Add other guarded fields here
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function assign()
    {
        return $this->belongsTo(User::class, 'nik');
    }
    public function tipe()
    {
        return $this->belongsTo(MasterTipePelaporan::class, 'type');
    }

}
