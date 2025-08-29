<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'id' => 1,
                'name' => 'can_dashboard_menu',
                'guard_name' => 'web',
            ],
            [
                'id' => 2,
                'name' => 'access_dashboard',
                'guard_name' => 'web',
            ],
            [
                'id' => 3,
                'name' => 'can_configuration_menu',
                'guard_name' => 'web',
            ],
            [
                'id' => 4,
                'name' => 'access_roles',
                'guard_name' => 'web',
            ],
            [
                'id' => 5,
                'name' => 'roles_show',
                'guard_name' => 'web',
            ],
            [
                'id' => 6,
                'name' => 'roles_create',
                'guard_name' => 'web',
            ],
            [
                'id' => 7,
                'name' => 'roles_edit',
                'guard_name' => 'web',
            ],
            [
                'id' => 8,
                'name' => 'roles_destroy',
                'guard_name' => 'web',
            ],
            [
                'id' => 9,
                'name' => 'access_permissions',
                'guard_name' => 'web',
            ],
            [
                'id' => 10,
                'name' => 'permissions_show',
                'guard_name' => 'web',
            ],
            [
                'id' => 11,
                'name' => 'permissions_create',
                'guard_name' => 'web',
            ],
            [
                'id' => 12,
                'name' => 'permissions_edit',
                'guard_name' => 'web',
            ],
            [
                'id' => 13,
                'name' => 'permissions_destroy',
                'guard_name' => 'web',
            ],
            [
                'id' => 14,
                'name' => 'access_users',
                'guard_name' => 'web',
            ],
            [
                'id' => 15,
                'name' => 'users_show',
                'guard_name' => 'web',
            ],
            [
                'id' => 16,
                'name' => 'users_create',
                'guard_name' => 'web',
            ],
            [
                'id' => 17,
                'name' => 'users_edit',
                'guard_name' => 'web',
            ],
            [
                'id' => 18,
                'name' => 'users_destroy',
                'guard_name' => 'web',
            ],
            [
                'id' => 19,
                'name' => 'access_menu_management',
                'guard_name' => 'web',
            ],
            [
                'id' => 20,
                'name' => 'menu_management_show',
                'guard_name' => 'web',
            ],
            [
                'id' => 21,
                'name' => 'menu_management_create',
                'guard_name' => 'web',
            ],
            [
                'id' => 22,
                'name' => 'menu_management_edit',
                'guard_name' => 'web',
            ],
            [
                'id' => 23,
                'name' => 'menu_management_destroy',
                'guard_name' => 'web',
            ],
            [
                'id' => 24,
                'name' => 'access_route_manager',
                'guard_name' => 'web',
            ],
            [
                'id' => 25,
                'name' => 'route_manager_show',
                'guard_name' => 'web',
            ],
            [
                'id' => 26,
                'name' => 'route_manager_create',
                'guard_name' => 'web',
            ],
            [
                'id' => 27,
                'name' => 'route_manager_edit',
                'guard_name' => 'web',
            ],
            [
                'id' => 28,
                'name' => 'route_manager_destroy',
                'guard_name' => 'web',
            ],
            [
                'id' => 29,
                'name' => 'access_ticket',
                'guard_name' => 'web'
            ],
            [
                'id' => 30,
                'name' => 'access_ticket_mdc',
                'guard_name' => 'web'
            ],
            [
                'id' => 31,
                'name' => 'ticket_mdc_show',
                'guard_name' => 'web'
            ],
            [
                'id' => 32,
                'name' => 'ticket_mdc_edit',
                'guard_name' => 'web'
            ],
            [
                'id' => 33,
                'name' => 'ticket_mdc_destroy',
                'guard_name' => 'web'
            ],
            [
                'id' => 34,
                'name' => 'ticket_mdc_create',
                'guard_name' => 'web'
            ],
            [
                'id' => 101,
                'name' => 'can_qhse_menu',
                'guard_name' => 'web',
            ],
            [
                'id' => 102,
                'name' => 'access_hoc',
                'guard_name' => 'web',
            ],
            [
                'id' => 103,
                'name' => 'hoc_show',
                'guard_name' => 'web',
            ],
            [
                'id' => 104,
                'name' => 'hoc_create',
                'guard_name' => 'web',
            ],
            [
                'id' => 105,
                'name' => 'hoc_edit',
                'guard_name' => 'web',
            ],
            [
                'id' => 106,
                'name' => 'hoc_destroy',
                'guard_name' => 'web',
            ],
            [
                'id' => 107,
                'name' => 'access_hoc_admin',
                'guard_name' => 'web',
            ],
            [
                'id' => 108,
                'name' => 'hoc_admin_show',
                'guard_name' => 'web',
            ],
            [
                'id' => 109,
                'name' => 'hoc_admin_assign',
                'guard_name' => 'web',
            ],
            [
                'id' => 110,
                'name' => 'hoc_admin_edit',
                'guard_name' => 'web',
            ],
            [
                'id' => 111,
                'name' => 'hoc_admin_destroy',
                'guard_name' => 'web',
            ],
        ];
        Permission::insert($permissions);
    }
}
