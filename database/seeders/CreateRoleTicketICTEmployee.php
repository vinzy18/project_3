<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateRoleTicketICTEmployee extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $permissions = [
                ['name' => 'access_ticket_ict'],
                ['name' => 'access_ticket_ict_employee'],
                ['name' => 'ticket_ict_employee_show'],
                ['name' => 'ticket_ict_employee_proses'],
            ];

            
            // Create Role Ticket ICT Employee
            $role_data = ['name' => 'Ticket ICT Employee', 'guard_name' => 'web'];
            $maxId = Role::max('id');
            DB::statement("SELECT setval('roles_id_seq', ($maxId))");
            $roles = Role::create($role_data);
            $role = Role::where('name', 'Ticket ICT Employee')->first();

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
