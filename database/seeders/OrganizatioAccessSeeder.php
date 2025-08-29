<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class OrganizatioAccessSeeder extends Seeder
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
                ['name' => 'can_organization_menu', 'guard_name' => 'web'],
                ['name' => 'access_work_location', 'guard_name' => 'web'],
                ['name' => 'sync_work_location', 'guard_name' => 'web'],
                ['name' => 'access_division', 'guard_name' => 'web'],
                ['name' => 'sync_division', 'guard_name' => 'web'],
                ['name' => 'access_department', 'guard_name' => 'web'],
                ['name' => 'sync_department', 'guard_name' => 'web'],
                ['name' => 'access_employee', 'guard_name' => 'web'],
                ['name' => 'sync_employee', 'guard_name' => 'web'],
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
                'can_organization_menu' => Permission::where('name', 'can_organization_menu')->first()->id ?? null,
                'access_work_location' => Permission::where('name', 'access_work_location')->first()->id ?? null,
                'access_division' => Permission::where('name', 'access_division')->first()->id ?? null,
                'access_department' => Permission::where('name', 'access_department')->first()->id ?? null,
                'access_employee' => Permission::where('name', 'access_employee')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menuHeader = [
                'menu_id' => '80',
                'name' => 'Organization',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => 'mdi mdi-office-building-outline',
                'urutan_menu' => 80,
                'permission_id' => $get_permissions['can_organization_menu'],
            ];
    
            // Create the menu and get the ID
            $new_menu_header = MenuManager::create($menuHeader);
            $menuHeaderId = $new_menu_header->id;

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '80.01',
                    'name' => 'Work Locations',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.work.location.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 1,
                    'permission_id' => $get_permissions['access_work_location'],
                ],
                [
                    'menu_id' => '80.02',
                    'name' => 'Divisions',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.division.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 2,
                    'permission_id' => $get_permissions['access_division'],
                ],
                [
                    'menu_id' => '80.03',
                    'name' => 'Departments',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.department.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 3,
                    'permission_id' => $get_permissions['access_department'],
                ],
                [
                    'menu_id' => '80.04',
                    'name' => 'Employees',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.employee.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 4,
                    'permission_id' => $get_permissions['access_employee'],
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
                    'name' => 'master.work.location.index',
                    'method' => 'get',
                    'url' => '/master_work_location/index',
                    'controller' => 'HRIS\MasterWorkLocationController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.work.location.data',
                    'method' => 'get',
                    'url' => '/master_work_location/datatable',
                    'controller' => 'HRIS\MasterWorkLocationController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.work.location.sync_data',
                    'method' => 'get',
                    'url' => '/master_work_location/sync_data_hris',
                    'controller' => 'HRIS\MasterWorkLocationController',
                    'action' => 'syncDataHris',
                ],
                [
                    'name' => 'master.division.index',
                    'method' => 'get',
                    'url' => '/master_division/index',
                    'controller' => 'HRIS\MasterDivisionController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.division.data',
                    'method' => 'get',
                    'url' => '/master_division/datatable',
                    'controller' => 'HRIS\MasterDivisionController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.division.sync_data',
                    'method' => 'get',
                    'url' => '/master_division/sync_data_hris',
                    'controller' => 'HRIS\MasterDivisionController',
                    'action' => 'syncDataHris',
                ],
                [
                    'name' => 'master.department.index',
                    'method' => 'get',
                    'url' => '/master_department/index',
                    'controller' => 'HRIS\MasterDepartmentController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.department.data',
                    'method' => 'get',
                    'url' => '/master_department/datatable',
                    'controller' => 'HRIS\MasterDepartmentController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.department.sync_data',
                    'method' => 'get',
                    'url' => '/master_department/sync_data_hris',
                    'controller' => 'HRIS\MasterDepartmentController',
                    'action' => 'syncDataHris',
                ],
                [
                    'name' => 'master.employee.index',
                    'method' => 'get',
                    'url' => '/master_employee/index',
                    'controller' => 'HRIS\MasterEmployeeController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.employee.data',
                    'method' => 'get',
                    'url' => '/master_employee/datatable',
                    'controller' => 'HRIS\MasterEmployeeController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.employee.sync_data',
                    'method' => 'get',
                    'url' => '/master_employee/sync_data_hris',
                    'controller' => 'HRIS\MasterEmployeeController',
                    'action' => 'syncDataHris',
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