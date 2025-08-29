<?php

namespace Database\Seeders;

use App\Models\DynamicRoute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HocDashboardUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try{
            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'hoc.dashboard.user.filter',
                    'method' => 'get',
                    'url' => '/hoc_dashboard_user/filter_data',
                    'controller' => 'HocDashboardController',
                    'action' => 'filterDataUser',
                ],
                [
                    'name' => 'hoc.dashboard.user.data',
                    'method' => 'get',
                    'url' => '/hoc_dashboard_user/datatable',
                    'controller' => 'HocDashboardController',
                'action' => 'userIndexData',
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
