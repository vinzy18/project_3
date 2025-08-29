<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class HocDashboardSeeder extends Seeder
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
                ['name' => 'access_hoc_dashboard_user', 'guard_name' => 'web'],
                ['name' => 'access_hoc_dashboard_manager', 'guard_name' => 'web'],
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
                'access_hoc_dashboard_manager' => Permission::where('name', 'access_hoc_dashboard_manager')->first()->id ?? null,
                'access_hoc_dashboard_user' => Permission::where('name', 'access_hoc_dashboard_user')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_manager_hoc' => MenuManager::where('menu_id', '01')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '01.03',
                    'name' => 'HOC Manager Dashboard',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'hoc.dashboard.manager.index',
                    'parent_menu_id' => $get_header_menu['header_menu_manager_hoc'],
                    'icon_menu' => null,
                    'urutan_menu' => null,
                    'permission_id' => $get_permissions['access_hoc_dashboard_manager'],
                ],
                [
                    'menu_id' => '01.04',
                    'name' => 'HOC Dashboard',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'hoc.dashboard.user.index',
                    'parent_menu_id' => $get_header_menu['header_menu_manager_hoc'],
                    'icon_menu' => null,
                    'urutan_menu' => null,
                    'permission_id' => $get_permissions['access_hoc_dashboard_user'],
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
                    'name' => 'hoc.dashboard.manager.index',
                    'method' => 'get',
                    'url' => '/hoc_dashboard_manager/index',
                    'controller' => 'HocDashboardController',
                    'action' => 'indexManager',
                ],
                [
                    'name' => 'hoc.dashboard.user.index',
                    'method' => 'get',
                    'url' => '/hoc_dashboard_user/index',
                    'controller' => 'HocDashboardController',
                    'action' => 'indexUser',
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
