<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\ICTRequestFormItems;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionsTableSeeder::class,
            RolesTableSeeder::class,
            UsersTableSeeder::class,
            MenuManagerTableSeeder::class,
            DynamicRouteTableSeeder::class,
            CategorySeeder::class,
            LokasiSeeder::class,
            StatusSeeder::class,
            CaseSeeder::class,
            OrganizatioAccessSeeder::class,
            PermissionTicketUserMDCSeeder::class,
            MenuRouteTicketUserMDCSeeder::class,
            MasterSeveritiesSeeder::class,
            MasteringQHSESeeder::class,
            MenuHocKaryawanSeeder::class,
            TipePelaporanSeeder::class,
            HseCategorySeeder::class,
            TindakanSeeder::class,
            KondisiSeeder::class,
            ImpactSeeder::class,
            ProbabilitySeeder::class,
            RiskLevelSeeder::class,
            QualityCategorySeeder::class,
            QualitySpecificSeeder::class,
            AccessMasteringCategoryMDCSeeder::class,
            RouteSearchCaseTicketSeeder::class,
            AccessMenuTiketManagerMDCSeeder::class,
            AccessMenuTiketTechnicianMDCSeeder::class,
            AccessMasterAsetMPCoreSeeder::class,
            AccessMasteringCaseMDCSeeder::class,
            AccessMasteringLokasiMDCSeeder::class,
            ProfileViewSeeder::class,
            AccessMenuDashboardMDCSeeder::class,
            RejectRouteHocSeeder::class,
            ResolvedRouteHocSeeder::class,
            HocSeeder::class,
            GetQualitySpecificSeeder::class,
            HocDashboardSeeder::class,
            FilterDataHocSeeder::class,
            AccessExportExcelMDC::class,
            VendorActionServiceReportSeeder::class,
            AccessMenuMasterDocumentMDCSeeder::class,
            CreateRoleTicketManagerMDCSeeder::class,
            CreateRoleTicketTechnicianMDCSeeder::class,
            AccessMasterHolidayHRISSeeder::class,
            // HocDashboardSeeder::class,
            // FilterDataHocSeeder::class,
            ExportHocSeeder::class,
            HocDashboardUserSeeder::class,
            HocDepartmentSeeder::class,
            ShowHocDepartmentSeeder::class,
            ManagerQHSERoleSeeder::class,
            EmployeeQHSERoleSeeder::class,
            PICDeptRoleSeeder::class,
            ExportHocDepartmentPermissionSeeder::class,

            // Ticket ICT & Request Form
            TicketICTAccessSeeder::class,
            TicketICTEmployeeSeeder::class,
            TicketICTManagerSeeder::class,
            TicketICTUserSeeder::class,
            MasterICTCases::class,
            MasterICTCategory::class,
            MasterICTSubcategory::class,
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
            GivePermissionTickettoUser::class,
            ICTMasterDataSeeder::class,
            PrintActionRequestForm::class,
            GetCaseSeeder::class,
            RouteEnableDisableICTMaster::class,
            AddTicketManagerClarifySeeder::class,
            ExtendRouteSeeder::class,
            RouteGetDataHocSeeder::class,

            //RRF
            AccessRRFAssetRequirementSeeder::class,
            AddRRFMenuRouteSeeder::class,
            RrfDashboardSeeder::class,
            RrfFilterDashboardSeeder::class,
            AddDeleteAssetRouteSeeder::class,

            // ICT Master
            AccessMenuMasterItemICTSeeder::class,
            RouteInventoryTransferTempSeeder::class,
            RouteInventoryTransferPenerimaanSeeder::class,
            RouteInventoryTransferPengeluaranSeeder::class,
            AccessMenuStockOpnameSeeder::class,
            AccessMasterDataSAPSeeder::class,
            AccessMenuAssetManagementSeeder::class,
            AccessReceiptMDCSeeder::class,
            AccessAssetsMasterSeeder::class,
            RouteFixAssetMasterSeeder::class,
            RouteDeliverAssetSeeder::class,
            AccessHandoverAssetICTSeeder::class,
            RouteAssetHandoverTempSeeder::class,
            RouteSearchEmployeeHandoverAssetSeeder::class,
            AccessReturningAssetSeeder::class,
            RouteAssetIndexSeeder::class,
            AccessHandoverAssetApprovalSeeder::class,
            GetDatatableAssetProfileSeeder::class,
            RouteReturnFormUserSeeder::class,
            RouteApprovalManagerReturnAssetSeeder::class,
            RouteIndexApprovalManagerPengembalianAssetSeeder::class,
            RouteDatatableAssetPIC::class,
            RouteQRCodePICHandoverAssetSeeder::class,
            GetDatatablePICAssetSeeder::class,
            RouteIndexApprovalManagerPengembalianAssetSeeder::class,
            RouteDatatablePengembalianAssetPIC::class,
            RouteDeactiveUserSiteSeeder::class,
            RouteShowPICSeeder::class,
            StatusApprovalSeeder::class,


            // Disposal Asset
            RouteDisposalAssetSeeder::class,
            RouteDisposalAssetPlusSeeder::class,
            RouteDisposalAssetApprovalAdditionalAddSeeder::class,
            RouteDisposalAssetApprovalAddSeeder::class,
            RouteForDisposalAssetTempSeeder::class,

            // Fix Asset Master Approval
            RouteFixAssetMasterApprovalAddSeeder::class,
            RouteQRCodeFixAssetSeeder::class,
            RouteAssetTrackingMDCSeeder::class,

            AccessMasterDataWarehouseSAPSeeder::class,
            RouteSAPItemStockOpname::class,
            PermissionStockOpnameSeeder::class,
            CreateRoleMDCAssetManagementManager::class,
            CreateRoleMDCAssetManagementUser::class,
        ]);

        // foreach ($this->permissions as $permission) {
        //     Permission::create(['name' => $permission]);
        // }

        // // Create admin User and assign the role to him.
        // $user = User::create([
        //     'name' => 'Prevail Ejimadu',
        //     'email' => 'test@example.com',
        //     'password' => Hash::make('password')
        // ]);

        // $role = Role::create(['name' => 'Admin']);

        // $permissions = Permission::pluck('id', 'id')->all();

        // $role->syncPermissions($permissions);

        // $user->assignRole([$role->id]);
    }
}
