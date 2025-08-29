<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RouteInventoryTransferPengeluaranSeeder extends Seeder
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
                ['name' => 'inventory_transfer_pengeluaran_ict_approve', 'guard_name' => 'web'],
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
                    'name' => 'ict.transfer.pengeluaran.data',
                    'method' => 'get',
                    'url' => '/inventory_transfer_pengeluaran_ict/datatable',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.detail_item',
                    'method' => 'get',
                    'url' => '/inventory_transfer_pengeluaran_ict/datatable_detail',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'detailItem',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.create',
                    'method' => 'get',
                    'url' => '/inventory_transfer_pengeluaran_ict/create',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'create',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.store',
                    'method' => 'post',
                    'url' => '/inventory_transfer_pengeluaran_ict/store',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'store',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.show',
                    'method' => 'get',
                    'url' => '/inventory_transfer_pengeluaran_ict/show/{id}',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'show',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.cancel',
                    'method' => 'post',
                    'url' => '/inventory_transfer_pengeluaran_ict/cancel',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'cancel',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.approve',
                    'method' => 'post',
                    'url' => '/inventory_transfer_pengeluaran_ict/approve',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'approve',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.update_item',
                    'method' => 'post',
                    'url' => '/inventory_transfer_pengeluaran_ict/update_item',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'update_item',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.delete_item',
                    'method' => 'delete',
                    'url' => '/inventory_transfer_pengeluaran_ict/delete_item',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
                    'action' => 'delete_item',
                ],
                [
                    'name' => 'ict.transfer.pengeluaran.add_item',
                    'method' => 'post',
                    'url' => '/inventory_transfer_pengeluaran_ict/add_item',
                    'controller' => 'ICT\InventoryTransferPengeluaranController',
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