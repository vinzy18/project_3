<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use Illuminate\Support\Facades\DB;

class RouteEnableDisableICTMaster extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Create Routes
            $maxId_route = DynamicRoute::max('id');
            DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

            $routes = [
                [
                    'name' => 'ict.category.master.toggle.active',
                    'method' => 'post',
                    'url' => '/ict_category_master/toggle_active/{id}',
                    'controller' => 'MasterICTCategoryController',
                    'action' => 'toggleactive',
                ],
                [
                    'name' => 'ict.subcategory.master.toggle.active',
                    'method' => 'post',
                    'url' => '/ict_subcategory_master/toggle_active/{id}',
                    'controller' => 'MasterICTSubcategoryController',
                    'action' => 'toggleactive',
                ],
                [
                    'name' => 'ict.case.master.toggle.active',
                    'method' => 'post',
                    'url' => '/ict_case_master/toggle_active/{id}',
                    'controller' => 'MasterICTCaseController',
                    'action' => 'toggleactive',
                ],
                [
                    'name' => 'ict.requestform.master.toggle.active',
                    'method' => 'post',
                    'url' => '/ict_requestform_master/toggle_active/{id}',
                    'controller' => 'MasterICTRequestFormController',
                    'action' => 'toggleactive',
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
