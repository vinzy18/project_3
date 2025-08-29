<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteSAPItemStockOpname extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Add Permission
            $maxId = Permission::max('id');
            DB::statement("SELECT setval('permissions_id_seq', ($maxId))");

            $permissions = [
                ['name' => 'export_excel_so', 'guard_name' => 'web'],
            ];

            $createdPermissions = [];
            foreach ($permissions as $permissionData) {
                $createdPermissions[] = Permission::create($permissionData);
            }

            // Find the role (e.g., "super admin")
            $role = Role::where('name', 'Super Admin')->first();

            // Attach the permissions to the role
            if ($role) {
                $role->givePermissionTo(Permission::whereIn('name', array_column($permissions, 'name'))->get());
            }

            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'inventory.stock.opname.search_item_sap',
                    'method' => 'post',
                    'url' => '/inventory_stock_opname/search_item_sap',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'search_item_sap',
                ],
                [
                    'name' => 'inventory.stock.opname.submit_item_sap',
                    'method' => 'post',
                    'url' => '/inventory_stock_opname/submit_item_sap',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'submit_item_sap',
                ],
                [
                    'name' => 'inventory.stock.opname.export_opname',
                    'method' => 'post',
                    'url' => '/inventory_stock_opname/export_opname',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'export_opname',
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