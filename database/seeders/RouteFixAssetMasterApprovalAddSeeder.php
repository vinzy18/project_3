<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteFixAssetMasterApprovalAddSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'master.fix.asset.approval.create',
                    'method' => 'get',
                    'url' => '/master_fix_asset_approval/create',
                    'controller' => 'AssetManagement\MasterFixAssetApprovalController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.fix.asset.approval.store',
                    'method' => 'post',
                    'url' => '/master_fix_asset_approval/store',
                    'controller' => 'AssetManagement\MasterFixAssetApprovalController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.fix.asset.approval.datatables',
                    'method' => 'get',
                    'url' => '/master_fix_asset_approval/datatable',
                    'controller' => 'AssetManagement\MasterFixAssetApprovalController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.fix.asset.approval.update',
                    'method' => 'post',
                    'url' => '/master_fix_asset_approval/update/{id}',
                    'controller' => 'AssetManagement\MasterFixAssetApprovalController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.fix.asset.approval.delete',
                    'method' => 'delete',
                    'url' => '/master_fix_asset_approval/delete/{id}',
                    'controller' => 'AssetManagement\MasterFixAssetApprovalController',
                    'action' => 'delete',
                ],
                [
                    'name' => 'master.fix.asset.approval.show',
                    'method' => 'get',
                    'url' => '/master_fix_asset_approval/show/{id}',
                    'controller' => 'AssetManagement\MasterFixAssetApprovalController',
                    'action' => 'show'
                ],
                [
                    'name' => 'master.fix.asset.approval.index',
                    'method' => 'get',
                    'url' => '/master_fix_asset_approval/index',
                    'controller' => 'AssetManagement\MasterFixAssetApprovalController',
                    'action' => 'index',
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
