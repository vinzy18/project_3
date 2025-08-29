<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;

class AddReadytoDeliverStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $case = [
            ['name' => 'Ready to Deliver'],
        ];

        $createdCase = [];
        foreach ($case as $caseData) {
            $createdCase[] = Status::create($caseData);
        }
    }
}
