<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteDisposalAssetApprovalAdditionalAddSeeder extends Seeder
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
                    'name' => 'master.fix.asset.approval.edit',
                    'method' => 'get',
                    'url' => '/master_fix_asset_approval/edit/{id}',
                    'controller' => 'AssetManagement\MasterFixAssetApprovalController',
                    'action' => 'edit'
                ],
                [
                    'name' => 'master.fix.asset.approval.destroy',
                    'method' => 'delete',
                    'url' => '/master_fix_asset_approval/destroy/{id}',
                    'controller' => 'AssetManagement\MasterFixAssetApprovalController',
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
