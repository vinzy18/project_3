<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use Illuminate\Support\Facades\DB;

class RouteForActionSuratBeritaAcaraSeeder extends Seeder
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
                    'name' => 'pelepasan.asset.confirm_surat_perintah',
                    'method' => 'post',
                    'url' => '/pelepasan_asset/confirm_surat_perintah/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'confirmSuratPerintah',
                ],
                [
                    'name' => 'pelepasan.asset.done_disposal',
                    'method' => 'post',
                    'url' => '/pelepasan_asset/done_disposal/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'confirmBeritaAcara'
                ]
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
