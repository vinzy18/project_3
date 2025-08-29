<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ICTCases;
use Illuminate\Support\Facades\DB;

class MasterICTCases extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $maxId = ICTCases::max('id');
            $sequenceValue = $maxId !== null ? $maxId + 1 : 1;
            DB::statement("SELECT setval('ict_cases_id_seq', $sequenceValue, false)");
            $cases = [
                [
                    'category_id' => 1,
                    'subcategory_id' => 1,
                    'name' => 'UAT APLIKASI',
                ],
                [
                    'category_id' => 1,
                    'subcategory_id' => 2,
                    'name' => 'GR APLIKASI',
                ],
                [
                    'category_id' => 2,
                    'subcategory_id' => 3,
                    'name' => 'PENGADAAN ASET KARYAWAN BARU',
                ],
                [
                    'category_id' => 2,
                    'subcategory_id' => 4,
                    'name' => 'PENAMBAHAN APLIKASI BARU',
                ],
                [
                    'category_id' => 3,
                    'subcategory_id' => 5,
                    'name' => 'APLIKASI ERROR',
                ],
                [
                    'category_id' => 3,
                    'subcategory_id' => 6,
                    'name' => 'LAPTOP ERROR',
                ],
                [
                    'category_id' => 4,
                    'subcategory_id' => 7,
                    'name' => 'RESET PASSWORD',
                ],
                [
                    'category_id' => 4,
                    'subcategory_id' => 8,
                    'name' => 'ERROR LOGIN',
                ],
                [
                    'category_id' => 5,
                    'subcategory_id' => 9,
                    'name' => 'INSTALL APLIKASI',
                ],
                [
                    'category_id' => 6,
                    'subcategory_id' => 10,
                    'name' => 'ERROR MP-ONE',
                ],
                [
                    'category_id' => 6,
                    'subcategory_id' => 10,
                    'name' => 'ERROR SAP',
                ],
                [
                    'category_id' => 6,
                    'subcategory_id' => 10,
                    'name' => 'ERROR MR',
                ],
                [
                    'category_id' => 7,
                    'subcategory_id' => 11,
                    'name' => 'PERUBAHAN DATA',
                ],
                [
                    'category_id' => 8,
                    'subcategory_id' => 12,
                    'name' => 'PERENCANAAN SISTEM',
                ],
            ];

            $createdCases = [];
            foreach ($cases as $casesData) {
                $createdCases[] = ICTCases::create($casesData);
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
}
