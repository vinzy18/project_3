<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use App\Models\MenuManager;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class TicketICTManagerSeeder extends Seeder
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
                ['name' => 'access_ticket_ict_manager', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_manager_show', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_manager_show_modal', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_manager_assign', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_manager_reject', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_manager_reject_modal', 'guard_name' => 'web'],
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
                'access_ticket_ict_manager' => Permission::where('name', 'access_ticket_ict_manager')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_ticket_ict_manager' => MenuManager::where('menu_id', '04.01')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menu = [
                [
                    'menu_id' => '04.01.01',
                    'name' => 'ICT Ticket Manager',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => "ticket.ict.manager.index",
                    'parent_menu_id' => $get_header_menu['header_menu_ticket_ict_manager'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "1",
                    'permission_id' => $get_permissions['access_ticket_ict_manager'],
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
                    'name' => 'ticket.ict.manager.index',
                    'method' => 'get',
                    'url' => '/ticket_ict_manager/index',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ticket.ict.manager.data',
                    'method' => 'get',
                    'url' => '/ticket_ict_manager/datatable',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ticket.ict.manager.show',
                    'method' => 'get',
                    'url' => '/ticket_ict_manager/show/{id}',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ticket.ict.manager.show.modal',
                    'method' => 'get',
                    'url' => '/ticket_ict_manager/showmodal/{id}',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'show_modal',
                ],
                [
                    'name' => 'ticket.ict.manager.assign',
                    'method' => 'post',
                    'url' => '/ticket_ict_manager/assign/{id}',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'assign',
                ],
                [
                    'name' => 'ticket.ict.manager.transfer',
                    'method' => 'post',
                    'url' => '/ticket_ict_manager/transfer/{id}',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'transfer_approve',
                ],
                [
                    'name' => 'ticket.ict.manager.reject',
                    'method' => 'post',
                    'url' => '/ticket_ict_manager/reject/{id}',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'reject',
                ],
                [
                    'name' => 'ticket.ict.manager.reject.modal',
                    'method' => 'get',
                    'url' => '/ticket_ict_manager/rejectmodal/{id}',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'reject_modal',
                ],
                [
                    'name' => 'ticket.ict.manager.reassign',
                    'method' => 'post',
                    'url' => '/ticket_ict_manager/reassign/{id}',
                    'controller' => 'TicketICTManagerController',
                    'action' => 'reassign',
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