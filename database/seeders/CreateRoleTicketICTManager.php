<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateRoleTicketICTManager extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $permissions = [
                ['name' => 'access_ticket_ict'],
                ['name' => 'access_ticket_ict_manager'],
                ['name' => 'ticket_ict_manager_show'],
                ['name' => 'ticket_ict_manager_show_modal'],
                ['name' => 'ticket_ict_manager_assign'],
                ['name' => 'ticket_ict_manager_reject'],
                ['name' => 'ticket_ict_manager_reject_modal'],
                ['name' => 'can_dashboard_menu'],
                ['name' => 'access_dashboard'],
                ['name' => 'can_export_excel'],
                ['name' => 'access_ticket_ict_dashboard'],
                ['name' => 'access_ict_requestform'],
                ['name' => 'access_ict_requestform_manager'],
                ['name' => 'ict_requestform_manager_show'],
                ['name' => 'ict_requestform_manager_show_modal'],
                ['name' => 'ict_requestform_manager_assign'],
            ];

            
            // Create Role Ticket ICT Manager
            $role_data = ['name' => 'Ticket ICT Manager', 'guard_name' => 'web'];
            $maxId = Role::max('id');
            DB::statement("SELECT setval('roles_id_seq', ($maxId))");
            $roles = Role::create($role_data);
            $role = Role::where('name', 'Ticket ICT Manager')->first();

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
