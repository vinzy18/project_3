<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMenuDashboardMDCSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Add Permission
        try {
            // Add Permission
            $maxId = Permission::max('id');
            DB::statement("SELECT setval('permissions_id_seq', ($maxId))");

            $permissions = [
                ['name' => 'access_mdc_dashboard_technician', 'guard_name' => 'web'],
                ['name' => 'access_mdc_dashboard_manager', 'guard_name' => 'web'],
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
                'access_mdc_dashboard_manager' => Permission::where('name', 'access_mdc_dashboard_manager')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_manager_mdc' => MenuManager::where('menu_id', '01')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '01.02',
                    'name' => 'Manager Dashboard',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'mdc.dashboard.manager.index',
                    'parent_menu_id' => $get_header_menu['header_menu_manager_mdc'],
                    'icon_menu' => null,
                    'urutan_menu' => null,
                    'permission_id' => $get_permissions['access_mdc_dashboard_manager'],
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
                    'name' => 'mdc.dashboard.manager.index',
                    'method' => 'get',
                    'url' => '/mdc_dashboard_manager/index',
                    'controller' => 'DashboardManager',
                    'action' => 'index',
                ],
                [
                    'name' => 'mdc.dashboard.manager.filter',
                    'method' => 'post',
                    'url' => '/mdc_dashboard_manager/filter_data',
                    'controller' => 'DashboardManager',
                    'action' => 'filterData',
                ],
                [
                    'name' => 'mdc.dashboard.technician.filter',
                    'method' => 'post',
                    'url' => '/mdc_dashboard_technician/filter_data',
                    'controller' => 'HomeController',
                    'action' => 'filterData',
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