<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\DynamicRoute;

class GetCaseSeeder extends Seeder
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
                    'name' => 'ticket.ict.manager.get.cases',
                    'method' => 'post',
                    'url' => '/ticket_ict_manager/getcases',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'getCases',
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
