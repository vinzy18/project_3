<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RRFReference extends Model
{
    use HasFactory;

    protected $table = 'rrf_references';

    protected $fillable = [
        'reference_code',
        'requestor_nik',
        'requestor_name',
        'dept_id',
        'loc_id',
        'project',
        'require_date',
        'employement_status',
        'position',
        'status',
        'deliver_type',
        'asset_id',
        'asset_number',
    ];

    public function generateReferenceCode()
    {
        $currentYear = now()->format('Y');
        // Cari tiket terakhir berdasarkan reference_code yang sesuai tahun saat ini
        $lastTicket = self::where('reference_code', 'like', 'RRF'.$currentYear.'%')->orderBy('reference_code', 'desc')->first();

        if ($lastTicket) {
            // Ambil angka urutan terakhir dan tambahkan 1
            $lastSequenceNumber = (int) substr($lastTicket->reference_code, -5);
            $reference_code = 'RRF'.$currentYear.'/'. str_pad($lastSequenceNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            // Jika belum ada tiket untuk tahun ini, mulai dengan 00001
            $reference_code = 'RRF'.$currentYear.'/00001';
        }
        return $reference_code;
    }

}
