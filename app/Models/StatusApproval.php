<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusApproval extends Model
{
    use HasFactory;

    protected $table = 'status_approval';

    protected $fillable = [
        'name',
    ];
}
