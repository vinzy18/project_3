<?php

namespace Database\Seeders;

use App\Models\MasterKondisi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KondisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kondisi = [
            [
                'id' => 1,
                'kondisi' => 'Pengaman/pelindung yang tidak cukup'
            ],
            [
                'id' => 2,
                'kondisi' => 'Alat, peralatan, atau bahan yang rusak'
            ],
            [
                'id' => 3,
                'kondisi' => 'Penyumbatan'
            ],
            [
                'id' => 4,
                'kondisi' => 'Sistem peringatan yang tidak memadai'
            ],
            [
                'id' => 5,
                'kondisi' => 'Bahaya kebakaran dan peledakan'
            ],
            [
                'id' => 6,
                'kondisi' => 'Kurang bersih'
            ],
            [
                'id' => 7,
                'kondisi' => 'Kondisi atmosfer yang berbahaya, seperti debu, gas, uap yang mengandung gas'
            ],
            [
                'id' => 8,
                'kondisi' => 'Kebisingan yang berlebih'
            ],
            [
                'id' => 9,
                'kondisi' => 'Bahaya radiasi'
            ],
            [
                'id' => 10,
                'kondisi' => 'Kurang penerangan dan ventilasi'
            ],
        ];
        MasterKondisi::insert($kondisi);
    }
}
