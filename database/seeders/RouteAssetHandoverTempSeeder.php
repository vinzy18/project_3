<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteAssetHandoverTempSeeder extends Seeder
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
                    'name' => 'penyerahan.asset.ict.temp.data',
                    'method' => 'get',
                    'url' => '/penyerahan_asset_ict_temp/datatable',
                    'controller' => 'AssetHandoverTempController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'penyerahan.asset.ict.temp.store',
                    'method' => 'post',
                    'url' => '/penyerahan_asset_ict_temp/store',
                    'controller' => 'AssetHandoverTempController',
                    'action' => 'store',
                ],
                [
                    'name' => 'penyerahan.asset.ict.temp.update',
                    'method' => 'post',
                    'url' => '/penyerahan_asset_ict_temp/update',
                    'controller' => 'AssetHandoverTempController',
                    'action' => 'update',
                ],
                [
                    'name' => 'penyerahan.asset.ict.temp.destroy',
                    'method' => 'delete',
                    'url' => '/penyerahan_asset_ict_temp/destroy',
                    'controller' => 'AssetHandoverTempController',
                    'action' => 'destroy',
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
