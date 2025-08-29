<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use App\Models\MenuManager;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class AddTicketICTRequestChangeRouteSeeder extends Seeder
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
                    'name' => 'ticket.ict.employee.request.change',
                    'method' => 'post',
                    'url' => '/ticket_ict_employee/requestchange/{id}',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'request_change',
                ],
                [
                    'name' => 'ticket.ict.manager.request.change',
                    'method' => 'post',
                    'url' => '/ticket_ict_manager/requestchange/{id}',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'request_change_approve',
                ],
            ];

            $createdRoutes = [];
            foreach($routes as $routedata){
                $createdRoutes[] = DynamicRoute::create($routedata);
            }
        }catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}
