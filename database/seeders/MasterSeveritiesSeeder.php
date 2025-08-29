<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\MasterSeverity;

class MasterSeveritiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $maxId = MasterSeverity::max('id');
            $sequenceValue = $maxId !== null ? $maxId : 1;
            DB::statement("SELECT setval('master_severities_id_seq', ($sequenceValue))");
            $severity = [
                [
                    'name' => 'KRITIKAL',
                    'response_time' => '30',
                    'type_response' => 'minutes',
                    'resolving_time' => '4',
                    'type_resolving' => 'hours',
                    'created_by' => 'system',
                ],
                [
                    'name' => 'TINGGI',
                    'response_time' => '30',
                    'type_response' => 'minutes',
                    'resolving_time' => '24',
                    'type_resolving' => 'hours',
                    'created_by' => 'system',
                ],
                [
                    'name' => 'NORMAL',
                    'response_time' => '60',
                    'type_response' => 'minutes',
                    'resolving_time' => '48',
                    'type_resolving' => 'hours',
                    'created_by' => 'system',
                ],
                [
                    'name' => 'RENDAH',
                    'response_time' => '60',
                    'type_response' => 'minutes',
                    'resolving_time' => '72',
                    'type_resolving' => 'hours',
                    'created_by' => 'system',
                ],
            ];

            $createdSeverities = [];
            foreach ($severity as $severityData) {
                $createdSeverities[] = MasterSeverity::create($severityData);
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
}