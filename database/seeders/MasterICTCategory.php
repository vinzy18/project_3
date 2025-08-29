<?php

namespace Database\Seeders;

use App\Models\ICTCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterICTCategory extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $maxId = ICTCategory::max('id');
            $sequenceValue = $maxId !== null ? $maxId + 1 : 1;
            DB::statement("SELECT setval('ict_category_id_seq', $sequenceValue, false)");
            $category = [
                [
                    'name' => 'BUSINESS ANALYST',
                ],
                [
                    'name' => 'PENGADAAN',
                ],
                [
                    'name' => 'PERBAIKAN',
                ],
                [
                    'name' => 'LOGIN ACCOUNT',
                ],
                [
                    'name' => 'INSTALASI',
                ],
                [
                    'name' => 'LAPORAN',
                ],
                [
                    'name' => 'DATA',
                ],
                [
                    'name' => 'PERENCANAAN',
                ]
            ];

            $createdCategory = [];
            foreach ($category as $categoryData) {
                $createdCategory[] = ICTCategory::create($categoryData);
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
    
}
