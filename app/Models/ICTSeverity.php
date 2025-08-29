<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ICTSeverity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'created_by',
    ];

    protected $table = 'ict_severity';
}
