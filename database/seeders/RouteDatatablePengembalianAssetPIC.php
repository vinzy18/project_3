<?php

namespace Database\Seeders;

use App\Models\DynamicRoute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RouteDatatablePengembalianAssetPIC extends Seeder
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
                    'name' => 'pengembalian.asset.ict.pic.data',
                    'method' => 'get',
                    'url' => '/pengembalian_asset_ict/pic/datatable',
                    'controller' => 'AssetManagement\PengembalianAssetICTController',
                    'action' => 'indexPicData',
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
