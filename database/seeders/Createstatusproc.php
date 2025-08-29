<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;

class Createstatusproc extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $case = [
            ['name' => 'Request Procurement'],
            ['name' => 'Check Procurement'],
            ['name' => 'Already Check By Procurement'],
        ];

        $createdCase = [];
        foreach ($case as $caseData) {
            $createdCase[] = Status::create($caseData);
        }
    }
}
