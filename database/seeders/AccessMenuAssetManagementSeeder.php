<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class AccessMenuAssetManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Add Permission
            $maxId = Permission::max('id');
            DB::statement("SELECT setval('permissions_id_seq', ($maxId))");

            $permissions = [
                ['name' => 'can_asset_management_menu', 'guard_name' => 'web'],
                ['name' => 'access_penerimaan_mr_mdc', 'guard_name' => 'web'],
                ['name' => 'access_master_assets', 'guard_name' => 'web'],
                ['name' => 'access_serah_terima_ict', 'guard_name' => 'web'],
                ['name' => 'access_penyerahan_asset_ict', 'guard_name' => 'web'],
                ['name' => 'access_pengembalian_asset_ict', 'guard_name' => 'web'],
                ['name' => 'access_pelepasan_asset', 'guard_name' => 'web'],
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

            // Create Menus
            $get_permissions = [
                'can_asset_management_menu' => Permission::where('name', 'can_asset_management_menu')->first()->id ?? null,
                'access_penerimaan_mr_mdc' => Permission::where('name', 'access_penerimaan_mr_mdc')->first()->id ?? null,
                'access_master_assets' => Permission::where('name', 'access_master_assets')->first()->id ?? null,
                'access_serah_terima_ict' => Permission::where('name', 'access_serah_terima_ict')->first()->id ?? null,
                'access_penyerahan_asset_ict' => Permission::where('name', 'access_penyerahan_asset_ict')->first()->id ?? null,
                'access_pengembalian_asset_ict' => Permission::where('name', 'access_pengembalian_asset_ict')->first()->id ?? null,
                'access_pelepasan_asset' => Permission::where('name', 'access_pelepasan_asset')->first()->id ?? null,
            ];

            // Header Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menuHeader = [
                'menu_id' => '59',
                'name' => 'Asset Management',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => 'mdi mdi-toolbox-outline',
                'urutan_menu' => 1,
                'permission_id' => $get_permissions['can_asset_management_menu'],
            ];

            // Create the menu and get the ID
            $new_menu_header = MenuManager::create($menuHeader);
            $menuHeaderId = $new_menu_header->id;

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '59.01',
                    'name' => 'Asset Receipt (from MR)',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'penerimaan.asset.mdc.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 1,
                    'permission_id' => $get_permissions['access_penerimaan_mr_mdc'],
                ],
                [
                    'menu_id' => '59.02',
                    'name' => 'Asset Master',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.assets.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 1,
                    'permission_id' => $get_permissions['access_master_assets'],
                ],
                [
                    'menu_id' => '59.03',
                    'name' => 'Asset Handover (ICT)',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => null,
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 2,
                    'permission_id' => $get_permissions['access_serah_terima_ict'],
                ],
                [
                    'menu_id' => '59.04',
                    'name' => 'Asset Disposal',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'pelepasan.asset.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 2,
                    'permission_id' => $get_permissions['access_pelepasan_asset'],
                ],
            ];

            $createdMenus = [];
            foreach ($menus as $menuData) {
                $createdMenus[] = MenuManager::create($menuData);
            }

            // Sub Menu 2
            $get_sub_menu_1 = [
                'sub_menu_1' => MenuManager::where('menu_id', '59.03')->first()->id ?? null,
            ];
            $maxId_menu2 = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu2))");
            $menus_2 = [
                [
                    'menu_id' => '59.03.01',
                    'name' => 'Asset Delivery (ICT)',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => 'penyerahan.asset.ict.index',
                    'parent_menu_id' => $get_sub_menu_1['sub_menu_1'],
                    'icon_menu' => null,
                    'urutan_menu' => 3,
                    'permission_id' => $get_permissions['access_penyerahan_asset_ict'],
                ],
                [
                    'menu_id' => '59.03.02',
                    'name' => 'Asset Return (ICT)',
                    'tipe_menu' => 'SUBMENU2',
                    'link_menu' => 'pengembalian.asset.ict.index',
                    'parent_menu_id' => $get_sub_menu_1['sub_menu_1'],
                    'icon_menu' => null,
                    'urutan_menu' => 4,
                    'permission_id' => $get_permissions['access_pengembalian_asset_ict'],
                ],
            ];

            $createdMenus2 = [];
            foreach ($menus_2 as $menuData2) {
                $createdMenus2[] = MenuManager::create($menuData2);
            }

            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'penerimaan.asset.mdc.index',
                    'method' => 'get',
                    'url' => '/penerimaan_asset_mdc/index',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'index',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.data',
                    'method' => 'get',
                    'url' => '/penerimaan_asset_mdc/datatable',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.store',
                    'method' => 'post',
                    'url' => '/penerimaan_asset_mdc/store',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'store',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.update',
                    'method' => 'post',
                    'url' => '/penerimaan_asset_mdc/update/{id}',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'update',
                ],
                [
                    'name' => 'penerimaan.asset.mdc.destroy',
                    'method' => 'delete',
                    'url' => '/penerimaan_asset_mdc/destroy',
                    'controller' => 'AssetManagement\PenerimaanAssetMDCController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'master.assets.index',
                    'method' => 'get',
                    'url' => '/master_assets/index',
                    'controller' => 'AssetManagement\MasterAssetsController',
                    'action' => 'index',
                ],
                [
                    'name' => 'pelepasan.asset.index',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/index',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'index',
                ],

                // Serah Terima Asset ICT Route
                [
                    'name' => 'penyerahan.asset.ict.index',
                    'method' => 'get',
                    'url' => '/penyerahan_asset_ict/index',
                    'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                    'action' => 'index',
                ],
                [
                    'name' => 'penyerahan.asset.ict.data',
                    'method' => 'get',
                    'url' => '/penyerahan_asset_ict/datatable',
                    'controller' => 'AssetManagement\SerahTerimaAssetICTController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'pengembalian.asset.ict.index',
                    'method' => 'get',
                    'url' => '/pengembalian_asset_ict/index',
                    'controller' => 'AssetManagement\PengembalianAssetICTController',
                    'action' => 'index',
                ],
                [
                    'name' => 'pengembalian.asset.ict.data',
                    'method' => 'get',
                    'url' => '/pengembalian_asset_ict/datatable',
                    'controller' => 'AssetManagement\PengembalianAssetICTController',
                    'action' => 'indexData',
                ],
            ];
            $createdRoutes = [];
            foreach ($routes as $routeData) {
                $createdRoutes[] = DynamicRoute::create($routeData);
            }
        } catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}