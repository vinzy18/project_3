<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use Illuminate\Support\Facades\DB;

class RoutingUploadSertifikat extends Seeder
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
                    'name' => 'mdc.ticket.technician.upload.sertifikat',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/upload_sertifikat',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'upload_sertifikat',
                ],
                [
                    'name' => 'mdc.ticket.technician.upload.berita.acara',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/upload_berita_acara',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'upload_berita_acara',
                ],
            ];
        
            $createdRoutes = [];
            foreach ($routes as $routeData) {
                $createdRoutes[] = DynamicRoute::create($routeData);
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
}
