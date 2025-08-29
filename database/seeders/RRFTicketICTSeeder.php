<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RRFTicketICTSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([

            // Ticket ICT & Request Form
            TicketICTAccessSeeder::class,
            TicketICTEmployeeSeeder::class,
            TicketICTManagerSeeder::class,
            TicketICTUserSeeder::class,
            MasterICTSeverity::class,
            ICTRequestFormAccessSeeder::class,
            ICTRequestFormMenuRouteSeeder::class,
            AddReadytoDeliverStatusSeeder::class,
            AddRequestChangetoDevelopmentStatusSeeder::class,
            AddTicketICTRequestChangeRouteSeeder::class,
            MasterRequestFormItemCategorySeeder::class,
            MasterRequestFormItemSeeder::class,
            AddICTRequestFormRejectManagerSeeder::class,
            AddViewTicketActionSeeder::class,
            TicketICTDashboardSeeder::class,
            CreateRoleTicketICTEmployee::class,
            CreateRoleTicketICTManager::class,
            ICTMasterDataSeeder::class,
            PrintActionRequestForm::class,
            GetCaseSeeder::class,
            RouteEnableDisableICTMaster::class,

            //RRF
            AccessRRFAssetRequirementSeeder::class,
            AddRRFMenuRouteSeeder::class,
            RrfDashboardSeeder::class,
            RrfFilterDashboardSeeder::class,
            AddDeleteAssetRouteSeeder::class,

        ]);
    }
}
