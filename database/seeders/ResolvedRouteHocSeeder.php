<?php

namespace Database\Seeders;

use App\Models\DynamicRoute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ResolvedRouteHocSeeder extends Seeder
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
            ['name' => 'hoc_admin_resolved', 'guard_name' => 'web'],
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
                'name' => 'hoc.admin.resolved',
                'method' => 'post',
                'url' => '/hoc/admin/resolved/{id}',
                'controller' => 'HocController',
                'action' => 'adminResolved',
            ],
        ];

        $createdRoutes = [];
        foreach ($routes as $routeData) {
            $createdRoutes[] = DynamicRoute::create($routeData);
        }

    }
}
