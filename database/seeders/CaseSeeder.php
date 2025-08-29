<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CaseModel;
use App\Models\Category;

class CaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $get_category = [
                'perbaikan' => Category::where('name', 'Perbaikan Alat')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $cases = [
                ['name' => 'Software', 'category_id' => $get_category['perbaikan']],
                ['name' => 'Hardware', 'category_id' => $get_category['perbaikan']],
            ];

            $createdCases = [];
            foreach ($cases as $caseData) {
                $createdCases[] = CaseModel::create($caseData);
            }
        } catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}