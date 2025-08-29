<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use Illuminate\Support\Facades\DB;

class RoutingSessionTmpItemKalibrasi extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'mdc.ticket.employee.add.session',
                    'method' => 'post',
                    'url' => '/mdc_ticket_employee/add_session',
                    'controller' => 'TicketMDCController',
                    'action' => 'add_session',
                ],
                [
                    'name' => 'mdc.ticket.employee.get.session.alat',
                    'method' => 'get',
                    'url' => '/mdc_ticket_employee/get_session_alat',
                    'controller' => 'TicketMDCController',
                    'action' => 'get_session_alat',
                ],
                [
                    'name' => 'mdc.ticket.employee.delete.selected',
                    'method' => 'post',
                    'url' => '/mdc_ticket_employee/delete_selected',
                    'controller' => 'TicketMDCController',
                    'action' => 'delete_selected',
                ],
            ];
            $createdRoutes = [];
            foreach ($routes as $routeData) {
                $createdRoutes[] = DynamicRoute::create($routeData);
            }
        } catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}
