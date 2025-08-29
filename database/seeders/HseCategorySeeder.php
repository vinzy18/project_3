<?php

namespace Database\Seeders;

use App\Models\MasterHseCategory;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hse_category = [
            [
                'id' => 1,
                'name' => 'Tindakan/Kondisi Aman'
            ],
            [
                'id' => 2,
                'name' => 'Tindakan/Kondisi Tidak Aman'
            ],
            [
                'id' => 3,
                'name' => 'Near Miss'
            ],
        ];
        MasterHseCategory::insert($hse_category);
    }
}
