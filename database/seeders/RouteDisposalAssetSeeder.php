<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteDisposalAssetSeeder extends Seeder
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
                    'name' => 'pelepasan.asset.create',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/create',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'create',
                ],
                [
                    'name' => 'pelepasan.asset.datatables',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/datatable',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'indexData',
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
