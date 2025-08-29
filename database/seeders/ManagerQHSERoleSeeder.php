<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class ManagerQHSERoleSeeder extends Seeder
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
                ['name' => 'access_hoc_admin'],
                ['name' => 'hoc_admin_show'],
                ['name' => 'hoc_admin_edit'],
                ['name' => 'hoc_admin_assign'],
                ['name' => 'hoc_admin_reject'],
                ['name' => 'can_mastering_qhse_menu'],
                ['name' => 'access_tipe_pelaporan'],
                ['name' => 'tipe_pelaporan_show'],
                ['name' => 'tipe_pelaporan_create'],
                ['name' => 'tipe_pelaporan_edit'],
                ['name' => 'tipe_pelaporan_destroy'],
                ['name' => 'access_hse_category'],
                ['name' => 'hse_category_show'],
                ['name' => 'hse_category_create'],
                ['name' => 'hse_category_edit'],
                ['name' => 'hse_category_destroy'],
                ['name' => 'access_kondisi'],
                ['name' => 'kondisi_show'],
                ['name' => 'kondisi_create'],
                ['name' => 'kondisi_edit'],
                ['name' => 'kondisi_destroy'],
                ['name' => 'access_tindakan'],
                ['name' => 'tindakan_show'],
                ['name' => 'tindakan_create'],
                ['name' => 'tindakan_edit'],
                ['name' => 'tindakan_destroy'],
                ['name' => 'access_quality_category'],
                ['name' => 'quality_category_show'],
                ['name' => 'quality_category_create'],
                ['name' => 'quality_category_edit'],
                ['name' => 'quality_category_destroy'],
                ['name' => 'access_quality_specific'],
                ['name' => 'quality_specific_show'],
                ['name' => 'quality_specific_create'],
                ['name' => 'quality_specific_edit'],
                ['name' => 'quality_specific_destroy'],
                ['name' => 'access_impact'],
                ['name' => 'impact_show'],
                ['name' => 'impact_create'],
                ['name' => 'impact_edit'],
                ['name' => 'impact_destroy'],
                ['name' => 'access_probability'],
                ['name' => 'probability_show'],
                ['name' => 'probability_create'],
                ['name' => 'probability_edit'],
                ['name' => 'probability_destroy'],
                ['name' => 'access_risk_level'],
                ['name' => 'risk_level_show'],
                ['name' => 'risk_level_create'],
                ['name' => 'risk_level_edit'],
                ['name' => 'risk_level_destroy'],
                ['name' => 'access_hoc_dashboard_manager'],
                ['name' => 'can_export_excel'],
                ['name' => 'export_hoc'],
            ];




            // Create Role Ticket Manager
            $role_data = ['name' => 'QHSE Manager', 'guard_name' => 'web'];
            $maxId = Role::max('id');
            DB::statement("SELECT setval('roles_id_seq', ($maxId))");
            $roles = Role::create($role_data);
            $role = Role::where('name', 'QHSE Manager')->first();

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
