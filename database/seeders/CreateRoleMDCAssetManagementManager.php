<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateRoleMDCAssetManagementManager extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $permissions = [
                ['name' => 'can_inventory_ict_menu'],
                ['name' => 'access_master_item_ict'],
                ['name' => 'master_item_ict_create'],
                ['name' => 'master_item_ict_update'],
                ['name' => 'master_item_ict_destroy'],
                ['name' => 'access_inventory_transfer_ict'],
                ['name' => 'access_inventory_transfer_penerimaan_ict'],
                ['name' => 'inventory_transfer_penerimaan_ict_create'],
                ['name' => 'inventory_transfer_penerimaan_ict_cancel'],
                ['name' => 'access_inventory_transfer_pengeluaran_ict'],
                ['name' => 'inventory_transfer_pengeluaran_ict_create'],
                ['name' => 'inventory_transfer_pengeluaran_ict_cancel'],
                ['name' => 'inventory_transfer_penerimaan_ict_approve'],
                ['name' => 'inventory_transfer_pengeluaran_ict_approve'],
                ['name' => 'access_inventory_stock_opname'],
                ['name' => 'inventory_stock_opname_create'],
                ['name' => 'inventory_stock_opname_cancel'],
                ['name' => 'inventory_stock_opname_approve'],
                ['name' => 'inventory_stock_opname_add_item'],
                ['name' => 'inventory_stock_opname_edit_item'],
                ['name' => 'inventory_stock_opname_remove_item'],
                ['name' => 'inventory_stock_opname_show'],
                ['name' => 'export_excel_so'],
                ['name' => 'can_asset_management_menu'],
                ['name' => 'access_penerimaan_mr_mdc'],
                ['name' => 'access_master_assets'],
                ['name' => 'access_pelepasan_asset'],
                ['name' => 'penerimaan_asset_mdc_create'],
                ['name' => 'penerimaan_asset_mdc_show'],
                ['name' => 'penerimaan_asset_mdc_confirm'],
                ['name' => 'penerimaan_asset_mdc_cancel'],
                ['name' => 'assets_master_edit'],
                ['name' => 'assets_master_show'],
                ['name' => 'assets_master_delete'],
                ['name' => 'assets_master_mdc'],
                ['name' => 'can_sap_master_data_menu'],
                ['name' => 'access_sap_item_product'],
                ['name' => 'sync_sap_item_product'],
                ['name' => 'access_sap_bussiness_partner'],
                ['name' => 'sync_sap_bussiness_partner'],
                ['name' => 'access_sap_project_code'],
                ['name' => 'sync_sap_project_code'],
                ['name' => 'access_sap_item_group'],
                ['name' => 'sync_sap_item_group'],
                ['name' => 'access_sap_warehouse'],
                ['name' => 'sync_sap_warehouse'],
            ];

            
            // Create Role Ticket Manager
            $role_data = ['name' => 'MDC Asset Management Manager', 'guard_name' => 'web'];
            $maxId = Role::max('id');
            DB::statement("SELECT setval('roles_id_seq', ($maxId))");
            $roles = Role::create($role_data);
            $role = Role::where('name', 'MDC Asset Management Manager')->first();

            // Attach the permissions to the role
            if ($role) {
                $role->givePermissionTo(Permission::whereIn('name', array_column($permissions, 'name'))->get());
            }
        } catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}