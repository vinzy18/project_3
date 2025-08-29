<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use App\Models\MenuManager;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class TicketICTEmployeeSeeder extends Seeder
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
                ['name' => 'access_ticket_ict_employee', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_employee_show', 'guard_name' => 'web'],
                ['name' => 'ticket_ict_employee_proses', 'guard_name' => 'web'],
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
                'access_ticket_ict_employee' => Permission::where('name', 'access_ticket_ict_employee')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_ticket_ict_employee' => MenuManager::where('menu_id', '04.01')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menu = [
                [
                    'menu_id' => '04.01.02',
                    'name' => 'ICT Ticket Employee',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => "ticket.ict.employee.index",
                    'parent_menu_id' => $get_header_menu['header_menu_ticket_ict_employee'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "2",
                    'permission_id' => $get_permissions['access_ticket_ict_employee'],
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
                    'name' => 'ticket.ict.employee.index',
                    'method' => 'get',
                    'url' => '/ticket_ict_employee/index',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ticket.ict.employee.data',
                    'method' => 'get',
                    'url' => '/ticket_ict_employee/datatable',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ticket.ict.employee.show',
                    'method' => 'get',
                    'url' => '/ticket_ict_employee/show/{id}',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ticket.ict.employee.show.modal',
                    'method' => 'get',
                    'url' => '/ticket_ict_employee/showmodal/{id}',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'show_modal',
                ],
                [
                    'name' => 'ticket.ict.employee.proses',
                    'method' => 'post',
                    'url' => '/ticket_ict_employee/proses/{id}',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'proses',
                ],
                [
                    'name' => 'ticket.ict.employee.transfer',
                    'method' => 'post',
                    'url' => '/ticket_ict_employee/transfer/{id}',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'transfer',
                ],
                [
                    'name' => 'ticket.ict.employee.hold',
                    'method' => 'post',
                    'url' => '/ticket_ict_employee/hold/{id}',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'hold',
                ],
                [
                    'name' => 'ticket.ict.employee.clarify',
                    'method' => 'post',
                    'url' => '/ticket_ict_employee/clarify/{id}',
                    'controller' => 'TicketICTEmployeeController',
                    'action' => 'clarify',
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