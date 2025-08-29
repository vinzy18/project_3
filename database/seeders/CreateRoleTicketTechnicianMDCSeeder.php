<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class CreateRoleTicketTechnicianMDCSeeder extends Seeder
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
                ['name' => 'access_mdc_dashboard_manager'],
                ['name' => 'access_mdc_dashboard_technician'],
                ['name' => 'access_ticket'],
                ['name' => 'access_mdc_tickets_technician'],
                ['name' => 'mdc_tickets_technician_show'],
                ['name' => 'mdc_tickets_technician_show_modal'],
                ['name' => 'mdc_tickets_technician_proses'],
                ['name' => 'mdc_tickets_technician_transfer'],
                ['name' => 'mdc_tickets_technician_clarify'],
                ['name' => 'mdc_tickets_technician_hold'],
                ['name' => 'can_export_excel'],
                ['name' => 'access_export_mdc'],
                ['name' => 'mdc_export_service_report'],
                ['name' => 'mdc_export_ticket'],
            ];

            
            // Create Role Ticket Technician
            $role_data = ['name' => 'Ticket Technician', 'guard_name' => 'web'];
            $maxId = Role::max('id');
            DB::statement("SELECT setval('roles_id_seq', ($maxId))");
            $roles = Role::create($role_data);
            $role = Role::where('name', 'Ticket Technician')->first();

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