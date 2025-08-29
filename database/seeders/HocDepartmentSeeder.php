<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class HocDepartmentSeeder extends Seeder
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
                ['name' => 'access_hoc_department', 'guard_name' => 'web'],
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
                'access_hoc_department' => Permission::where('name', 'access_hoc_department')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_qhse' => MenuManager::where('menu_id', '02')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '02.04',
                    'name' => 'Monitoring HOC Department',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'hoc.department.index',
                    'parent_menu_id' => $get_header_menu['header_menu_qhse'],
                    'icon_menu' => null,
                    'urutan_menu' => null,
                    'permission_id' => $get_permissions['access_hoc_department'],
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
                    'name' => 'hoc.department.index',
                    'method' => 'get',
                    'url' => '/hoc_department/index',
                    'controller' => 'HocController',
                    'action' => 'departmentIndex',
                ],
                [
                    'name' => 'hoc.department.data',
                    'method' => 'get',
                    'url' => '/hoc_department/datatable',
                    'controller' => 'HocController',
                    'action' => 'departmentIndexData',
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
