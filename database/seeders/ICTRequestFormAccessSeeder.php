<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use App\Models\MenuManager;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class ICTRequestFormAccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try{
            $maxId = Permission::max('id');
            DB::statement("SELECT setval('permissions_id_seq', ($maxId))");

            $permissions = [
                ['name' => 'access_ict_requestform', 'guard_name' => 'web'],
            ];

            $createdPermissions = [];
            foreach ($permissions as $permissionsdata) {
                $createdPermissions[] = Permission::create($permissionsdata);
            }

            // Find the role (e.g., "super admin")
            $role = Role::where('name', 'Super Admin')->first();

            // Attach the permissions to the role
            if ($role) {
                $role->givePermissionTo(Permission::whereIn('name', array_column($permissions, 'name'))->get());
            }

            // Create Menus
            $get_permissions = [
                'access_ict_requestform' => Permission::where('name', 'access_ict_requestform')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_ict_requestform' => MenuManager::where('menu_id', '04')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menu = [
                [
                    'menu_id' => '04.02',
                    'name' => 'ICT Request Form',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => NULL,
                    'parent_menu_id' => $get_header_menu['header_menu_ict_requestform'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "2",
                    'permission_id' => $get_permissions['access_ict_requestform'],
                ],
            ];

            $createdMenus = [];
            foreach($menu as $menudata){
                $createdMenus[] = MenuManager::create($menudata);
            }

            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");
        }catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}
