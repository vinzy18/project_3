<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use Illuminate\Support\Facades\DB;

class RouteDisposalAssetPlusSeeder extends Seeder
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
                    'name' => 'pelepasan.asset.store_disposal',
                    'method' => 'post',
                    'url' => '/pelepasan_asset/store_disposal',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'store',
                ],
                [
                    'name' => 'pelepasan.asset.update_disposal',
                    'method' => 'post',
                    'url' => '/pelepasan_asset/update_disposal/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'update',
                ],
                [
                    'name' => 'pelepasan.asset.delete_disposal',
                    'method' => 'delete',
                    'url' => '/pelepasan_asset/delete_disposal',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'delete',
                ],
                [
                    'name' => 'pelepasan.asset.approve_disposal',
                    'method' => 'post',
                    'url' => '/pelepasan_asset/approve_disposal',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'approve',
                ],
                [
                    'name' => 'pelepasan.asset.show_disposal',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/show/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'show'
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
