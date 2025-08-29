<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AccessHandoverAssetApprovalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add Permission
        $maxId = Permission::max('id');
        DB::statement("SELECT setval('permissions_id_seq', ($maxId))");

        $permissions = [
            ['name' => 'penyerahan_asset_ict_receive', 'guard_name' => 'web'],
            ['name' => 'pengembalian_asset_ict_return', 'guard_name' => 'web'],
            ['name' => 'penyerahan_asset_ict_approve', 'guard_name' => 'web'],
            ['name' => 'pengembalian_asset_ict_approve', 'guard_name' => 'web'],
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
    }
}
