<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\MasterRequestFormItemCategory;

class MasterRequestFormItemCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $case = [
            ['name' => 'Hardware'],
            ['name' => 'License'],
            ['name' => 'Access'],
        ];

        $createdCase = [];
        foreach ($case as $caseData) {
            $createdCase[] = MasterRequestFormItemCategory::create($caseData);
        }
    }
}
