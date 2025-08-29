<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMenuStockOpnameSeeder extends Seeder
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
                ['name' => 'access_inventory_stock_opname', 'guard_name' => 'web'],
                ['name' => 'inventory_stock_opname_create', 'guard_name' => 'web'],
                ['name' => 'inventory_stock_opname_cancel', 'guard_name' => 'web'],
                ['name' => 'inventory_stock_opname_approve', 'guard_name' => 'web'],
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
                'access_inventory_stock_opname' => Permission::where('name', 'access_inventory_stock_opname')->first()->id ?? null,
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu' => MenuManager::where('menu_id', '60')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '60.99',
                    'name' => 'Stock Opname',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'inventory.stock.opname.index',
                    'parent_menu_id' => $get_header_menu['header_menu'],
                    'icon_menu' => null,
                    'urutan_menu' => 9,
                    'permission_id' => $get_permissions['access_inventory_stock_opname'],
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
                    'name' => 'inventory.stock.opname.index',
                    'method' => 'get',
                    'url' => '/inventory_stock_opname/index',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'index',
                ],
                [
                    'name' => 'inventory.stock.opname.data',
                    'method' => 'get',
                    'url' => '/inventory_stock_opname/datatable',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'inventory.stock.opname.detail_item',
                    'method' => 'get',
                    'url' => '/inventory_stock_opname/datatable_detail',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'detailItem',
                ],
                [
                    'name' => 'inventory.stock.opname.create',
                    'method' => 'get',
                    'url' => '/inventory_stock_opname/create',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'create',
                ],
                [
                    'name' => 'inventory.stock.opname.store',
                    'method' => 'post',
                    'url' => '/inventory_stock_opname/store',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'store',
                ],
                [
                    'name' => 'inventory.stock.opname.show',
                    'method' => 'get',
                    'url' => '/inventory_stock_opname/show/{id}',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'show',
                ],
                [
                    'name' => 'inventory.stock.opname.cancel',
                    'method' => 'post',
                    'url' => '/inventory_stock_opname/cancel',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'cancel',
                ],
                [
                    'name' => 'inventory.stock.opname.approve',
                    'method' => 'post',
                    'url' => '/inventory_stock_opname/approve',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'approve',
                ],
                [
                    'name' => 'inventory.stock.opname.update_item',
                    'method' => 'post',
                    'url' => '/inventory_stock_opname/update_item',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'update_item',
                ],
                [
                    'name' => 'inventory.stock.opname.add_item',
                    'method' => 'post',
                    'url' => '/inventory_stock_opname/add_item',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'add_item',
                ],
                [
                    'name' => 'inventory.stock.opname.delete_item',
                    'method' => 'delete',
                    'url' => '/inventory_stock_opname/delete_item',
                    'controller' => 'InventoryStockOpnameController',
                    'action' => 'delete_item',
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