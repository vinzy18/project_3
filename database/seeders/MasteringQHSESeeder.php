<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class MasteringQHSESeeder extends Seeder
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
                ['name' => 'can_mastering_qhse_menu', 'guard_name' => 'web'],

                ['name' => 'access_tipe_pelaporan', 'guard_name' => 'web'],
                ['name' => 'tipe_pelaporan_show', 'guard_name' => 'web'],
                ['name' => 'tipe_pelaporan_create', 'guard_name' => 'web'],
                ['name' => 'tipe_pelaporan_edit', 'guard_name' => 'web'],
                ['name' => 'tipe_pelaporan_destroy', 'guard_name' => 'web'],

                ['name' => 'access_hse_category', 'guard_name' => 'web'],
                ['name' => 'hse_category_show', 'guard_name' => 'web'],
                ['name' => 'hse_category_create', 'guard_name' => 'web'],
                ['name' => 'hse_category_edit', 'guard_name' => 'web'],
                ['name' => 'hse_category_destroy', 'guard_name' => 'web'],

                ['name' => 'access_kondisi', 'guard_name' => 'web'],
                ['name' => 'kondisi_show', 'guard_name' => 'web'],
                ['name' => 'kondisi_create', 'guard_name' => 'web'],
                ['name' => 'kondisi_edit', 'guard_name' => 'web'],
                ['name' => 'kondisi_destroy', 'guard_name' => 'web'],

                ['name' => 'access_tindakan', 'guard_name' => 'web'],
                ['name' => 'tindakan_show', 'guard_name' => 'web'],
                ['name' => 'tindakan_create', 'guard_name' => 'web'],
                ['name' => 'tindakan_edit', 'guard_name' => 'web'],
                ['name' => 'tindakan_destroy', 'guard_name' => 'web'],

                ['name' => 'access_quality_category', 'guard_name' => 'web'],
                ['name' => 'quality_category_show', 'guard_name' => 'web'],
                ['name' => 'quality_category_create', 'guard_name' => 'web'],
                ['name' => 'quality_category_edit', 'guard_name' => 'web'],
                ['name' => 'quality_category_destroy', 'guard_name' => 'web'],

                ['name' => 'access_quality_specific', 'guard_name' => 'web'],
                ['name' => 'quality_specific_show', 'guard_name' => 'web'],
                ['name' => 'quality_specific_create', 'guard_name' => 'web'],
                ['name' => 'quality_specific_edit', 'guard_name' => 'web'],
                ['name' => 'quality_specific_destroy', 'guard_name' => 'web'],

                ['name' => 'access_impact', 'guard_name' => 'web'],
                ['name' => 'impact_show', 'guard_name' => 'web'],
                ['name' => 'impact_create', 'guard_name' => 'web'],
                ['name' => 'impact_edit', 'guard_name' => 'web'],
                ['name' => 'impact_destroy', 'guard_name' => 'web'],

                ['name' => 'access_probability', 'guard_name' => 'web'],
                ['name' => 'probability_show', 'guard_name' => 'web'],
                ['name' => 'probability_create', 'guard_name' => 'web'],
                ['name' => 'probability_edit', 'guard_name' => 'web'],
                ['name' => 'probability_destroy', 'guard_name' => 'web'],

                ['name' => 'access_risk_level', 'guard_name' => 'web'],
                ['name' => 'risk_level_show', 'guard_name' => 'web'],
                ['name' => 'risk_level_create', 'guard_name' => 'web'],
                ['name' => 'risk_level_edit', 'guard_name' => 'web'],
                ['name' => 'risk_level_destroy', 'guard_name' => 'web'],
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
                'can_mastering_qhse_menu' => Permission::where('name', 'can_mastering_qhse_menu')->first()->id ?? null,
                'access_tipe_pelaporan' => Permission::where('name', 'access_tipe_pelaporan')->first()->id ?? null,
                'access_hse_category' => Permission::where('name', 'access_hse_category')->first()->id ?? null,
                'access_kondisi' => Permission::where('name', 'access_kondisi')->first()->id ?? null,
                'access_tindakan' => Permission::where('name', 'access_tindakan')->first()->id ?? null,
                'access_quality_category' => Permission::where('name', 'access_quality_category')->first()->id ?? null,
                'access_quality_specific' => Permission::where('name', 'access_quality_specific')->first()->id ?? null,
                'access_impact' => Permission::where('name', 'access_impact')->first()->id ?? null,
                'access_probability' => Permission::where('name', 'access_probability')->first()->id ?? null,
                'access_risk_level' => Permission::where('name', 'access_risk_level')->first()->id ?? null,
                // Add other permissions here if needed
            ];

            // Header Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");

            $menuHeader = [
                'menu_id' => '70',
                'name' => 'QHSE Mastering',
                'tipe_menu' => 'HEAD',
                'link_menu' => null,
                'parent_menu_id' => null,
                'icon_menu' => 'mdi mdi-archive',
                'urutan_menu' => 70,
                'permission_id' => $get_permissions['can_mastering_qhse_menu'],
            ];

            // Create the menu and get the ID
            $new_menu_header = MenuManager::create($menuHeader);
            $menuHeaderId = $new_menu_header->id;

            // Sub Menu
            $maxId_menu = MenuManager::max('id');
            DB::statement("SELECT setval('menu_managers_id_seq', ($maxId_menu))");
            $menus = [
                [
                    'menu_id' => '70.01',
                    'name' => 'Tipe Pelaporan',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.tipe.pelaporan.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 1,
                    'permission_id' => $get_permissions['access_tipe_pelaporan'],
                ],
                [
                    'menu_id' => '70.02',
                    'name' => 'HSE Kondisi',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.kondisi.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 2,
                    'permission_id' => $get_permissions['access_kondisi'],
                ],
                [
                    'menu_id' => '70.03',
                    'name' => 'HSE Tindakan',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.tindakan.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 3,
                    'permission_id' => $get_permissions['access_tindakan'],
                ],
                [
                    'menu_id' => '70.04',
                    'name' => 'Quality Category',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.quality.category.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 4,
                    'permission_id' => $get_permissions['access_quality_category'],
                ],
                [
                    'menu_id' => '70.05',
                    'name' => 'Quality Specific',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.quality.specific.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 5,
                    'permission_id' => $get_permissions['access_quality_specific'],
                ],
                [
                    'menu_id' => '70.06',
                    'name' => 'Impact',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.impact.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 6,
                    'permission_id' => $get_permissions['access_impact'],
                ],
                [
                    'menu_id' => '70.07',
                    'name' => 'Probability',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.probability.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 7,
                    'permission_id' => $get_permissions['access_probability'],
                ],
                [
                    'menu_id' => '70.08',
                    'name' => 'Risk Level',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.risk.level.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 8,
                    'permission_id' => $get_permissions['access_risk_level'],
                ],
                [
                    'menu_id' => '70.09',
                    'name' => 'HSE Category',
                    'tipe_menu' => 'SUBMENU',
                    'link_menu' => 'master.hse.category.index',
                    'parent_menu_id' => $menuHeaderId,
                    'icon_menu' => null,
                    'urutan_menu' => 9,
                    'permission_id' => $get_permissions['access_hse_category'],
                ],
            ];

            $createdMenus = [];
            foreach ($menus as $menuData) {
                $createdMenus[] = MenuManager::create($menuData);
            }

            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'master.tipe.pelaporan.index',
                    'method' => 'get',
                    'url' => '/master_tipe_pelaporan/index',
                    'controller' => 'MasterTipePelaporanController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.tipe.pelaporan.data',
                    'method' => 'get',
                    'url' => '/master_tipe_pelaporan/datatable',
                    'controller' => 'MasterTipePelaporanController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.tipe.pelaporan.show',
                    'method' => 'get',
                    'url' => '/master_tipe_pelaporan/show/{id}',
                    'controller' => 'MasterTipePelaporanController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.tipe.pelaporan.create',
                    'method' => 'get',
                    'url' => '/master_tipe_pelaporan/create',
                    'controller' => 'MasterTipePelaporanController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.tipe.pelaporan.store',
                    'method' => 'post',
                    'url' => '/master_tipe_pelaporan/store',
                    'controller' => 'MasterTipePelaporanController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.tipe.pelaporan.edit',
                    'method' => 'get',
                    'url' => '/master_tipe_pelaporan/edit/{id}',
                    'controller' => 'MasterTipePelaporanController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.tipe.pelaporan.update',
                    'method' => 'post',
                    'url' => '/master_tipe_pelaporan/update/{id}',
                    'controller' => 'MasterTipePelaporanController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.tipe.pelaporan.destroy',
                    'method' => 'delete',
                    'url' => '/master_tipe_pelaporan/destroy/{id}',
                    'controller' => 'MasterTipePelaporanControl ler',
                    'action' => 'destroy',
                ],

                [
                    'name' => 'master.hse.category.index',
                    'method' => 'get',
                    'url' => '/master_hse_category/index',
                    'controller' => 'MasterHseCategoryController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.hse.category.data',
                    'method' => 'get',
                    'url' => '/master_hse_category/datatable',
                    'controller' => 'MasterHseCategoryController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.hse.category.show',
                    'method' => 'get',
                    'url' => '/master_hse_category/show/{id}',
                    'controller' => 'MasterHseCategoryController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.hse.category.create',
                    'method' => 'get',
                    'url' => '/master_hse_category/create',
                    'controller' => 'MasterHseCategoryController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.hse.category.store',
                    'method' => 'post',
                    'url' => '/master_hse_category/store',
                    'controller' => 'MasterHseCategoryController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.hse.category.edit',
                    'method' => 'get',
                    'url' => '/master_hse_category/edit/{id}',
                    'controller' => 'MasterHseCategoryController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.hse.category.update',
                    'method' => 'post',
                    'url' => '/master_hse_category/update/{id}',
                    'controller' => 'MasterHseCategoryController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.hse.category.destroy',
                    'method' => 'delete',
                    'url' => '/master_hse_category/destroy/{id}',
                    'controller' => 'MasterHseCategoryController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'master.kondisi.index',
                    'method' => 'get',
                    'url' => '/master_kondisi/index',
                    'controller' => 'MasterKondisiController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.kondisi.data',
                    'method' => 'get',
                    'url' => '/master_kondisi/datatable',
                    'controller' => 'MasterKondisiController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.kondisi.show',
                    'method' => 'get',
                    'url' => '/master_kondisi/show/{id}',
                    'controller' => 'MasterKondisiController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.kondisi.create',
                    'method' => 'get',
                    'url' => '/master_kondisi/create',
                    'controller' => 'MasterKondisiController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.kondisi.store',
                    'method' => 'post',
                    'url' => '/master_kondisi/store',
                    'controller' => 'MasterKondisiController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.kondisi.edit',
                    'method' => 'get',
                    'url' => '/master_kondisi/edit/{id}',
                    'controller' => 'MasterKondisiController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.kondisi.update',
                    'method' => 'post',
                    'url' => '/master_kondisi/update/{id}',
                    'controller' => 'MasterKondisiController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.kondisi.destroy',
                    'method' => 'delete',
                    'url' => '/master_kondisi/destroy/{id}',
                    'controller' => 'MasterKondisiController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'master.tindakan.index',
                    'method' => 'get',
                    'url' => '/master_tindakan/index',
                    'controller' => 'MasterTindakanController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.tindakan.data',
                    'method' => 'get',
                    'url' => '/master_tindakan/datatable',
                    'controller' => 'MasterTindakanController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.tindakan.show',
                    'method' => 'get',
                    'url' => '/master_tindakan/show/{id}',
                    'controller' => 'MasterTindakanController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.tindakan.create',
                    'method' => 'get',
                    'url' => '/master_tindakan/create',
                    'controller' => 'MasterTindakanController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.tindakan.store',
                    'method' => 'post',
                    'url' => '/master_tindakan/store',
                    'controller' => 'MasterTindakanController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.tindakan.edit',
                    'method' => 'get',
                    'url' => '/master_tindakan/edit/{id}',
                    'controller' => 'MasterTindakanController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.tindakan.update',
                    'method' => 'post',
                    'url' => '/master_tindakan/update/{id}',
                    'controller' => 'MasterTindakanController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.tindakan.destroy',
                    'method' => 'delete',
                    'url' => '/master_tindakan/destroy/{id}',
                    'controller' => 'MasterTindakanController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'master.quality.category.index',
                    'method' => 'get',
                    'url' => '/master_quality_category/index',
                    'controller' => 'MasterQualityCategoryController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.quality.category.data',
                    'method' => 'get',
                    'url' => '/master_quality_category/datatable',
                    'controller' => 'MasterQualityCategoryController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.quality.category.show',
                    'method' => 'get',
                    'url' => '/master_quality_category/show/{id}',
                    'controller' => 'MasterQualityCategoryController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.quality.category.create',
                    'method' => 'get',
                    'url' => '/master_quality_category/create',
                    'controller' => 'MasterQualityCategoryController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.quality.category.store',
                    'method' => 'post',
                    'url' => '/master_quality_category/store',
                    'controller' => 'MasterQualityCategoryController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.quality.category.edit',
                    'method' => 'get',
                    'url' => '/master_quality_category/edit/{id}',
                    'controller' => 'MasterQualityCategoryController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.quality.category.update',
                    'method' => 'post',
                    'url' => '/master_quality_category/update/{id}',
                    'controller' => 'MasterQualityCategoryController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.quality.category.destroy',
                    'method' => 'delete',
                    'url' => '/master_quality_category/destroy/{id}',
                    'controller' => 'MasterQualityCategoryController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'master.quality.specific.index',
                    'method' => 'get',
                    'url' => '/master_quality_specific/index',
                    'controller' => 'MasterQualitySpecificController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.quality.specific.data',
                    'method' => 'get',
                    'url' => '/master_quality_specific/datatable',
                    'controller' => 'MasterQualitySpecificController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.quality.specific.show',
                    'method' => 'get',
                    'url' => '/master_quality_specific/show/{id}',
                    'controller' => 'MasterQualitySpecificController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.quality.specific.create',
                    'method' => 'get',
                    'url' => '/master_quality_specific/create',
                    'controller' => 'MasterQualitySpecificController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.quality.specific.store',
                    'method' => 'post',
                    'url' => '/master_quality_specific/store',
                    'controller' => 'MasterQualitySpecificController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.quality.specific.edit',
                    'method' => 'get',
                    'url' => '/master_quality_specific/edit/{id}',
                    'controller' => 'MasterQualitySpecificController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.quality.specific.update',
                    'method' => 'post',
                    'url' => '/master_quality_specific/update/{id}',
                    'controller' => 'MasterQualitySpecificController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.quality.specific.destroy',
                    'method' => 'delete',
                    'url' => '/master_quality_specific/destroy/{id}',
                    'controller' => 'MasterQualitySpecificController',
                    'action' => 'destroy',
                ],
                [
                    'name' => 'master.impact.index',
                    'method' => 'get',
                    'url' => '/master_impact/index',
                    'controller' => 'MasterImpactController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.impact.data',
                    'method' => 'get',
                    'url' => '/master_impact/datatable',
                    'controller' => 'MasterImpactController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.impact.show',
                    'method' => 'get',
                    'url' => '/master_impact/show/{id}',
                    'controller' => 'MasterImpactController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.impact.create',
                    'method' => 'get',
                    'url' => '/master_impact/create',
                    'controller' => 'MasterImpactController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.impact.store',
                    'method' => 'post',
                    'url' => '/master_impact/store',
                    'controller' => 'MasterImpactController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.impact.edit',
                    'method' => 'get',
                    'url' => '/master_impact/edit/{id}',
                    'controller' => 'MasterImpactController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.impact.update',
                    'method' => 'post',
                    'url' => '/master_impact/update/{id}',
                    'controller' => 'MasterImpactController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.impact.destroy',
                    'method' => 'delete',
                    'url' => '/master_impact/destroy/{id}',
                    'controller' => 'MasterImpactController',
                    'action' => 'destroy',
                ],

                [
                    'name' => 'master.probability.index',
                    'method' => 'get',
                    'url' => '/master_probability/index',
                    'controller' => 'MasterProbabilityController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.probability.data',
                    'method' => 'get',
                    'url' => '/master_probability/datatable',
                    'controller' => 'MasterProbabilityController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.probability.show',
                    'method' => 'get',
                    'url' => '/master_probability/show/{id}',
                    'controller' => 'MasterProbabilityController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.probability.create',
                    'method' => 'get',
                    'url' => '/master_probability/create',
                    'controller' => 'MasterProbabilityController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.probability.store',
                    'method' => 'post',
                    'url' => '/master_probability/store',
                    'controller' => 'MasterProbabilityController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.probability.edit',
                    'method' => 'get',
                    'url' => '/master_probability/edit/{id}',
                    'controller' => 'MasterProbabilityController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.probability.update',
                    'method' => 'post',
                    'url' => '/master_probability/update/{id}',
                    'controller' => 'MasterProbabilityController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.probability.destroy',
                    'method' => 'delete',
                    'url' => '/master_probability/destroy/{id}',
                    'controller' => 'MasterProbabilityController',
                    'action' => 'destroy',
                ],

                [
                    'name' => 'master.risk.level.index',
                    'method' => 'get',
                    'url' => '/master_risk_level/index',
                    'controller' => 'MasterRiskLevelController',
                    'action' => 'index',
                ],
                [
                    'name' => 'master.risk.level.data',
                    'method' => 'get',
                    'url' => '/master_risk_level/datatable',
                    'controller' => 'MasterRiskLevelController',
                    'action' => 'indexData',
                ],
                [
                    'name' => 'master.risk.level.show',
                    'method' => 'get',
                    'url' => '/master_risk_level/show/{id}',
                    'controller' => 'MasterRiskLevelController',
                    'action' => 'show',
                ],
                [
                    'name' => 'master.risk.level.create',
                    'method' => 'get',
                    'url' => '/master_risk_level/create',
                    'controller' => 'MasterRiskLevelController',
                    'action' => 'create',
                ],
                [
                    'name' => 'master.risk.level.store',
                    'method' => 'post',
                    'url' => '/master_risk_level/store',
                    'controller' => 'MasterRiskLevelController',
                    'action' => 'store',
                ],
                [
                    'name' => 'master.risk.level.edit',
                    'method' => 'get',
                    'url' => '/master_risk_level/edit/{id}',
                    'controller' => 'MasterRiskLevelController',
                    'action' => 'edit',
                ],
                [
                    'name' => 'master.risk.level.update',
                    'method' => 'post',
                    'url' => '/master_risk_level/update/{id}',
                    'controller' => 'MasterRiskLevelController',
                    'action' => 'update',
                ],
                [
                    'name' => 'master.risk.level.destroy',
                    'method' => 'delete',
                    'url' => '/master_risk_level/destroy/{id}',
                    'controller' => 'MasterRiskLevelController',
                    'action' => 'destroy',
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
