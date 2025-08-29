<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $case = [
            ['name' => 'Waiting'],
            ['name' => 'Assign'],
            ['name' => 'On Progress'],
            ['name' => 'Clarify'],
            ['name' => 'Clarified'],
            ['name' => 'Resolve'],
            ['name' => 'Closed'],
            ['name' => 'Re-Open'],
            ['name' => 'Hold'],
            ['name' => 'Transfer'],
            ['name' => 'Rejected'],
            ['name' => 'Cancel'],
        ];

        $createdCase = [];
        foreach ($case as $caseData) {
            $createdCase[] = Status::create($caseData);
        }
    }
}