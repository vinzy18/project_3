<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use Illuminate\Support\Facades\DB;

class PrintActionRequestForm extends Seeder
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
                    'name' => 'ict.requestform.user.print',
                    'method' => 'get',
                    'url' => '/ict_requestform_user/print/{id}',
                    'controller' => 'ICTRequestFormUserController',
                    'action' => 'print',
                ],
                [
                    'name' => 'ict.requestform.manager.print',
                    'method' => 'get',
                    'url' => '/ict_requestform_manager/print/{id}',
                    'controller' => 'ICTRequestFormManagerController',
                    'action' => 'print',
                ],
                [
                    'name' => 'ticket.ict.employee.print',
                    'method' => 'get',
                    'url' => '/ticket_ict_employee/print/{id}',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'print',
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
