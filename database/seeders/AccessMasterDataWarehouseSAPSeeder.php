<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;


class AccessMasterDataWarehouseSAPSeeder extends Seeder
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
                ['name' => 'access_sap_warehouse', 'guard_name' => 'web'],
                ['name' => 'sync_sap_warehouse', 'guard_name' => 'web'],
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

            // Create Menus
            $get_permissions = [
                'access_sap_warehouse' => Permission::where('name', 'access_sap_warehouse')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            // Header Menu
            $get_header_menu = [
                'header_menu' => MenuManager::where('menu_id', '79')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '79.05',
                    'name' => 'Warehouse SAP',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'sap.warehouse.index',
                    'parent_menu_id' => $get_header_menu['header_menu'],
                    'icon_menu' => null,
                    'urutan_menu' => 3,
                    'permission_id' => $get_permissions['access_sap_warehouse'],
                ],
            ];

            $createdMenus = [];
            foreach ($menus as $menuData) {
                $createdMenus[] = MenuManager::create($menuData);
            }

            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'sap.warehouse.index',
                    'method' => 'get',
                    'url' => '/sap_warehouse/index',
                    'controller' => 'SAP\WarehouseController',
                    'action' => 'index',
                ],
                [
                    'name' => 'sap.warehouse.data',
                    'method' => 'get',
                    'url' => '/sap_warehouse/datatable',
                    'controller' => 'SAP\WarehouseController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'sap.warehouse.sync_data',
                    'method' => 'get',
                    'url' => '/sap_warehouse/sync_data',
                    'controller' => 'SAP\WarehouseController',
                    'action' => 'syncData',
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