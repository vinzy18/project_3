<?php

namespace Database\Seeders;

use App\Models\MasterImpact;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ImpactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $impact = [
            [
                'id' => 1,
                'name' => 'Sangat Kecil',
                'value' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Kecil',
                'value' => 2,
            ],
            [
                'id' => 3,
                'name' => 'Sedang',
                'value' => 3,
            ],
            [
                'id' => 4,
                'name' => 'Besar',
                'value' => 4,
            ],
            [
                'id' => 5,
                'name' => 'Sangat Besar',
                'value' => 5,
            ],
        ];
        MasterImpact::insert($impact);
    }
}
