<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class CreateMenuProcurementPermission extends Seeder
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
                ['name' => 'access_procurement_mdc_menu', 'guard_name' => 'web'],
                ['name' => 'access_procurement_mdc_menu_update', 'guard_name' => 'web'],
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
                'access_procurement_mdc_menu' => Permission::where('name', 'access_procurement_mdc_menu')->first()->id ?? null,
                'access_procurement_mdc_menu_update' => Permission::where('name', 'access_procurement_mdc_menu_update')->first()->id ?? null,
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '03.05',
                    'name' => 'MDC Ticket Procurement',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'mdc.ticket.technician.view.index',
                    'parent_menu_id' => 9,
                    'icon_menu' => null,
                    'urutan_menu' => null,
                    'permission_id' => $get_permissions['access_procurement_mdc_menu'],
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
                    'name' => 'mdc.ticket.technician.view.index',
                    'method' => 'get',
                    'url' => '/mdc_ticket_technician/view_index',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'view_index',
                ],
                [
                    'name' => 'mdc.ticket.technician.show.proc',
                    'method' => 'get',
                    'url' => '/mdc_ticket_technician/show_proc/{id}',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'show_proc',
                ],
                [
                    'name' => 'mdc.ticket.technician.indexdata.proc',
                    'method' => 'get',
                    'url' => '/mdc_ticket_technician/indexdata_proc',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'indexdata_proc',
                ],
                [
                    'name' => 'mdc.ticket.technician.update.proc',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/update_proc',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'update_proc',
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
