<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteDeliverAssetSeeder extends Seeder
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
                ['name' => 'penyerahan_asset_ict_create', 'guard_name' => 'web'],
                ['name' => 'penyerahan_asset_ict_update', 'guard_name' => 'web'],
                ['name' => 'penyerahan_asset_ict_cancel', 'guard_name' => 'web'],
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
                    'name' => 'penyerahan.asset.ict.create',
                    'method' => 'get',
                    'url' => '/penyerahan_asset_ict/create',
                    'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                    'action' => 'create',
                ],
                [
                    'name' => 'penyerahan.asset.ict.store',
                    'method' => 'post',
                    'url' => '/penyerahan_asset_ict/store',
                    'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                    'action' => 'store',
                ],
                [
                    'name' => 'penyerahan.asset.ict.show',
                    'method' => 'get',
                    'url' => '/penyerahan_asset_ict/show/{id}',
                    'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                    'action' => 'show',
                ],
                [
                    'name' => 'penyerahan.asset.ict.update',
                    'method' => 'post',
                    'url' => '/penyerahan_asset_ict/update/{id}',
                    'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                    'action' => 'update',
                ],
                [
                    'name' => 'penyerahan.asset.ict.approve',
                    'method' => 'post',
                    'url' => '/penyerahan_asset_ict/approve',
                    'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                    'action' => 'approve',
                ],
                [
                    'name' => 'penyerahan.asset.ict.cancel',
                    'method' => 'delete',
                    'url' => '/penyerahan_asset_ict/cancel/{id}',
                    'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                    'action' => 'cancel',
                ],
            ];
            $createdRoutes = [];
            foreach ($routes as $routeData) {
                $createdRoutes[] = DynamicRoute::create($routeData);
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
}
