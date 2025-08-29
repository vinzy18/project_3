<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupDataEmployee extends Model
{
    use HasFactory;

    protected $table = 'backup_data_employees';

    protected $fillable = [
        'return_form_id',
        'file_name',
        'file_loc',
        'start_period',
        'end_period',
        'file_size',
        'description',
        'employee_nik',
        'employee_name',
        'user_id',
    ];
}
