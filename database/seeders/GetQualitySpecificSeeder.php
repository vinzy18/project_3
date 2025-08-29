<?php

namespace Database\Seeders;

use App\Models\DynamicRoute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GetQualitySpecificSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $maxId_route = DynamicRoute::max('id');
        DB::statement("SELECT setval('dynamic_routes_id_seq', ($maxId_route))");

        $route = [
            [
                'name' => 'hoc.getQualitySpecific',
                'method' => 'get',
                'url' => '/hoc/getQualitySpecific',
                'controller' => 'HocController',
                'action' => 'getQualitySpecific',
            ],
        ];

        $createdRoutes = [];
        foreach ($route as $routeData) {
            $createdRoutes[] = DynamicRoute::create($routeData);
        }
    }
}
