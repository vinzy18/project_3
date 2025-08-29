<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use Illuminate\Support\Facades\DB;

class ExtendRouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try{
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");
            
            $routes = [
                [
                    'name' => 'ticket.ict.employee.extend',
                    'method' => 'post',
                    'url' => '/ticket_ict_employee/extend/{id}',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'extend',
                ],
                [
                    'name' => 'ticket.ict.manager.extendapprove',
                    'method' => 'post',
                    'url' => '/ticket_ict_manager/extendapprove/{id}',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'extend_approve',
                ],
            ];

            $createdRoutes = [];
            foreach($routes as $routedata){
                $createdRoutes[] = DynamicRoute::create($routedata);
            }

            $status = [
                ['name' => 'Request Extend'],
            ];

            $createdstatus = [];
            foreach ($status as $statusData) {
                $createdstatus[] = Status::create($statusData);
            }
        }catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}
