<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobMailer extends Model
{
    use HasFactory;

    protected $fillable = [
        'mail_from',
        'mail_to',
        'subject_mail',
        'description_mail',
        'mail_type',
        'status_sent',
        'ticket_id',
        'status_id',
        'cc_to',
        'ticket_type',
    ];

    protected $table = 'job_mail';

}