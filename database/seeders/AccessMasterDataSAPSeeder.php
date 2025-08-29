<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMasterDataSAPSeeder extends Seeder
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
                ['name' => 'can_sap_master_data_menu', 'guard_name' => 'web'],
                ['name' => 'access_sap_item_product', 'guard_name' => 'web'],
                ['name' => 'sync_sap_item_product', 'guard_name' => 'web'],
                ['name' => 'access_sap_bussiness_partner', 'guard_name' => 'web'],
                ['name' => 'sync_sap_bussiness_partner', 'guard_name' => 'web'],
                ['name' => 'access_sap_project_code', 'guard_name' => 'web'],
                ['name' => 'sync_sap_project_code', 'guard_name' => 'web'],
                ['name' => 'access_sap_item_group', 'guard_name' => 'web'],
                ['name' => 'sync_sap_item_group', 'guard_name' => 'web'],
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
                'can_sap_master_data_menu' => Permission::where('name', 'can_sap_master_data_menu')->first()->id ?? null,
                'access_sap_item_product' => Permission::where('name', 'access_sap_item_product')->first()->id ?? null,
                'access_sap_bussiness_partner' => Permission::where('name', 'access_sap_bussiness_partner')->first()->id ?? null,
                'access_sap_project_code' => Permission::where('name', 'access_sap_project_code')->first()->id ?? null,
                'access_sap_item_group' => Permission::where('name', 'access_sap_item_group')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menuHeader = [
                'menu_id' => '79',
                'name' => 'SAP Master Data',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => 'mdi mdi-apps',
                'urutan_menu' => 79,
                'permission_id' => $get_permissions['can_sap_master_data_menu'],
            ];
    
            // Create the menu and get the ID
            $new_menu_header = MenuManager::create($menuHeader);
            $menuHeaderId = $new_menu_header->id;

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '79.01',
                    'name' => 'Item Product SAP',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'sap.item.product.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 1,
                    'permission_id' => $get_permissions['access_sap_item_product'],
                ],
                [
                    'menu_id' => '79.02',
                    'name' => 'Bussiness Partner SAP',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'sap.bussiness.partner.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 2,
                    'permission_id' => $get_permissions['access_sap_bussiness_partner'],
                ],
                [
                    'menu_id' => '79.03',
                    'name' => 'Project Code SAP',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'sap.project.code.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 3,
                    'permission_id' => $get_permissions['access_sap_project_code'],
                ],
                [
                    'menu_id' => '79.04',
                    'name' => 'Item Group Department SAP',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'sap.item.group.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 4,
                    'permission_id' => $get_permissions['access_sap_item_group'],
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
                    'name' => 'sap.item.product.index',
                    'method' => 'get',
                    'url' => '/sap_item_product/index',
                    'controller' => 'SAP\ItemProductController',
                    'action' => 'index',
                ],
                [
                    'name' => 'sap.item.product.data',
                    'method' => 'get',
                    'url' => '/sap_item_product/datatable',
                    'controller' => 'SAP\ItemProductController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'sap.item.product.sync_data',
                    'method' => 'get',
                    'url' => '/sap_item_product/sync_data',
                    'controller' => 'SAP\ItemProductController',
                    'action' => 'syncData',
                ],
                [
                    'name' => 'sap.bussiness.partner.index',
                    'method' => 'get',
                    'url' => '/sap_bussiness_partner/index',
                    'controller' => 'SAP\BussinessPartnerController',
                    'action' => 'index',
                ],
                [
                    'name' => 'sap.bussiness.partner.data',
                    'method' => 'get',
                    'url' => '/sap_bussiness_partner/datatable',
                    'controller' => 'SAP\BussinessPartnerController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'sap.bussiness.partner.sync_data',
                    'method' => 'get',
                    'url' => '/sap_bussiness_partner/sync_data',
                    'controller' => 'SAP\BussinessPartnerController',
                    'action' => 'syncData',
                ],
                [
                    'name' => 'sap.project.code.index',
                    'method' => 'get',
                    'url' => '/sap_project_code/index',
                    'controller' => 'SAP\ProjectCodeController',
                    'action' => 'index',
                ],
                [
                    'name' => 'sap.project.code.data',
                    'method' => 'get',
                    'url' => '/sap_project_code/datatable',
                    'controller' => 'SAP\ProjectCodeController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'sap.project.code.sync_data',
                    'method' => 'get',
                    'url' => '/sap_project_code/sync_data',
                    'controller' => 'SAP\ProjectCodeController',
                    'action' => 'syncData',
                ],
                [
                    'name' => 'sap.item.group.index',
                    'method' => 'get',
                    'url' => '/sap_item_group/index',
                    'controller' => 'SAP\ItemGroupDepartmentController',
                    'action' => 'index',
                ],
                [
                    'name' => 'sap.item.group.data',
                    'method' => 'get',
                    'url' => '/sap_item_group/datatable',
                    'controller' => 'SAP\ItemGroupDepartmentController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'sap.item.group.sync_data',
                    'method' => 'get',
                    'url' => '/sap_item_group/sync_data',
                    'controller' => 'SAP\ItemGroupDepartmentController',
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