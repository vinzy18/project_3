<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;


class MenuHocKaryawanSeeder extends Seeder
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
                ['name' => 'access_hoc_karyawan', 'guard_name' => 'web'],
                ['name' => 'hoc_karyawan_show', 'guard_name' => 'web'],
                ['name' => 'hoc_karyawan_edit', 'guard_name' => 'web'],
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
                'access_hoc_karyawan' => Permission::where('name', 'access_hoc_karyawan')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Create the menu and get the ID
            // $menu_header = MenuManager::where("id", 100)->get();
            // $menuHeaderId = $menu_header->id;

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '02.03',
                    'name' => 'HOC Employee',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'hoc.karyawan.index',
                    'parent_menu_id' => 100,
                    'icon_menu' => null,
                    'urutan_menu' => 3,
                    'permission_id' => $get_permissions['access_hoc_karyawan'],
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
                    'name' => 'hoc.karyawan.index',
                    'method' => 'get',
                    'url' => '/hoc/karyawan/index',
                    'controller' => 'HocController',
                    'action' => 'karyawanIndex',
                ],
                [
                    'name' => 'hoc.karyawan.data',
                    'method' => 'get',
                    'url' => '/hoc/karyawan/datatable',
                    'controller' => 'HocController',
                    'action' => 'karyawanIndexData',
                ],
                [
                    'name' => 'hoc.karyawan.show',
                    'method' => 'get',
                    'url' => '/hoc/karyawan/show/{id}',
                    'controller' => 'HocController',
                    'action' => 'karyawanShow',
                ],
                [
                    'name' => 'hoc.karyawan.edit',
                    'method' => 'get',
                    'url' => '/hoc/karyawan/edit/{id}',
                    'controller' => 'HocController',
                    'action' => 'karyawanEdit',
                ],
                [
                    'name' => 'hoc.karyawan.update',
                    'method' => 'post',
                    'url' => '/hoc/karyawan/update/{id}',
                    'controller' => 'HocController',
                    'action' => 'karyawanUpdate',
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
