<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteDisposalAssetApprovalAddSeeder extends Seeder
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
                    'name' => 'pelepasan.asset.sold',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/sold/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'sold'
                ],
                [
                    'name' => 'pelepasan.asset.destroy',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/destroy/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'destroy'
                ],
                [
                    'name' => 'pelepasan.asset.approve_director',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/approve_director/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'approveDirector'
                ]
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
