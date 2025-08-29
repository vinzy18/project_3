<?php

namespace App\Exports;

use App\Models\Hoc;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class HocsExport implements FromCollection, WithHeadings
{
    protected $month;
    protected $year;

    public function __construct($month, $year)
    {
        $this->month = $month;
        $this->year = $year;
    }
    public function collection()
    {
        $data = DB::table('hocs')
                ->select(
                    'hocs.created_at',
                    'me.corporate_mail',
                    'me.lokasi_kerja',
                    'me.department_name',
                    'hocs.site_location',
                    'hocs.created_by',
                    'hocs.nik',
                    'hocs.working_area',
                    'hocs.obs_date',
                    'hocs.obs_time',
                    'mtp.name AS type_name',
                    'mhc.name AS hse_category_name',
                    'hocs.safe_detail',
                    'hocs.unsafe_detail',
                    'hocs.tindakan_kondisi',
                    'mt.tindakan AS tindakan_name',
                    'mk.kondisi AS kondisi_name',
                    'hocs.others_risk',
                    'hocs.unsafe_response',
                    'hocs.nearmiss_detail',
                    'hocs.accident_report',
                    'hocs.nearmiss_response',
                    'hocs.quality_report_type',
                    'hocs.spesific_location',
                    'mqc.name AS quality_category_name',
                    'mqs.name AS quality_specific_name',
                    'hocs.quality_detail',
                    'hocs.quality_respond',
                    's.name AS status_name',
                    'assign.nama_karyawan',
                    'hocs.progress',
                    'hocs.pic_detail',
                    'hocs.employee_detail'
                )
                ->leftJoin('master_employees AS assign', 'assign.nik_karyawan', '=', 'hocs.assign_to')
                ->leftJoin('master_quality_specifics AS mqs', 'mqs.id', '=', 'hocs.quality_specific')
                ->leftJoin('master_quality_categories AS mqc', 'mqc.id', '=', 'hocs.quality_category')
                ->leftJoin('master_impacts AS mi', 'mi.id', '=', 'hocs.impact')
                ->leftJoin('master_probabilities AS mp', 'mp.id', '=', 'hocs.probability')
                ->leftJoin('master_kondisis AS mk', 'mk.id', '=', 'hocs.kondisi_risk')
                ->leftJoin('master_tindakans AS mt', 'mt.id', '=', 'hocs.tindakan_risk')
                ->leftJoin('master_hse_categories AS mhc', 'mhc.id', '=', 'hocs.obs_action')
                ->leftJoin('master_tipe_pelaporans AS mtp', 'mtp.id', '=', 'hocs.type')
                ->leftJoin('status AS s', 's.id', '=', 'hocs.status_id')
                ->leftJoin('master_employees AS me', 'me.nik_karyawan', '=', 'hocs.nik')
                ->whereMonth('hocs.created_at', $this->month)
                ->whereYear('hocs.created_at', $this->year)
                ->get();

        return $data;
    }

    public function headings(): array
    {
        return [
            'Created Date',
            'Email',
            'Work Location',
            'Department',
            'Site',
            'Creator Name',
            'Creator NIK',
            'Area kerja yang diamati',
            'Observation Date',
            'Observation Time',
            'Report Type',
            'HSE Category',
            'Rincian Tindakan/Kondisi Aman',
            'Rincian Tindakan/Kondisi Tidak Aman',
            'Tindakan/Kondisi',
            'Rincian Tindakan',
            'Rincian Kondisi',
            'Rincian Tindakan/Kondisi Lainnya',
            'Respon Tindakan/Kondisi',
            'Rincian Nearmiss',
            'Pembuatan Laporan',
            'Respon Nearmiss',
            'Report Type (Quality)',
            'Lokasi Spesifik (Quality)',
            'Room Of Improvement',
            'Room Of Improvement Detail',
            'Detail Quality',
            'Respon Quality',
            'Status HOC',
            'PIC QHSE',
            'Progress',
            'Detail Manager',
            'Detail Karyawan',
        ];
    }
}
