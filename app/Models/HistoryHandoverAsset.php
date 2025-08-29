<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryHandoverAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_id',
        'action_user',
        'subject',
        'description',
        'status',
        'user_id',
        'user_name',
    ];

    protected $table = 'history_handover_asset';
}
