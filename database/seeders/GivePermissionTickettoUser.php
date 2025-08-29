<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class GivePermissionTickettoUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $permissions = [
                ['name' => 'access_ticket_ict'],
                ['name' => 'access_ticket_ict_user'],
                ['name' => 'ticket_ict_user_create'],
                ['name' => 'ticket_ict_user_show'],
                ['name' => 'ticket_ict_user_edit'],
                ['name' => 'ticket_ict_user_reopen'],
                ['name' => 'access_ict_requestform'],
                ['name' => 'access_ict_requestform_user'],
                ['name' => 'ict_requestform_user_create'],
                ['name' => 'ict_requestform_user_show'],
            ];

            // Find the role (e.g., "user")
            $role = Role::where('name', 'User')->first();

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
