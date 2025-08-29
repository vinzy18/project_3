<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiketMDCAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'attachment_img',
        'attachment_ext',
    ];

    protected $table = 'ticket_mdc_attachment';
}