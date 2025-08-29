<?php

namespace Database\Seeders;

use App\Models\StatusApproval;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusApprovalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $status = [
            ['name' => 'Waiting'],
            ['name' => 'Returning'],
            ['name' => 'Awaiting Approval'],
            ['name' => 'Awaiting Manager Approval'],
            ['name' => 'Awaiting ICT Approval'],
            ['name' => 'Manager Approved'],
            ['name' => 'Approved'],
            ['name' => 'Active'],
            ['name' => 'Returned'],
            ['name' => 'Reject by ICT'],
            ['name' => 'Reject by Manager'],
            ['name' => 'Rejected'],
            ['name' => 'Cancel'],
        ];

        $createdStatus = [];
        foreach ($status as $statusData) {
            $createdStatus[] = StatusApproval::create($statusData);
        }
    }
}
