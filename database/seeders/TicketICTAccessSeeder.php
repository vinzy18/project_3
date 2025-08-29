<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use App\Models\MenuManager;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class TicketICTAccessSeeder extends Seeder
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
                ['name' => 'access_ticket_ict', 'guard_name' => 'web'],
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
                'access_ticket_ict' => Permission::where('name', 'access_ticket_ict')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menu = [
                [
                    'menu_id' => '04',
                    'name' => 'ICT Menu',
                    'tipe_menu' => 'HEAD',
                    'link_menu' => NULL,
                    'parent_menu_id' => NULL,
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "3",
                    'permission_id' => $get_permissions['access_ticket_ict'],
                ],
            ];

            $createdMenus = [];
            foreach($menu as $menudata){
                $createdMenus[] = MenuManager::create($menudata);
            }

            // Header Menu
            $get_header_menu = [
                'header_menu_ticket_ict' => MenuManager::where('menu_id', '04')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $menuticket = [
                [
                    'menu_id' => '04.01',
                    'name' => 'ICT Ticket',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => NULL,
                    'parent_menu_id' => $get_header_menu['header_menu_ticket_ict'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "1",
                    'permission_id' => $get_permissions['access_ticket_ict'],
                ],
            ];

            $createdMenuTicket = [];
            foreach($menuticket as $menuticketdata){
                $createdMenuTicket[] = MenuManager::create($menuticketdata);
            }

            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
            ];

            $createdRoutes = [];
            foreach($routes as $routedata){
                $createdRoutes[] = DynamicRoute::create($routedata);
            }
        }catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}