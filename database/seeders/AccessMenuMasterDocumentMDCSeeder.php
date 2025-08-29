<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMenuMasterDocumentMDCSeeder extends Seeder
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
                ['name' => 'access_mdc_master_document', 'guard_name' => 'web'],
                ['name' => 'mdc_master_document_create', 'guard_name' => 'web'],
                ['name' => 'mdc_master_document_show', 'guard_name' => 'web'],
                ['name' => 'mdc_master_document_edit', 'guard_name' => 'web'],
                ['name' => 'mdc_master_document_destroy', 'guard_name' => 'web'],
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
                'access_mdc_master_document' => Permission::where('name', 'access_mdc_master_document')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu' => MenuManager::where('menu_id', '75')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '75.06',
                    'name' => 'Document Control',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'mdc.master.document.index',
                    'parent_menu_id' => $get_header_menu['header_menu'],
                    'icon_menu' => null,
                    'urutan_menu' => 9,
                    'permission_id' => $get_permissions['access_mdc_master_document'],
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
                    'name' => 'mdc.master.document.index',
                    'method' => 'get',
                    'url' => '/mdc_master_document/index',
                    'controller' => 'MasterDocumentController',
                    'action' => 'index',
                ],
                [
                    'name' => 'mdc.master.document.data',
                    'method' => 'get',
                    'url' => '/mdc_master_document/datatable',
                    'controller' => 'MasterDocumentController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'mdc.master.document.create',
                    'method' => 'get',
                    'url' => '/mdc_master_document/create',
                    'controller' => 'MasterDocumentController',
                    'action' => 'create',
                ],
                [
                    'name' => 'mdc.master.document.store',
                    'method' => 'post',
                    'url' => '/mdc_master_document/store',
                    'controller' => 'MasterDocumentController',
                    'action' => 'store',
                ],
                [
                    'name' => 'mdc.master.document.show',
                    'method' => 'get',
                    'url' => '/mdc_master_document/show/{id}',
                    'controller' => 'MasterDocumentController',
                    'action' => 'show',
                ],
                [
                    'name' => 'mdc.master.document.edit',
                    'method' => 'get',
                    'url' => '/mdc_master_document/edit/{id}',
                    'controller' => 'MasterDocumentController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'mdc.master.document.update',
                    'method' => 'post',
                    'url' => '/mdc_master_document/update/{id}',
                    'controller' => 'MasterDocumentController',
                    'action' => 'update',
                ],
                [
                    'name' => 'mdc.master.document.destroy',
                    'method' => 'delete',
                    'url' => '/mdc_master_document/destroy/{id}',
                    'controller' => 'MasterDocumentController',
                    'action' => 'destroy',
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