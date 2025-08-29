<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessRRFAssetRequirementSeeder extends Seeder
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
                ['name' => 'access_rrf_asset_requirement', 'guard_name' => 'web'],
                ['name' => 'rrf_asset_requirement_show', 'guard_name' => 'web'],
                ['name' => 'rrf_asset_requirement_edit', 'guard_name' => 'web'],
                ['name' => 'rrf_asset_requirement_update', 'guard_name' => 'web'],
                ['name' => 'rrf_asset_requirement_set_asset', 'guard_name' => 'web'],
                ['name' => 'rrf_asset_requirement_process', 'guard_name' => 'web'],
                ['name' => 'rrf_asset_requirement_done', 'guard_name' => 'web'],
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
                'access_rrf_asset_requirement' => Permission::where('name', 'access_rrf_asset_requirement')->first()->id ?? null,
            ];

            // Header Menu
            $get_header_menu = [
                'header_menu_ticket_ict' => MenuManager::where('menu_id', '04')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            $menus = [
                [
                    'menu_id' => '04.03',
                    'name' => 'RRF Asset Requirement',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'rrf.asset.requirement.index',
                    'parent_menu_id' => $get_header_menu['header_menu_ticket_ict'],
                    'icon_menu' => NULL,
                    'urutan_menu' => "1",
                    'permission_id' => $get_permissions['access_rrf_asset_requirement'],
                ],
            ];

            $createdSubMenu = [];
            foreach($menus as $menuData){
                $createdSubMenu[] = MenuManager::create($menuData);
            }

            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'rrf.asset.requirement.index',
                    'method' => 'get',
                    'url' => '/rrf_asset_requirement/index',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'index',
                ],
                [
                    'name' => 'rrf.asset.requirement.data',
                    'method' => 'get',
                    'url' => '/rrf_asset_requirement/datatable',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'rrf.asset.requirement.show',
                    'method' => 'get',
                    'url' => '/rrf_asset_requirement/show/{id}',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'show',
                ],
                [
                    'name' => 'rrf.asset.requirement.edit',
                    'method' => 'get',
                    'url' => '/rrf_asset_requirement/edit/{id}',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'rrf.asset.requirement.update',
                    'method' => 'post',
                    'url' => '/rrf_asset_requirement/update/{id}',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'update',
                ],
                [
                    'name' => 'rrf.asset.requirement.process',
                    'method' => 'post',
                    'url' => '/rrf_asset_requirement/process/{id}',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'process',
                ],
                [
                    'name' => 'rrf.asset.requirement.done',
                    'method' => 'post',
                    'url' => '/rrf_asset_requirement/done/{id}',
                    'controller' => 'RRFAssetRequirementController',
                    'action' => 'done',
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
