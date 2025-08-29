<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use App\Models\MenuManager;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class TicketICTUserSeeder extends Seeder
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
                ['name' => 'access_ticket_ict_user', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_user_create', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_user_show', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_user_edit', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_user_reopen', 'guard_name' => 'web'],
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
                'access_ticket_ict_user' => Permission::where('name', 'access_ticket_ict_user')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_ticket_ict_user' => MenuManager::where('menu_id', '04.01')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menu = [
                [
                    'menu_id' => '04.01.03',
                    'name' => 'ICT Ticket User',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => "ticket.ict.user.index",
                    'parent_menu_id' => $get_header_menu['header_menu_ticket_ict_user'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "3",
                    'permission_id' => $get_permissions['access_ticket_ict_user'],
                ],
            ];

            $createdMenus = [];
            foreach($menu as $menudata){
                $createdMenus[] = MenuManager::create($menudata);
            }

            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'ticket.ict.user.index',
                    'method' => 'get',
                    'url' => '/ticket_ict_user/index',
                    'controller' => 'TicketICTUserController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ticket.ict.user.data',
                    'method' => 'get',
                    'url' => '/ticket_ict_user/datatable',
                    'controller' => 'TicketICTUserController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ticket.ict.user.create',
                    'method' => 'get',
                    'url' => '/ticket_ict_user/create',
                    'controller' => 'TicketICTUserController',
                    'action' => 'create',
                ],
                [
                    'name' => 'ticket.ict.user.store',
                    'method' => 'post',
                    'url' => '/ticket_ict_user/store',
                    'controller' => 'TicketICTUserController',
                    'action' => 'store',
                ],
                [
                    'name' => 'ticket.ict.user.show',
                    'method' => 'get',
                    'url' => '/ticket_ict_user/show/{id}',
                    'controller' => 'TicketICTUserController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ticket.ict.user.update',
                    'method' => 'post',
                    'url' => '/ticket_ict_user/update/{id}',
                    'controller' => 'TicketICTUserController',
                    'action' => 'update',
                ],
                [
                    'name' => 'ticket.ict.user.reopen',
                    'method' => 'post',
                    'url' => '/ticket_ict_user/reopen/{id}',
                    'controller' => 'TicketICTUserController',
                    'action' => 'reopen',
                ],
                [
                    'name' => 'ticket.ict.user.get.subcategory',
                    'method' => 'post',
                    'url' => '/ticket_ict_user/getsubcategory',
                    'controller' => 'TicketICTUserController',
                    'action' => 'getSubcategory',
                ],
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