<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessReceiptMDCSeeder extends Seeder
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
                ['name' => 'penerimaan_asset_mdc_create', 'guard_name' => 'web'],
                ['name' => 'penerimaan_asset_mdc_show', 'guard_name' => 'web'],
                ['name' => 'penerimaan_asset_mdc_confirm', 'guard_name' => 'web'],
                ['name' => 'penerimaan_asset_mdc_cancel', 'guard_name' => 'web'],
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
                    'name' => 'penerimaan.asset.mdc.show',
                    'method' => 'get',
                    'url' => '/penerimaan_asset_mdc/show/{id}',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'show',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.create',
                    'method' => 'get',
                    'url' => '/penerimaan_asset_mdc/create',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'create',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.confirm',
                    'method' => 'post',
                    'url' => '/penerimaan_asset_mdc/confirm',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'confirm',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.cancel',
                    'method' => 'post',
                    'url' => '/penerimaan_asset_mdc/cancel',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'cancel',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.search_mr',
                    'method' => 'post',
                    'url' => '/penerimaan_asset_mdc/search_mr',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'searchMr',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.search_mr_detail',
                    'method' => 'post',
                    'url' => '/penerimaan_asset_mdc/search_mr_detail',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'searchMrDetail',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.data.detail',
                    'method' => 'get',
                    'url' => '/penerimaan_asset_mdc/datatableDetail',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'datatableMRDetail',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.add_asset',
                    'method' => 'post',
                    'url' => '/penerimaan_asset_mdc/add_asset',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'addAsset',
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