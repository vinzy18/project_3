<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HocEmployeeEvidence extends Model
{
    use HasFactory;

    protected $fillable = [
        'hoc_id',
        'attachment_img',
        'attachment_ext',
    ];

    protected $table = 'hoc_employee_evidence';
}
