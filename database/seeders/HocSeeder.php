<?php

namespace Database\Seeders;

use App\Models\Hoc;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HocSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hocs = [
            [
                "working_area" => "Testing 1",
                "obs_time" => "23:59",
                "type" => 1,
                "probability" => 2,
                "impact" => 3,
                "escalation" => 1,
                "quality_report_type" => 1,
                "quality_category" => 2,
                "user_id" => 2,
                "status_id" => 1,
            ],
            [
                "working_area" => "Testing 2",
                "obs_time" => "23:59",
                "type" => 1,
                "probability" => 2,
                "impact" => 3,
                "escalation" => 1,
                "quality_report_type" => 1,
                "quality_category" => 2,
                "user_id" => 2,
                "status_id" => 1,
            ],
            [
                "working_area" => "Testing 3",
                "obs_time" => "10:10",
                "type" => 1,
                "probability" => 2,
                "impact" => 3,
                "escalation" => 1,
                "quality_report_type" => 1,
                "quality_category" => 2,
                "user_id" => 2,
                "status_id" => 1,
            ],
        ];
        Hoc::insert($hocs);

    }
}
