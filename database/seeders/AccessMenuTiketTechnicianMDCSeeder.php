<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;


class AccessMenuTiketTechnicianMDCSeeder extends Seeder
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
                ['name' => 'access_mdc_tickets_technician', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_technician_show', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_technician_show_modal', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_technician_proses', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_technician_transfer', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_technician_clarify', 'guard_name' => 'web'],
                ['name' => 'mdc_tickets_technician_hold', 'guard_name' => 'web'],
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
                'access_mdc_tickets_technician' => Permission::where('name', 'access_mdc_tickets_technician')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_technician_mdc' => MenuManager::where('menu_id', '03')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '03.04',
                    'name' => 'MDC Ticket Technician',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'mdc.ticket.technician.index',
                    'parent_menu_id' => $get_header_menu['header_menu_technician_mdc'],
                    'icon_menu' => null,
                    'urutan_menu' => null,
                    'permission_id' => $get_permissions['access_mdc_tickets_technician'],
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
                    'name' => 'mdc.ticket.technician.index',
                    'method' => 'get',
                    'url' => '/mdc_ticket_technician/index',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'index',
                ],
                [
                    'name' => 'mdc.ticket.technician.data',
                    'method' => 'get',
                    'url' => '/mdc_ticket_technician/datatable',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'mdc.ticket.technician.show',
                    'method' => 'get',
                    'url' => '/mdc_ticket_technician/show/{id}',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'show',
                ],
                [
                    'name' => 'mdc.ticket.technician.show.modal',
                    'method' => 'get',
                    'url' => '/mdc_ticket_technician/show_modal/{id}',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'show_modal',
                ],
                [
                    'name' => 'mdc.ticket.technician.proses',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/proses/{id}',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'proses',
                ],
                [
                    'name' => 'mdc.ticket.technician.transfer',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/transfer/{id}',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'transfer',
                ],
                [
                    'name' => 'mdc.ticket.technician.clarify',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/clarify/{id}',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'clarify',
                ],
                [
                    'name' => 'mdc.ticket.technician.hold',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/hold/{id}',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'hold',
                ],
                [
                    'name' => 'mdc.ticket.technician.service',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/service/{id}',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'service',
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
