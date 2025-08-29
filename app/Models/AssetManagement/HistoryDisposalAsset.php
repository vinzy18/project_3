<?php

namespace App\Models\AssetManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryDisposalAsset extends Model
{
    use HasFactory;

    protected $table = 'history_ticket_disposal_assets';

    protected $fillable = [
        'disposal_id',
        'disposal_detail_id',
        'approved_1',
        'approved_2',
        'approved_3',
        'last_state',
        'subject',
        'user_id'
    ];
}
