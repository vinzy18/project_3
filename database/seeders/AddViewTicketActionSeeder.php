<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use App\Models\MenuManager;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class AddViewTicketActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try{
            $maxId = Permission::max('id');
            DB::statement("SELECT setval('permissions_id_seq', ($maxId))");

            $permissions = [
                ['name' => 'ict_requestform_user_ticket_index', 'guard_name' => 'web'],
            ];

            $createdPermissions = [];
            foreach ($permissions as $permissionsdata) {
                $createdPermissions[] = Permission::create($permissionsdata);
            }

            // Find the role (e.g., "super admin")
            $role = Role::where('name', 'Super Admin')->first();

            // Attach the permissions to the role
            if ($role) {
                $role->givePermissionTo(Permission::whereIn('name', array_column($permissions, 'name'))->get());
            }

            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");
            
            $routes = [
                [
                    'name' => 'ict.requestform.user.ticket.index',
                    'method' => 'get',
                    'url' => '/ict_requestform_user/ticket_index/{id}',
                    'controller' => 'ICTRequestFormUserController',
                    'action' => 'ticket_index',
                ],
                [
                    'name' => 'ict.requestform.user.ticket.data',
                    'method' => 'get',
                    'url' => '/ict_requestform_user/ticket_data/{id}',
                    'controller' => 'ICTRequestFormUserController',
                    'action' => 'ticketData',
                ],
            ];

            $createdRoutes = [];
            foreach($routes as $routedata){
                $createdRoutes[] = DynamicRoute::create($routedata);
            }
        }catch (\Throwable $th) {
            // Log or handle the error appropriately
            dd($th->getMessage());
        }
    }
}
