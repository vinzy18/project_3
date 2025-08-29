<?php

namespace Database\Seeders;

use App\Models\DynamicRoute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccessHandoverAssetICTSeeder extends Seeder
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
                'name' => 'penyerahan.asset.ict.search.asset',
                'method' => 'post',
                'url' => '/penyerahan_asset_ict/search_asset',
                'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                'action' => 'search_asset',
             ],
         ];
         $createdRoutes = [];
         foreach ($routes as $routeData) {
             $createdRoutes[] = DynamicRoute::create($routeData);
         }
    }
}
