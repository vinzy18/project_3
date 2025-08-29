<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuManager extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        '_token',
        // Add other guarded fields here
    ];

    protected $dates = ['deleted_at'];
}