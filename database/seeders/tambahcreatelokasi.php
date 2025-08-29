<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DynamicRoute;
use Illuminate\Support\Facades\DB;

class tambahcreatelokasi extends Seeder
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
                    'name' => 'mdc.ticket.technician.create.lokasi',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/create_lokasi',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'create_lokasi',
                ],
                [
                    'name' => 'mdc.ticket.technician.update.sertifikat',
                    'method' => 'post',
                    'url' => '/mdc_ticket_technician/update_sertifikat',
                    'controller' => 'TicketMDCTechnicianController',
                    'action' => 'update_sertifikat',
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
