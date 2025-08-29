<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class CreateRoleTicketManagerMDCSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $permissions = [
                ['name' => 'can_dashboard_menu'],
                ['name' => 'access_dashboard'],
                ['name' => 'access_ticket'],
                ['name' => 'can_mastering_mdc_menu'],
                ['name' => 'access_mdc_master_category'],
                ['name' => 'mdc_master_category_create'],
                ['name' => 'mdc_master_category_show'],
                ['name' => 'mdc_master_category_edit'],
                ['name' => 'mdc_master_category_destroy'],
                ['name' => 'access_mdc_master_lokasi'],
                ['name' => 'mdc_master_lokasi_create'],
                ['name' => 'mdc_master_lokasi_show'],
                ['name' => 'mdc_master_lokasi_edit'],
                ['name' => 'mdc_master_lokasi_destroy'],
                ['name' => 'access_mdc_master_case'],
                ['name' => 'mdc_master_case_create'],
                ['name' => 'mdc_master_case_show'],
                ['name' => 'mdc_master_case_edit'],
                ['name' => 'mdc_master_case_destroy'],
                ['name' => 'access_tools_mpcore'],
                ['name' => 'sync_tools_mpcore'],
                ['name' => 'access_mdc_tickets_manager'],
                ['name' => 'mdc_tickets_manager_show'],
                ['name' => 'mdc_tickets_manager_show_modal'],
                ['name' => 'mdc_tickets_manager_assign'],
                ['name' => 'mdc_tickets_manager_reject'],
                ['name' => 'mdc_tickets_manager_reject_modal'],
                ['name' => 'mdc_tickets_manager_report'],
                ['name' => 'access_mdc_dashboard_manager'],
                ['name' => 'can_export_excel'],
                ['name' => 'access_export_mdc'],
                ['name' => 'mdc_export_service_report'],
                ['name' => 'mdc_export_ticket'],
                ['name' => 'access_mdc_master_document'],
                ['name' => 'mdc_master_document_create'],
                ['name' => 'mdc_master_document_show'],
                ['name' => 'mdc_master_document_edit'],
                ['name' => 'mdc_master_document_destroy'],
            ];

            
            // Create Role Ticket Manager
            $role_data = ['name' => 'Ticket Manager', 'guard_name' => 'web'];
            $maxId = Role::max('id');
            DB::statement("SELECT setval('roles_id_seq', ($maxId))");
            $roles = Role::create($role_data);
            $role = Role::where('name', 'Ticket Manager')->first();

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