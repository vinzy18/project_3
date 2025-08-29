<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'id' => 1,
                'name' => 'Super Admin',
                'guard_name' => 'web',
            ],
            [
                'id' => 2,
                'name' => 'User',
                'guard_name' => 'web',
            ],
        ];
        Role::insert($roles);

        $permissions = Permission::pluck('id','id')->all();
        Role::findOrFail(1)->permissions()->sync($permissions);
        Role::findOrFail(2)->permissions()->sync([1, 2, 29]);
    }
}