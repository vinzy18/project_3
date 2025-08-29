<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ICTRequestFormItems extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_form_id',
        'item_id',
        'item_name',
        'item_category_id',
        'item_category_name',
        'item_status',
        'ticket_ict_id',
        'request_detail'
    ];

    protected $table = 'ict_request_form_items';
}
