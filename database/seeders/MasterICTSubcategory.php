<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ICTSubcategory;
use Illuminate\Support\Facades\DB;

class MasterICTSubcategory extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $maxId = ICTSubcategory::max('id');
            $sequenceValue = $maxId !== null ? $maxId + 1 : 1;
            DB::statement("SELECT setval('ict_subcategory_id_seq', $sequenceValue, false)");
            $subcategory = [
                [
                    'category_id' => 1,
                    'name' => 'UAT',
                ],
                [
                    'category_id' => 1,
                    'name' => 'GATHERING REQUIREMENT',
                ],
                [
                    'category_id' => 2,
                    'name' => 'ASET',
                ],
                [
                    'category_id' => 2,
                    'name' => 'APLIKASI',
                ],
                [
                    'category_id' => 3,
                    'name' => 'SOFTWARE',
                ],
                [
                    'category_id' => 3,
                    'name' => 'HARDWARE',
                ],
                [
                    'category_id' => 4,
                    'name' => 'RESET PASSWORD',
                ],
                [
                    'category_id' => 4,
                    'name' => 'GAGAL LOGIN',
                ],
                [
                    'category_id' => 5,
                    'name' => 'APLIKASI',
                ],
                [
                    'category_id' => 6,
                    'name' => 'ERROR APLIKASI',
                ],
                [
                    'category_id' => 7,
                    'name' => 'PERBAIKAN DATA',
                ],
                [
                    'category_id' => 8,
                    'name' => 'SISTEM',
                ]
            ];

            $createdSubcategory = [];
            foreach ($subcategory as $subcategoryData) {
                $createdSubcategory[] = ICTSubcategory::create($subcategoryData);
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
}
