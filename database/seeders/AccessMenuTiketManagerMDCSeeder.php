<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;


class AccessMenuTiketManagerMDCSeeder extends Seeder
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
                ['name' => 'access_mdc_tickets_manager', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_manager_show', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_manager_show_modal', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_manager_assign', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_manager_reject', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_manager_reject_modal', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_manager_report', 'guard_name' => 'web'],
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
                'access_mdc_tickets_manager' => Permission::where('name', 'access_mdc_tickets_manager')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_manager_mdc' => MenuManager::where('menu_id', '03')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '03.03',
                    'name' => 'MDC Ticket Manager',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'mdc.ticket.manager.index',
                    'parent_menu_id' => $get_header_menu['header_menu_manager_mdc'],
                    'icon_menu' => null,
                    'urutan_menu' => null,
                    'permission_id' => $get_permissions['access_mdc_tickets_manager'],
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
                    'name' => 'mdc.ticket.manager.index',
                    'method' => 'get',
                    'url' => '/mdc_ticket_manager/index',
                    'controller' => 'TicketMDCManagerController',
                    'action' => 'index',
                ],
                [
                    'name' => 'mdc.ticket.manager.data',
                    'method' => 'get',
                    'url' => '/mdc_ticket_manager/datatable',
                    'controller' => 'TicketMDCManagerController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'mdc.ticket.manager.show',
                    'method' => 'get',
                    'url' => '/mdc_ticket_manager/show/{id}',
                    'controller' => 'TicketMDCManagerController',
                    'action' => 'show',
                ],
                [
                    'name' => 'mdc.ticket.manager.show.modal',
                    'method' => 'get',
                    'url' => '/mdc_ticket_manager/display/{id}',
                    'controller' => 'TicketMDCManagerController',
                    'action' => 'display',
                ],
                [
                    'name' => 'mdc.ticket.manager.assign',
                    'method' => 'post',
                    'url' => '/mdc_ticket_manager/assign/{id}',
                    'controller' => 'TicketMDCManagerController',
                    'action' => 'assign',
                ],
                [
                    'name' => 'mdc.ticket.manager.reject',
                    'method' => 'post',
                    'url' => '/mdc_ticket_manager/reject/{id}',
                    'controller' => 'TicketMDCManagerController',
                    'action' => 'reject',
                ],
                [
                    'name' => 'mdc.ticket.manager.reject.modal',
                    'method' => 'get',
                    'url' => '/mdc_ticket_manager/reject_modal/{id}',
                    'controller' => 'TicketMDCManagerController',
                    'action' => 'reject_modal',
                ],
                [
                    'name' => 'mdc.ticket.manager.report',
                    'method' => 'get',
                    'url' => '/mdc_ticket_manager/report',
                    'controller' => 'TicketMDCManagerController',
                    'action' => 'report',
                ],
                [
                    'name' => 'mdc.ticket.manager.transfer.approve',
                    'method' => 'post',
                    'url' => '/mdc_ticket_manager/transfer_approve/{id}',
                    'controller' => 'TicketMDCManagerController',
                    'action' => 'transfer_approve',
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
