<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMasteringCaseMDCSeeder extends Seeder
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
                ['name' => 'access_mdc_master_case', 'guard_name' => 'web'],
                ['name' => 'mdc_master_case_create', 'guard_name' => 'web'],
                ['name' => 'mdc_master_case_show', 'guard_name' => 'web'],
                ['name' => 'mdc_master_case_edit', 'guard_name' => 'web'],
                ['name' => 'mdc_master_case_destroy', 'guard_name' => 'web'],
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
                'access_mdc_master_case' => Permission::where('name', 'access_mdc_master_case')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu' => MenuManager::where('menu_id', '75')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '75.02',
                    'name' => 'Case',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'mdc.master.case.index',
                    'parent_menu_id' => $get_header_menu['header_menu'],
                    'icon_menu' => null,
                    'urutan_menu' => 9,
                    'permission_id' => $get_permissions['access_mdc_master_case'],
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
                    'name' => 'mdc.master.case.index',
                    'method' => 'get',
                    'url' => '/mdc_master_case/index',
                    'controller' => 'MasterCaseController',
                    'action' => 'index',
                ],
                [
                    'name' => 'mdc.master.case.data',
                    'method' => 'get',
                    'url' => '/mdc_master_case/datatable',
                    'controller' => 'MasterCaseController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'mdc.master.case.create',
                    'method' => 'get',
                    'url' => '/mdc_master_case/create',
                    'controller' => 'MasterCaseController',
                    'action' => 'create',
                ],
                [
                    'name' => 'mdc.master.case.store',
                    'method' => 'post',
                    'url' => '/mdc_master_case/store',
                    'controller' => 'MasterCaseController',
                    'action' => 'store',
                ],
                [
                    'name' => 'mdc.master.case.show',
                    'method' => 'get',
                    'url' => '/mdc_master_case/show/{id}',
                    'controller' => 'MasterCaseController',
                    'action' => 'show',
                ],
                [
                    'name' => 'mdc.master.case.edit',
                    'method' => 'get',
                    'url' => '/mdc_master_case/edit/{id}',
                    'controller' => 'MasterCaseController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'mdc.master.case.update',
                    'method' => 'post',
                    'url' => '/mdc_master_case/update/{id}',
                    'controller' => 'MasterCaseController',
                    'action' => 'update',
                ],
                [
                    'name' => 'mdc.master.case.destroy',
                    'method' => 'delete',
                    'url' => '/mdc_master_case/destroy/{id}',
                    'controller' => 'MasterCaseController',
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