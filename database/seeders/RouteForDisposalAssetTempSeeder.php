<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;

class RouteForDisposalAssetTempSeeder extends Seeder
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
                    'name' => 'pelepasan.asset.temp.data',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/datatabletemp',
                    'controller' => 'AssetManagement\DisposalAssetTempController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'pelepasan.asset.temp.create',
                    'method' => 'post',
                    'url' => '/pelepasan_asset/storetemp',
                    'controller' => 'AssetManagement\DisposalAssetTempController',
                    'action' => 'store',
                ],
                [
                    'name' => 'pelepasan.asset.temp.update',
                    'method' => 'post',
                    'url' => '/pelepasan_asset/updatetemp',
                    'controller' => 'AssetManagement\DisposalAssetTempController',
                    'action' => 'update',
                ],
                [
                    'name' => 'pelepasan.asset.temp.destroy',
                    'method' => 'delete',
                    'url' => '/pelepasan_asset/destroytemp',
                    'controller' => 'AssetManagement\DisposalAssetTempController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'pelepasan.asset.temp.search_asset',
                    'method' => 'post',
                    'url' => '/pelepasan_asset/search_asset',
                    'controller' => 'AssetManagement\DisposalAssetTempController',
                    'action' => 'search_asset',
                ],
            ];
            $createdRoutes = [];
            foreach ($routes as $routeData) {
                $createdRoutes[] = DynamicRoute::create($routeData);
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
}