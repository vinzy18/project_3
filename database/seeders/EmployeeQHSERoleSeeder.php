<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class EmployeeQHSERoleSeeder extends Seeder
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
                ['name' => 'can_qhse_menu'],
                ['name' => 'access_hoc'],
                ['name' => 'access_hoc_karyawan'],
                ['name' => 'hoc_karyawan_show'],
                ['name' => 'hoc_karyawan_edit'],
                ['name' => 'access_hoc_dashboard_manager'],
                ['name' => 'can_export_excel'],
                ['name' => 'export_hoc'],
            ];


            // Create Role QHSE Employee
            $role_data = ['name' => 'QHSE Employee', 'guard_name' => 'web'];
            $maxId = Role::max('id');
            DB::statement("SELECT setval('roles_id_seq', ($maxId))");
            $roles = Role::create($role_data);
            $role = Role::where('name', 'QHSE Employee')->first();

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
