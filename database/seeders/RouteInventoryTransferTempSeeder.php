<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteInventoryTransferTempSeeder extends Seeder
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
                    'name' => 'inventory.transfer.temp.search.item',
                    'method' => 'post',
                    'url' => '/inventory_transfer_temp/search_item',
                    'controller' => 'InventoryTransferItemTempController',
                    'action' => 'search_item',
                ],
                [
                    'name' => 'inventory.transfer.temp.data',
                    'method' => 'get',
                    'url' => '/inventory_transfer_temp/datatable',
                    'controller' => 'InventoryTransferItemTempController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'inventory.transfer.temp.store',
                    'method' => 'post',
                    'url' => '/inventory_transfer_temp/store',
                    'controller' => 'InventoryTransferItemTempController',
                    'action' => 'store',
                ],
                [
                    'name' => 'inventory.transfer.temp.update',
                    'method' => 'post',
                    'url' => '/inventory_transfer_temp/update',
                    'controller' => 'InventoryTransferItemTempController',
                    'action' => 'update',
                ],
                [
                    'name' => 'inventory.transfer.temp.destroy',
                    'method' => 'delete',
                    'url' => '/inventory_transfer_temp/destroy',
                    'controller' => 'InventoryTransferItemTempController',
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