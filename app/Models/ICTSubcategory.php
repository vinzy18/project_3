<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ICTSubcategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'created_by',
    ];

    public function ict_category()
    {
        return $this->belongsTo(ICTCategory::class);
    }

    protected $table = 'ict_subcategory';
}
