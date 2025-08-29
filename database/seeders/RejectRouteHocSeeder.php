<?php

namespace Database\Seeders;

use App\Models\DynamicRoute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RejectRouteHocSeeder extends Seeder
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
            ['name' => 'hoc_admin_reject', 'guard_name' => 'web'],
        ];

        $createdPermissions = [];
        foreach ($permissions as $permissionData) {
            $createdPermissions[] = Permission::create($permissionData);
        }

        $role = Role::where('name', 'Super Admin')->first();

        // Attach the permissions to the role
        if ($role) {
            $role->givePermissionTo(Permission::whereIn('name', array_column($permissions, 'name'))->get());
        }

        // Create Routes
        $maxId_route = DynamicRoute::max('id');
        DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

        $routes = [
            [
                'name' => 'hoc.admin.reject',
                'method' => 'post',
                'url' => '/hoc/admin/reject/{id}',
                'controller' => 'HocController',
                'action' => 'adminReject',
            ],
        ];

        $createdRoutes = [];
        foreach ($routes as $routeData) {
            $createdRoutes[] = DynamicRoute::create($routeData);
        }

    }
}
