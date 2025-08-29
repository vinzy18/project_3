<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMenuMasterItemICTSeeder extends Seeder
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
                ['name' => 'can_inventory_ict_menu', 'guard_name' => 'web'],
                ['name' => 'access_master_item_ict', 'guard_name' => 'web'],
                ['name' => 'master_item_ict_create', 'guard_name' => 'web'],
                ['name' => 'master_item_ict_update', 'guard_name' => 'web'],
                ['name' => 'master_item_ict_destroy', 'guard_name' => 'web'],
                ['name' => 'access_inventory_transfer_ict', 'guard_name' => 'web'],
                ['name' => 'access_inventory_transfer_penerimaan_ict', 'guard_name' => 'web'],
                ['name' => 'inventory_transfer_penerimaan_ict_create', 'guard_name' => 'web'],
                ['name' => 'inventory_transfer_penerimaan_ict_cancel', 'guard_name' => 'web'],
                ['name' => 'access_inventory_transfer_pengeluaran_ict', 'guard_name' => 'web'],
                ['name' => 'inventory_transfer_pengeluaran_ict_create', 'guard_name' => 'web'],
                ['name' => 'inventory_transfer_pengeluaran_ict_cancel', 'guard_name' => 'web'],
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
                'can_inventory_ict_menu' => Permission::where('name', 'can_inventory_ict_menu')->first()->id ?? null,
                'access_master_item_ict' => Permission::where('name', 'access_master_item_ict')->first()->id ?? null,
                'access_inventory_transfer_ict' => Permission::where('name', 'access_inventory_transfer_ict')->first()->id ?? null,
                'access_inventory_transfer_penerimaan_ict' => Permission::where('name', 'access_inventory_transfer_penerimaan_ict')->first()->id ?? null,
                'access_inventory_transfer_pengeluaran_ict' => Permission::where('name', 'access_inventory_transfer_pengeluaran_ict')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menuHeader = [
                'menu_id' => '60',
                'name' => 'Inventory',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => 'mdi mdi-database-check',
                'urutan_menu' => 1,
                'permission_id' => $get_permissions['can_inventory_ict_menu'],
            ];
    
            // Create the menu and get the ID
            $new_menu_header = MenuManager::create($menuHeader);
            $menuHeaderId = $new_menu_header->id;

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '60.02',
                    'name' => 'Item Master',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'ict.item.master.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 1,
                    'permission_id' => $get_permissions['access_master_item_ict'],
                ],
                [
                    'menu_id' => '60.10',
                    'name' => 'Inventory Transfer',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => null,
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 2,
                    'permission_id' => $get_permissions['access_inventory_transfer_ict'],
                ],
            ];

            $createdMenus = [];
            foreach ($menus as $menuData) {
                $createdMenus[] = MenuManager::create($menuData);
            }

            // Sub Menu 2
            $get_sub_menu_1 = [
                'sub_menu_1' => MenuManager::where('menu_id', '60.10')->first()->id ?? null,
            ];
            $maxId_menu2 = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu2))");
            $menus_2 = [
                [
                    'menu_id' => '60.10.01',
                    'name' => 'Receiving Items',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => 'ict.transfer.penerimaan.index',
                    'parent_menu_id' => $get_sub_menu_1['sub_menu_1'],
                    'icon_menu' => null,
                    'urutan_menu' => 3,
                    'permission_id' => $get_permissions['access_inventory_transfer_penerimaan_ict'],
                ],
                [
                    'menu_id' => '60.10.02',
                    'name' => 'Releasing Items',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => 'ict.transfer.pengeluaran.index',
                    'parent_menu_id' => $get_sub_menu_1['sub_menu_1'],
                    'icon_menu' => null,
                    'urutan_menu' => 4,
                    'permission_id' => $get_permissions['access_inventory_transfer_pengeluaran_ict'],
                ],
            ];

            $createdMenus2 = [];
            foreach ($menus_2 as $menuData2) {
                $createdMenus2[] = MenuManager::create($menuData2);
            }

            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'ict.item.master.index',
                    'method' => 'get',
                    'url' => '/master_item_ict/index',
                    'controller' => 'ICT\MasterItemICTController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ict.item.master.data',
                    'method' => 'get',
                    'url' => '/master_item_ict/datatable',
                    'controller' => 'ICT\MasterItemICTController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.item.master.store',
                    'method' => 'post',
                    'url' => '/master_item_ict/store',
                    'controller' => 'ICT\MasterItemICTController',
                    'action' => 'store',
                ],
                [
                    'name' => 'ict.item.master.update',
                    'method' => 'post',
                    'url' => '/master_item_ict/update/{id}',
                    'controller' => 'ICT\MasterItemICTController',
                    'action' => 'update',
                ],
                [
                    'name' => 'ict.item.master.destroy',
                    'method' => 'delete',
                    'url' => '/master_item_ict/destroy/{id}',
                    'controller' => 'ICT\MasterItemICTController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'ict.item.master.kartu.stock',
                    'method' => 'post',
                    'url' => '/master_item_ict/kartu_stock',
                    'controller' => 'ICT\MasterItemICTController',
                    'action' => 'kartu_stock',
                ],

                // Inventory Transfer Route
                [
                    'name' => 'ict.transfer.penerimaan.index',
                    'method' => 'get',
                    'url' => '/inventory_transfer_penerimaan_ict/index',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.index',
                    'method' => 'get',
                    'url' => '/inventory_transfer_pengeluaran_ict/index',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'index',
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