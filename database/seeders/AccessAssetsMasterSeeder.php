<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessAssetsMasterSeeder extends Seeder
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
                ['name' => 'assets_master_edit', 'guard_name' => 'web'],
                ['name' => 'assets_master_show', 'guard_name' => 'web'],
                ['name' => 'assets_master_delete', 'guard_name' => 'web'],
                ['name' => 'assets_master_mdc', 'guard_name' => 'web'],
                ['name' => 'assets_master_ict', 'guard_name' => 'web'],
                ['name' => 'assets_master_ga', 'guard_name' => 'web'],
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

            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'master.assets.data',
                    'method' => 'get',
                    'url' => '/master_assets/datatable',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.assets.show',
                    'method' => 'get',
                    'url' => '/master_assets/show/{id}',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.assets.edit',
                    'method' => 'get',
                    'url' => '/master_assets/edit/{id}',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.assets.update',
                    'method' => 'post',
                    'url' => '/master_assets/update',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.assets.delete',
                    'method' => 'post',
                    'url' => '/master_assets/delete',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'delete',
                ],
                [
                    'name' => 'master.assets.sync_data_sap',
                    'method' => 'post',
                    'url' => '/master_assets/sync_data_sap',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'syncDataSAP',
                ],
                [
                    'name' => 'master.assets.sync_data_lans',
                    'method' => 'post',
                    'url' => '/master_assets/sync_data_lans',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'syncDataLANS',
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