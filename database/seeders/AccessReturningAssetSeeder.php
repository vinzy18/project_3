<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;

class AccessReturningAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add Permission
        $maxId = Permission::max('id');
        DB::statement("SELECT setval('permissions_id_seq', ($maxId))");

        $permissions = [
            ['name' => 'pengembalian_asset_ict_create', 'guard_name' => 'web'],
            ['name' => 'pengembalian_asset_ict_update', 'guard_name' => 'web'],
            ['name' => 'pengembalian_asset_ict_cancel', 'guard_name' => 'web'],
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
                'name' => 'pengembalian.asset.ict.create',
                'method' => 'get',
                'url' => '/pengembalian_asset_ict/create',
                'controller' => 'AssetManagement\PengembalianAssetICTController',
                'action' => 'create',
            ],
            [
                'name' => 'pengembalian.asset.ict.store',
                'method' => 'post',
                'url' => '/pengembalian_asset_ict/store',
                'controller' => 'AssetManagement\PengembalianAssetICTController',
                'action' => 'store',
            ],
            [
                'name' => 'pengembalian.asset.ict.show',
                'method' => 'get',
                'url' => '/pengembalian_asset_ict/show/{id}',
                'controller' => 'AssetManagement\PengembalianAssetICTController',
                'action' => 'show',
            ],
            [
                'name' => 'pengembalian.asset.ict.update',
                'method' => 'post',
                'url' => '/pengembalian_asset_ict/update/{id}',
                'controller' => 'AssetManagement\PengembalianAssetICTController',
                'action' => 'update',
            ],
            [
                'name' => 'pengembalian.asset.ict.approve',
                'method' => 'post',
                'url' => '/pengembalian_asset_ict/approve',
                'controller' => 'AssetManagement\PengembalianAssetICTController',
                'action' => 'approve',
            ],
            [
                'name' => 'pengembalian.asset.ict.cancel',
                'method' => 'delete',
                'url' => '/pengembalian_asset_ict/cancel/{id}',
                'controller' => 'AssetManagement\PengembalianAssetICTController',
                'action' => 'cancel',
            ],
            [
                'name' => 'pengembalian.asset.ict.search.employee',
                'method' => 'post',
                'url' => '/pengembalian_asset_ict/search_employee',
                'controller' => 'AssetManagement\PengembalianAssetICTController',
                'action' => 'search_employee',
             ],
        ];
        $createdRoutes = [];
        foreach ($routes as $routeData) {
            $createdRoutes[] = DynamicRoute::create($routeData);
        }
    }
}
