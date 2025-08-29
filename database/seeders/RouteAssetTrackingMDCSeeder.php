<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteAssetTrackingMDCSeeder extends Seeder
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
                    'name' => 'master.assets.tracking_mdc_data',
                    'method' => 'get',
                    'url' => '/master_assets/tracking_mdc_datatable',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'trackingMDCData',
                ],
                [
                    'name' => 'master.assets.search_itr_sap',
                    'method' => 'post',
                    'url' => '/master_assets/search_itr_sap',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'searchITRSAP',
                ],
                [
                    'name' => 'master.assets.remove_tracking_mdc',
                    'method' => 'delete',
                    'url' => '/master_assets/remove_tracking_mdc',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'removeTrackingMDC',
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