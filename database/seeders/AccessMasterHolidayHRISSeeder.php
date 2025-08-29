<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMasterHolidayHRISSeeder extends Seeder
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
                ['name' => 'access_holidays', 'guard_name' => 'web'],
                ['name' => 'sync_holidays', 'guard_name' => 'web'],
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
                'access_holidays' => Permission::where('name', 'access_holidays')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu' => MenuManager::where('menu_id', '80')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '80.05',
                    'name' => 'Master Holidays',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.holidays.index',
                    'parent_menu_id' => $get_header_menu['header_menu'],
                    'icon_menu' => null,
                    'urutan_menu' => 1,
                    'permission_id' => $get_permissions['access_holidays'],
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
                    'name' => 'master.holidays.index',
                    'method' => 'get',
                    'url' => '/master_holidays/index',
                    'controller' => 'HRIS\MasterHolidaysController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.holidays.data',
                    'method' => 'get',
                    'url' => '/master_holidays/datatable',
                    'controller' => 'HRIS\MasterHolidaysController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.holidays.sync_data',
                    'method' => 'get',
                    'url' => '/master_holidays/sync_data_hris',
                    'controller' => 'HRIS\MasterHolidaysController',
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