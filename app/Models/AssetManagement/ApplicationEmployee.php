<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationEmployee extends Model
{
    use HasFactory;

    protected $table = 'application_employees';

    protected $fillable = [
        'return_form_id',
        'app_name',
        'username',
        'password',
        'employee_nik',
        'employee_name',
        'user_id',
    ];
}
