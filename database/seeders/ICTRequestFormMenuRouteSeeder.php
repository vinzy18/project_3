<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use App\Models\MenuManager;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class ICTRequestFormMenuRouteSeeder extends Seeder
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
                ['name' => 'access_ict_requestform_user', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_user_create', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_user_show', 'guard_name' => 'web'],
                ['name' => 'access_ict_requestform_superior', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_superior_show', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_superior_show_modal', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_superior_approve', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_superior_reject', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_superior_reject_modal', 'guard_name' => 'web'],
                ['name' => 'access_ict_requestform_manager', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_manager_show', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_manager_show_modal', 'guard_name' => 'web'],
                ['name' => 'ict_requestform_manager_assign', 'guard_name' => 'web'],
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
                'access_ict_requestform_user' => Permission::where('name', 'access_ict_requestform_user')->first()->id ?? null,
                'access_ict_requestform_superior' => Permission::where('name', 'access_ict_requestform_superior')->first()->id ?? null,
                'access_ict_requestform_manager' => Permission::where('name', 'access_ict_requestform_manager')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $get_header_submenu = [
                'header_submenu_ict_requestform' => MenuManager::where('menu_id', '04.02')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menu = [
                [
                    'menu_id' => '04.02.01',
                    'name' => 'ICT Request Form User',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => "ict.requestform.user.index",
                    'parent_menu_id' => $get_header_submenu['header_submenu_ict_requestform'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "1",
                    'permission_id' => $get_permissions['access_ict_requestform_user'],
                ],
                [
                    'menu_id' => '04.02.02',
                    'name' => 'ICT Request Form Need Approval',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => "ict.requestform.superior.index",
                    'parent_menu_id' => $get_header_submenu['header_submenu_ict_requestform'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "2",
                    'permission_id' => $get_permissions['access_ict_requestform_superior'],
                ],
                [
                    'menu_id' => '04.02.03',
                    'name' => 'ICT Request Form Need Assignment',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => "ict.requestform.manager.index",
                    'parent_menu_id' => $get_header_submenu['header_submenu_ict_requestform'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "3",
                    'permission_id' => $get_permissions['access_ict_requestform_manager'],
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
                    'name' => 'ict.requestform.user.index',
                    'method' => 'get',
                    'url' => '/ict_requestform_user/index',
                    'controller' => 'ICTRequestFormUserController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ict.requestform.user.data',
                    'method' => 'get',
                    'url' => '/ict_requestform_user/datatable',
                    'controller' => 'ICTRequestFormUserController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.requestform.user.create',
                    'method' => 'get',
                    'url' => '/ict_requestform_user/create',
                    'controller' => 'ICTRequestFormUserController',
                    'action' => 'create',
                ],
                [
                    'name' => 'ict.requestform.user.store',
                    'method' => 'post',
                    'url' => '/ict_requestform_user/store',
                    'controller' => 'ICTRequestFormUserController',
                    'action' => 'store',
                ],
                [
                    'name' => 'ict.requestform.user.show',
                    'method' => 'get',
                    'url' => '/ict_requestform_user/show/{id}',
                    'controller' => 'ICTRequestFormUserController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ict.requestform.superior.index',
                    'method' => 'get',
                    'url' => '/ict_requestform_superior/index',
                    'controller' => 'ICTRequestFormSuperiorController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ict.requestform.superior.data',
                    'method' => 'get',
                    'url' => '/ict_requestform_superior/datatable',
                    'controller' => 'ICTRequestFormSuperiorController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.requestform.superior.show',
                    'method' => 'get',
                    'url' => '/ict_requestform_superior/show/{id}',
                    'controller' => 'ICTRequestFormSuperiorController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ict.requestform.superior.show.modal',
                    'method' => 'get',
                    'url' => '/ict_requestform_superior/showmodal/{id}',
                    'controller' => 'ICTRequestFormSuperiorController',
                    'action' => 'show_modal',
                ],
                [
                    'name' => 'ict.requestform.superior.approve',
                    'method' => 'post',
                    'url' => '/ict_requestform_superior/approve/{id}',
                    'controller' => 'ICTRequestFormSuperiorController',
                    'action' => 'approve',
                ],
                [
                    'name' => 'ict.requestform.superior.reject',
                    'method' => 'post',
                    'url' => '/ict_requestform_superior/reject/{id}',
                    'controller' => 'ICTRequestFormSuperiorController',
                    'action' => 'reject',
                ],
                [
                    'name' => 'ict.requestform.superior.reject.modal',
                    'method' => 'get',
                    'url' => '/ict_requestform_superior/rejectmodal/{id}',
                    'controller' => 'ICTRequestFormSuperiorController',
                    'action' => 'reject_modal',
                ],
                [
                    'name' => 'ict.requestform.manager.index',
                    'method' => 'get',
                    'url' => '/ict_requestform_manager/index',
                    'controller' => 'ICTRequestFormManagerController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ict.requestform.manager.data',
                    'method' => 'get',
                    'url' => '/ict_requestform_manager/datatable',
                    'controller' => 'ICTRequestFormManagerController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.requestform.manager.show',
                    'method' => 'get',
                    'url' => '/ict_requestform_manager/show/{id}',
                    'controller' => 'ICTRequestFormManagerController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ict.requestform.manager.show.modal',
                    'method' => 'get',
                    'url' => '/ict_requestform_manager/showmodal/{id}',
                    'controller' => 'ICTRequestFormManagerController',
                    'action' => 'show_modal',
                ],
                [
                    'name' => 'ict.requestform.manager.assign',
                    'method' => 'post',
                    'url' => '/ict_requestform_manager/assign/{id}',
                    'controller' => 'ICTRequestFormManagerController',
                    'action' => 'assign',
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
