<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\DynamicRoute;
use App\Models\MenuManager;

class RoutePdfForDisposalAssetSeeder extends Seeder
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
                    'name' => 'pelepasan.asset.surat_perintah_sold',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/surat_perintah_sold/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'printSuratPerintahSold'
                ],
                [
                    'name' => 'pelepasan.asset.surat_perintah_destroy',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/surat_perintah_destroy/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'printSuratPerintahSold'
                ],
                [
                    'name' => 'pelepasan.asset.berita_acara_sold',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/berita_acara_sold/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'printBeritaAcaraSold'
                ],
                [
                    'name' => 'pelepasan.asset.berita_acara_destroy',
                    'method' => 'get',
                    'url' => '/pelepasan_asset/berita_acara_destroy/{id}',
                    'controller' => 'AssetManagement\PelepasanAssetController',
                    'action' => 'printBeritaAcaraDestroy'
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
