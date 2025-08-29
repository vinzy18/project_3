<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class VendorActionServiceReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Routes
        $maxId_route = DynamicRoute::max('id');
        DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

        $routes = [
            [
                'name' => 'mdc.ticket.technician.vendor.action',
                'method' => 'post',
                'url' => '/mdc_ticket_technician/vendor_action/{id}',
                'controller' => 'TicketMDCTechnicianController',
                'action' => 'vendor_action',
            ],
        ];
        $createdRoutes = [];
        foreach ($routes as $routeData) {
            $createdRoutes[] = DynamicRoute::create($routeData);
        }
    }
}