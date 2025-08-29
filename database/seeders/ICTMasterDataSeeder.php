<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use App\Models\MenuManager;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class ICTMasterDataSeeder extends Seeder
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
                ['name' => 'access_ict_master_data', 'guard_name' => 'web'],
                ['name' => 'access_ict_category_master', 'guard_name' => 'web'],
                ['name' => 'access_ict_category_master_create', 'guard_name' => 'web'],
                ['name' => 'access_ict_category_master_show', 'guard_name' => 'web'],
                ['name' => 'access_ict_category_master_edit', 'guard_name' => 'web'],
                ['name' => 'access_ict_category_master_delete', 'guard_name' => 'web'],
                ['name' => 'access_ict_subcategory_master', 'guard_name' => 'web'],
                ['name' => 'access_ict_subcategory_master_create', 'guard_name' => 'web'],
                ['name' => 'access_ict_subcategory_master_show', 'guard_name' => 'web'],
                ['name' => 'access_ict_subcategory_master_edit', 'guard_name' => 'web'],
                ['name' => 'access_ict_subcategory_master_delete', 'guard_name' => 'web'],
                ['name' => 'access_ict_case_master', 'guard_name' => 'web'],
                ['name' => 'access_ict_case_master_create', 'guard_name' => 'web'],
                ['name' => 'access_ict_case_master_show', 'guard_name' => 'web'],
                ['name' => 'access_ict_case_master_edit', 'guard_name' => 'web'],
                ['name' => 'access_ict_case_master_delete', 'guard_name' => 'web'],
                ['name' => 'access_ict_requestform_master', 'guard_name' => 'web'],
                ['name' => 'access_ict_requestform_master_create', 'guard_name' => 'web'],
                ['name' => 'access_ict_requestform_master_show', 'guard_name' => 'web'],
                ['name' => 'access_ict_requestform_master_edit', 'guard_name' => 'web'],
                ['name' => 'access_ict_requestform_master_delete', 'guard_name' => 'web'],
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
                'access_ict_master_data' => Permission::where('name', 'access_ict_master_data')->first()->id ?? null,
                'access_ict_category_master' => Permission::where('name', 'access_ict_category_master')->first()->id ?? null,
                'access_ict_subcategory_master' => Permission::where('name', 'access_ict_subcategory_master')->first()->id ?? null,
                'access_ict_case_master' => Permission::where('name', 'access_ict_case_master')->first()->id ?? null,
                'access_ict_requestform_master' => Permission::where('name', 'access_ict_requestform_master')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menu = [
                [
                    'menu_id' => '77',
                    'name' => 'ICT Master Data',
                    'tipe_menu' => 'HEAD',
                    'link_menu' => NULL,
                    'parent_menu_id' => NULL,
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "77",
                    'permission_id' => $get_permissions['access_ict_master_data'],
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
                    'name' => 'ict.category.master.index',
                    'method' => 'get',
                    'url' => '/ict_category_master/index',
                    'controller' => 'MasterICTCategoryController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ict.category.master.data',
                    'method' => 'get',
                    'url' => '/ict_category_master/datatable',
                    'controller' => 'MasterICTCategoryController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.category.master.create',
                    'method' => 'get',
                    'url' => '/ict_category_master/create',
                    'controller' => 'MasterICTCategoryController',
                    'action' => 'create',
                ],
                [
                    'name' => 'ict.category.master.store',
                    'method' => 'post',
                    'url' => '/ict_category_master/store',
                    'controller' => 'MasterICTCategoryController',
                    'action' => 'store',
                ],
                [
                    'name' => 'ict.category.master.show',
                    'method' => 'get',
                    'url' => '/ict_category_master/show/{id}',
                    'controller' => 'MasterICTCategoryController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ict.category.master.edit',
                    'method' => 'get',
                    'url' => '/ict_category_master/edit/{id}',
                    'controller' => 'MasterICTCategoryController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'ict.category.master.update',
                    'method' => 'post',
                    'url' => '/ict_category_master/update/{id}',
                    'controller' => 'MasterICTCategoryController',
                    'action' => 'update',
                ],
                [
                    'name' => 'ict.category.master.destroy',
                    'method' => 'delete',
                    'url' => '/ict_category_master/destroy/{id}',
                    'controller' => 'MasterICTCategoryController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'ict.subcategory.master.index',
                    'method' => 'get',
                    'url' => '/ict_subcategory_master/index',
                    'controller' => 'MasterICTSubcategoryController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ict.subcategory.master.data',
                    'method' => 'get',
                    'url' => '/ict_subcategory_master/datatable',
                    'controller' => 'MasterICTSubcategoryController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.subcategory.master.create',
                    'method' => 'get',
                    'url' => '/ict_subcategory_master/create',
                    'controller' => 'MasterICTSubcategoryController',
                    'action' => 'create',
                ],
                [
                    'name' => 'ict.subcategory.master.store',
                    'method' => 'post',
                    'url' => '/ict_subcategory_master/store',
                    'controller' => 'MasterICTSubcategoryController',
                    'action' => 'store',
                ],
                [
                    'name' => 'ict.subcategory.master.show',
                    'method' => 'get',
                    'url' => '/ict_subcategory_master/show/{id}',
                    'controller' => 'MasterICTSubcategoryController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ict.subcategory.master.edit',
                    'method' => 'get',
                    'url' => '/ict_subcategory_master/edit/{id}',
                    'controller' => 'MasterICTSubcategoryController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'ict.subcategory.master.update',
                    'method' => 'post',
                    'url' => '/ict_subcategory_master/update/{id}',
                    'controller' => 'MasterICTSubcategoryController',
                    'action' => 'update',
                ],
                [
                    'name' => 'ict.subcategory.master.destroy',
                    'method' => 'delete',
                    'url' => '/ict_subcategory_master/destroy/{id}',
                    'controller' => 'MasterICTSubcategoryController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'ict.case.master.index',
                    'method' => 'get',
                    'url' => '/ict_case_master/index',
                    'controller' => 'MasterICTCaseController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ict.case.master.data',
                    'method' => 'get',
                    'url' => '/ict_case_master/datatable',
                    'controller' => 'MasterICTCaseController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.case.master.create',
                    'method' => 'get',
                    'url' => '/ict_case_master/create',
                    'controller' => 'MasterICTCaseController',
                    'action' => 'create',
                ],
                [
                    'name' => 'ict.case.master.store',
                    'method' => 'post',
                    'url' => '/ict_case_master/store',
                    'controller' => 'MasterICTCaseController',
                    'action' => 'store',
                ],
                [
                    'name' => 'ict.case.master.show',
                    'method' => 'get',
                    'url' => '/ict_case_master/show/{id}',
                    'controller' => 'MasterICTCaseController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ict.case.master.edit',
                    'method' => 'get',
                    'url' => '/ict_case_master/edit/{id}',
                    'controller' => 'MasterICTCaseController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'ict.case.master.update',
                    'method' => 'post',
                    'url' => '/ict_case_master/update/{id}',
                    'controller' => 'MasterICTCaseController',
                    'action' => 'update',
                ],
                [
                    'name' => 'ict.case.master.destroy',
                    'method' => 'delete',
                    'url' => '/ict_case_master/destroy/{id}',
                    'controller' => 'MasterICTCaseController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'ict.requestform.master.index',
                    'method' => 'get',
                    'url' => '/ict_requestform_master/index',
                    'controller' => 'MasterICTRequestFormController',
                    'action' => 'index',
                ],
                [
                    'name' => 'ict.requestform.master.data',
                    'method' => 'get',
                    'url' => '/ict_requestform_master/datatable',
                    'controller' => 'MasterICTRequestFormController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.requestform.master.create',
                    'method' => 'get',
                    'url' => '/ict_requestform_master/create',
                    'controller' => 'MasterICTRequestFormController',
                    'action' => 'create',
                ],
                [
                    'name' => 'ict.requestform.master.store',
                    'method' => 'post',
                    'url' => '/ict_requestform_master/store',
                    'controller' => 'MasterICTRequestFormController',
                    'action' => 'store',
                ],
                [
                    'name' => 'ict.requestform.master.show',
                    'method' => 'get',
                    'url' => '/ict_requestform_master/show/{id}',
                    'controller' => 'MasterICTRequestFormController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ict.requestform.master.edit',
                    'method' => 'get',
                    'url' => '/ict_requestform_master/edit/{id}',
                    'controller' => 'MasterICTRequestFormController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'ict.requestform.master.update',
                    'method' => 'post',
                    'url' => '/ict_requestform_master/update/{id}',
                    'controller' => 'MasterICTRequestFormController',
                    'action' => 'update',
                ],
                [
                    'name' => 'ict.requestform.master.destroy',
                    'method' => 'delete',
                    'url' => '/ict_requestform_master/destroy/{id}',
                    'controller' => 'MasterICTRequestFormController',
                    'action' => 'destroy',
                ],
            ];

            $createdRoutes = [];
            foreach($routes as $routedata){
                $createdRoutes[] = DynamicRoute::create($routedata);
            }

            $get_header_menu = [
                'header_menu_ict_master_data' => MenuManager::where('menu_id', '77')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menu = [
                [
                    'menu_id' => '77.01',
                    'name' => 'ICT Category',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => "ict.category.master.index",
                    'parent_menu_id' => $get_header_menu['header_menu_ict_master_data'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "1",
                    'permission_id' => $get_permissions['access_ict_category_master'],
                ],
                [
                    'menu_id' => '77.02',
                    'name' => 'ICT Subcategory',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => "ict.subcategory.master.index",
                    'parent_menu_id' => $get_header_menu['header_menu_ict_master_data'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "2",
                    'permission_id' => $get_permissions['access_ict_subcategory_master'],
                ],
                [
                    'menu_id' => '77.03',
                    'name' => 'ICT Case',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => "ict.case.master.index",
                    'parent_menu_id' => $get_header_menu['header_menu_ict_master_data'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "3",
                    'permission_id' => $get_permissions['access_ict_case_master'],
                ],
                [
                    'menu_id' => '77.04',
                    'name' => 'ICT Request Form Master Item',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => "ict.requestform.master.index",
                    'parent_menu_id' => $get_header_menu['header_menu_ict_master_data'],
                    'icon_menu' => "mdi mdi-desktop-classic",
                    'urutan_menu' => "4",
                    'permission_id' => $get_permissions['access_ict_requestform_master'],
                ],
            ];

            $createdMenus = [];
            foreach($menu as $menudata){
                $createdMenus[] = MenuManager::create($menudata);
            }
        }catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}
