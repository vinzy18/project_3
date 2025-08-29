<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterTipePelaporan extends Model
{
    use HasFactory;

    protected $guarded = [
        '_token',
        // Add other guarded fields here
    ];

    public function hocs()
    {
        return $this->hasMany(Hoc::class);
    }
}
