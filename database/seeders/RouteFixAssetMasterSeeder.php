<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteFixAssetMasterSeeder extends Seeder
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
                    'name' => 'master.assets.send_data_to_sap',
                    'method' => 'post',
                    'url' => '/master_assets/send_data_to_sap',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'sendDataToSAP',
                ],
                [
                    'name' => 'master.assets.find_lan_sweeper',
                    'method' => 'post',
                    'url' => '/master_assets/find_lan_sweeper',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'findLANSweeper',
                ],
                [
                    'name' => 'master.assets.acc_data',
                    'method' => 'get',
                    'url' => '/master_assets/acc_datatable',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'accData',
                ],
                [
                    'name' => 'master.assets.update_acc',
                    'method' => 'post',
                    'url' => '/master_assets/update_acc',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'updateAcc',
                ],
                [
                    'name' => 'master.assets.add_acc',
                    'method' => 'post',
                    'url' => '/master_assets/add_acc',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'addAcc',
                ],
                [
                    'name' => 'master.assets.remove_acc',
                    'method' => 'delete',
                    'url' => '/master_assets/remove_acc',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'removeAcc',
                ],
                [
                    'name' => 'master.assets.add_to_stock',
                    'method' => 'post',
                    'url' => '/master_assets/add_to_stock',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'AddToStock',
                ],
                [
                    'name' => 'ict.item.master.view_assets',
                    'method' => 'post',
                    'url' => '/master_item_ict/view_assets',
                    'controller' => 'ICT\MasterItemICTController',
                    'action' => 'viewAssets',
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