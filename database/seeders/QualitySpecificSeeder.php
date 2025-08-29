<?php

namespace Database\Seeders;

use App\Models\MasterQualitySpecific;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QualitySpecificSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quality_category = [
            [
                'id' => 1,
                'name' => 'Perilaku tidak sesuai dengan nilai perusahaan',
                'quality_category_id' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Ketidaksesuaian terhadap kebijakan perusahaan (QHSE, anti-suap dan korupsi, alkohol, obat-obatan dan merokok)',
                'quality_category_id' => 1,
            ],
            [
                'id' => 3,
                'name' => 'Struktur organisasi tidak valid/ tidak terbaharui',
                'quality_category_id' => 1,
            ],
            [
                'id' => 4,
                'name' => 'STR/ SIP kedaluwarsa',
                'quality_category_id' => 1,
            ],
            [
                'id' => 5,
                'name' => 'Sertifikat MCU kedaluwarsa',
                'quality_category_id' => 1,
            ],
            [
                'id' => 6,
                'name' => 'Vaksinasi tenaga medis belum lengkap',
                'quality_category_id' => 1,
            ],
            [
                'id' => 7,
                'name' => 'Personil belum mengikuti program induksi (HSE, site atau HCBS)',
                'quality_category_id' => 1,
            ],
            [
                'id' => 8,
                'name' => 'PKWT kedaluwarsa',
                'quality_category_id' => 1,
            ],
            [
                'id' => 9,
                'name' => 'Sertifikat pelatihan personil medis kedaluwarsa',
                'quality_category_id' => 1,
            ],
            [
                'id' => 10,
                'name' => 'Karyawan tidak menjalankan pekerjaan sesuai ruang lingkup nya',
                'quality_category_id' => 1,
            ],
            [
                'id' => 11,
                'name' => 'Karyawan tidak dilengkapi dengan APD sesuai pekerjaannya',
                'quality_category_id' => 1,
            ],
            [
                'id' => 12,
                'name' => 'Kurangnya Koordinasi internal (antar departemen)',
                'quality_category_id' => 1,
            ],
            [
                'id' => 13,
                'name' => 'Kurangnya Koordinasi eksternal (dengan klien atau vendor)',
                'quality_category_id' => 1,
            ],
            [
                'id' => 14,
                'name' => 'Karyawan belum paham prosedur atau instruksi kerja',
                'quality_category_id' => 1,
            ],
            [
                'id' => 15,
                'name' => 'Orientasi karyawan baru masuk/ mutasi oleh kepala departemen',
                'quality_category_id' => 1,
            ],
            [
                'id' => 16,
                'name' => 'Keluhan pelanggan terhadap personil medis',
                'quality_category_id' => 1,
            ],
            [
                'id' => 17,
                'name' => 'Keluhan pelanggan terhadap personil non-medis',
                'quality_category_id' => 1,
            ],
            [
                'id' => 18,
                'name' => 'Personil medis terpapar bahaya biologis di tempat kerja',
                'quality_category_id' => 1,
            ],
            [
                'id' => 19,
                'name' => 'Personil medis terpapar bahaya lain (non-biologis) di tempat kerja',
                'quality_category_id' => 1,
            ],
            [
                'id' => 20,
                'name' => 'Personil medis tidak familiar dengan peralatan yang digunakan',
                'quality_category_id' => 1,
            ],
            [
                'id' => 21,
                'name' => 'SOP/ IK kedaluwarsa',
                'quality_category_id' => 2,
            ],
            [
                'id' => 22,
                'name' => 'SOP/ IK yang tersedia belum sesuai dengan operasional sehari-hari',
                'quality_category_id' => 2,
            ],
            [
                'id' => 23,
                'name' => 'Dokumentasi medis tidak lengkap/tidak sesuai kaidah medis',
                'quality_category_id' => 2,
            ],
            [
                'id' => 24,
                'name' => 'Pelanggaran kerahasiaan informasi/ data medis',
                'quality_category_id' => 2,
            ],
            [
                'id' => 25,
                'name' => 'Penolakan terhadap tindakan medis oleh pasien',
                'quality_category_id' => 2,
            ],
            [
                'id' => 26,
                'name' => 'Tata kelola inventaris barang dan alat non-medis belum sesuai',
                'quality_category_id' => 2,
            ],
            [
                'id' => 27,
                'name' => 'Pelaporan tidak dikirimkan sesuai tenggat waktu yang ditentukan',
                'quality_category_id' => 2,
            ],
            [
                'id' => 28,
                'name' => 'Belum tersedia nya protokol gawat darurat medis',
                'quality_category_id' => 2,
            ],
            [
                'id' => 29,
                'name' => 'Belum tersedia nya MERP (Medical Emergency Response Plan)',
                'quality_category_id' => 2,
            ],
            [
                'id' => 30,
                'name' => 'Usaha memastikan keselamatan pasien belum dilaksanakan',
                'quality_category_id' => 2,
            ],
            [
                'id' => 31,
                'name' => 'Tidak tersedia formulir/ lembar ceklist pemeriksaan rutin peralatan medis',
                'quality_category_id' => 2,
            ],
            [
                'id' => 32,
                'name' => 'Eskalasi medis belum dilakukan dengan baik',
                'quality_category_id' => 2,
            ],
            [
                'id' => 33,
                'name' => 'Eskalasi non-medis belum dilakukan dengan baik',
                'quality_category_id' => 2,
            ],
            [
                'id' => 34,
                'name' => 'Tidak tersedia MSDS untuk bahan kimia yang tersedia di tempat kerja',
                'quality_category_id' => 2,
            ],
            [
                'id' => 35,
                'name' => 'Data rekam medis tidak terbaharui',
                'quality_category_id' => 2,
            ],
            [
                'id' => 36,
                'name' => 'Tidak tersedia alur pelayanan',
                'quality_category_id' => 2,
            ],
            [
                'id' => 37,
                'name' => 'Kendala dalam pemesanan barang',
                'quality_category_id' => 2,
            ],
            [
                'id' => 38,
                'name' => 'Kendala dalam pengiriman barang',
                'quality_category_id' => 2,
            ],
            [
                'id' => 39,
                'name' => 'Kendala dalam proses invoicing',
                'quality_category_id' => 2,
            ],
            [
                'id' => 40,
                'name' => 'Kendala dalam penerbitan bank garansi',
                'quality_category_id' => 2,
            ],
            [
                'id' => 41,
                'name' => 'Kendala sinkronisasi: antara dua aplikasi yang berbeda',
                'quality_category_id' => 2,
            ],
            [
                'id' => 42,
                'name' => 'Kendala dalam penerimaan barang',
                'quality_category_id' => 2,
            ],
            [
                'id' => 43,
                'name' => 'Kendala dalam pengepakan barang',
                'quality_category_id' => 2,
            ],
            [
                'id' => 44,
                'name' => 'Kendala dalam proses claim dan reimbursement',
                'quality_category_id' => 2,
            ],
            [
                'id' => 45,
                'name' => 'Kesalahan pengisian data dalam MP-One',
                'quality_category_id' => 2,
            ],
            [
                'id' => 46,
                'name' => 'Tidak dilakukannya proses sosialisasi sebuah produk barang/layanan/SOP/IK',
                'quality_category_id' => 2,
            ],
            [
                'id' => 47,
                'name' => 'Dokumen pendukung dari  klien/ vendor tidak lengkap',
                'quality_category_id' => 2,
            ],
            [
                'id' => 48,
                'name' => 'Izin operasional faskes/ klinik kedaluwarsa',
                'quality_category_id' => 3,
            ],
            [
                'id' => 49,
                'name' => 'Tidak tersedianya program pemeliharaan bangunan faskes/ klinik',
                'quality_category_id' => 3,
            ],
            [
                'id' => 50,
                'name' => 'Tidak tersedianya bukti perbaikan terhadap kerusakan faskes/ klinik',
                'quality_category_id' => 3,
            ],
            [
                'id' => 51,
                'name' => 'Area faskes/ klinik kotor dan berantakan',
                'quality_category_id' => 3,
            ],
            [
                'id' => 52,
                'name' => 'Tidak tersedia penanda ruangan pada setiap pintu di area faskes/ klinik',
                'quality_category_id' => 3,
            ],
            [
                'id' => 53,
                'name' => 'Kendala dalam pasokan listrik',
                'quality_category_id' => 3,
            ],
            [
                'id' => 54,
                'name' => 'Kendala dalam penyimpanan peralatan medis',
                'quality_category_id' => 3,
            ],
            [
                'id' => 55,
                'name' => 'Penyimpanan tabung oksigen belum sesuai',
                'quality_category_id' => 3,
            ],
            [
                'id' => 56,
                'name' => 'Penanda KELUAR/ EXIT tidak tersedia/ tidak terlihat jelas',
                'quality_category_id' => 3,
            ],
            [
                'id' => 57,
                'name' => 'Jalur keluar emergensi terhalang benda',
                'quality_category_id' => 3,
            ],
            [
                'id' => 58,
                'name' => 'Gudang penyimpanan barang tidak rapi',
                'quality_category_id' => 3,
            ],
            [
                'id' => 59,
                'name' => 'Peralatan medis dala kondisi tidak baik/ tidak bersih',
                'quality_category_id' => 3,
            ],
            [
                'id' => 60,
                'name' => 'Peralatan medis tidak dalam kondisi siap pakai',
                'quality_category_id' => 3,
            ],
            [
                'id' => 61,
                'name' => 'Sertifikat kalibrasi medis kedaluwarsa',
                'quality_category_id' => 3,
            ],
            [
                'id' => 62,
                'name' => 'Tidak tersedia peralatan untuk memindahkan pasien (stretcher, kursi roda, dll)',
                'quality_category_id' => 3,
            ],
            [
                'id' => 63,
                'name' => 'Tidak tersedia informasi jalur komunikasi dan nomor emergensi di area kerja',
                'quality_category_id' => 3,
            ],
            [
                'id' => 64,
                'name' => 'Ambulance tidak dalam kondisi yang baik',
                'quality_category_id' => 3,
            ],
            [
                'id' => 65,
                'name' => 'Peralatan medis di dalam ambulance tidak dalam kondisi yang baik',
                'quality_category_id' => 3,
            ],
            [
                'id' => 66,
                'name' => 'Tidak tersedia pengaman di ruang farmasi/obat',
                'quality_category_id' => 3,
            ],
            [
                'id' => 67,
                'name' => 'Tidak tersedia lisensi dan peraturan keselamatan untuk peralatan tertentu',
                'quality_category_id' => 3,
            ],
            [
                'id' => 68,
                'name' => 'Stok APD tidak mencukupi',
                'quality_category_id' => 3,
            ],
            [
                'id' => 69,
                'name' => 'Kerusakan pada laptop/PC operasional',
                'quality_category_id' => 3,
            ],
            [
                'id' => 70,
                'name' => 'Tata letak ruangan kurang sesuai ',
                'quality_category_id' => 3,
            ],
            [
                'id' => 71,
                'name' => 'Meja/ kursi kurang ergonomis',
                'quality_category_id' => 3,
            ],
            [
                'id' => 72,
                'name' => 'Kerusakan pada peralatan medis',
                'quality_category_id' => 3,
            ],
            [
                'id' => 73,
                'name' => 'Kerusakan pada peralatan non-medis',
                'quality_category_id' => 3,
            ],
            [
                'id' => 74,
                'name' => 'Tata kelola inventaris barang dan alat medis belum sesuai',
                'quality_category_id' => 2,
            ],
        ];
        MasterQualitySpecific::insert($quality_category);
    }
}
