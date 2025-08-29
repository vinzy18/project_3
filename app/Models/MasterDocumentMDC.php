<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterDocumentMDC extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_formulir',
        'no_revisi',
        'tanggal_terbit',
    ];

    protected $table = 'master_document_mdc';
}