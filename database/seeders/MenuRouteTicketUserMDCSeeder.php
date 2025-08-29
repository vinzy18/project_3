<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class MenuRouteTicketUserMDCSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Create Menus
            $get_permissions = [
                'access_mdc_tickets_user' => Permission::where('name', 'access_mdc_tickets_user')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_mdc' => MenuManager::where('menu_id', '03')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '03.01',
                    'name' => 'MDC Ticket Employee',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'mdc.ticket.employee.index',
                    'parent_menu_id' => $get_header_menu['header_menu_mdc'],
                    'icon_menu' => null,
                    'urutan_menu' => 1,
                    'permission_id' => $get_permissions['access_mdc_tickets_user'],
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
                    'name' => 'mdc.ticket.employee.index',
                    'method' => 'get',
                    'url' => '/mdc_ticket_employee/index',
                    'controller' => 'TicketMDCController',
                    'action' => 'index',
                ],
                [
                    'name' => 'mdc.ticket.employee.data',
                    'method' => 'post',
                    'url' => '/mdc_ticket_employee/datatable',
                    'controller' => 'TicketMDCController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'mdc.ticket.employee.create',
                    'method' => 'get',
                    'url' => '/mdc_ticket_employee/create',
                    'controller' => 'TicketMDCController',
                    'action' => 'create',
                ],
                [
                    'name' => 'mdc.ticket.employee.store',
                    'method' => 'post',
                    'url' => '/mdc_ticket_employee/store',
                    'controller' => 'TicketMDCController',
                    'action' => 'store',
                ],
                [
                    'name' => 'mdc.ticket.employee.show',
                    'method' => 'get',
                    'url' => '/mdc_ticket_employee/show/{id}',
                    'controller' => 'TicketMDCController',
                    'action' => 'show',
                ],
                [
                    'name' => 'mdc.ticket.employee.edit',
                    'method' => 'get',
                    'url' => '/mdc_ticket_employee/edit/{id}',
                    'controller' => 'TicketMDCController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'mdc.ticket.employee.update',
                    'method' => 'post',
                    'url' => '/mdc_ticket_employee/update/{id}',
                    'controller' => 'TicketMDCController',
                    'action' => 'update',
                ],
                [
                    'name' => 'mdc.ticket.employee.reopen',
                    'method' => 'get',
                    'url' => '/mdc_ticket_employee/reopen/{id}',
                    'controller' => 'TicketMDCController',
                    'action' => 'reopen',
                ],
                [
                    'name' => 'mdc.ticket.employee.destroy',
                    'method' => 'post',
                    'url' => '/mdc_ticket_employee/destroy/{id}',
                    'controller' => 'TicketMDCController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'mdc.ticket.employee.print',
                    'method' => 'get',
                    'url' => '/mdc_ticket_employee/print/{id}',
                    'controller' => 'TicketMDCController',
                    'action' => 'print',
                ],
                [
                    'name' => 'mdc.ticket.employee.search.alat',
                    'method' => 'post',
                    'url' => '/mdc_ticket_employee/search_alat',
                    'controller' => 'TicketMDCController',
                    'action' => 'search_alat',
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