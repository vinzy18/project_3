<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailKalibrasiRequest extends Model
{
    use HasFactory;

    protected $table = 'detail_kalibrasi_request';

    protected $fillable = [
        'nama_alat',
        'id_alat',
        'ticket_id',
        'merk_alat',
        'serial_number',
        'lokasi_alat',
        'nama_ruang_alat',
        'lokasi_pengerjaan',
        'attecment_alat',
        'state_proses',
        'calibration_date',
        'next_calibration_date',
        'certificate_no',
        'nama_vendor',
        'calibration_date_schedule',
        'hasil_kalibrasi',
    ];

    public function status()
    {
        return $this->belongsTo(Status::class, 'state_proses', 'id');
    }
}
