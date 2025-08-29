<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryTicketICT extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'subject_ticket',
        'description',
        'status_id',
        'last_progress',
        'creator_id',
        'creator_name',
    ];

    protected $table = 'history_ticket_ict';
}
