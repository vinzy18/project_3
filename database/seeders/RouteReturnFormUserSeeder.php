<?php

namespace Database\Seeders;

use App\Models\DynamicRoute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RouteReturnFormUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Routes
        $maxId_route = DynamicRoute::max('id');
        DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

        $routes = [
            [
                'name' => 'pengembalian.asset.ict.return_form',
                'method' => 'post',
                'url' => '/pengembalian_asset_ict/return_form',
                'controller' => 'AssetManagement\PengembalianAssetICTController',
                'action' => 'return_form',
            ],
        ];
        $createdRoutes = [];
        foreach ($routes as $routeData) {
            $createdRoutes[] = DynamicRoute::create($routeData);
        }
    }
}
