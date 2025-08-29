<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryHoc extends Model
{
    use HasFactory;

    protected $fillable = [
        'hoc_id',
        'subject',
        'report_type',
        'quality_report_type',
        'hse_report_type',
        'details',
        'status_id',
        'last_progress',
        'user_id',
        'user_name',
    ];
}
