<?php

namespace Database\Seeders;
use App\Models\MasterQualityCategory;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QualityCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quality_category = [
            [
                'id' => 1,
                'name' => 'People'
            ],
            [
                'id' => 2,
                'name' => 'Process'
            ],
            [
                'id' => 3,
                'name' => 'Plant'
            ],
        ];
        MasterQualityCategory::insert($quality_category);
    }
}
