<?php

namespace Database\Seeders;

use App\Models\MasterTindakan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TindakanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tindakan = [
            [
                'id' => 1,
                'tindakan' => 'Tidak menjalankan prosedur kerja dengan benar'],
            [
                'id' => 2,
                'tindakan' => 'Menjalankan suatu peralatan tanpa izin'],
            [
                'id' => 3,
                'tindakan' => 'Gagal mengingat/mengamankan'
            ],
            [
                'id' => 4,
                'tindakan' => 'Menjalankan suatu peralatan dengan kecepatan yang tidak sesuai'
            ],
            [
                'id' => 5,
                'tindakan' => 'Tidak menggunakan alat-alat keselamatan kerja'
            ],
            [
                'id' => 6,
                'tindakan' => 'Menggunakan alat-alat yang rusak'
            ],
            [
                'id' => 7,
                'tindakan' => 'Menggunakan peralatan dengan cara yang tidak benar'
            ],
            [
                'id' => 9,
                'tindakan' => 'Tidak menggunakan alat pelindung diri (APD)'
            ],
            [
                'id' => 10,
                'tindakan' => 'Cara memuat/membongkar yang tidak benar'
            ],
            [
                'id' => 11,
                'tindakan' => 'Posisi yang tidak benar'
            ],
            [
                'id' => 12,
                'tindakan' => 'Merawat peralatan yang sedang bergerak'
            ],
            [
                'id' => 13,
                'tindakan' => 'Ugal-ugalan'
            ],
            [
                'id' => 14,
                'tindakan' => 'Mabuk atau dalam pengaruh narkotika'
            ],
        ];
        MasterTindakan::insert($tindakan);
    }
}
