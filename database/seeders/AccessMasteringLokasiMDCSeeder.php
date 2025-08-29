<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMasteringLokasiMDCSeeder extends Seeder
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
                ['name' => 'access_mdc_master_lokasi', 'guard_name' => 'web'],
                ['name' => 'mdc_master_lokasi_create', 'guard_name' => 'web'],
                ['name' => 'mdc_master_lokasi_show', 'guard_name' => 'web'],
                ['name' => 'mdc_master_lokasi_edit', 'guard_name' => 'web'],
                ['name' => 'mdc_master_lokasi_destroy', 'guard_name' => 'web'],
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
                'access_mdc_master_lokasi' => Permission::where('name', 'access_mdc_master_lokasi')->first()->id ?? null,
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
                    'menu_id' => '75.09',
                    'name' => 'Location',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'mdc.master.location.index',
                    'parent_menu_id' => $get_header_menu['header_menu'],
                    'icon_menu' => null,
                    'urutan_menu' => 9,
                    'permission_id' => $get_permissions['access_mdc_master_lokasi'],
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
                    'name' => 'mdc.master.location.index',
                    'method' => 'get',
                    'url' => '/mdc_master_location/index',
                    'controller' => 'MasterLokasiController',
                    'action' => 'index',
                ],
                [
                    'name' => 'mdc.master.location.data',
                    'method' => 'get',
                    'url' => '/mdc_master_location/datatable',
                    'controller' => 'MasterLokasiController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'mdc.master.location.create',
                    'method' => 'get',
                    'url' => '/mdc_master_location/create',
                    'controller' => 'MasterLokasiController',
                    'action' => 'create',
                ],
                [
                    'name' => 'mdc.master.location.store',
                    'method' => 'post',
                    'url' => '/mdc_master_location/store',
                    'controller' => 'MasterLokasiController',
                    'action' => 'store',
                ],
                [
                    'name' => 'mdc.master.location.show',
                    'method' => 'get',
                    'url' => '/mdc_master_location/show/{id}',
                    'controller' => 'MasterLokasiController',
                    'action' => 'show',
                ],
                [
                    'name' => 'mdc.master.location.edit',
                    'method' => 'get',
                    'url' => '/mdc_master_location/edit/{id}',
                    'controller' => 'MasterLokasiController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'mdc.master.location.update',
                    'method' => 'post',
                    'url' => '/mdc_master_location/update/{id}',
                    'controller' => 'MasterLokasiController',
                    'action' => 'update',
                ],
                [
                    'name' => 'mdc.master.location.destroy',
                    'method' => 'delete',
                    'url' => '/mdc_master_location/destroy/{id}',
                    'controller' => 'MasterLokasiController',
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