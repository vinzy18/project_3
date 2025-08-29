<?php

namespace Database\Seeders;

use App\Models\MasterRiskLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RiskLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $risk_level = [
            [
                'id' => 1,
                'name' => 'Rendah'
            ],
            [
                'id' => 2,
                'name' => 'Sedang'
            ],
            [
                'id' => 3,
                'name' => 'Tinggi'
            ],
        ];
        MasterRiskLevel::insert($risk_level);
    }
}
