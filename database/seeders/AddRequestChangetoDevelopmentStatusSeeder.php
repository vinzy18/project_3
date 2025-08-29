<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;

class AddRequestChangetoDevelopmentStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $case = [
            ['name' => 'Request Change to Development'],
        ];

        $createdCase = [];
        foreach ($case as $caseData) {
            $createdCase[] = Status::create($caseData);
        }
    }
}
