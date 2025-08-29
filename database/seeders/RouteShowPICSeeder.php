<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteShowPICSeeder extends Seeder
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
                    'name' => 'penyerahan.asset.ict.pic.show',
                    'method' => 'get',
                    'url' => '/penyerahan_asset_ict/pic/show/{id}',
                    'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                    'action' => 'showPic',
                ],
                [
                    'name' => 'pengembalian.asset.ict.pic.show',
                    'method' => 'get',
                    'url' => '/pengembalian_asset_ict/pic/show/{id}',
                    'controller' => 'AssetManagement\PengembalianAssetICTController',
                    'action' => 'showPic',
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
