<?php

namespace Database\Seeders;

use App\Models\MasterTipePelaporan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipePelaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipe_pelaporan = [
            [
                'id' => 1,
                'name' => 'Quality'
            ],
            [
                'id' => 2,
                'name' => 'Health, Safety, and Environment',
            ],
        ];
        MasterTipePelaporan::insert($tipe_pelaporan);
    }
}
