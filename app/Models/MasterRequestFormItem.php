<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterRequestFormItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'item_category_id',
        'item_category_name',
    ];

    protected $table = 'master_request_form_item';
}
