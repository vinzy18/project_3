<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketICTAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'attachment_img',
        'attachment_ext',
        'history_ticket_id',
    ];

    protected $table = 'ticket_ict_attachment';
}
