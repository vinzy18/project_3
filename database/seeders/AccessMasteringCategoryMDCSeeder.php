<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMasteringCategoryMDCSeeder extends Seeder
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
                ['name' => 'can_mastering_mdc_menu', 'guard_name' => 'web'],
                ['name' => 'access_mdc_master_category', 'guard_name' => 'web'],
                ['name' => 'mdc_master_category_create', 'guard_name' => 'web'],
                ['name' => 'mdc_master_category_show', 'guard_name' => 'web'],
                ['name' => 'mdc_master_category_edit', 'guard_name' => 'web'],
                ['name' => 'mdc_master_category_destroy', 'guard_name' => 'web'],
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
                'can_mastering_mdc_menu' => Permission::where('name', 'can_mastering_mdc_menu')->first()->id ?? null,
                'access_mdc_master_category' => Permission::where('name', 'access_mdc_master_category')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menuHeader = [
                'menu_id' => '75',
                'name' => 'MDC Ticket Master',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => 'mdi mdi-clipboard-text-outline',
                'urutan_menu' => 75,
                'permission_id' => $get_permissions['can_mastering_mdc_menu'],
            ];
    
            // Create the menu and get the ID
            $new_menu_header = MenuManager::create($menuHeader);
            $menuHeaderId = $new_menu_header->id;

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '75.01',
                    'name' => 'Category',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'mdc.master.category.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 1,
                    'permission_id' => $get_permissions['access_mdc_master_category'],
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
                    'name' => 'mdc.master.category.index',
                    'method' => 'get',
                    'url' => '/mdc_master_category/index',
                    'controller' => 'MasterCategoryController',
                    'action' => 'index',
                ],
                [
                    'name' => 'mdc.master.category.data',
                    'method' => 'get',
                    'url' => '/mdc_master_category/datatable',
                    'controller' => 'MasterCategoryController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'mdc.master.category.create',
                    'method' => 'get',
                    'url' => '/mdc_master_category/create',
                    'controller' => 'MasterCategoryController',
                    'action' => 'create',
                ],
                [
                    'name' => 'mdc.master.category.store',
                    'method' => 'post',
                    'url' => '/mdc_master_category/store',
                    'controller' => 'MasterCategoryController',
                    'action' => 'store',
                ],
                [
                    'name' => 'mdc.master.category.show',
                    'method' => 'get',
                    'url' => '/mdc_master_category/show/{id}',
                    'controller' => 'MasterCategoryController',
                    'action' => 'show',
                ],
                [
                    'name' => 'mdc.master.category.edit',
                    'method' => 'get',
                    'url' => '/mdc_master_category/edit/{id}',
                    'controller' => 'MasterCategoryController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'mdc.master.category.update',
                    'method' => 'post',
                    'url' => '/mdc_master_category/update/{id}',
                    'controller' => 'MasterCategoryController',
                    'action' => 'update',
                ],
                [
                    'name' => 'mdc.master.category.destroy',
                    'method' => 'delete',
                    'url' => '/mdc_master_category/destroy/{id}',
                    'controller' => 'MasterCategoryController',
                    'action' => 'destroy',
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