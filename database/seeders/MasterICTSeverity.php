<?php

namespace Database\Seeders;

use App\Models\ICTSeverity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class MasterICTSeverity extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $maxId = ICTSeverity::max('id');
            $sequenceValue = $maxId !== null ? $maxId + 1 : 1;
            DB::statement("SELECT setval('ict_severity_id_seq', $sequenceValue, false)");
            $severity = [
                [
                    'name' => 'KRITIKAL',
                    'response_time' => '30',
                    'response_type' => 'minutes',
                    'resolve_time' => '4',
                    'resolve_type' => 'hours',
                    'created_by' => 'system',
                ],
                [
                    'name' => 'TINGGI',
                    'response_time' => '30',
                    'response_type' => 'minutes',
                    'resolve_time' => '24',
                    'resolve_type' => 'hours',
                    'created_by' => 'system',
                ],
                [
                    'name' => 'NORMAL',
                    'response_time' => '60',
                    'response_type' => 'minutes',
                    'resolve_time' => '72',
                    'resolve_type' => 'hours',
                    'created_by' => 'system',
                ],
                [
                    'name' => 'RENDAH',
                    'response_time' => '60',
                    'response_type' => 'minutes',
                    'resolve_time' => '120',
                    'resolve_type' => 'hours',
                    'created_by' => 'system',
                ],
            ];

            $createdSeverity = [];
            foreach ($severity as $severityData) {
                $createdSeverity[] = ICTSeverity::create($severityData);
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
}
