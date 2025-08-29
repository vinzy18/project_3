<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryICTRequestForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_form_id',
        'subject_email',
        'description',
        'status_id',
        'creator_id',
        'creator_name',
    ];

    protected $table = 'history_request_form_ict';
}
