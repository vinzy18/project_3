<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuManager;

class MenuManagerTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'id' => 1,
                'menu_id' => '01',
                'name' => 'Dashboard',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => 'mdi mdi-view-dashboard-outline',
                'urutan_menu' => 1,
                'permission_id' => 1,
            ],
            [
                'id' => 2,
                'menu_id' => '01.01',
                'name' => 'Employee Dashboard',
                'tipe_menu' => 'SUBMENU',
                'link_menu' => 'home',
                'parent_menu_id' => 1,
                'icon_menu' => null,
                'urutan_menu' => 1,
                'permission_id' => 2,
            ],
            [
                'id' => 3,
                'menu_id' => '99',
                'name' => 'Configuration',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => 'mdi mdi-cog-outline',
                'urutan_menu' => 99,
                'permission_id' => 3,
            ],
            [
                'id' => 4,
                'menu_id' => '99.01',
                'name' => 'Route Manager',
                'tipe_menu' => 'SUBMENU',
                'link_menu' => 'route.manager.index',
                'parent_menu_id' => 3,
                'icon_menu' => null,
                'urutan_menu' => 1,
                'permission_id' => 19,
            ],
            [
                'id' => 5,
                'menu_id' => '99.02',
                'name' => 'Menu Manager',
                'tipe_menu' => 'SUBMENU',
                'link_menu' => 'menu.manager.index',
                'parent_menu_id' => 3,
                'icon_menu' => null,
                'urutan_menu' => 1,
                'permission_id' => 19,
            ],
            [
                'id' => 6,
                'menu_id' => '99.03',
                'name' => 'Manage Permissions',
                'tipe_menu' => 'SUBMENU',
                'link_menu' => 'permissions.index',
                'parent_menu_id' => 3,
                'icon_menu' => null,
                'urutan_menu' => 2,
                'permission_id' => 9,
            ],
            [
                'id' => 7,
                'menu_id' => '99.04',
                'name' => 'Manage Roles',
                'tipe_menu' => 'SUBMENU',
                'link_menu' => 'roles.index',
                'parent_menu_id' => 3,
                'icon_menu' => null,
                'urutan_menu' => 3,
                'permission_id' => 4,
            ],
            [
                'id' => 8,
                'menu_id' => '99.05',
                'name' => 'Manage Users',
                'tipe_menu' => 'SUBMENU',
                'link_menu' => 'users.index',
                'parent_menu_id' => 3,
                'icon_menu' => null,
                'urutan_menu' => 4,
                'permission_id' => 14,
            ],
            [
                'id' => 9,
                'menu_id' => '03',
                'name' => 'MDC Menu',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => "mdi mdi-warehouse",
                'urutan_menu' => null,
                'permission_id' => 29,
            ],
            [
                'id' => 100,
                'menu_id' => '02',
                'name' => 'QHSE Menu',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => 'mdi mdi-alarm-light-outline',
                'urutan_menu' => 2,
                'permission_id' => 101,
            ],
            [
                'id' => 101,
                'menu_id' => '02.01',
                'name' => 'Hazard Observation Card',
                'tipe_menu' => 'SUBMENU',
                'link_menu' => 'hoc.index',
                'parent_menu_id' => 100,
                'icon_menu' => null,
                'urutan_menu' => 1,
                'permission_id' => 102,
            ],
            [
                'id' => 102,
                'menu_id' => '02.02',
                'name' => 'HOC Master',
                'tipe_menu' => 'SUBMENU',
                'link_menu' => 'hoc.admin.index',
                'parent_menu_id' => 100,
                'icon_menu' => null,
                'urutan_menu' => 2,
                'permission_id' => 107,
            ],
        ];
        MenuManager::insert($menus);

    }
}