<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'subject_ticket',
        'description',
        'status_id',
        'last_progress',
        'user_id',
        'user_name',
    ];

    protected $table = 'history_tickets';

}