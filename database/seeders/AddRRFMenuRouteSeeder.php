<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use Illuminate\Support\Facades\DB;

class AddRRFMenuRouteSeeder extends Seeder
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
                    'name' => 'rrf.asset.requirement.search.asset',
                    'method' => 'post',
                    'url' => '/rrf_asset_requirement/search_asset/',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'search_asset',
                ],
                [
                    'name' => 'rrf.asset.requirement.store.asset',
                    'method' => 'post',
                    'url' => '/rrf_asset_requirement/store_asset/{id}',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'store_asset',
                ],
                [
                    'name' => 'rrf.asset.requirement.ready.deliver',
                    'method' => 'post',
                    'url' => '/rrf_asset_requirement/ready_deliver/{id}',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'ready_deliver',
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
