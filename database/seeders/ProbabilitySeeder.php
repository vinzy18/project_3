<?php

namespace Database\Seeders;

use App\Models\MasterProbability;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProbabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $probability = [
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
        MasterProbability::insert($probability);
    }
}
