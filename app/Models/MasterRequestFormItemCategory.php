<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterRequestFormItemCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    protected $table = 'master_request_form_item_category';
}
