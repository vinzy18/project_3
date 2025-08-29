<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteInventoryTransferPenerimaanSeeder extends Seeder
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
                ['name' => 'inventory_transfer_penerimaan_ict_approve', 'guard_name' => 'web'],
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
                    'name' => 'ict.transfer.penerimaan.data',
                    'method' => 'get',
                    'url' => '/inventory_transfer_penerimaan_ict/datatable',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.transfer.penerimaan.detail_item',
                    'method' => 'get',
                    'url' => '/inventory_transfer_penerimaan_ict/datatable_detail',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'detailItem',
                ],
                [
                    'name' => 'ict.transfer.penerimaan.create',
                    'method' => 'get',
                    'url' => '/inventory_transfer_penerimaan_ict/create',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'create',
                ],
                [
                    'name' => 'ict.transfer.penerimaan.store',
                    'method' => 'post',
                    'url' => '/inventory_transfer_penerimaan_ict/store',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'store',
                ],
                [
                    'name' => 'ict.transfer.penerimaan.show',
                    'method' => 'get',
                    'url' => '/inventory_transfer_penerimaan_ict/show/{id}',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ict.transfer.penerimaan.cancel',
                    'method' => 'post',
                    'url' => '/inventory_transfer_penerimaan_ict/cancel',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'cancel',
                ],
                [
                    'name' => 'ict.transfer.penerimaan.approve',
                    'method' => 'post',
                    'url' => '/inventory_transfer_penerimaan_ict/approve',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'approve',
                ],
                [
                    'name' => 'ict.transfer.penerimaan.update_item',
                    'method' => 'post',
                    'url' => '/inventory_transfer_penerimaan_ict/update_item',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'update_item',
                ],
                [
                    'name' => 'ict.transfer.penerimaan.delete_item',
                    'method' => 'delete',
                    'url' => '/inventory_transfer_penerimaan_ict/delete_item',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'delete_item',
                ],
                [
                    'name' => 'ict.transfer.penerimaan.add_item',
                    'method' => 'post',
                    'url' => '/inventory_transfer_penerimaan_ict/add_item',
                    'controller' => 'ICT\InventoryTransferPenerimaanController',
                    'action' => 'add_item',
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